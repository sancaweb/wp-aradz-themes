# Aradz Garuda Agri

<p align="center">
  <strong>A modular WordPress theme for telling the story of Indonesian agriculture and bringing its products to global buyers.</strong>
</p>

<p align="center">
  <a href="https://wordpress.org/">WordPress 6.0+</a> ·
  <a href="https://www.php.net/">PHP 7.4+</a> ·
  WooCommerce integration
</p>

Aradz Garuda Agri combines the familiar WordPress template system with reusable Gutenberg blocks. Build company pages, news archives, product catalogs, and contact flows while keeping site-wide content connected to the WordPress and WooCommerce data you already manage.

## Highlights

- **Purpose-built Gutenberg blocks** for the homepage, storytelling, news, company offices, and product pages.
- **WooCommerce-powered catalog** that reads product names, images, descriptions, categories, and links from the store.
- **Manual product curation** for selecting and ordering products within each portfolio tab.
- **Central social links** managed once in Aradz Settings, reusable in the homepage hero, other pages, and the footer.
- **Editable site settings** for the header, navigation, RFQ form, mobile navigation, and social profiles.
- **Responsive layouts** based on the Aradz Garuda Agri visual identity.

## Quick start

### Requirements

- WordPress 6.0 or later
- PHP 7.4 or later
- WooCommerce for product catalog and store features

The minimum WordPress and PHP versions match the theme metadata. The editorial blocks can be used without WooCommerce; store features need WooCommerce and published products.

### Install from GitHub

From the WordPress installation directory, clone the theme into `wp-content/themes`:

```bash
git clone https://github.com/sancaweb/wp-aradz-themes.git wp-content/themes/aradz-themes
```

Then open **Appearance → Themes** in WordPress and activate **Aradz Garuda Agri**.

You can also download the repository ZIP, extract it into `wp-content/themes`, and activate the theme from the WordPress dashboard.

## Configure the site

Open **Aradz Settings** in the WordPress dashboard to manage theme-wide options:

- **Header Settings** — brand identity, announcement bar, navigation, and header action button.
- **Social Links** — Facebook, LinkedIn, Instagram, and YouTube URLs. Leave a URL blank to hide its icon. Enable the footer checkbox to show the same links in the site footer.
- **RFQ Settings** — choose where the request-for-quotation form appears.
- **Contact Form** — set recipient addresses and reCAPTCHA keys.
- **Mobile Button** — configure the floating mobile navigation.
- **Site Icon** — choose the browser favicon and device icon.

Social links can be displayed in three ways:

1. The **Aradz Hero** block shows them below its buttons by default. Toggle this in the block’s **Buttons** panel.
2. Insert **Aradz Social Links** anywhere in a page or inside a block container. Each instance can set alignment, icon size, and whether platform names appear.
3. Enable **Show these icons in the site footer** in **Aradz Settings → Social Links**.

Product information is managed in **Products → All Products**. Use WordPress menus to edit navigation items and their icons. The single-product layout is available from **Aradz Settings → Product Detail Layout**.

## Blocks and page features

| Block or feature | Purpose |
| --- | --- |
| **Aradz Hero** | Homepage introduction, statistics, calls to action, and optional social links. |
| **Aradz Social Links** | Reusable icons connected to the global social URL settings. |
| **Aradz Product Portfolio** | Product grid driven by WooCommerce, with category filters and display controls. |
| **Aradz Product Portfolio Manual** | Hand-picked products arranged in a chosen order for each tab. |
| **Aradz Story Section** | Company story content and imagery. |
| **Aradz Page Hero** | Page heading, introductory text, and hero image. |
| **Aradz News Archive** | News cards, featured article, pagination, and manually ordered category filters. |
| **Aradz Corporate Offices** | Editable office details and contact information. |
| **Aradz Vision & Mission** | Company vision and mission content with configurable points and imagery. |
| **Aradz Feature Grid** | Benefits and company feature cards. |
| **Aradz Contact Form** | Contact form with server-side validation and reCAPTCHA support. |

The theme also includes full-width page patterns, a shared WooCommerce product layout, and classic WordPress templates for posts, archives, search, and 404 pages.

## Development

This repository is the theme directory itself. Keep theme code, block assets, and documentation here; install the folder as `wp-content/themes/aradz-themes` to work with WordPress. The current theme assets are committed directly, so no JavaScript build step is required.

Useful directories:

```text
assets/                 Front-end and editor styles and scripts
blocks/                 Gutenberg block metadata, editor code, and previews
inc/                    Theme setup, settings, and server-side block rendering
template-parts/         Shared page, homepage, and WooCommerce sections
woocommerce/            WooCommerce template overrides
```

When contributing, please:

1. Open an issue for larger changes so the expected behavior can be discussed first.
2. Keep pull requests focused and describe the user-visible result.
3. Preserve existing block content when adding or changing attributes.
4. Sanitize saved settings and escape dynamic output.
5. Include screenshots or reproduction steps for editor and layout changes.

For local static checks, PHP files can be checked with `php -l` and block scripts with `node --check`. Please also review editor and front-end behavior at desktop and mobile widths for UI changes.

## License

This repository does not currently include a `LICENSE` file. Reuse and redistribution terms have not been specified; please confirm with the project owner before redistributing the theme.
