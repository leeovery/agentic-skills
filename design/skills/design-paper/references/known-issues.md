# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the Paper MCP in use before relying on it; drop it once it no longer holds.

## Paper's web app is view-only on a phone or tablet

- **Seen:** Paper's web app in Safari on iPadOS and iOS, version not recorded, 2026-12-18. Paper made it view-only there to work around memory issues; before that it never got past its splash screen.
- **What happens:** the file can be looked at, but nothing can be set or commented: on a tablet the right panel's props are locked, and on a phone comments can't be left either.
- **Affects:** the person's calls and comments. Away from a desktop they come in the chat, naming the card or board, and Claude mirrors each call onto its square.
- **Fixed when:** a call can be set and a comment left from Paper on a phone or tablet. Then the chat goes back to being only a fallback.

## Resolving a comment through the MCP doesn't reach the app

- **Seen:** Paper MCP, version not recorded, 2026-12-17/18; reported to Paper, who list it as a bug, 2026-12-18
- **What happens:** `set_comment_thread_status` reports success and the MCP then reads the thread as resolved, but the person's app still shows it open, and later reads revert too.
- **Affects:** the person resolves their own comments. A call given as a comment on a card's square is read, mirrored onto the square, and left open; acting on the call deletes the card, which takes the pin off the canvas, though the thread may linger in the app's comment list.
- **Fixed when:** a thread resolved through the MCP shows resolved in the person's app and stays so on later reads. Then Claude resolves a call's comment once it has acted on it, and comments can become the only way to give a call if the person prefers.

## The MCP can't reply on a comment thread

- **Seen:** Paper MCP, version not recorded, 2026-12-17/18
- **What happens:** no tool posts a reply, so Claude can't answer a comment where it was made.
- **Affects:** the notes board, `Notes · your comments`, which answers a page's comments on the page itself.
- **Fixed when:** the MCP can reply on a thread. Then answer each comment on its thread and retire the notes boards.

## Hiding a layer hides its comment pins

- **Seen:** Paper MCP, version not recorded, 2026-12-17/18
- **What happens:** the pins on a hidden layer go from view with it, which looks like a resolve; showing the layer brings them back.
- **Affects:** a comment that vanishes from view isn't taken as resolved until its layer is checked.
- **Fixed when:** a hidden layer's pins stay in view.

## A comment can't move with its board

- **Seen:** Paper MCP, version not recorded, 2026-12-17/18
- **What happens:** moving a board to another page leaves its comments' pins on the page it left, and the MCP can't move a pin.
- **Affects:** a board with open comments moves to another page only once they're resolved, or with the stranded comment named on both pages' notes boards.
- **Fixed when:** a board moved to another page takes its pins with it.

## No screenshot of a page root

- **Seen:** Paper MCP, version not recorded, 2026-12-17/18
- **What happens:** `get_screenshot` captures a node, never a whole page.
- **Affects:** pages are checked board by board, and a band's low-zoom check runs on a throwaway artboard of stand-ins (cards.md, "Checking it").
- **Fixed when:** a page can be screenshotted whole, at a chosen zoom. Then check a band directly and drop the stand-ins.

## Artboard names are drawn at a fixed screen size

- **Seen:** Paper MCP, version not recorded, 2026-12-17/18
- **What happens:** Paper labels each top-level artboard with its name, about 11px on screen at any zoom, so zoomed out a name runs into whatever sits close above or beside it.
- **Affects:** 240px between bands, 480px between decisions, 200px between a card and its boards, and at least 200px between any artboards stacked vertically; short top-level names; no free text on a page and no label artboards; the stand-in labels in the low-zoom check.
- **Fixed when:** names scale with the zoom, or give way where they'd collide. Then the spacing can tighten.

## Names are cut at 50 characters

- **Seen:** Paper MCP, version not recorded, 2026-12-17/18
- **What happens:** a layer's name past 50 characters is cut.
- **Affects:** board and card names keep their descriptive part short.
- **Fixed when:** a longer name survives intact.

## Fit-content heights read null on inactive pages

- **Seen:** Paper MCP, version not recorded, 2026-12-17/18
- **What happens:** on a page the person isn't viewing, a fit-content height reads as null.
- **Affects:** measuring a card or board to lay out a band: screenshot a region far taller than it and read its size from Paper's clipping note.
- **Fixed when:** a fit-content height reads true on any page. Then measure it directly.

## create_artboard ignores left and top, starts as a column, and can come out white

- **Seen:** Paper MCP, version not recorded, 2026-12-17/18
- **What happens:** it places the artboard where it finds room, whatever `left` and `top` say; the artboard starts as a flex column; and one with no background set can come out white.
- **Affects:** the rules are created with their ink set, then placed with `update_styles`; the low-zoom check's throwaway artboard is set `display: block` and filled with `--color-paper-page`.
- **Fixed when:** an artboard created with `left` and `top` lands there. Then place the rules in their create calls; the column and the white stay set by hand.

## Paper places a new root artboard itself

- **Seen:** Paper MCP, version not recorded, 2026-12-17/18
- **What happens:** an artboard written at the page root goes where Paper finds room when the place it's given overlaps another node, and says so in the result's note. On a page the person isn't viewing, a clear place below a `fit-content` artboard can be refused, seemingly since Paper hasn't measured that artboard's height. One duplicated at the root, or written without a place, goes where Paper finds room too, which can be on top of canonical boards.
- **Affects:** a card or board written at the root is checked against the result's note and placed again with `update_styles` when Paper moved it.
- **Fixed when:** an artboard written with `left` and `top` always lands there.

## A page's list stops at 100 artboards

- **Seen:** Paper MCP, version not recorded, 2026-12-30
- **What happens:** `get_basic_info` and `get_children` on a page give its first 100 artboards. `get_basic_info` says `truncated`; `get_children` only gives a count of 100.
- **Affects:** any check of a whole page: compare the list's length with `artboardCount`, and read the ones it lacks by their ids with `get_node_info`.
- **Fixed when:** both list every artboard, or take a page of results at a time.

## An empty div becomes a Rectangle, and a padded div around text becomes a Frame

- **Seen:** Paper MCP, version not recorded, 2026-12-17/18
- **What happens:** `write_jsx` writes a childless `div` as a Rectangle, unlabelled even at the page root, and a `div` with padding around text as a Frame holding a Text.
- **Affects:** the rules are made with `create_artboard`, never an empty `div`; a theme card's ink band is written as an empty `div` and becomes a Rectangle, as it should; a container written to be filled later gets a placeholder text child, deleted once it's filled; a template writes padded text as a `div` around its own text `div`, as the lean pill does, so the tree Paper makes is the one the code shows.
- **Fixed when:** `write_jsx` keeps an empty `div` a labelled frame. Then a rule can be written with `write_jsx` like the rest of the furniture.

## write_jsx_component rewrites a component whole, and a definition can't be deleted

- **Seen:** Paper MCP, version not recorded, 2026-12-17/18
- **What happens:** each write replaces the component's code whole, and one written without its `$id`s renews every element's id and drops its instances' overrides. A definition, once written, can't be deleted.
- **Affects:** each component is written once per file, then changed only from the code `get_jsx_component` returns, keeping its `$id`s; one agent at a time on a shared component.
- **Fixed when:** a component can be edited in part, and a definition deleted.

## A node moved out of a container lands at its top-left

- **Seen:** Paper MCP, version not recorded, 2026-12-17/18
- **What happens:** `move_nodes` puts a node moved to the page root at its old container's top-left corner, not where it showed, and it keeps the styles it had there: a ring stays, and `height: fit-content` can be lost.
- **Affects:** a board moved to the root is placed straight after with `update_styles`, its ring taken off and its height set back to `fit-content`.
- **Fixed when:** a node moved to the root keeps its place on the canvas.

## find_nodes returns no prop values, and can't combine componentId with text

- **Seen:** Paper MCP, version not recorded, 2026-12-17/18
- **What happens:** a result names an instance's component but not its props, and a search by `componentId` can't be narrowed by `textValue`.
- **Affects:** reading the calls: `find_nodes` by each component's id finds the squares, a `get_jsx` per instance gives each one's call, and the demos on Furniture are told apart by name.
- **Fixed when:** `find_nodes` reports props. Then the calls read in one search per component, without the `get_jsx` batch.

## A page's counts show in find_nodes locations

- **Seen:** Paper MCP, version not recorded, 2026-12-17/18
- **What happens:** `location` names a page as it stands, counts and all: `3 · Editor · 7P 22N`.
- **Affects:** matching a page by name, as reading the calls does: strip the counts first.
- **Fixed when:** `location` carries the page's id. Then match by id.

## Pages can't be deleted, page backgrounds can't be set, and links inside a board are stripped

- **Seen:** Paper MCP, version not recorded, 2026-12-17/18
- **What happens:** the MCP has no way to delete a page or set a page's background, and a link written inside a board is stripped.
- **Affects:** setup renames the file's first page Foundations rather than leave an empty one behind; the person may bind each page's background to `--color-paper-page` by hand, when they want it, and is never asked to; no index page is kept, since it couldn't take the person anywhere.
- **Fixed when:** each can be done through the MCP. Then setup deletes pages and sets backgrounds itself, and an index page can be reconsidered.

## A node moved into a flex row can pick up a flex it won't give back

- **Seen:** Paper MCP, version not recorded, 2026-12-18
- **What happens:** a node with no fixed width moved into a flex row picks up `flex: 1`, which `update_styles` can't take off: `flex: none`, `flexGrow: 0` and a `flex-basis` all leave it. A node that had a `flex-basis` in its old container can come out with that as its height.
- **Affects:** a note group is given its `width` (560px, `flexShrink: 0`) while still in its old container, and only then moved into a card's notes grid; a head moved into a card's heads row is set `height: fit-content` after. A node already stuck is moved back out, given its width there, and moved in again.
- **Fixed when:** a node moved into a flex row keeps its own sizing, or `update_styles` can clear `flex`.

## A component's slot can't be clicked into on the canvas

- **Seen:** Paper's desktop app, version not recorded, 2026-12-21
- **What happens:** clicking anything an instance holds in a slot selects the whole instance, and a double or triple click doesn't get in. A square in a card component's slot can't be selected, so the person can't set its call in the right panel.
- **Affects:** each card's square is the card artboard's own child, beside its component's instance, absolute, 64px from the artboard's top and right; no card component has a slot for it. A square moved out of a slot with `move_nodes` lands at the artboard's left edge, so it's placed again with `update_styles`.
- **Fixed when:** a slot's contents can be selected on the canvas. Then the square can go back into a slot of its card's component.

## A scale set with transform is dropped, and zoom can draw wrong on an iPad

- **Seen:** Paper MCP, version not recorded, 2026-12-23 and 2026-12-27
- **What happens:** `transform: scale(2)`, or the `scale` property, is dropped without a word, so what's meant to show at twice its size is drawn at its true size. `zoom` is kept, and is right on a Mac and in every MCP screenshot, but in Safari on an iPad, boards shrunk with it had their boxes shrink and their text not, so the words ran over each other.
- **Affects:** a close-up, or a preview at a smaller size. Write the bigger or smaller sizes out where that's practical. Where `zoom` is used, measure what's drawn, and say that it hasn't been seen on an iPad, since a screenshot won't show it.
- **Fixed when:** `transform` is kept, or refused with a reason, and `zoom` draws the same in Safari on an iPad.

## A part of an instance can be left empty when its component is rewritten

- **Seen:** Paper MCP, version not recorded, 2026-12-27, once; the cause isn't known
- **What happens:** after a component is written again, an icon inside one of its instances can be gone, its frame still there and nothing in it. The other instances are whole, and nothing says so.
- **Affects:** every rewrite of a component. After one, look through the boards that use it for a frame with nothing in it that had something before, and look at each at full size.
- **Fixed when:** an instance keeps what it holds through a rewrite.
