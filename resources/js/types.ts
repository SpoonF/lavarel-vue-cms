interface Entity {
    id: number,
    created_at: string,
    updated_at: string,
}

export interface Product extends Entity{
    sku: string,
    name:string,
    description: string,
    image: string,
    price: number,
    status: boolean,
    quantity: number,
    category_id: number,
    tags?: Tag[]
}
export interface Category extends Entity{
    name: string,
    description: string,
    image: string,
    parent_id: number,
    status: boolean,
    parent: Category
}

export interface Tag extends Entity{
    name:string,
}
