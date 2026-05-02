import Television from './Television.js'
import Laptop      from './Laptop.js'
import Shoe        from './Shoe.js'
import Product     from './Product.js'

export default class ProductFactory {
  static create(data) {
    const type = data.type?.name?.toLowerCase() ?? ''

    switch (type) {
      case 'televisor': return new Television(data)
      case 'laptop':    return new Laptop(data)
      case 'zapato':    return new Shoe(data)
      default:          return new Product(data)
    }
  }
}
