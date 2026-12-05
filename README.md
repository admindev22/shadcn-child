# Shadcn Child

This is a WordPress block-theme child of `shadcn`. It inherits the parent templates, template parts, patterns, WooCommerce support, and dark-mode behavior. Only child-owned tokens, assets, and patterns are added.

## Build

```bash
npm install
npm run build
```

Use `npm run dev` while authoring. The build creates `dist/app.css` for the shared theme and `dist/woocommerce.css` for the WooCommerce module. Both are versioned by file modification time.

## Feature modules

Comment out the following line in `functions.php` to disable the child theme's WooCommerce hooks, styles, and scripts. Uncomment it to restore them. The plugin and inherited parent theme features remain available.

```php
require_once __DIR__ . '/manage/woocommerce/bootstrap.php';
```

- Keep WooCommerce PHP, explicitly loaded templates, and source assets under `manage/woocommerce/`. Put future WooCommerce blocks under `manage/woocommerce/blocks/<slug>/` and register them from the module on `init`.
- Put independent blocks under `manage/blocks/<slug>/` with a separate registration entry point. Keep each block's metadata, rendering, and editor assets together.
- Keep auto-discovered `templates/`, `parts/`, and `patterns/` at the theme root. Register module-owned patterns explicitly when they need to follow the switch.
- A disabled module's block types are unavailable in the editor and its dynamic blocks stop rendering.

## Install

Copy `wp-content/themes/shadcn-child` into the site's themes directory, run the build in that directory, then activate **Shadcn Child** from Appearance > Themes. The parent theme must remain installed.

## Verify

Check theme PHP with `phpcs --standard=WordPress --extensions=php .` from the theme directory once WordPress Coding Standards are installed. Check changed patterns in both the Site Editor canvas and the frontend, using the same Tailwind build.

```bash
wp theme status shadcn-child
wp theme activate shadcn-child
npm run build
```

The parent theme's user-customized templates and styles can override filesystem defaults. Confirm the active theme and reset affected Site Editor customizations when testing a new default.
