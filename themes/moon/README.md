# Moon block theme

A bare-bones block theme built from the [Moon Design System](https://www.figma.com/design/K3BDzGcXMZbTvhONIUz86Z/Moon-Design-System-v1--Community-) in Figma. Learning playground only, no plugins.

## Files

```
moon/
├── style.css            Theme header only. Not loaded on the front end.
├── functions.php        Phase 2: block allow-list and editor script.
├── theme.json           The design system: tokens (settings) and default styles (styles).
├── styles/
│   ├── dark.json        "Moon Dark" theme style variation. Swaps palette values.
│   ├── blocks/          Phase 3: block style variations (Secondary button).
│   └── sections/        Phase 3: section styles (Surface, Primary).
├── templates/
│   ├── index.html       Required. Fallback for every request.
│   └── singular.html    Single posts and pages.
├── parts/
│   ├── header.html      Template part, area "header".
│   └── footer.html      Template part, area "footer".
└── assets/
    ├── fonts/dm-sans    Self-hosted DM Sans variable font (OFL).
    ├── css/blocks/      Phase 3: per-block stylesheets (Button), loaded only where the block is used.
    └── js/editor.js     Phase 2: trims the Embed block's variations.
```

There's no `index.php`. A block theme is valid with just `style.css` and `templates/index.html`. `functions.php` only arrived in phase 2, for the hooks `theme.json` can't express.

## Concepts in this phase

### Templates are block markup, not PHP

`templates/*.html` and `parts/*.html` hold block markup: HTML comments like `<!-- wp:post-title /-->` that the block parser turns into blocks. The template hierarchy is unchanged (`index` → `singular` → `single` → `single-post`, and so on). You just name `.html` files instead of `.php` files.

Template parts replace `get_header()` / `get_footer()`. A template pulls one in with `<!-- wp:template-part {"slug":"header"} /-->`.

### Your files vs the database

When you edit a template in **Appearance → Editor**, WordPress saves your version to the database as a `wp_template` post. That copy wins over the file. Your theme files are the defaults. To get edits back into code, copy the block markup from the Code editor view, or use **Editor → ⋮ → Tools → Export** to download the whole theme. "Clear customizations" on a template drops the database copy and falls back to the file.

### theme.json: settings vs styles

- **`settings`** decides which controls editors get and defines **presets** (tokens).
- **`styles`** applies default styling, site-wide (`styles.color`), per element (`styles.elements.h1`, `link`, `button`) and per block (`styles.blocks["core/site-title"]`).

Every preset becomes a CSS custom property WordPress prints for you:

| Preset | CSS variable | Reference in theme.json / block markup |
| --- | --- | --- |
| color `piccolo` | `--wp--preset--color--piccolo` | `var:preset\|color\|piccolo` |
| font size `md` | `--wp--preset--font-size--md` | `var:preset\|font-size\|md` |
| spacing `16` | `--wp--preset--spacing--16` | `var:preset\|spacing\|16` |

Use the `var:preset|…` shorthand inside `theme.json` and block attributes. Use the `--wp--preset--…` variable in any hand-written CSS.

### Locking editors to the design system

These settings turn off core's default tokens and free-form pickers, so editors only ever see Moon values:

- `color.defaultPalette`, `defaultGradients`, `defaultDuotone`: `false`
- `color.custom`, `customGradient`: `false` (no arbitrary hex picker)
- `typography.defaultFontSizes`, `customFontSize`: `false`
- `spacing.defaultSpacingSizes`: `false`

`appearanceTools` switches the optional controls (border, padding, margin, block gap, line height, link color) on in one go. Phase 1 had it on. Phase 4 turns it off and opts back in only where Moon wants a control. See below.

### Fonts without enqueueing

`settings.typography.fontFamilies[].fontFace` tells WordPress to output the `@font-face` rules itself, front end and editor. The `file:./assets/...` path is relative to the theme. No `wp_enqueue_style`, no Google Fonts request.

### Fluid type

With `typography.fluid: true`, a font size with a `fluid: {min, max}` scales between those values using `clamp()`. Moon sizes 3XL and up are fluid, so headings shrink on phones. Sizes at 2XL and below have `fluid: false` and stay at the exact Moon pixel size.

### Style variations

Any JSON file in `styles/` is a style variation. It's a partial `theme.json` that gets merged over the main one. `dark.json` keeps every slug and changes the colors, so anything set to `piccolo` or `bulma` flips automatically. Pick it in **Editor → Styles**.

### Layout

`layout.contentSize` (736px, a comfortable reading width) and `wideSize` (1328px, Moon's preferred container) drive the "constrained" layout and the Wide / Full alignments. `useRootPaddingAwareAlignments` lets full-width blocks run edge to edge while their content keeps the site's side padding.

## How Moon maps to theme.json

### Colors

Moon names colors after characters. They're kept as slugs so Figma and code share one vocabulary, with the role in the label editors see.

| Slug | Role | Light | Dark |
| --- | --- | --- | --- |
| `gohan` | Surface, page background | `#FFFFFF` | `#1F1F1F` |
| `goku` | App background | `#F5F5F5` | `#0B0B0B` |
| `bulma` | Text | `#000000` | `#FFFFFF` |
| `trunks` | Muted text | `#595D62` | `#595D62` |
| `beerus` | Border, divider | `#E2E2E2` | `#444444` |
| `piccolo` | Primary | `#4E46B4` | `#4E46B4` |
| `hit` | Secondary | `#40A69F` | `#40A69F` |
| `goten` | Text on primary | `#FFFFFF` | `#FFFFFF` |
| `chichi` | Error | `#FF4E64` | same |
| `roshi` | Success | `#2E7D32` | same |
| `krillin` | Warning | `#FFB319` | same |
| `whis` | Info | `#3448F0` | same |

Left out on purpose: Moon's translucent tokens (`zeno`, `jiren`, `heles`, the `-10` / `-60` tints) and the extra supportive hues (`dodoria`, `cell`, `raditz`, `frieza`, `nappa`). They're for UI states, not content, and would crowd the picker. Easy to add later.

Note: Moon's dark `trunks` is the same `#595D62` as light, which has low contrast on the dark background. Worth flagging to whoever owns the design system.

### Typography

DM Sans throughout. Moon's `text-*` scale maps 1:1 to font size presets:

| Slug | Size | Used for |
| --- | --- | --- |
| `xs` | 12px | |
| `sm` | 14px | Captions, buttons, footer |
| `md` | 16px | Body (line height 24px) |
| `lg` | 18px | h6 |
| `xl` | 20px | h5, site title |
| `2-xl` | 24px | h4 |
| `3-xl` | 32px | h3 (fluid from 24px) |
| `4-xl` | 40px | h2 (fluid from 32px) |
| `5-xl` | 48px | h1 (fluid from 36px) |
| `6-xl`, `7-xl`, `8-xl` | 56, 64, 72px | Display |

Gotcha: the slugs are `2-xl`, not `2xl`. WordPress kebab-cases slugs when it builds CSS variable names, and it splits digits from letters, so `2xl` would become `--wp--preset--font-size--2-xl` while `var:preset|font-size|2xl` still points at `--2xl`. Naming them `2-xl` from the start avoids the mismatch.

Moon's 2XS and 3XS (10px, 9px) are skipped as too small for web content. Heading line heights and letter spacing come from the matching Moon `UI Type` styles.

### Spacing

Moon uses a 4px grid with steps 4, 8, 12, 16, 20, 24, 32, 40 and 48px. Each is a spacing preset named by its pixel value (`--wp--preset--spacing--16` is 16px), stored in rem. The site's side padding and default block gap are both 24px.

Moon's scale tops out at 48px, which is small for gaps between page sections. When we build patterns we'll decide whether to add larger steps.

## Phase 2: choosing which blocks editors get

WordPress ships around 100 core blocks. Moon allows 25 of them in posts and pages (counting child blocks like List Item and Column), plus 18 template-only blocks in the Site Editor. The rule: **if a block isn't on a list, it isn't ready, and nobody can insert it anywhere.** There are four tools for this, and each works at a different level.

| Tool | Where | What it removes | Who it affects |
| --- | --- | --- | --- |
| `allowed_block_types_all` filter | `functions.php` | Whole blocks from the inserter | Everyone, can vary by editor, post type or user |
| `blocks.registerBlockType` filter / `unregisterBlockVariation()` | `assets/js/editor.js` | Variations (Embed → X, Spotify...) or whole blocks | Everyone, editor only |
| Per-block `settings` | `theme.json` → `settings.blocks` | Controls inside a block, such as a button's border radius | Everyone |
| Block Manager | Editor → ⋮ → Preferences → Blocks | Blocks from the inserter | Only the user who ticks the boxes |

### The allow-list (`functions.php`)

`moon_allowed_block_types()` returns an array of block names, and anything not on it disappears from the inserter. The block names live in two lists:

- `moon_content_blocks()`: ready for posts, pages and templates.
- `moon_template_blocks()`: ready, but only in the Site Editor (Appearance → Editor). These pull data from the site or the current post, such as Site Title, Navigation, Query Loop and Post Title. In a page they'd just repeat the page's own title or list posts in odd places, so editors don't get them.

The filter's second argument says which editor is loading. `core/edit-site` (the Site Editor) gets both lists, and everything else gets content blocks only.

Blocks already saved in content keep rendering and stay editable. Nobody can add new ones.

Moon's content list:

- **Text:** Paragraph, Heading, List, Quote, Pullquote, Table, Details, Code
- **Media:** Image, Gallery, Video, Cover, Media & Text, File, Embed (YouTube and Vimeo only)
- **Design:** Group (with its Row, Stack and Grid variations), Columns, Buttons, Separator, Spacer
- **Patterns:** `core/block` and `core/pattern`, kept for phase 5

Moon's template list is exactly what Moon's templates use:

- **Site:** Site Title, Template Part, Navigation (with Custom Link, Submenu, Page List and Home Link, so menus stay editable)
- **Post:** Title, Content, Excerpt
- **Query Loop:** Query, Post Template, Pagination (Previous, Numbers, Next), No Results

When a template needs something new, such as Featured Image, Post Date or Comments, add it to `moon_template_blocks()` in the same PR that uses it.

Left out on purpose: Custom HTML, Shortcode and Classic (they bypass the design system), Verse, More and Page Break, and the widget-style blocks (Archives, Calendar, Latest Posts, RSS, Search, Social Icons, Tag Cloud and so on). To make one ready, add its name to the right list. The names are listed under **Blocks** in the editor's Block Manager, or in the [core blocks reference](https://developer.wordpress.org/block-editor/reference-guides/core-blocks/).

An allow-list is safer than a deny-list (`unregister_block_type()` in PHP). A block a future WordPress version adds stays hidden until you choose to allow it. And unregistering a block outright turns any existing copies into "Your site doesn't include support for this block" warnings.

### Block variations (`assets/js/editor.js`)

A variation is a preset version of a block that shows up as its own inserter item. Embed has one per provider, and Group has Row, Stack and Grid. The PHP filter only sees `core/embed`, and core defines Embed's providers in JavaScript, so trimming them happens in JavaScript too.

`editor.js` hooks `blocks.registerBlockType`, a JS filter that runs as each block registers, and drops every Embed variation except YouTube and Vimeo. As a fallback, in case Embed registered before the script ran, it also calls `wp.blocks.unregisterBlockVariation()` on `domReady`. Filters are the more reliable route, because they don't depend on load order.

The script has no build step. It uses the global `wp` object, and `wp_enqueue_script()` loads `wp-blocks` and `wp-dom-ready` first because they're listed as dependencies. The `enqueue_block_editor_assets` hook only fires in the editor, never on the front end. In phase 8 we'll set up `@wordpress/scripts` for real builds.

### Per-block controls (`theme.json`)

`settings.blocks` overrides global settings for one block:

- **Buttons:** border radius, width, style and color are off, so every button keeps Moon's 8px radius.
- **Pullquote:** background color is off.
- **Everywhere:** `typography.dropCap` is off, because Moon has no drop cap style.

The same pattern works for any setting. Set `"core/heading": { "color": { "text": false } }`, for example, to stop editors recoloring headings.

### Block Manager

Under Editor → ⋮ → Preferences → Blocks, any user can hide blocks for themselves. It's stored per user, not in the theme, so it's a personal declutter tool rather than a way to enforce the design system.

## Phase 3: editing existing blocks

You almost never need a custom block to change how a core block looks or starts out. There are five tools, from lightest to heaviest:

| Tool | Where | Changes | Example in Moon |
| --- | --- | --- | --- |
| Block styles | `theme.json` → `styles.blocks` | Default look of every instance | Quote, Pullquote, Table, Code |
| Custom CSS per block | `styles.blocks.<block>.css` | Anything `theme.json` has no key for | Table cell borders, external-link arrow |
| Block style variation | `styles/blocks/*.json`, `styles/sections/*.json` | An alternative look editors pick in the Styles panel | Secondary button, Surface and Primary sections |
| Block variation | `functions.php` (`get_block_type_variations`) | A preset starting point with its own inserter item | Callout |
| `render_block` filter | `functions.php` | The block's front-end HTML | External button links get a class |

### Block styles (`styles.blocks`)

The same keys as the site-wide `styles`, scoped to one block. Quote gets a 4px Piccolo left border, Pullquote gets Beerus rules above and below with 2XL bold text, Code gets a Goku panel, and `elements.cite` styles the citation inside Quote and Pullquote.

Core Button already ships with Fill and Outline styles. Outline brings its own CSS (a 2px border and em-based padding) with higher specificity than anything `theme.json` prints, so it's restyled in `assets/css/blocks/button.css` instead (see the per-block stylesheets section below).

Every Moon button has a 2px border, transparent on Fill, and 6px / 14px padding. That makes Fill, Outline and Secondary exactly the same size: 24px line height + 12px padding + 4px border = 40px, Moon's button height.

### Custom CSS (`css`)

When `theme.json` has no key for something, a block's `css` string takes plain CSS. `&` stands for the block's own selector, so `&.is-external::after` on Button means "a button link that also has `is-external`". Keep this for small gaps. If you reach for it often, the setting probably belongs in a key.

### Block style variations

Since WordPress 6.6, any JSON file in `styles/` with a `blockTypes` key is a **block style variation** rather than a theme variation. It's a partial `theme.json` that applies when an editor picks it in the block's Styles panel. WordPress saves the choice as a class (`is-style-secondary`) on the block.

- `styles/blocks/button-secondary.json`: a Hit-colored button.
- `styles/sections/section-surface.json`: a Goku panel with 16px radius and 32px padding, for Group and Columns.
- `styles/sections/section-primary.json`: a Piccolo panel. **Section styles** can also restyle the elements inside them, so headings and links turn white and buttons flip to white with Piccolo text. Nest a normal button in a Primary group to see it.

The folder names are just tidy grouping. WordPress reads every JSON file in `styles/` and its subfolders.

### Per-block stylesheets (`wp_enqueue_block_style`)

For CSS that `theme.json` can't express, such as beating core's own block CSS, `moon_enqueue_block_styles()` attaches `assets/css/blocks/button.css` to `core/button` with `wp_enqueue_block_style()`. WordPress prints it only on pages that contain a Button, and in the editor. This is the block-theme replacement for one big `style.css`: CSS ships with the block that needs it.

### Block variations (`functions.php`)

A style variation changes how a block looks. A **block variation** is a preset starting point: attributes plus inner blocks, with its own name, icon and inserter entry. "Callout" is a Group that starts with the Surface style, a heading, a paragraph and a button. It's still a plain `core/group` in the saved content, so nothing breaks if the variation is removed later.

It's registered in PHP with the `get_block_type_variations` filter (WordPress 6.5+), so the editor receives it as part of Group's own definition, with no script load order to get wrong. The same thing can be done in JavaScript with `wp.blocks.registerBlockVariation()`, but then it depends on when the script runs. `isActive: ['className']` tells the editor when an existing Group should show as "Callout" in the toolbar and list view. `keywords` makes it findable by searching "notice", "box" or "highlight".

### Changing output (`render_block`)

`render_block_core/button` runs on every Button's HTML on the front end, after it's saved. `moon_mark_external_button_links()` uses `WP_HTML_Tag_Processor`, core's safe HTML editor, to add `is-external` to links that leave the site, and the `css` above draws the arrow. The database isn't touched, so the rule covers old and new buttons alike, and it disappears cleanly if the filter is removed.

## Phase 4: locking things down

Core blocks plus tight settings give you "a block with very limited options" without owning a custom block. Phase 4 works at three levels: which **controls** a block shows, which blocks can be **inserted**, and which blocks can be **moved, removed or restyled**.

### Controls: `theme.json` settings

`appearanceTools` is now `false`, and every control is set explicitly, so nothing depends on WordPress's defaults:

| Off everywhere | Still available |
| --- | --- |
| Padding, margin, block gap, custom spacing values | Spacer heights from the Moon scale |
| Borders, shadows, background images, min height, sticky | Image aspect ratio |
| Background color on any block | Text color, Moon palette only (except Button, Heading, Quote, Pullquote) |
| Line height, letter spacing, weight, style, decoration, case, columns | Font size, Moon sizes only (except Button, Heading, Pullquote) |
| Link, heading, button and caption element colors | Block styles: Fill / Outline / Secondary, Surface / Primary |
| Custom content and wide widths on Group | Wide and full alignment |

Per block (`settings.blocks`), Button, Heading, Pullquote and Quote lose their color pickers, and Button, Heading and Pullquote lose the font size picker (`"fontSizes": []`). Headings are sized by level and buttons by Moon, full stop.

Turning a setting off hides the control, not the style. Everything in `styles` (button borders, block gap, root padding) still prints. The rule of thumb: **`settings` is what editors can change, `styles` is what the theme decides.**

Backgrounds now come only from section styles (Surface, Primary). That's the design system's way of saying "panels exist in two flavors."

### Inserting: three ways to say "not here"

| Method | Can editors insert it? | Can patterns and templates use it? | Used in Moon for |
| --- | --- | --- | --- |
| Not on the allow-list (phase 2) | No | No, and patterns containing it are hidden | Blocks that aren't ready |
| `supports.inserter: false` | No | Yes | Spacer |
| Block Manager (per user) | That user can't | Yes | Personal decluttering |

`moon_hide_pattern_only_blocks()` uses the `block_type_metadata` filter to flip Spacer's `supports.inserter` to `false` on the server, before the block registers. Patterns in phase 5 can still use spacers for rhythm, but editors can't drop them in by hand.

### Locking: `lock` and `templateLock`

- **`lock` on one block** (`{"move": true, "remove": true}`): the header and footer template parts in `templates/*.html` can't be dragged or deleted. They show a padlock in List View.
- **`templateLock` on a container** (`"all"`, `"insert"` or `"contentOnly"`): applies to everything inside. Callout now has `"contentOnly"`. Editors can change its heading, text and button link, but can't add, move or remove blocks, and the style controls are hidden. That's the core equivalent of a custom block with three fields. An admin can click **Modify** in the toolbar to unlock it temporarily.
- **Who can unlock**: `moon_block_editor_permissions()` sets `canLockBlocks` and `codeEditingEnabled` to admins only (`edit_theme_options`). Editors don't see the Lock option or the Code editor, so they can't remove a lock or hand-type `class="whatever"`.

Note: template changes only show if that template hasn't been customized in the Site Editor. A saved database copy wins over the file (see "Your files vs the database"). Use **Clear customizations** on the template to pick up the file version.

## Try it

1. In Local, open the site and go to **Appearance → Themes**. Activate **Moon**.
2. **Appearance → Editor → Styles**: check the palette, type sizes and the Moon Dark variation.
3. Add a page with headings, paragraphs, a button and a separator to see the defaults.
4. In that page, open the inserter (+). Only Moon's blocks appear, and searching "embed" offers only YouTube and Vimeo.
5. Then open Appearance → Editor and edit a template. You get the same blocks plus Moon's template blocks, and nothing else.
6. Back in the page, add a Quote, a Table and a Code block to see the phase 3 styles.
7. Add a button, open its Styles panel, and try Fill, Outline and Secondary. Link one to an outside site and preview it for the arrow.
8. Insert "Callout" from the inserter. Then add a Group, pick the Primary style, and put a heading and a button inside.
9. Phase 4: select a paragraph, then a heading, then a button, and compare the sidebars. Paragraphs keep Moon text colors and sizes, while headings and buttons have almost nothing.
10. Search the inserter for "Spacer". It's gone.
11. Insert a Callout and try to drag in a new block or change a color. Only the text and link are editable.
12. In Appearance → Editor, open a template and try to delete the header. Create a test Editor user to see the Lock option and Code editor disappear.
