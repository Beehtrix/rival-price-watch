# Developer hooks

Four filters change how Rival Price Watch fetches pages and reads prices.
Add them to a small plugin or to your theme's `functions.php`.

All of them are called with `apply_filters()` in `includes/`, so a search for
`apply_filters( 'rpw_` finds every call in the code.

## `rpw_request_args`

The arguments of every request to a competitor page.

| | |
|---|---|
| Arguments | `$args` (array) `wp_remote_get()` arguments, `$link` (array) the competitor link, `$product_id` (int) the product |
| Default | `array( 'timeout' => 15 )` — the call that reads the timeout passes `array()`, `0` for the link and the product |
| Called from | `includes/class-rpw-checker.php`, in `request_timeout()` and before the request |

The `timeout` you return is clamped to at least 1 second. The same value is
used for the whole batch, so a long timeout eats the batch budget below.
Return the array, not only the timeout.

```php
add_filter( 'rpw_request_args', function ( $args, $link, $product_id ) {
    // The plugin also calls this filter once with an empty $link, to read the timeout.
    if ( isset( $link['url'] ) && false !== strpos( $link['url'], 'slow-shop.example' ) ) {
        $args['timeout'] = 30;
    }
    return $args;
}, 10, 3 );
```

## `rpw_batch_seconds`

How many seconds one background batch of checks may take.

| | |
|---|---|
| Arguments | `$seconds` (int) |
| Default | `25` (`RPW_Checker::BATCH_SECONDS`) |
| Called from | `includes/class-rpw-checker.php`, in `process_queue()` |

The value is clamped to at least 5 seconds. A batch stops when the budget is
used up and schedules the next one, so this does not change the delay between
checks, only how many of them run before the request returns.

```php
add_filter( 'rpw_batch_seconds', function ( $seconds ) {
    return 40;
} );
```

## `rpw_selfcheck_request_args`

The arguments of the request that reads one of your own product pages, which
the self-check uses to find the shop's own markup.

| | |
|---|---|
| Arguments | `$args` (array) `wp_remote_get()` arguments, `$pid` (int) product ID |
| Default | `timeout` 15, `redirection` 3, `limit_response_size` 10 MB, a `RivalPriceWatch/<version>` user agent and an HTML `Accept` header |
| Called from | `includes/class-rpw-selfcheck.php` |

```php
add_filter( 'rpw_selfcheck_request_args', function ( $args, $pid ) {
    $args['timeout'] = 30; // a slow shop needs more time to render a product page
    return $args;
}, 10, 2 );
```

## `rpw_extracted_price`

The parsed offer of a competitor page, for a site which publishes no
structured price data.

| | |
|---|---|
| Arguments | `$found` (array) `price`, `currency`, `in_stock`, `source`, `name`, `sku`, `candidates`, `matched`; `$html` (string) the page; `$link` (array) the competitor link |
| Default | what the extractor found, with a `null` `price` when it found nothing |
| Called from | `includes/class-rpw-checker.php`, after the page is fetched |

Return the whole array. Fill `price` with a float and `currency` with an ISO
code to accept a price; leave `price` as `null` to keep the row as "not
found".

```php
add_filter( 'rpw_extracted_price', function ( $found, $html, $link ) {
    if ( null === $found['price'] && preg_match( '/data-price="([0-9.]+)"/', $html, $m ) ) {
        $found['price']    = (float) $m[1];
        $found['currency'] = 'USD';
        $found['source']   = 'data-price';
    }
    return $found;
}, 10, 3 );
```
