import Product from './Product.js'

export default class Television extends Product {
  static SCREEN_TYPES = ['LED', 'LCD', 'OLED']

  constructor(data = {}) {
    super(data)
    this.screen_type = data.attributes?.screen_type ?? ''
    this.screen_size = data.attributes?.screen_size ?? ''
  }

  get specificFields() {
    return [
      { label: 'Tipo de pantalla', value: this.screen_type },
      { label: 'Tamaño de pantalla', value: `${this.screen_size}"` },
    ]
  }

  toPayload() {
    return {
      name:        this.name,
      sku:         this.sku,
      brand:       this.brand,
      cost:        this.cost,
      type_id:     this.type_id,
      screen_type: this.screen_type,
      screen_size: this.screen_size,
    }
  }
}
