<template>
  <div class="card">
    <div class="list-header">
      <h2 class="card-title">Productos registrados</h2>
      <span class="badge">{{ products.length }}</span>
    </div>

    <div v-if="loading" class="state-msg">Cargando productos...</div>

    <div v-else-if="products.length === 0" class="state-msg muted">
      No hay productos registrados aún.
    </div>

    <div v-else class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Tipo</th>
            <th>Nombre</th>
            <th>SKU</th>
            <th>Marca</th>
            <th>Costo</th>
            <th>Precio venta</th>
            <th>Atributos específicos</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="product in products" :key="product.id">
            <td><span class="type-badge" :class="typeClass(product.typeName)">{{ product.typeName }}</span></td>
            <td>{{ product.name }}</td>
            <td class="mono">{{ product.sku }}</td>
            <td>{{ product.brand }}</td>
            <td class="num">{{ product.formattedCost }}</td>
            <td class="num sale">{{ product.formattedSalePrice }}</td>
            <td>
              <ul class="attr-list" v-if="product.specificFields">
                <li v-for="field in product.specificFields" :key="field.label">
                  <span class="attr-label">{{ field.label }}:</span> {{ field.value }}
                </li>
              </ul>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ProductList',

  props: {
    products: {
      type: Array,
      default: () => [],
    },
    loading: {
      type: Boolean,
      default: false,
    },
  },

  methods: {
    typeClass(name) {
      const map = { Televisor: 'tv', Laptop: 'laptop', Zapato: 'shoe' }
      return map[name] ?? ''
    },
  },
}
</script>
