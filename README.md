# Classic Sans-Serif Font for Block Editor

A lightweight WordPress plugin that restores the familiar system sans-serif font inside the modern Block Editor (Gutenberg).

## Why Use This Plugin?

In newer versions of WordPress (starting from WordPress 7.0), the Block Editor canvas loads inside an isolated `iframe` without default admin typography fallbacks. If your site uses an older or minimalist theme that does not declare modern editor styles, the browser falls back to a default serif font (such as Times New Roman).

This plugin solves the issue by injecting the standard WordPress admin sans-serif font stack strictly inside the editor—leaving your live site's front-end appearance untouched and requiring no theme updates.

## Features

* **Zero Configuration** — Works immediately upon activation ("set and forget").
* **Front-End Safe** — Styles are enqueued only inside the admin area (`is_admin()`).
* **Ultra-Lightweight** — Single-file plugin with no external assets or database queries.

## Installation

1. Download the `classic-editor-font.php` file or the plugin `.zip` archive.
2. In your WordPress admin dashboard, go to **Plugins → Add New → Upload Plugin**.
3. Choose the `.zip` file, click **Install Now**, and then **Activate Plugin**.

*(Alternative: Upload the `classic-editor-font` folder containing `classic-editor-font.php` to your `/wp-content/plugins/` directory and activate it from the **Plugins** menu).*

## Compatibility

* **WordPress:** 7.0 and higher
* **PHP:** 7.4 and higher

## License

GPLv2 or later
