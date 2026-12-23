# rules.md

Copy the block below exactly; fill its `{{PLACEHOLDERS}}` as `README.md` says.

```json
{
  "create_artboard": [
    { "name": "Scratch", "styles": { "width": "{{PAGE_WIDTH}}px", "height": "8px", "backgroundColor": "var(--color-paper-rule)" } },
    { "name": "Proposed", "styles": { "width": "{{PAGE_WIDTH}}px", "height": "8px", "backgroundColor": "var(--color-paper-rule)" } },
    { "name": "Canonical design", "styles": { "width": "{{PAGE_WIDTH}}px", "height": "8px", "backgroundColor": "var(--color-paper-rule)" } }
  ],
  "update_styles_on_an_empty_page": [
    { "rule": "Scratch", "styles": { "left": "0px", "top": "-744px" } },
    { "rule": "Proposed", "styles": { "left": "0px", "top": "-496px" } },
    { "rule": "Canonical design", "styles": { "left": "0px", "top": "-248px" } }
  ]
}
```
