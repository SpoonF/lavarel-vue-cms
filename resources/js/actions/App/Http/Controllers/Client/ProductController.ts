import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Client\ProductController::index
 * @see app/Http/Controllers/Client/ProductController.php:11
 * @route '/product'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/product',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Client\ProductController::index
 * @see app/Http/Controllers/Client/ProductController.php:11
 * @route '/product'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Client\ProductController::index
 * @see app/Http/Controllers/Client/ProductController.php:11
 * @route '/product'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Client\ProductController::index
 * @see app/Http/Controllers/Client/ProductController.php:11
 * @route '/product'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const ProductController = { index }

export default ProductController