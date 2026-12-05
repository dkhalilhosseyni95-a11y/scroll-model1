# MOON ULTIMATE 4.4.0

## Interactive outfit hero
- Added a new homepage hero mode that shows one model in three outfits; the three layers share the same frame and `object-fit`, so switching only crossfades opacity and the pose never shifts.
- The three images and their labels are editable from the panel (هیرو · لباس ۱/۲/۳); bundled editorial photos are used until the site owner uploads their own.
- Outfits switch by click, tap or drag onto the model, with `aria-pressed` state and a polite live region announcing the change.
- Respects `prefers-reduced-motion`; the animation can also be turned off from the panel.

## Quick View
- Consolidated every Quick View rule into a single documented block in `assets/css/shop.css` and removed the duplicated rules from `polish.css`.
- Image fit is now scoped under the panel selector instead of relying on `!important`, so the media keeps its intended framing on every breakpoint.
- Verified the panel opens, shows the gallery, price, description and add-to-cart, and closes again on phones and desktop.

## Responsive hero
- Phones: the model frame is trimmed from 2:3 to 4:5 so the headline and description are visible on the first screen instead of sitting under the fixed bottom bar.
- Tablets: the frame is capped by height (same approach as desktop) so a 4:5 frame cannot tower over the viewport.
- Landscape phones keep the existing short-frame rule.

## Validation
- PHP syntax check across the theme passed.
- JavaScript syntax check across `assets/js` passed.
- Live checks on the running WordPress install: hero renders in dark mode, outfit switching updates the active image and thumbnail, Quick View opens/closes, add-to-cart fires and updates the header counter.
- Cart and checkout pages were not exercised end to end in this pass.
- Bumped the theme version to 4.4.0 so browser and WordPress caches refresh the updated assets.
