import HomeController from './HomeController'
import ProductController from './ProductController'
import CategoryController from './CategoryController'
import TagController from './TagController'
import UserController from './UserController'
import RoleController from './RoleController'
const Admin = {
    HomeController: Object.assign(HomeController, HomeController),
ProductController: Object.assign(ProductController, ProductController),
CategoryController: Object.assign(CategoryController, CategoryController),
TagController: Object.assign(TagController, TagController),
UserController: Object.assign(UserController, UserController),
RoleController: Object.assign(RoleController, RoleController),
}

export default Admin