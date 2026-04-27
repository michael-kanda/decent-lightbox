=== Decent Lightbox ===
Contributors:      michaelkanda
Tags:              lightbox, images, media, gallery, accessibility
Requires at least: 6.4
Tested up to:      6.7
Requires PHP:      8.1
Stable tag:        1.0.0
License:           GPLv2 or later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

A lightweight, dependency-free lightbox for images. Enable or disable it per image directly in the Media Library.

== Description ==

Decent Lightbox is a small, focused plugin that opens images in a clean, dark overlay when visitors click them. It is intentionally minimal:

* No jQuery, no external libraries — pure vanilla JavaScript.
* CSS and JS only load on pages that actually contain a lightbox image.
* Per-image opt-in: pick exactly which images should open in the lightbox using a checkbox in the Media Library.
* Works with the block editor (core/image block) and with classic editor content via `wp-image-{ID}` class detection.
* Accessible: keyboard support (ESC to close, focus trap), proper ARIA attributes, respects `prefers-reduced-motion`.
* REST-API ready: the per-image flag is registered as post meta with `show_in_rest`, so it is fully usable from the block editor and external clients.

== Installation ==

1. Upload the `decent-lightbox` folder to `/wp-content/plugins/`, or install the ZIP via Plugins → Add New → Upload Plugin.
2. Activate the plugin through the Plugins screen.
3. Open any image in the Media Library, tick **Open this image in the lightbox on click**, and save.

== Frequently Asked Questions ==

= Does it work with image galleries? =

Yes. Each image inside a gallery is a `core/image` block, so the per-image setting is respected.

= Will it slow my site down? =

No. The CSS and JS are only enqueued on pages where at least one lightbox image is rendered. Both files are small and load deferred.

= Is it accessible? =

It uses `role="dialog"`, `aria-modal`, ESC to close, focus trap on the close button, returns focus to the trigger image on close, and respects `prefers-reduced-motion`.

== Changelog ==

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.0.0 =
Initial release.

----------------------------------
Developed with ❤️ by Michael Kanda
https://designare.at
