import api            from './api.js'
import ProductFactory from '../models/ProductFactory.js'

export default class ProductService {
  static async getTypes() {
    const { data } = await api.get('/product-types')
    return data
  }

  static async getAll() {
    const { data } = await api.get('/products')
    return data.map(item => ProductFactory.create(item))
  }

  static async create(payload) {
    const { data } = await api.post('/products', payload)
    return ProductFactory.create(data)
  }
}
