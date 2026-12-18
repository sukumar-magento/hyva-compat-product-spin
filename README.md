# Mage2Expert 360 Product Viewer – Hyvä Compatibility

Makes [Mage2Expert 360 Product Viewer](https://magentoexpert.co.in/extensions/product-spin.html) work on stores that use the [Hyvä Theme](https://www.hyva.io/).

The base module stays responsible for all features: frame uploads, rows, zoom frames, settings per product,
the 360° viewer itself (`spin-core.js`), REST/GraphQL and admin settings. On Hyvä the base module's block is
placed in a Luma-only layout container and is started through RequireJS, jQuery and the Fotorama gallery,
none of which Hyvä has, so no 360° view is shown. This module:

- places the 360° block in the Hyvä product gallery,
- replaces the RequireJS loader with plain JavaScript that loads the base module's framework-free viewer
  only when the shopper opens or touches the 360° view,
- adds the viewer styles to your Hyvä Tailwind build.

## Requirements

- Magento Open Source / Adobe Commerce 2.4.4 or later, PHP 8.1 – 8.5
- [Mage2Expert 360 Product Viewer](https://magentoexpert.co.in/extensions/product-spin.html) (`mage2expert/module-product-spin`) 1.x
- Hyvä Theme 1.3 or later with `hyva-themes/magento2-compat-module-fallback`

## Installation

```bash
composer require mage2expert/hyva-compat-product-spin
bin/magento setup:upgrade
bin/magento hyva:config:generate
cd app/design/frontend/<Vendor>/<theme>/web/tailwind && npm run build
bin/magento cache:flush
```

## What it supports on Hyvä

- **Inside gallery (extra thumbnail)**: a "360°" item in the Hyvä gallery pager; the viewer is shown over
  the main image, and "Show 360° View First" opens on it. Other thumbnails, the slide arrows and the
  lightbox keep working.
- **Below gallery**: the inline viewer under the gallery, loaded on the first hover, touch or focus
  (or when scrolled into view with autoplay)
- **Button + modal**: a "360° View" button under the gallery that opens the viewer in a dialog
- Drag, inertia, rows (tilt), autoplay, zoom, fullscreen, keyboard control and the drag hint, as set in the
  admin
- Configurable products: the 360° view switches to the selected option's spin
- "Show 360° Badge on Category Listing" on Hyvä category, search and widget product lists

## Support

Magento Expert – <https://magentoexpert.co.in> – sukumargorai@gmail.com
