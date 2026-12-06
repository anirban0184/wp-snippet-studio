# Glowing Coders Code Studio

Reusable filtered HTML, site-wide CSS and escaped plain text for single-site WordPress, by [Glowing Coders](https://glowingcoders.com/).

Version 1.1.0 requires WordPress 6.4+ and PHP 8.2+. Licensed GPL-2.0-or-later.

Create HTML, CSS or plain-text snippets, save inactive, review and activate them, then place HTML/text with `[wpsstudio id="12"]` in a Shortcode block. Active CSS loads across the public site. Includes type filters, pagination, copyable shortcodes, administrator permissions, nonce checks, revision protection and a global output pause. Editing deactivates a snippet until reviewed again.

Build with `php scripts/build.php`; validate with `php tests/package.php`. The installation ZIP is `build/glowing-coders-code-studio-1.1.0.zip`. See [validation](docs/validation.md) for actual results.

WordPress.org submission succeeded on November 6, 2026 (Asia/Dhaka). Automated scanning: Pass. Initial slug: `glowing-coders-code-studio`. The plugin is approved and published on WordPress.org. The former full execution build remains in Git history and on `legacy/full-snippets-0.1.1`. This edition supports HTML, CSS and plain text; PHP and JavaScript execution are excluded. When moving an existing installation, deactivate the old plugin before activating this edition; its database and shortcode identifiers are retained.
