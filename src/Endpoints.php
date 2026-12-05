<?php

declare(strict_types=1);

namespace PriceBell;

// Generated from the PriceBell OpenAPI document. Do not edit by hand.

/**
 * Path, methods, response kind and parameter names of every documented operation.
 */
final class Endpoints
{
    /**
     * @var array<string, array{path: string, methods: list<'GET'|'POST'|'PATCH'|'DELETE'>, response: 'json'|'any', required: list<string>, params: list<string>}>
     */
    public const ALL = [
        'check_product' => [
            'path' => '/products/{id}/check',
            'methods' => ['POST'],
            'response' => 'json',
            'required' => ['id'],
            'params' => ['id', 'wait'],
        ],
        'compare_regions' => [
            'path' => '/products/{id}/compare',
            'methods' => ['GET'],
            'response' => 'json',
            'required' => ['id'],
            'params' => ['id', 'currency'],
        ],
        'delete_product' => [
            'path' => '/products/{id}',
            'methods' => ['DELETE'],
            'response' => 'json',
            'required' => ['id'],
            'params' => ['id'],
        ],
        'get_account' => [
            'path' => '/account',
            'methods' => ['GET'],
            'response' => 'json',
            'required' => [],
            'params' => [],
        ],
        'get_google_product_history' => [
            'path' => '/history',
            'methods' => ['GET'],
            'response' => 'json',
            'required' => ['google_product_id'],
            'params' => ['google_product_id', 'marketplace', 'days'],
        ],
        'get_product' => [
            'path' => '/products/{id}',
            'methods' => ['GET'],
            'response' => 'json',
            'required' => ['id'],
            'params' => ['id', 'days'],
        ],
        'get_sellers' => [
            'path' => '/products/{id}/sellers',
            'methods' => ['GET'],
            'response' => 'json',
            'required' => ['id'],
            'params' => ['id'],
        ],
        'leave_comparison' => [
            'path' => '/products/{id}/compare',
            'methods' => ['DELETE'],
            'response' => 'json',
            'required' => ['id'],
            'params' => ['id'],
        ],
        'list_products' => [
            'path' => '/products',
            'methods' => ['GET'],
            'response' => 'json',
            'required' => [],
            'params' => ['google_product_id', 'marketplace', 'filter', 'page', 'limit'],
        ],
        'search_google_shopping' => [
            'path' => '/search',
            'methods' => ['GET'],
            'response' => 'json',
            'required' => ['query'],
            'params' => ['query', 'marketplace'],
        ],
        'track_in_regions' => [
            'path' => '/products/{id}/compare',
            'methods' => ['POST'],
            'response' => 'json',
            'required' => ['id', 'regions'],
            'params' => ['id', 'regions', 'currency'],
        ],
        'track_product' => [
            'path' => '/products',
            'methods' => ['POST'],
            'response' => 'json',
            'required' => ['product'],
            'params' => ['product', 'marketplace', 'target_price', 'interval_minutes', 'wait'],
        ],
        'update_comparison' => [
            'path' => '/products/{id}/compare',
            'methods' => ['PATCH'],
            'response' => 'json',
            'required' => ['id'],
            'params' => ['id', 'currency', 'alert', 'alert_percent'],
        ],
        'update_product' => [
            'path' => '/products/{id}',
            'methods' => ['PATCH'],
            'response' => 'json',
            'required' => ['id'],
            'params' => ['id', 'target_price', 'interval_minutes', 'alert_on_drop', 'paused'],
        ],
    ];

    /**
     * SDK method name to endpoint name, for batch().
     *
     * @var array<string, string>
     */
    public const METHODS = [
        'checkProduct' => 'check_product',
        'compareRegions' => 'compare_regions',
        'deleteProduct' => 'delete_product',
        'getAccount' => 'get_account',
        'getGoogleProductHistory' => 'get_google_product_history',
        'getProduct' => 'get_product',
        'getSellers' => 'get_sellers',
        'leaveComparison' => 'leave_comparison',
        'listProducts' => 'list_products',
        'searchGoogleShopping' => 'search_google_shopping',
        'trackInRegions' => 'track_in_regions',
        'trackProduct' => 'track_product',
        'updateComparison' => 'update_comparison',
        'updateProduct' => 'update_product',
    ];
}
