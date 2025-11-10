import CatalogController from './CatalogController'
import ProductController from './ProductController'
const Client = {
    CatalogController: Object.assign(CatalogController, CatalogController),
ProductController: Object.assign(ProductController, ProductController),
}

export default Client