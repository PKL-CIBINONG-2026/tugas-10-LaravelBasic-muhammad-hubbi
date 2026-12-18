# Signs of slop

Audit each screen and note findings with their locations and fixes.

## Surfaces and color
- Hue gradients on backgrounds, cards, buttons, active navigation → neutral surfaces and restrained accent.
- Gradient text, colored glows, radial washes, blobs, neon borders, glass effects → solid text, quiet hairlines, neutral depth.
- Many near-identical text tints or every element highlighted → three neutral text roles and one accent used sparingly.

## Type and copy
- Heavy headings, too many sizes/weights, wide-tracked uppercase labels, small negative tracking, italic emphasis → restrained type scale, sentence case, readable hierarchy.
- Mixed number formats → one consistent format with tabular figures.
- Greeting headlines, exclamation marks, hype, wordy placeholders, trailing periods on labels, unsupported claims → concise, factual interface copy.

## Icons, components, spacing
- Emoji icons/decorations, mixed icon sets/sizes/colors, misaligned icon columns → one consistent line-icon set or no icon.
- Arbitrary spacing, uneven sibling cards, inconsistent list rows, cramped groups and oversized gaps → 4px rhythm, consistent padding, clear grouping.
- Glowing pills, excessive badges, every component pill-shaped, decorative stat charts, repetitive same-size cards → quiet metadata, purposeful radii, meaningful data hierarchy.
- Gradient/sparkle logos → product name and a simple flat mark.

## Landing pages, visuals, motion
- Generic headline, centered everything, too many actions, fake social proof, vague emoji feature cards → specific copy, clear hierarchy, one primary action, verified claims.
- Decorative blobs, robots, fake UI baked into images, visuals on every section → product-specific imagery and real interface content.
- Idle pulse, transition-all, hover scale, bouncy or constant motion, layout property animation → purposeful, restrained transitions.

## RTL and template look
- RTL text/layout not mirrored, physical margin utilities, wrong directional icons, mixed digits or punctuation, unsuitable font → follow `rtl.md` and use logical properties.
- Generic grey/Inter template, swappable headline, empty hero visual, same palette/layout as every product → derive the direction from the product's own world and content.

Adapted from [heydamir/unslop](https://github.com/heydamir/unslop), © Damir Sokolovsky, CC BY 4.0.
