<?php

declare(strict_types=1);

namespace PriceBell;

// Generated from the PriceBell OpenAPI document. Do not edit by hand.

/**
 * One method per documented PriceBell endpoint. Used by {@see Client}.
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
     * Compare a product across countries. The same product tracked in several countries, cheapest first: each country's local price, the price converted into the comparison's currency, and how much dearer it is than the cheapest (gap_percent). home is the country the comparison st…
     *
     * `GET /products/{id}/compare`
     *
     * @param array{id: string, currency?: string} $params
     *   - id (required): product_id of any of the compared products
     *   - currency: Currency the prices are converted into; the comparison keeps the last one chosen (EUR or USD at first, after the account's language)
     */
    public function compareRegions(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('compare_regions', $params, $options);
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
     * Price history of any product ID. Every price PriceBell read for a product ID on a marketplace over the period, whoever tracks it, oldest first, with the lowest, highest and average of those prices. A price the store gave in another currency than the marketplace's isn't pa…
     *
     * `GET /history`
     *
     * @param array{google_product_id: string, marketplace?: string, days?: int} $params
     *   - google_product_id (required): Google Shopping product ID (the catalogid in a Google Shopping link)
     *   - marketplace: Country whose Google Shopping results are read, in its currency, e.g. us (US): us (USD), gb (GBP), fr (EUR), de (EUR), es (EUR), it (EUR), nl (EUR), be (EUR),…
     *   - days: History period in days. The free plan reads the last 30: history_days says which period was returned.
     */
    public function getGoogleProductHistory(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('get_google_product_history', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Get a product and its price history. The product's latest state and every price read of the period, oldest first. The history covers every read of this product ID on this marketplace, including those made before you added it, so a product added today can come with months of p…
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
     * Get a product's sellers. The sellers of a tracked product at its latest check, cheapest first: each offer that is the product as sold new (accessories, used, refurbished and rental offers, copies and multipacks are left out by the check), who sells it, its price a…
     *
     * `GET /products/{id}/sellers`
     *
     * @param array{id: string} $params
     *   - id (required): product_id
     */
    public function getSellers(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('get_sellers', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Take a product out of its comparison. The product leaves its comparison and stays tracked on its own.
     *
     * `DELETE /products/{id}/compare`
     *
     * @param array{id: string} $params
     *   - id (required): product_id of any of the compared products
     */
    public function leaveComparison(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('leave_comparison', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * List tracked products. Your watchlist, newest first, with each product's latest state and its recent prices (trend). Filter with google_product_id (and marketplace) to know if a product is tracked, or with filter to get the same lists as the app's tabs.
     *
     * `GET /products`
     *
     * @param array{google_product_id?: string, marketplace?: string, filter?: string, page?: int, limit?: int} $params
     *   - google_product_id: Only this product ID
     *   - marketplace: Only this Google Shopping store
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
     * Search Google Shopping. Google Shopping search results (sponsored included), to find the product ID of a product. Free, limited to 30 searches per hour.
     *
     * `GET /search`
     *
     * @param array{query: string, marketplace?: string} $params
     *   - query (required): Keywords
     *   - marketplace: Country whose Google Shopping results are read, in its currency, e.g. us (US): us (USD), gb (GBP), fr (EUR), de (EUR), es (EUR), it (EUR), nl (EUR), be (EUR),…
     */
    public function searchGoogleShopping(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('search_google_shopping', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Also track a product in other countries. Tracks the same product in other countries, each one a product of your watchlist (its own checks and credits, within your plan's product limit: all of them fit, or none is added), searched there with the product's title, with its drop aler…
     *
     * `POST /products/{id}/compare`
     *
     * @param array{id: string, regions: list<string>, currency?: string} $params
     *   - id (required): product_id of any of the compared products
     *   - regions (required): Countries (marketplace ids) to also track the product in
     *   - currency: Currency the prices are converted into; the comparison keeps the last one chosen (EUR or USD at first, after the account's language)
     */
    public function trackInRegions(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('track_in_regions', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Track a product. Adds a product ID or a Google Shopping link to your watchlist. A product ID alone works only for a product PriceBell already knows in that country (a search result, or one added by its link before): otherwise send its Google Shopping link.…
     *
     * `POST /products`
     *
     * @param array{product: string, marketplace?: string, target_price?: int|float, interval_minutes?: int, wait?: bool} $params
     *   - product (required): product ID (6883422599141817139) or Google Shopping product link. A product ID alone works only for a product PriceBell already knows in that country (a search…
     *   - marketplace: Country whose Google Shopping results are read, in its currency, e.g. us (US): us (USD), gb (GBP), fr (EUR), de (EUR), es (EUR), it (EUR), nl (EUR), be (EUR),…
     *   - target_price: Email the owner when the price goes at or below this amount (on the free plan, for the first 5 products with an alert). null removes it.
     *   - interval_minutes: Minutes between two checks (1440 = daily). Checks faster than daily need a plan or a credit pack: every 60 minutes with a pack or Starter, 30 with Pro, 30 with…
     *   - wait: Answer once the first check is done (up to 45 seconds)
     */
    public function trackProduct(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('track_product', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Set the comparison's currency and alert. The currency prices are converted into, and the "cheaper in another country" alert: an email (and chat channels) when another country's converted price is at least alert_percent below home's, once when it gets there, then again only after…
     *
     * `PATCH /products/{id}/compare`
     *
     * @param array{id: string, currency?: string, alert?: bool, alert_percent?: int} $params
     *   - id (required): product_id of any of the compared products
     *   - currency: Currency the prices are converted into; the comparison keeps the last one chosen (EUR or USD at first, after the account's language)
     *   - alert: Turn the alert on or off
     *   - alert_percent: How much cheaper, in %, another country has to be
     */
    public function updateComparison(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('update_comparison', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Change alerts and checks. Target price, drop alerts, check interval, or pause. Send only what changes. On the free plan, alerts (price drop, offered again, target price) email for the first 5 products added among the active ones with an alert set; the others stay t…
     *
     * `PATCH /products/{id}`
     *
     * @param array{id: string, target_price?: int|float, interval_minutes?: int, alert_on_drop?: bool, paused?: bool} $params
     *   - id (required): product_id returned when the product was added
     *   - target_price: Email the owner when the price goes at or below this amount (on the free plan, for the first 5 products with an alert). null removes it.
     *   - interval_minutes: Minutes between two checks (1440 = daily). Checks faster than daily need a plan or a credit pack: every 60 minutes with a pack or Starter, 30 with Pro, 30 with…
     *   - alert_on_drop: Email when the price drops or the product is offered again (on the free plan, for the first 5 products with an alert)
     *   - paused: Stop checking (and charging) for now; false resumes, unless our team paused it (paused_by_team)
     */
    public function updateProduct(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('update_product', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }
}
