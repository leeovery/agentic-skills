---
name: design-paper
description: A way of designing a product's UI in Paper through the Paper MCP; what the pages are for, how a file is set up, the code its furniture is written from, the scratch, proposed and canonical bands on each page, the Ideas page for features not yet agreed, numbering, keeping and archiving, how the person's calls are read and their comments answered, how design agents are briefed and checked, handing a finished design over to be built, and the Paper quirks it works around.
---

# Designing in Paper

Status: a draft, started 17 Dec 2026 on a product redesign. Each rule here is one the person agreed; open points are marked open.

## What the pages are for

The system pages and product pages are the canonical design. Everything below the rule on them is current, holds what that page is meant to hold, and tells its story read left to right, top to bottom. Nothing earns a place there until the person has seen it and said yes. The aim is a file that is never littered with history, where an old design never sits beside the one that superseded it.

## Building from code

Every piece of file furniture, the tokens, the rules, the components on Furniture and the cards and notes boards placed from them, is written from the code in [references/templates/](references/templates/README.md), never drawn from a description. Each file then gets identical pieces, and a change to the furniture is a change to its template first. A new file is set up by [references/setup.md](references/setup.md), step by step. A path below that starts `templates/` is in `references/templates/`, and `known-issues.md` is in `references/`.

## Starting a file

By design time there is usually a spec, or at least the talk behind one, so a file starts from its structure:

1. **The system pages,** three, unnumbered, each laid out in bands like a product page:
   - **Foundations:** every foundation the design uses, a board each: colour by role, the states of each kind of control, type, spacing, radius, borders and lines, elevation, icons, motion, then the product's own ("Components and tokens", below).
   - **Components:** every component of the product, large ones such as a floating toolbar included, each on boards of its own. No component gets a page of its own.
   - **Brand:** logo, wordmark, app icon, favicon, social image.
2. A divider.
3. **The product pages,** one per main area, in the order a person meets them, each numbered (`1 · Sign-in and onboarding`, `2 · Templates`). Which areas earn a page is a judgement from the spec; setup.md says how to make it.
4. A divider.
5. **Ideas,** then **Flow and architecture,** then **Archive**. None has bands.
6. A divider.
7. **Furniture** last: the file's own pieces, which aren't designs and are never built. It has no bands, no numbers and nothing to call. Its first board, `The file's own pieces`, shows Call, Pick and Verdict in their states; then Proposal, Choice, Theme, NotesBoard, NotesEntry and Idea, each a component, placed once with its states.

Even a file's first drawing goes up for the person's yes before it sits below the rule: an obvious part goes straight to Proposed as one proposal, and only the less obvious is explored in Scratch first. The pages adapt as the design does.

Boards are the product's target screens, chosen per project; Paper's guide names the common widths.

## The bands on each page

Each system page and each product page holds all its own work, top to bottom, each band opened by a rule: an ink line spanning the page's widest content, with its label above it.

1. **Scratch:** rough work not yet put to the person: research and references, sketches, explorations on the way to a proposal, and anything the person drops in to keep. The earlier boards of a design that was sent back wait here too, until the new ones are called. Nothing in Scratch asks for a decision. It stays small, because it is cleared into Proposed or into Archive.
2. **Proposed:** everything waiting for the person's call, as cards (below).
3. **Canonical design:** what the person has signed off. It grows downward, so it never runs into the bands above.

One subject stays in one place: the person can look at the canonical design, go up to Scratch, and weigh what's proposed without leaving the page.

The rules carry no explanation on the page; this skill holds it. They are plain top-level artboards, not components, and their code is `templates/rules.md`. An empty band is only its rule, 240px above the next rule down, the same on every page. A band with content has it 240px below its rule and 240px above the next. Something new goes in under its band's rule, and the rule, with everything above it, moves up, so nothing that carries comments shifts. No empty space is left behind: once boards move out of a band, into the canonical design or Archive, the gap closes and the bands above move down.

## What goes below the rule

The test is one question: has the person seen this design and said yes? If not, it goes above the rule, in Proposed. Only two kinds of change go straight into the canonical boards:

- **a change the person spelled out,** such as "drop the explainer" or "make the corner 12";
- **bringing boards into line with a design the person has accepted,** such as giving every panel the row they took, or a component change reaching its instances.

Every change says which way it went, so the person can tell a tweak from a design waiting on them: a notes entry's change opens `In place.` or `Proposed.`

Anything Claude or an agent had to invent goes to Proposed first: a new board, screen, component, state or interaction. That holds even when it carries out a decision already made: a decision says what, and the design of how still needs the person's yes. A canonical board keeps its last accepted design until the proposal replacing it is taken; then the proposal moves down, and the old board goes to Archive. A canonical board whose design the person turns down goes up as the base of its redrawn proposal, or to Archive if nothing replaces it.

## Proposed

Every decision waiting on the person is one card with a call on it, so the count of those cards is the count of decisions. How a band is laid out and how a decision moves on is in [references/cards.md](references/cards.md).

A card is a top-level artboard holding one instance of its component from Furniture, on `--color-paper-frame`, exactly as wide as its boards. The boards sit 200px below it at true size, as top-level artboards 160px apart, with no ring. Where there are two boards or more, the card's foot holds a head for each, under a 2px ink line as wide as that board. Three kinds:

- **A proposal card** (a Proposal, `templates/proposal.md`): one design, to take or send back. A "Proposal" kicker (`Proposal · 1 of 3` under a theme), the title, a line saying what a yes means, then notes: what's decided, what the boards show, what stays the same, Claude's lean. Several boards of one design are its states: each head reads `State 1 of 2 · as a PDF`, and the yes line opens "One design, two states. A yes takes both."
- **A choice card** (a Choice, `templates/choice.md`): options of one thing, pick one. The same light ground, a "Choice · pick one" kicker in ink, and the line "Pick A or B" with what the pick replaces. Each option's head carries its big letter, its name and a line on what it is, with Claude's lean as a pill beside the name. No radio circles: the pick is made on Pick. Each option is drawn on the same base screen, so only the difference changes.
- **A theme card** (a Theme, `templates/theme.md`): a header over several decisions on one subject, as wide as their row, with a 12px ink band at its top, a "Theme · 3 proposals" kicker, what it's about, what to look at, and what's decided and open. It has no call: each decision under it has its own card and call, 480px apart.

Cards are named short (`Proposal · History pictures`, `Choice · Publish picture`, `Theme · Pictures of templates`), since Paper labels top-level artboards (`known-issues.md`).

**Grouping is Claude's call.** One card over several boards means one yes takes them all, so boards share a card only when they'd never be taken apart: states or steps of one design, or a set that only works whole. Decisions on one subject that can be taken one by one go under a theme card, each with its own card and call. When the person comments on a card's square asking for part of it to be called separately, Claude splits the card: each part gets its own card and call, under a theme card if they still share a subject.

**The person gives their call whichever way the device in hand allows:** on the card's square, or in the chat. Each card with a call carries one square at its top right, named "Your call": a Call on a proposal card, a Pick on a choice card, both written by the card's template. The square is the card artboard's own child, beside its component's instance, absolute, 64px from the top and right, never in a slot of the instance, which the person can't click into (`known-issues.md`). The person selects the square and sets it in Paper's right panel: Call to Yes, No or Send back; Pick to A, B, C, D or Send back. Or they drop a comment on the square: "yes", "no", a letter, or "send back" with why. A comment on the square is the call, as surely as the panel, and the quicker way. Where Paper allows neither, such as a view-only session on a phone or tablet (`known-issues.md`), the call comes in the chat, naming the card by its decision or its boards: "yes to the column", "B on the island". A call in the chat is the call too, and is acted on right away. Until a call is given the square shows Waiting, a dashed square. Yes signs the proposal off, No sends it to Archive, a letter picks an option, and Send back asks for another pass. Every other comment is about the design: a comment on a board is acted on where the board stands, in Proposed, and a comment on the square that asks for part of a card to be called on its own splits the card. Feedback on a board can come in the chat too, naming the board by its number or name, and is acted on as if it were pinned there. Every card has a square, with no exceptions: a component's card on Components and the card on a product page that uses it are two calls, the component's design and its use, so the person can take one and send back the other.

**Claude reads every call in one pass.** `find_nodes` with Call's component id, and again with Pick's and Verdict's (`get_basic_info` lists them by name), finds every square in the file. Only an instance named "Your call" is a call: the demos on Furniture, named "Call", "Pick" and "Verdict", are skipped, and so is the Archive page, a record whose cards keep their squares as drawn. A square's card is its artboard, `artboardId`; `location` names the page, then the card. Strip the page's counts before matching it by name. `find_nodes` gives no props, so one parallel batch of `get_jsx`, one per instance, gives each call: `<Call call="Yes" />`, `<Pick pick="B" />`, `<Verdict verdict="V2" />` (`known-issues.md`). A square with no `call`, `pick` or `verdict` prop is Waiting, as is one the person set back to `Waiting`. On a Verdict, V1, V2 and Drop are calls, and Waiting is not; a card already marked `· later` needs nothing more while its square says V2 or Waiting. The same pass reads the comments: `list_comment_threads` on each page with cards, keeping the open threads pinned to a "Your call" instance. A comment there that gives a call counts as the call. Calls given in the chat since the last pass count with the rest. Where the chat, a comment and the square disagree, the latest stands, and Claude says so. The comment needs no resolving: acting on the call deletes the card, and its square and the pin with it (`known-issues.md`).

**The square is the person's alone.** Claude writes it once, waiting, as the card is made, and never sets it, changes it or puts it back, not even to match what the person said in the chat. So whatever a square says, the person said it.

**A call found only in a square's setting is said back before anything moves.** Claude names the cards, "your squares say yes to these three, shall I land them?", and waits. A square is easily set by accident, and boards that leave Proposed while the person is looking at them are alarming. An open comment about the design, on a card or on one of its boards, means it isn't called yet, whatever its square says, so the comments are read again just before anything moves. A call the person wrote, in the chat or as a comment on the square, needs no asking.

**Once the person has called it:** a yes sends the boards below the rule, where they take their numbers, and the card is deleted, its square with it. A pick does the same for the winning boards; the losing boards and the card go to Archive, the card retexted "· not chosen". A no sends boards and card to Archive. After a Send back, Claude draws new boards, never over the ones the person has seen, so any version can be compared or gone back to. The new boards go up in the old ones' place, under a new card with a square of its own, waiting. The earlier boards move to Scratch, their comments with them, and `· earlier` goes on the end of their names; the old card is deleted, its square with it. Once the new design is taken or turned down, the earlier boards go to Archive. A theme card whose decisions have all moved on is deleted, and the bands close up.

**Foundations before components, and components before the screens that use them.** The person reviews Foundations first, then Components, then the product pages, so a component is settled before its uses are judged. A product page's card that uses a component still waiting on its own card is held, even once it has a yes: it lands after the component's call, and if the component is sent back, it's redrawn with it, on a new card as after a Send back. Its yes line names the component's card. A yes given for it in the chat goes in the card's Decided note, since the square won't show it.

## Ideas

A feature idea is a feature not yet agreed, which the person and Claude talk through before any design. Ideas still under proposal live on the Ideas page, never in a Proposed band: Proposed keeps one meaning, a design of agreed work waiting on the person's yes.

- **The page** holds a card per idea, an Idea from `templates/idea.md`, named `Idea · <short name>` and written in words: what it is, why, which pages it would touch, and its open question in the project's record if there is one. Its first board, `Feature ideas`, says what the page is.
- **Drawings** already made for an idea are parked under its card.
- **The call** is made once the idea is talked through, on the card's square, a Verdict, given any way a call is: V1, build it now; V2, later; or Drop.
- **V1:** its design comes into the right product page's Proposed band as ordinary proposals; drawings already made go with it as those proposals' boards. Once they're up, the card goes to Archive's Ideas group, labelled with where its proposals went.
- **V2:** the card stays on Ideas, its drawings parked under it, and its artboard is renamed `Idea · <short name> · later`, since the square shows V2 only when the person set it there.
- **Drop:** the card goes to Archive's Ideas group with its drawings.

## Changing a decided design

- **A change of look starts at Foundations.** Colour, states, corners, sizes and shadows are settled there, in each theme the product has, then the components are drawn from them, then the screens. When the person dislikes a screen's colour, states, corners, sizes or shadows, find the foundation that's wrong and change that, not the screen. What's on the screen, and how it's laid out, is the screen's own to fix. Rounds of colour tried on one screen each bring a new inconsistency, since nothing says what the other states and controls do.
- **A spike may come first,** on a screen in Scratch, to find the direction. It's never put to the person as the design.
- **A foundation found missing is gathered before it's designed.** When a design is already under way and nobody settled one, such as the states of a control, collect what the components do today onto one board, every cell an instance with the token it uses written under it. For states that's a row for each kind of control, a column for each state, and a dash where a kind never gets there. List where they differ. Then propose one set, never a list for the person to choose from: the board as it will be, and beside it `What changes`, before and after, with only the differences someone would notice. Check the other foundations for the same gap at the same time.
- **Before proposing a new look, compare the file with what's built.** Foundations or components that have fallen behind the code are brought up first, or the proposal starts from something that isn't true.
- A design is tweaked in place below the rule, usually through the person's comments.
- A design the person wants plucked out and replaced goes back up through Scratch and Proposed.
- Shared pieces become components as soon as they recur, and tweaks then land in the component. A screen is made of their instances: one drawn by hand, with values of its own, goes round the system it's meant to show.
- Never add label artboards to point at things: at low zoom their names collide with the board's own (`known-issues.md`). Put a pointer in the board's name, or on the notes board.

## Numbering

A number is a board's address. It says which board, and nothing about its order or its place on the page.

- **Page, board, version,** as in `3.28.2 · Field card`: page 3, board 28, its second version. No leading zeros. `3.28` on its own means that board at its current version.
- **A board is numbered when its design is taken,** all three parts at once: the next board number its page has never used, counting the boards in Archive, at version 1. In Scratch or Proposed it has only the name it will keep, with `· earlier` after it once a newer drawing has taken its place. The A, B or C on an option is there to pick by, and is no part of any number.
- **Every number in a file is unique, and none is used twice,** archived boards included. A board moves freely about its page, and a page about the page list, and their numbers stay as they are. So numbers needn't run in order, though a page is still laid out to be read left to right, top to bottom. A page added later takes the next page number never used.
- **A redesign the person takes is the next version:** `3.28.2` takes the place of `3.28.1`, which goes to Archive under its own number. An edit in place changes no number.
- **Each state of a screen is a board of its own,** with its own board number. Its name says what it's a state of: `3.29.1 · Field card · pinned`.
- **A board moved to another page is numbered again,** as a new board there, since its address has changed. The list, the pictures and the tasks that named it get the new number. The old one is noted beside it in the project's record, and never used again. Going to Archive isn't such a move: a board keeps its number there.
- On a system page a letter stands where a product page has its number: F for Foundations, C for Components, B for Brand, as in `F.2.1 · Type`, `C.3.1 · Alert`, `C.4.1 · Alert · in a panel`, `B.1.1 · Logo`. Components holds only the product's components.
- Ideas, Archive and Furniture give no numbers of their own.
- Keep the descriptive part short: a name stays under 50 characters (`known-issues.md`).
- **A file still numbered in reading order, with letters for states,** can be renumbered once, on the person's yes: all of it at one time, and before a list or pictures are made from it. A table of old numbers to new goes in the project's record, whose past entries go on using the old ones.

## Keeping things

- Everything is kept unless the person says to delete it. Early spikes that are way off base may be deleted, since they're only noise.
- **The Archive is organised:** grouped by product page, then by subject, each board labelled with what it was and why it went, with the why on the group's header: "Opening a field · B · not chosen". Groups are the product pages, the system pages, Ideas, and a dated group for what came before the file was organised. Losing options give ideas later, and show what isn't wanted.
- Archive keeps old card looks as they were: a card drawn before the cards were components stays an old drawing, never converted.

## The person's comments

- The person resolves their own comments (`known-issues.md`).
- Claude answers comments on the page, not on their threads (`known-issues.md`): each page with open comments after a round gets a notes board, `Notes · your comments`, left of the page's first board, with one line per comment: their words in short, what changed, and which board to look at. It is an artboard holding a NotesBoard, from `templates/notes-board.md`, with a NotesEntry per comment, from `templates/notes-entry.md`.
- Once every comment on a page is resolved, Claude deletes that page's notes board.
- A comment belongs to the page it was made on, and stays there when its board moves (`known-issues.md`). Before moving a board, check it for open comments. Move it only once they're resolved, or name the stranded comment on both pages' notes boards.
- A comment whose change lands on another page stays on its own page's notes board, naming where to look.
- A notes line's "Look at" names the board: a canonical board by its number, a proposal by its card's name (`Proposal · Download`), and one under a theme by both (`Theme · Fields column: Proposal · Resizing`).
- A comment that vanishes from view isn't taken as resolved until its layer is checked for being hidden (`known-issues.md`).

## What needs the person

The page list shows which pages wait on the person, so they have one place to look:

- **The icon:** question where a card in Proposed waits for their call, whether or not notes wait too; info where only notes wait (comments acted on and not yet resolved); the page's usual icon once nothing waits.
- **Counts after the name,** with no words, since the list is narrow: `3 · Editor · 7P 22N`. P counts the cards waiting in Proposed, one per decision: a theme card counts nothing and each decision under it counts one, so a theme of two proposals is 2P. Every card in Proposed counts on its own page, a card on Components included: there are no exceptions. N counts the comments acted on and not yet resolved. A zero is left out, and the suffix goes once both are.
- **Ideas** has no bands, so no P: its name counts the ideas waiting, those not marked `· later`, as `Ideas · 6`.

Claude sets both as each round lands, and puts the usual icon and plain name back once a page clears. No index page is kept, since a link inside a board can't take the person anywhere (`known-issues.md`).

## Components and tokens

- Shared pieces are components first, built on the Components page, then placed as instances. A variant is a prop, never a copy.
- **The file's own pieces are components too,** on Furniture: Call, Pick, Verdict, Proposal, Choice, Idea, Theme, NotesBoard and NotesEntry. A new file gets them first, before any card is made. They never sit on Components, which holds only the product's.
- A new component is proposed and spiked in the Components page's own upper bands, or drawn in context on a product page and moved to Components once it recurs. No component gets a page of its own.
- Use the file's tokens, never a raw value where a token exists. A new colour or size becomes a token once it's chosen.
- **Foundations holds every foundation, the product's own included.** It's where anyone goes to see what the design is built from. The foundations any app has come first, a board each; the values named for the product's own things, such as the colour of its own marks, a component's shadow or timing, or a rendered document's font, follow on a `Product tokens` board grouped by what they serve. Components draw on the foundations; screens draw on both, through tokens and components.
- **The furniture has tokens of its own,** from `templates/tokens.md`: `--color-paper-page`, `--color-paper-rule`, `--color-paper-frame`, `--color-paper-ink`, `--color-paper-ink-soft`, `--color-paper-muted`, `--color-paper-line`, `--color-paper-edge`, `--color-paper-tile`, `--font-paper-sans` and `--font-paper-mono`. Each is described as file furniture, never used in a design. The furniture never uses the product's tokens, so it looks the same whatever the product's design system becomes; a design never uses the furniture's.
- **The canvas.** A page's background is bound to `--color-paper-page` by the person, when they want it, so the canvas is one token. It is light (#EEEEEE) or dark (#282828), light by default. When the person says "change the canvas to dark" or "to light", Claude sets `--color-paper-page` and `--color-paper-rule` together in one `set_tokens` call: dark is #282828 with rules #A3A3A3, light is #EEEEEE with rules #171717. Furniture that sits on the canvas reads on both: no translucent ground behind text, and any colour that must change with the canvas is a token that flips with it. The MCP can't bind a page's background (`known-issues.md`), so a new page is bound by the person, once, when it's made; after that the canvas follows the token. `--color-background` is the product's white and stays out of the furniture.

## Working in Paper

- No free text on a page: everything sits in an artboard. Leave at least 200px between artboards stacked vertically, and keep top-level names short (`known-issues.md`).

Read [references/known-issues.md](references/known-issues.md) when Paper's MCP misbehaves, or before working around it.

## Design agents

- Each agent gets a brief: a shared preamble and its own piece. The preamble covers the file, the look as decided, the rules and how to report, and is kept with the project, not in this skill.
- One region per agent, boards 160px apart, and nothing deleted that isn't its own. Agents never touch the person's comments.
- An agent's new work goes in Proposed. A brief that sends an agent below the rule names the boards and the change, and the change must be of the two kinds above.
- To change a canonical design for a proposal, an agent duplicates the board into the band first and never edits the canonical one: a deleted layer is gone for good, so a design undone later would have to be redrawn from screenshots.
- One agent at a time on a shared component: a component is rewritten whole, so two agents editing Button at once overwrite each other (`known-issues.md`).
- One agent at a time in a page's upper bands, or each given its card's place in its brief: moving the rules up depends on knowing every card already there.
- Components first, alone; pages after, in parallel.
- Agents screenshot their own work, then Claude checks every board by its own screenshot before the person looks (`known-issues.md`).

## Copy

Copy is written from the user's side, for someone seeing the product for the first time, never from what the agent knows of how it works inside. Read every line as that person before a board is done.

- Say what a thing is for them and why it matters, in words they'd use. The product's own terms appear only where the screen teaches them.
- Say what the product does with a thing, never what the thing is in the world: a text message needs no defining, what the product makes of it does. Nobody appears in copy who has no part in the screen.
- Write whole, plain sentences. A compressed fragment such as "Made from the name, for apps to call" means nothing to a newcomer.
- Copy says only what the screen can't show. Help that can't say why something matters to the user goes.
- No AI tells: no em dashes, no semicolons joining clauses, no lists of three for rhythm, no "not X, but Y", no colon reveals, no clever compression.

## Moving to code

When the file is ready to build from, the code keeps to how it was made. Paper's own guide covers the export itself.

- Before anything is built from a finished design, read [references/handover.md](references/handover.md): the design is checked whole, one list says what's built, and each board is a picture on disk.
- Nothing is built until Foundations is whole: every foundation the product needs is on its page, decided, with its values as tokens. A gap found while building stops there and goes back to Foundations, since code settles it for one screen and leaves the next to settle it again.
- Only the canonical design is built: the boards below the rule. Scratch and Proposed aren't decided, and a proposal waiting to replace a board isn't the design until it's taken.
- Foundations' tokens are the code's tokens, one for one, and Components' components are the code's components. A screen is built from them, never from fresh values or fresh markup.
- What the file doesn't show, such as a narrower width, an empty or error state, a hover or a line of copy, is asked about or proposed as a card, never invented.
- **The built screen looks like its board:** the same layout, components, words and spacing. A difference someone would notice with the two side by side is a fault. A pixel or two, or how a browser draws a letter, isn't.
- **A better idea met while building is welcome:** something that works better, a problem the drawing hid, or work that costs a lot and gives little. It goes up as a proposal, and is built once the person says yes, never before.
- What's agreed while building goes back onto its canonical board, as "Changing a decided design" says, and into the board's picture and its line in the list, so the file stays the truth.

## Open

- Where research boards live once their choice is made.
- Whether the system pages split into a file of their own as a file grows.
- The furniture is sized for desktop-width boards, and is untested beside phone-sized ones.
