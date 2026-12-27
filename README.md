# Classic Sans-Serif Font for Block Editor

A lightweight WordPress plugin that restores the familiar system sans-serif font, line height, and comfortable text spacing inside the modern Block Editor (Gutenberg).

## Why Use This Plugin?

In newer versions of WordPress (starting from WordPress 7.0), the Block Editor canvas loads inside an isolated `iframe` without default admin typography fallbacks. If your site uses an older or minimalist theme that does not declare modern editor styles, the browser falls back to a default serif font (such as Times New Roman) with cramped line spacing.

This plugin solves the issue by injecting the standard WordPress admin sans-serif font stack along with proper `font-size` and `line-height` rules strictly inside the editor—leaving your live site's front-end appearance untouched and requiring no theme updates.

## Features

* **Zero Configuration** — Works immediately upon activation ("set and forget").
* **Comfortable Readability** — Restores `16px` font size and `1.75` line height for paragraphs and lists.
* **Front-End Safe** — Styles are enqueued only inside the admin area (`is_admin()`).
* **Ultra-Lightweight** — Single-file plugin with no external assets or database queries.

## Installation

1. Download the `classic-editor-font.php` file or the plugin `.zip` archive from the [Releases](../../releases) page.
2. In your WordPress admin dashboard, go to **Plugins → Add New → Upload Plugin**.
3. Choose the `.zip` file, click **Install Now**, and then **Activate Plugin**.

*(Alternative: Upload the `classic-editor-font` folder containing `classic-editor-font.php` to your `/wp-content/plugins/` directory and activate it from the **Plugins** menu).*

## Changelog

### 1.0.1
* Added explicit `line-height` (`1.75` for body text, `1.35` for headings) and `font-size` (`16px`) rules to fix cramped vertical spacing inside the editor `iframe`.

### 1.0.0
* Initial release.

## Compatibility

* **WordPress:** 7.0 and higher
* **PHP:** 7.4 and higher

## License

GPLv2 or later
