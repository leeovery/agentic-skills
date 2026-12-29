# Images via `@nuxt/image`

`@nuxt/image` optimises image delivery: responsive `srcset`, format negotiation (WebP/AVIF), lazy loading, provider-based CDN integration. For a marketing site, LCP is dominated by the hero image; this module is how you fix it.

## Setup

```bash
npm i @nuxt/image
```

```typescript
// nuxt.config.ts
modules: ['@nuxt/image']
```

Provider defaults to IPX (self-hosted), which needs a Node server. See "Provider config" below for Cloudflare and CDN alternatives.

## `<NuxtImg>` vs `<NuxtPicture>`

Two components, different use cases:

| Component | Use for | Renders |
| --- | --- | --- |
| `<NuxtImg>` | Single source format, responsive `srcset` | `<img>` with `srcset` + `sizes` |
| `<NuxtPicture>` | Modern formats with fallback | `<picture>` with `<source>` per format |

```vue
<!-- NuxtImg — modern format chosen at request time via Accept header -->
<NuxtImg
  src="/img/hero.jpg"
  alt="Team at work"
  sizes="100vw sm:100vw md:50vw lg:33vw"
  width="1200"
  height="800"
  format="auto"
/>
```

```vue
<!-- NuxtPicture — AVIF + WebP + JPEG fallback baked into the HTML -->
<NuxtPicture
  src="/img/hero.jpg"
  alt="Team at work"
  sizes="100vw sm:100vw md:50vw lg:33vw"
  width="1200"
  height="800"
  format="avif,webp"
/>
```

Default: use `<NuxtImg>` with `format="auto"`. The provider then negotiates format via the `Accept` header — modern browsers get AVIF/WebP, older ones get JPEG. Without `format`, every browser gets the original's format. `<NuxtPicture>` is for when you want the format negotiation baked into the HTML (e.g. prerendered static assets where you can't read request headers).

## `sizes` — getting LCP right

The `sizes` attribute tells the browser which `srcset` variant to pick before layout. Wrong `sizes` = wrong image downloaded.

```vue
<!-- ✅ — image is full width on mobile, half on md+, third on lg+ -->
<NuxtImg sizes="100vw sm:100vw md:50vw lg:33vw" />

<!-- ❌ — no sizes, so every screen fetches the full `width` -->
<NuxtImg src="/img/hero.jpg" />
```

Use the same breakpoint tokens as Tailwind. NuxtImage builds the `srcset` from the `sizes` entries, each at its own width and at twice that; the browser picks based on `sizes` + device pixel ratio. The entry without a prefix sets the layout size but adds no usable width, so give phones an `sm:` entry too.

For an above-the-fold hero, get `sizes` right or LCP suffers.

## LCP image hint

The hero image is almost always the LCP element. Tell the browser:

```vue
<NuxtImg
  src="/img/hero.jpg"
  sizes="100vw sm:100vw md:1200px"
  width="1200"
  height="800"
  format="auto"
  preload                          
  loading="eager"                  
  fetchpriority="high"             
  alt="Team at work"
/>
```

- `preload` — emits `<link rel="preload" as="image">` in `<head>`
- `loading="eager"` — opts out of lazy loading (which is the default for `<img>` in modern browsers)
- `fetchpriority="high"` — browser priority hint

Set these only on the LCP image. Everything else: `loading="lazy"` (default) + no preload.

## `width` and `height` are non-optional

Always set them. Without them:

- Browser doesn't know the aspect ratio → reserves no space → layout shift on load → CLS penalty
- `srcset` selection may guess wrong → wrong-size image downloaded

If the image is fluid in CSS (`width: 100%`), still set `width` + `height` on the element — the browser uses them only for aspect-ratio reservation, not actual sizing.

```vue
<NuxtImg
  src="/img/portrait.jpg"
  width="800"
  height="1200"
  class="w-full h-auto"           
/>
```

`width="800" height="1200"` declares the intrinsic aspect ratio (2:3). `class="w-full h-auto"` lets the layout size it.

## Provider config

```typescript
// Self-hosted (default — IPX)
image: {
  provider: 'ipx',
  dir: 'app/assets/images',           // optional — where originals live
  domains: ['images.unsplash.com']    // whitelist external sources
}

// Cloudflare image transformations — originals stay on your own domain
image: {
  provider: 'cloudflare',
  cloudflare: { baseURL: 'https://example.com' }
}

// Cloudflare Images — originals uploaded there, and `src` is the image ID
image: {
  provider: 'cloudflareimages',
  cloudflareimages: { accountHash: '<account-hash>' }
}
```

Cloudflare Workers caveat: IPX **doesn't run on a Worker**. The module drops to a provider that does nothing, with no warning, and every `srcset` entry is the original file. Set one of the Cloudflare providers for any site on Workers. Transformations are off for a domain until you enable them in the Cloudflare dashboard.

## Modifiers

Per-image transformations via modifiers prop:

```vue
<NuxtImg
  src="/img/hero.jpg"
  :modifiers="{ blur: 4, quality: 80 }"
  width="1200"
  height="800"
/>
```

Common modifiers: `quality`, `format` (force a format), `fit` (`cover`/`contain`/`fill`), `blur`, `grayscale`. Provider-specific; check the docs.

Quality below 80 visibly degrades; below 70 is mush. The provider's default is usually fine. The win is format negotiation, not aggressive quality reduction.

## Hero image checklist

For the above-the-fold hero on a marketing landing page:

- [ ] `<NuxtImg>` (not `<img>`)
- [ ] `width` + `height` set to intrinsic dimensions
- [ ] `sizes` declares the rendered width at each breakpoint
- [ ] `preload` + `loading="eager"` + `fetchpriority="high"`
- [ ] Image is in `WebP` or `AVIF` (let the provider handle it)
- [ ] Source file is ≤ 500 KB at the largest needed dimension
- [ ] `alt` text describes the image purpose, not "image of …"

That's the LCP win. Measure with Lighthouse before and after; should drop 1–3 seconds on cold mobile loads.

## Anti-patterns

- ❌ `<img src="/img/hero.jpg">` for any non-trivial image — no optimisation, no responsive
- ❌ Setting `width` + `height` to CSS sizes (e.g. `width="100%"`) — must be pixel intrinsic dimensions
- ❌ `loading="lazy"` on the LCP image — defers the LCP load by 100ms+
- ❌ `preload` on every image — preloads compete for bandwidth, LCP gets worse
- ❌ Skipping `sizes` — phones fetch the same large file as desktops
- ❌ Tiny `quality: 30` to "save bandwidth" — image looks terrible, savings are marginal vs format negotiation
- ❌ Animated GIFs — convert to MP4/WebM, and play it with `<video autoplay loop muted playsinline>`

## Related

- **[seo.md](./seo.md)** — OG images (different concern: those go to crawlers, not visitors)
- **[rendering-strategies.md](./rendering-strategies.md)** — prerender + `<NuxtImg>` works; SSR + `<NuxtImg>` works
- **[nuxt-design-tokens/fonts.md](../../nuxt-design-tokens/references/fonts.md)** — similar self-hosting story for fonts
