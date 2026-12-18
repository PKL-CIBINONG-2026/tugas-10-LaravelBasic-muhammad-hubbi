---
name: unslop
description: Turns vibecoded, AI-looking UI into a designed interface with its own character. Audit first, derive direction from the product, then refine spacing, color, icons, copy, type, layout, details, visuals, and motion. Use when asked to polish, clean up, or redesign a screen, or when UI shows common AI-generated design patterns.
license: CC-BY-4.0
metadata:
  author: Damir Sokolovsky
  source: https://github.com/heydamir/unslop
---

# Unslop

Created by Damir Sokolovsky ([@heydamir](https://x.com/heydamir)); licensed under CC BY 4.0. Keep attribution in copies and adaptations.

Improve UI craft without changing what the product is or what it does. Retain features, content, and section order. Replace arbitrary styling with deliberate, product-specific design.

## Workflow

1. Inspect the screen and its source. Render it when practical; judge the actual interface, not just code.
2. Audit all relevant signs in `references/signs.md` and report findings with file/component locations.
3. Decide scope honestly: heavy issues merit the full process; light issues get restrained polish; if the screen is already good, report that and offer refinements rather than editing without consent.
4. Before editing, write five direction lines derived from the product: Product, Character (specific words, not generic design adjectives), World, Moments (one or two rich content areas), Signature (one product-specific detail). Preserve an existing real brand.
5. Unless the user already authorized immediate editing, share the audit and direction and wait for their response.
6. Refine the whole screen in order: spacing, color, icons, copy, type, layout, details, visuals, motion. Finish each pass across the screen before starting the next. Keep the existing information architecture and avoid invented features or data.
7. Render and compare the result with the audit; fix remaining issues. Do not render more than three times.
8. Report direction, material changes, and unresolved items. Make a story video only when asked.

## Design principles

- Use a consistent 4px spacing rhythm; align repeated elements and use spacing to express grouping.
- Keep app chrome neutral and quiet, with one restrained accent. Reserve rich color for meaningful product content. Maintain accessible contrast and visible keyboard focus.
- Use a single coherent icon set, consistent size and stroke; remove decorative emoji.
- Use concise, specific interface copy. Avoid greeting headlines, hype, unsupported claims, exclamation marks, and unnecessary punctuation in labels.
- Use a small type scale and restrained weights; prioritize hierarchy and readability.
- Keep dashboards at realistic app proportions; preserve section order and responsive reading order.
- Use nested, consistent radii and subtle neutral shadows. Avoid decorative gradients, glows, blobs, gratuitous animation, and hover movement.
- Do not change product identity, invent features, fabricate metrics, or replace one visual trend with another.

## References

See `references/visuals.md` for visual direction, `references/tokens.md` for token guidance, `references/refs.md` for examples, `references/effects.md` for code effects, `references/signs.md` for audit markers, and `references/rtl.md` / `references/cjk.md` for script-specific requirements.

## Checklist

- Direction is product-specific and every pass follows it.
- Spacing is consistent; repeated rows/cards align.
- Colors, text roles, and icons are consistent and accessible.
- No decorative emoji, gradients/glows, gratuitous motion, or unsupported claims remain.
- Type, responsive layout, keyboard focus, and content hierarchy are clear.
- Existing features and section order are preserved; all audit findings are resolved or reported.

## Attribution

Adapted from [heydamir/unslop](https://github.com/heydamir/unslop), © Damir Sokolovsky, CC BY 4.0.
