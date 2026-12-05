<?php

declare(strict_types=1);

namespace Watchlog;

// Generated from the Watchlog OpenAPI document. Do not edit by hand.

/**
 * One method per documented Watchlog endpoint. Used by {@see Client}.
 */
trait Operations
{
    /**
     * @param array<string, mixed> $params
     */
    abstract protected function callOperation(string $name, array $params, ?RequestOptions $options): JsonResponse|BinaryResponse;

    /**
     * Check the price now. Asks for a check right away (1 credit), at most once per 5 minutes; earlier calls return the product unchanged. A paused product has to be resumed first. The check runs in the background; with wait=true the answer waits for it. Read last_e…
     *
     * `POST /products/{id}/check`
     *
     * @param array{id: string, wait?: bool} $params
     *   - id (required): product_id returned when the product was added
     *   - wait: Answer once the check is done (up to 45 seconds)
     */
    public function checkProduct(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('check_product', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Stop tracking a product. Removes the product and its price history.
     *
     * `DELETE /products/{id}`
     *
     * @param array{id: string} $params
     *   - id (required): product_id returned when the product was added
     */
    public function deleteProduct(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('delete_product', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Plan and remaining credits. Your plan, the credits left (monthly allowance and packs), how many products you track and the credits they use per month, the credits each alert email costs, the days of history you can read and, on the free plan, the API and MCP requests…
     *
     * `GET /account`
     *
     * @param array{} $params
     */
    public function getAccount(array $params = [], ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('get_account', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Get a product and its price history. The product's latest state and every price read of the period, oldest first. The history covers every read of this reference on this marketplace, including those made before you added it, so a product added today can come with months of pr…
     *
     * `GET /products/{id}`
     *
     * @param array{id: string, days?: int} $params
     *   - id (required): product_id returned when the product was added
     *   - days: History period in days. The free plan reads the last 30: history_days says which period was returned.
     */
    public function getProduct(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('get_product', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Price history of any watch. Every price Watchlog read for a reference or listing id in a currency over the period, whoever tracks it, oldest first, with the lowest, highest and average of those prices. A model with filters (126610LN:used:europe) has its own history,…
     *
     * `GET /history`
     *
     * @param array{watch_id: string, marketplace?: string, days?: int} $params
     *   - watch_id (required): watch reference number (126610LN), optionally narrowed to a condition and sellers' region (126610LN:used:europe), or listing id (id49860660)
     *   - marketplace: Currency of the prices: com (USD), eu (EUR), co.uk (GBP)
     *   - days: History period in days. The free plan reads the last 30: history_days says which period was returned.
     */
    public function getWatchHistory(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('get_watch_history', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * List tracked products. Your watchlist, newest first, with each product's latest state and its recent prices (trend). Filter with watch_id (and marketplace) to know if a product is tracked, or with filter to get the same lists as the app's tabs.
     *
     * `GET /products`
     *
     * @param array{watch_id?: string, marketplace?: string, filter?: string, page?: int, limit?: int} $params
     *   - watch_id: Only this reference
     *   - marketplace: Only watches priced in this currency
     *   - filter: Only the products of one of the app's watchlist filters. all: Every tracked product (default). drops: Cheaper now than when the product was added. target: At o…
     *   - page: Page number
     *   - limit: Products per page
     */
    public function listProducts(array $params = [], ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('list_products', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Search watches. Watch models matching the keywords first (watch_id is their reference number, price the lowest asking price last seen across the whole market), then current listings (watch_id is the listing id, price its asking price), to find what to tra…
     *
     * `GET /search`
     *
     * @param array{query: string, marketplace?: string} $params
     *   - query (required): Keywords
     *   - marketplace: Currency of the prices: com (USD), eu (EUR), co.uk (GBP)
     */
    public function searchWatches(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('search_watches', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Track a watch. Adds a watch to your watchlist: a model by its reference number (126610LN), priced at the lowest asking price among the current listings that match its filters, with how many there are as stock; or one listing by its id (id49860660) or its…
     *
     * `POST /products`
     *
     * @param array{product: string, marketplace?: string, target_price?: int|float, interval_minutes?: int, wait?: bool} $params
     *   - product (required): Reference number (126610LN), with its filters if any (126610LN:used:europe), listing id (id49860660) or listing link
     *   - marketplace: Currency of the prices: com (USD), eu (EUR), co.uk (GBP)
     *   - target_price: Email the owner when the price goes at or below this amount (on the free plan, for the first 5 products with an alert). null removes it.
     *   - interval_minutes: Minutes between two checks (1440 = daily). Checks faster than daily need a plan or a credit pack: every 60 minutes with a pack or Starter, 30 with Pro, 5 with…
     *   - wait: Answer once the first check is done (up to 45 seconds)
     */
    public function trackProduct(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('track_product', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Change alerts and checks. Target price, drop alerts, check interval, or pause. Send only what changes. On the free plan, alerts (price drop, back on the market, target price) email for the first 5 products added among the active ones with an alert set; the others s…
     *
     * `PATCH /products/{id}`
     *
     * @param array{id: string, target_price?: int|float, interval_minutes?: int, alert_on_drop?: bool, paused?: bool} $params
     *   - id (required): product_id returned when the product was added
     *   - target_price: Email the owner when the price goes at or below this amount (on the free plan, for the first 5 products with an alert). null removes it.
     *   - interval_minutes: Minutes between two checks (1440 = daily). Checks faster than daily need a plan or a credit pack: every 60 minutes with a pack or Starter, 30 with Pro, 5 with…
     *   - alert_on_drop: Email when the price drops or the product is back on the market (on the free plan, for the first 5 products with an alert)
     *   - paused: Stop checking (and charging) for now; false resumes, unless our team paused it (paused_by_team)
     */
    public function updateProduct(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('update_product', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }
}
