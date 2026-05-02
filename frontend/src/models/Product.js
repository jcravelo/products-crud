export default class Product {
  constructor(data = {}) {
    this.id         = data.id         ?? null
    this.name       = data.name       ?? ''
    this.sku        = data.sku        ?? ''
    this.brand      = data.brand      ?? ''
    this.cost       = data.cost       ?? 0
    this.sale_price = data.sale_price ?? 0
    this.type       = data.type       ?? null
    this.attributes = data.attributes ?? null
  }

  get typeName() {
    return this.type?.name ?? ''
  }

  get formattedCost() {
    return `$${Number(this.cost).toFixed(2)}`
  }

  get formattedSalePrice() {
    return `$${Number(this.sale_price).toFixed(2)}`
  }

  static fromApi(data) {
    return new Product(data)
  }
}
