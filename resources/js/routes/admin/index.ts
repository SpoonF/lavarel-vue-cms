import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
import product from './product'
import category from './category'
import tag from './tag'
import user from './user'
import role from './role'
/**
* @see \App\Http\Controllers\Admin\HomeController::home
 * @see app/Http/Controllers/Admin/HomeController.php:10
 * @route '/admin'
 */
export const home = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: home.url(options),
    method: 'get',
})

home.definition = {
    methods: ["get","head"],
    url: '/admin',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\HomeController::home
 * @see app/Http/Controllers/Admin/HomeController.php:10
 * @route '/admin'
 */
home.url = (options?: RouteQueryOptions) => {
    return home.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\HomeController::home
 * @see app/Http/Controllers/Admin/HomeController.php:10
 * @route '/admin'
 */
home.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: home.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\HomeController::home
 * @see app/Http/Controllers/Admin/HomeController.php:10
 * @route '/admin'
 */
home.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: home.url(options),
    method: 'head',
})
const admin = {
    home: Object.assign(home, home),
product: Object.assign(product, product),
category: Object.assign(category, category),
tag: Object.assign(tag, tag),
user: Object.assign(user, user),
role: Object.assign(role, role),
}

export default admin