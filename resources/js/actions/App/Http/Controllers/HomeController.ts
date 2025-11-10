import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\HomeController::index
 * @see app/Http/Controllers/HomeController.php:25
 * @route '/'
 */
const index980bb49ee7ae63891f1d891d2fbcf1c9 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index980bb49ee7ae63891f1d891d2fbcf1c9.url(options),
    method: 'get',
})

index980bb49ee7ae63891f1d891d2fbcf1c9.definition = {
    methods: ["get","head"],
    url: '/',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\HomeController::index
 * @see app/Http/Controllers/HomeController.php:25
 * @route '/'
 */
index980bb49ee7ae63891f1d891d2fbcf1c9.url = (options?: RouteQueryOptions) => {
    return index980bb49ee7ae63891f1d891d2fbcf1c9.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\HomeController::index
 * @see app/Http/Controllers/HomeController.php:25
 * @route '/'
 */
index980bb49ee7ae63891f1d891d2fbcf1c9.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index980bb49ee7ae63891f1d891d2fbcf1c9.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\HomeController::index
 * @see app/Http/Controllers/HomeController.php:25
 * @route '/'
 */
index980bb49ee7ae63891f1d891d2fbcf1c9.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index980bb49ee7ae63891f1d891d2fbcf1c9.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\HomeController::index
 * @see app/Http/Controllers/HomeController.php:25
 * @route '/home'
 */
const index8916cc3023b81e31fc622dbbe33246b8 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index8916cc3023b81e31fc622dbbe33246b8.url(options),
    method: 'get',
})

index8916cc3023b81e31fc622dbbe33246b8.definition = {
    methods: ["get","head"],
    url: '/home',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\HomeController::index
 * @see app/Http/Controllers/HomeController.php:25
 * @route '/home'
 */
index8916cc3023b81e31fc622dbbe33246b8.url = (options?: RouteQueryOptions) => {
    return index8916cc3023b81e31fc622dbbe33246b8.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\HomeController::index
 * @see app/Http/Controllers/HomeController.php:25
 * @route '/home'
 */
index8916cc3023b81e31fc622dbbe33246b8.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index8916cc3023b81e31fc622dbbe33246b8.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\HomeController::index
 * @see app/Http/Controllers/HomeController.php:25
 * @route '/home'
 */
index8916cc3023b81e31fc622dbbe33246b8.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index8916cc3023b81e31fc622dbbe33246b8.url(options),
    method: 'head',
})

export const index = {
    '/': index980bb49ee7ae63891f1d891d2fbcf1c9,
    '/home': index8916cc3023b81e31fc622dbbe33246b8,
}

const HomeController = { index }

export default HomeController