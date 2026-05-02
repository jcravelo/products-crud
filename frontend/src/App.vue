<template>
  <div id="app">
    <header class="app-header">
      <h1>Mini Inventory</h1>
      <p>Almacén de productos</p>
    </header>

    <main class="app-main">
      <ProductForm :types="types" @created="onProductCreated" />
      <ProductList :products="products" :loading="loadingProducts" />
    </main>
  </div>
</template>

<script>
import ProductForm    from './components/ProductForm.vue'
import ProductList    from './components/ProductList.vue'
import ProductService from './services/ProductService.js'

export default {
  name: 'App',

  components: { ProductForm, ProductList },

  data() {
    return {
      types:           [],
      products:        [],
      loadingProducts: false,
    }
  },

  async created() {
    this.types = await ProductService.getTypes()
    await this.loadProducts()
  },

  methods: {
    async loadProducts() {
      this.loadingProducts = true
      this.products = await ProductService.getAll()
      this.loadingProducts = false
    },

    onProductCreated(product) {
      this.products.unshift(product)
    },
  },
}
</script>
