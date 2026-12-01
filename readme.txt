=== Section Rail for Elementor ===
Contributors: ezadhiya
Tags: elementor, one page, scroll navigation, section navigation, anchor
Requires at least: 5.8
Requires PHP: 7.4
Stable tag: 1.0.2
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A slim, fixed section navigation rail for one-page Elementor sites.

== Description ==

Add the Section Rail widget once, list your sections by their CSS ID, and visitors get a row of small ticks at the edge of the screen. The tick for the section in view grows and shows its label. Clicking a tick scrolls to that section.

* Highlights the section currently in view
* Switches to dark colours over sections you tag as dark
* Left or right side; top, middle or bottom position
* Labels: active only, always, on hover, or never
* Smooth scrolling with an offset for sticky headers
* Optional multilingual mode: per-language labels and section copies (#about / #about-zh)
* Works with Language Switch for Elementor, the <html lang> attribute, or any toggle that hides section copies
* Full style controls for ticks and labels

== Installation ==

1. Plugins > Add New > Upload Plugin, choose the .zip file, Install, Activate.
2. Give each target section a CSS ID in Advanced > CSS ID (e.g. home, about, contact).
3. Add the "Section Rail" widget anywhere on the page (the end of the page or the footer works well) and list the section IDs in Content > Items.
4. Optional: add the class rail-dark (Advanced > CSS Classes) to sections with a dark or photo background.

== Frequently Asked Questions ==

= How do I hide the rail on tablet and mobile? =
Use Elementor's own setting: Advanced > Responsive > Hide On Tablet / Hide On Mobile.

= The rail scrolls with the page instead of staying fixed =
Fixed positioning breaks inside elements that use transforms. Place the widget in a container without Motion Effects, entrance animations or transforms.

= How does multilingual mode work? =
Turn on Content > Multilingual. Default-language sections keep their plain ID (#about); other copies use the suffix pattern (#about-zh). Add translated labels per item, one per line, e.g. "zh: 关于". Choose how the language is detected: Language Switch for Elementor, the <html lang> attribute, or whichever section copy is visible.

= Do sections without a translated copy still work? =
Yes. If #home-zh doesn't exist, the rail uses #home in every language.

== Changelog ==

= 1.0.2 =
* Fix: a shared link to a section copy in another language (e.g. #about-zh opened in English) now scrolls to the visible copy instead of staying at the top.
* Fix: rail labels switch to the current language before the page first paints.
* The Default language field now notes that it must match Language Switch for Elementor's default language.

= 1.0.1 =
* Fix: hidden labels no longer block clicks on page content under the rail.
* Fix: multilingual mode now finds section copies (#about-zh) even when no item has translated labels.
* Fix: the last section is highlighted when the page is scrolled to the bottom, even if it is short.
* Faster: less work on every scroll frame, and no more updates on every slider or animation frame.

= 1.0.0 =
* Initial release.
