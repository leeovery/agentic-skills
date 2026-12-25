# Names for common components

What to call the parts any product has, in the design and in the code. Several names would do for most of these. Every project using the same one is what matters, because a component, a token or a fix can then move between projects, and nobody has to choose again.

This is where a project starts, not a rule it's held to. Keep a name unless there's a good reason to change it. With one, change it, and write down the name and the reason with the project's other decisions, so the design and the code still agree. A project adds the names it needs, and one that a second project needs too belongs here.

## Where a name comes from

1. **shadcn's name,** for a component and for its props.
2. **The UI SDK's,** where shadcn has none, and for states.
3. **The lists below,** where those two disagree, or where their name says too little. So look here first.

A component only this product has keeps a name of the product's own. Where a project's components come from a library with names of its own, such as Nuxt UI, that library's names stand, and the design takes them.

## Components

Those most often called something else:

| Name | What it is | Not |
|---|---|---|
| `Input` | A box for one line of text | TextInput, TextField |
| `FormField` | A control with its label, description and error. shadcn's `Field` is the parts it's built from | FormRow, FormGroup |
| `Switch` | Turns one thing on or off | Toggle |
| `Toggle` | A button that stays pressed | Switch |
| `SegmentedControl` | Picks one of a few, with one always picked | Switcher, Segmented |
| `Tabs` | Changes which panel shows | SegmentedControl |
| `DropdownMenu` | Actions that open from a button | Menu, Popover |
| `Dialog` | Sits over the page until it's dealt with | Modal, Popup |
| `Sheet` | Slides in from the side, over the page | SidePanel, Drawer |
| `Drawer` | Slides up from the bottom, on a phone | BottomSheet |
| `Alert` | A message that stays in the page | Callout, Banner |
| `Toast` | A message that comes and goes | Snackbar, Notification |
| `Badge` | A small label or count on something else | Pill, Tag, Chip |
| `Command` | The command palette | Palette, Spotlight |
| `Empty` | What shows where there's nothing yet | EmptyState, Blank |

An icon button is a `Button` with `iconOnly`, never a component or a size of its own.

## Props

- **`variant` is how much weight a thing has.** A button's are `primary`, `secondary`, `ghost` and `destructive`. shadcn's `default` is `primary`, and its `outline` and `secondary` are both `secondary`, since a variant names a job and the design decides how it looks. Text that goes somewhere is a link, not a button's variant.
- **`tone` is what a message means:** `neutral`, `info`, `success`, `warning` or `destructive`, on an `Alert`, a `Toast` or a `Badge`. Not `kind` or `severity`. In code a toast is raised with the UI SDK's own `type`, which also decides how it's announced: `error` is the destructive tone, and `default` the neutral one.
- **`size` is one scale for every control:** `xs`, `sm`, `md` and `lg`. shadcn's `default` is `md`. Buttons, inputs and selects of one size are one height, so they match side by side.
- **The words are** `label` for what a control is called, `title` for a heading, `description` for the line under either, and `error` for what went wrong. Not `hint`, `help`, `line` or `subtitle`.

## States

A design has a `state` prop, because it has to draw a hover. Code never does: hover, focus and being held down are CSS's, and the rest are the control's own props and attributes.

| State | When | Not |
|---|---|---|
| `rest` | Nothing is happening. Only a design needs the word | default, idle |
| `hover`, `focus` | The pointer or the keyboard is on it | |
| `pressed` | It's held down. In code, only a `Toggle` that's on | active |
| `disabled` | It can't be used now | off |
| `readOnly` | It can be read and not changed | locked |
| `invalid` | What it holds is wrong. `error` is the message | error |
| `pending` | A button's action is under way | busy, loading |
| `loading` | Content is on its way | pending |
| `open` | What it opens is showing | expanded, active |
| `checked`, `indeterminate` | A checkbox, a radio, a switch or a segment is on, or partly on | on, mixed |
| `selected` | A tab, a row or an option is the one picked | current, active, on |
| `highlighted` | The pointer or the arrow keys are on a menu's row | hover, focused |

## Tokens

- **A role, then the part, then the state:** `primary`, `primary-foreground`, `input-hover`. A name says what the value is for, never what it looks like.
- **shadcn's tokens keep shadcn's meanings.** `input` is the one that catches people out: it's the colour of a field's edge, and shadcn also uses it to fill a switch that's off and a disabled input. A field's fill is `input-background`.
- **Heights are `control-xs` to `control-lg`,** one for each size.
- **Corners are named by what they're on:** `control`, `menu`, `panel`, `dialog`, and `pill` for fully round.
