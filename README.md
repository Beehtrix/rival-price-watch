# Rival Price Watch

Track competitor prices for your WooCommerce products. Paste the link of the same product on competitor sites, and the plugin checks their price on a schedule, keeps a price history, and emails you when a rival becomes cheaper.

- **Reads prices automatically** from the product data shops publish for Google (schema.org JSON-LD, Open Graph, microdata), so most WooCommerce, Shopify and modern stores work without setup.
- **Markets by currency.** Rivals are grouped by the currency they sell in (USD, EUR, GBP, IRT, …) and compared in that currency. Set your own price per market, or let the plugin convert your shop price with your exchange rates (marked ≈).
- **45 currencies**, with Iranian rial ⇄ toman handled automatically, and a fix for Iranian shops that label toman prices as IRR in their data.
- **Difference as % and amount**, overview of all products (most undercut first), price-history chart, email alerts grouped by currency.
- **Right product, right version.** When a competitor page lists several versions, match the one you sell by SKU, barcode or words ("256GB black"). A **Test** button shows exactly what was read from a page.
- **Reliable background checks and alerts.** Checks run as a durable job queue with retries; an alert email that fails to send is kept and retried, never silently dropped.
- **Polite by design:** identifies itself, pauses between requests, never tries to get around blocks or CAPTCHAs.
- **Self-check of your own shop.** Reads your own product pages the way search engines and price-comparison sites do, and lists products with missing or wrong product data: no price, wrong currency, toman labelled as rial, a price that differs from WooCommerce, the product published twice with different prices, stock mismatch, broken JSON-LD, missing SKU/barcode.
- **Persian (fa_IR) translation** and right-to-left layout included.
- Only administrators and shop managers see it; nothing is added to the shop front end.

## Screenshots

**WooCommerce → Rival Prices:** every product with your price, the cheapest rival and the difference, most undercut first.

![Overview of all products with the cheapest rival and the price difference](docs/screenshots/overview.png)

**Product edit screen:** paste competitor links, test what is read from each page, and compare prices market by market.

<img src="docs/screenshots/product-box.png" alt="Rival prices box on the product edit screen, with competitor links and prices grouped by currency" width="600">

## Install

Download the latest release zip (or the plugin from wordpress.org once published), then in WordPress go to **Plugins → Add New → Upload Plugin**. WooCommerce must be active. Open **WooCommerce → Rival Prices**.

## Development

```
includes/      plugin code (price extractor, currency conversion, checker, admin screens, product box)
languages/     translation template and Persian translation
tests/         plain-PHP tests (extractor, currency, link identity) and tests/integration (runs inside WordPress)
tools/         build_translations.py — rebuilds .pot/.po/.mo/.l10n.php from the source strings
```

Run the tests (no WordPress needed):

```
php tests/test-extractor.php
php tests/test-currency.php
php tests/test-url-hash.php
php tests/test-selfcheck.php
```

Run the integration tests (queue, retries, alert emails, upgrade from 0.1.0) inside a **local test site** with WooCommerce and this plugin active. They create and delete test products; competitor pages and email are faked, so nothing leaves the site:

```
php tests/integration/run.php /path/to/wordpress/wp-load.php
```

Both sets run on every push in GitHub Actions (`.github/workflows/tests.yml`).

Rebuild translations after changing strings:

```
python tools/build_translations.py
```

Developer hooks: `rpw_request_args` (HTTP request arguments), `rpw_batch_seconds` (how long one background batch may run), `rpw_selfcheck_request_args` (request arguments for reading your own pages) and `rpw_extracted_price` (add support for a site that publishes no structured price data). Each one, with its arguments and an example, is in [docs/hooks.md](docs/hooks.md).

## Contributing

Bug reports, translations, docs, tests and code are all welcome. Read [CONTRIBUTING.md](CONTRIBUTING.md) for setup, tests and code style. New here? Start with an issue labelled [good first issue](https://github.com/kiajahan/rival-price-watch/labels/good%20first%20issue). English or Persian is fine.

## License

GPLv2 or later. See `readme.txt` for the WordPress.org readme.
