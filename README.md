# Section Rail for Elementor

A slim, fixed section navigation rail for one-page Elementor sites. It highlights the section in view, adapts to dark sections, and supports multilingual labels.

## Features

- Highlights the section currently in view; clicking a tick scrolls to it
- Switches to dark colours over sections tagged as dark
- Left or right side; top, middle or bottom position
- Labels shown for the active item, always, on hover, or never
- Smooth scrolling with an offset for sticky headers
- Optional multilingual mode with per-language labels and section copies (`#about` / `#about-zh`)
- Works with [Language Switch for Elementor](https://github.com/ezadhiya/language-switch-for-elementor), the `<html lang>` attribute, or any toggle that hides section copies
- Style controls for tick length, thickness, colours and label typography

## Requirements

- WordPress 5.8+
- PHP 7.4+
- Elementor 3.5+

## Installation

1. Download the latest `.zip` from the [Releases](../../releases) page.
2. In WordPress go to **Plugins → Add New → Upload Plugin**, choose the zip, then **Install** and **Activate**.

## Usage

1. Give each target section a CSS ID in **Advanced → CSS ID**, e.g. `home`, `about`, `contact`.
2. Add the **Section Rail** widget anywhere on the page (the end of the page or a footer template works well).
3. In **Content → Items**, add one item per section with its label and Section ID.
4. Optional: add the class `rail-dark` in **Advanced → CSS Classes** to sections with a dark or photo background.

To hide the rail on smaller screens, use Elementor's **Advanced → Responsive → Hide On** settings.

### Multilingual pages

Turn on **Content → Multilingual** when each section has a copy per language.

| Setting | Example |
|---|---|
| Default language code | `en` (uses the plain ID, `#about`) |
| ID suffix pattern | `-{lang}` (other copies use `#about-zh`) |
| Labels in other languages (per item) | `zh: 关于` |
| Detect language from | Language Switch for Elementor, `<html lang>`, or visible section copies |

Sections without a translated copy (e.g. a shared hero with only `#home`) work in every language.

## Notes

- Fixed positioning breaks inside elements with transforms. Place the widget in a container without Motion Effects, entrance animations or transforms.
- Only one rail per page is recommended.

## License

GPL-2.0-or-later
