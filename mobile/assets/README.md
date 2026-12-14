# ListIt mobile assets

SVG sources only. No binary PNGs are committed here on purpose: the
GitHub connector cannot push binary files, and PNGs are generated
files, not source.

## Files

- `icon.svg` - app icon source, 1024x1024. Export to `icon.png`.
- `adaptive-icon.svg` - Android adaptive icon foreground, transparent background. Export to `adaptive-icon.png`.
- `splash.svg` - splash screen source. Export to `splash.png`.
- `favicon.svg` - web favicon source. Export to `favicon.png`.

## Export before an EAS build

1. Open each SVG in a vector editor (Figma, Inkscape, or an online SVG to PNG converter) and export a PNG at the size in the file name.
2. Put the PNGs in this folder next to the SVGs: `icon.png`, `adaptive-icon.png`, `splash.png`, `favicon.png`.
3. `app.json` already points at the PNG names. Run `npx expo prebuild` or an EAS build to check they load.
4. Do not commit a PNG through the Muse GitHub connector. Push PNGs from a local git checkout, or upload them through the GitHub web upload, the same way as the JPGs in `samples/`.
