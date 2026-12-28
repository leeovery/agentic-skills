<div align="center">

# 🧱 OpenTofu Skills

**Opinionated OpenTofu patterns for AI coding agents**

Modules as building blocks that Terragrunt units switch on by name,
<br>with every feature explicit and every default taking a stance.

[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](../LICENSE)
[![OpenTofu 1.12](https://img.shields.io/badge/OpenTofu-1.12-FFDA18.svg)](https://opentofu.org)
[![Terragrunt 1.1](https://img.shields.io/badge/Terragrunt-1.1-5C4EE5.svg)](https://terragrunt.gruntwork.io)

[Installation](#installation) · [Skills](#skills) · [Credits](#credits) · [All plugins](../README.md)

</div>

---

**These are opinionated.** They favour an explicit `enable_` switch for every optional feature over one implied by another input, flat inputs over objects, defaults that take the secure side, providers set by the Terragrunt unit rather than the module, and generic building blocks, with a module of its own only for a purpose that carries real knowledge. They won't be for everyone, and that's okay.

**This is a work in progress.** I refine them as I use them in real projects.

## Installation

### agntc (recommended)

```bash
npx agntc@latest add leeovery/agentic-skills/opentofu
```

This adds the [engineering](../engineering/) plugin too: the principles that apply whatever the code is written in. `--alone` leaves it out. An update never adds it, so a project that already has this plugin adds that one itself.

Remove this plugin with `npx agntc@latest remove leeovery/agentic-skills/opentofu`. The engineering plugin stays until you remove it.

### Vercel Skills CLI

This CLI doesn't bring the engineering plugin, so add both:

```bash
npx skills add leeovery/agentic-skills/opentofu
npx skills add leeovery/agentic-skills/engineering
```

## Skills

| Skill | Description |
|-------|-------------|
| [**opentofu-modules**](skills/opentofu-modules/) | Explicit switches, flat inputs, stance-taking defaults, checked inputs, providers set by the unit, deletion protection, generated docs, building blocks and purpose modules, and what makes a release major |

## Credits

The rules here are paraphrased in our own words, and no text is copied from these sources, which shaped them:

- HashiCorp's [style guide](https://developer.hashicorp.com/terraform/language/style) and [module development](https://developer.hashicorp.com/terraform/language/modules/develop) docs
- the [OpenTofu documentation](https://opentofu.org/docs/)
- [terraform-aws-modules](https://github.com/terraform-aws-modules) and [terraform-best-practices.com](https://www.terraform-best-practices.com)
- AWS Prescriptive Guidance, [Best practices for using the Terraform AWS Provider](https://docs.aws.amazon.com/prescriptive-guidance/latest/terraform-aws-provider-best-practices/)
- Google Cloud's [Terraform best practices](https://docs.cloud.google.com/docs/terraform/best-practices/general-style-structure)
- [Cloud Posse's Terraform best practices](https://docs.cloudposse.com/best-practices/terraform/)
- the [Azure Verified Modules](https://azure.github.io/Azure-Verified-Modules/) Terraform specifications
- [Gruntwork](https://gruntwork.io)'s style guide and Terragrunt docs
