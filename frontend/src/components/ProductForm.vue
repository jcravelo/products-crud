<template>
  <div class="card">
    <h2 class="card-title">Registrar Producto</h2>

    <form @submit.prevent="submit" novalidate>
      <!-- Base fields -->
      <div class="form-grid">
        <div class="field">
          <label>Tipo de producto</label>
          <select v-model="form.type_id" @change="onTypeChange" required>
            <option value="">-- Seleccionar --</option>
            <option v-for="t in types" :key="t.id" :value="t.id">{{ t.name }}</option>
          </select>
        </div>

        <div class="field">
          <label>Nombre</label>
          <input v-model="form.name" type="text" placeholder="Nombre del producto" required />
        </div>

        <div class="field">
          <label>SKU</label>
          <input v-model="form.sku" type="text" placeholder="SKU-001" required />
        </div>

        <div class="field">
          <label>Marca</label>
          <input v-model="form.brand" type="text" placeholder="Marca" required />
        </div>

        <div class="field">
          <label>Costo ($)</label>
          <input v-model.number="form.cost" type="number" min="0" step="0.01" placeholder="0.00" required />
        </div>
      </div>

      <!-- Specific fields per type -->
      <transition name="fade">
        <div v-if="selectedTypeName" class="form-grid specific-fields">
          <div class="specific-header">
            <span>Atributos de {{ selectedTypeName }}</span>
          </div>

          <!-- Televisor -->
          <template v-if="selectedTypeName === 'Televisor'">
            <div class="field">
              <label>Tipo de pantalla</label>
              <select v-model="form.screen_type" required>
                <option value="">-- Seleccionar --</option>
                <option v-for="s in screenTypes" :key="s" :value="s">{{ s }}</option>
              </select>
            </div>
            <div class="field">
              <label>Tamaño (pulgadas)</label>
              <input v-model.number="form.screen_size" type="number" min="1" placeholder="65" required />
            </div>
          </template>

          <!-- Laptop -->
          <template v-if="selectedTypeName === 'Laptop'">
            <div class="field">
              <label>Procesador</label>
              <select v-model="form.processor" required>
                <option value="">-- Seleccionar --</option>
                <option v-for="p in processors" :key="p" :value="p">{{ p }}</option>
              </select>
            </div>
            <div class="field">
              <label>Memoria RAM</label>
              <input v-model="form.ram_memory" type="text" placeholder="16GB" required />
            </div>
          </template>

          <!-- Zapato -->
          <template v-if="selectedTypeName === 'Zapato'">
            <div class="field">
              <label>Material</label>
              <select v-model="form.material" required>
                <option value="">-- Seleccionar --</option>
                <option v-for="m in materials" :key="m" :value="m">{{ m }}</option>
              </select>
            </div>
            <div class="field">
              <label>Número / Talla</label>
              <input v-model="form.size" type="text" placeholder="42" required />
            </div>
          </template>
        </div>
      </transition>

      <div v-if="error" class="alert-error">{{ error }}</div>

      <div class="form-actions">
        <button type="submit" class="btn-primary" :disabled="loading">
          {{ loading ? 'Guardando...' : 'Guardar producto' }}
        </button>
        <button type="button" class="btn-secondary" @click="reset">Limpiar</button>
      </div>
    </form>
  </div>
</template>

<script>
import Television    from '../models/Television.js'
import Laptop        from '../models/Laptop.js'
import Shoe          from '../models/Shoe.js'
import ProductService from '../services/ProductService.js'

export default {
  name: 'ProductForm',

  props: {
    types: {
      type: Array,
      default: () => [],
    },
  },

  emits: ['created'],

  data() {
    return {
      loading: false,
      error: null,
      form: this.emptyForm(),
      screenTypes: Television.SCREEN_TYPES,
      processors:  Laptop.PROCESSORS,
      materials:   Shoe.MATERIALS,
    }
  },

  computed: {
    selectedTypeName() {
      const t = this.types.find(t => t.id === this.form.type_id)
      return t?.name ?? null
    },
  },

  methods: {
    emptyForm() {
      return {
        type_id: '', name: '', sku: '', brand: '', cost: '',
        screen_type: '', screen_size: '',
        processor: '', ram_memory: '',
        material: '', size: '',
      }
    },

    onTypeChange() {
      const keep = { type_id: this.form.type_id, name: this.form.name, sku: this.form.sku, brand: this.form.brand, cost: this.form.cost }
      this.form = { ...this.emptyForm(), ...keep }
      this.error = null
    },

    reset() {
      this.form  = this.emptyForm()
      this.error = null
    },

    async submit() {
      this.error   = null
      this.loading = true
      try {
        const product = await ProductService.create(this.form)
        this.$emit('created', product)
        this.reset()
      } catch (e) {
        this.error = e.response?.data?.message
          ?? Object.values(e.response?.data?.errors ?? {}).flat().join(' ')
          ?? 'Error al guardar el producto.'
      } finally {
        this.loading = false
      }
    },
  },
}
</script>
