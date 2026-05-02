import Product from './Product.js'

export default class Laptop extends Product {
  static PROCESSORS = ['Intel', 'AMD']

  constructor(data = {}) {
    super(data)
    this.processor  = data.attributes?.processor  ?? ''
    this.ram_memory = data.attributes?.ram_memory ?? ''
  }

  get specificFields() {
    return [
      { label: 'Procesador', value: this.processor },
      { label: 'Memoria RAM', value: this.ram_memory },
    ]
  }

  toPayload() {
    return {
      name:       this.name,
      sku:        this.sku,
      brand:      this.brand,
      cost:       this.cost,
      type_id:    this.type_id,
      processor:  this.processor,
      ram_memory: this.ram_memory,
    }
  }
}
