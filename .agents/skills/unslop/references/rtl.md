# Right-to-left interfaces

- Set the document language and `dir="rtl"`; mirror sidebar and navigation structure.
- Prefer CSS logical properties (`margin-inline`, `padding-inline`, `inset-inline`) over left/right-specific rules.
- Mirror directional arrows, not media controls or object imagery.
- Use one digit system, correct script punctuation, and isolate embedded Latin/numeric text with `<bdi>` where needed.
- Use a typeface with real glyph coverage and weights; avoid tracking and ensure adequate line height.

Adapted from [heydamir/unslop](https://github.com/heydamir/unslop), © Damir Sokolovsky, CC BY 4.0.
