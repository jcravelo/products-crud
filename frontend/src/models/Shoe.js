import Product from './Product.js'

export default class Shoe extends Product {
  static MATERIALS = ['Piel', 'Plástico']

  constructor(data = {}) {
    super(data)
    this.material = data.attributes?.material ?? ''
    this.size     = data.attributes?.size     ?? ''
  }

  get specificFields() {
    return [
      { label: 'Material', value: this.material },
      { label: 'Número / Talla', value: this.size },
    ]
  }

  toPayload() {
    return {
      name:     this.name,
      sku:      this.sku,
      brand:    this.brand,
      cost:     this.cost,
      type_id:  this.type_id,
      material: this.material,
      size:     this.size,
    }
  }
}
