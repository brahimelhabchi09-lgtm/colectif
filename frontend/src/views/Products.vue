<template>
  <div class="products">
    <h1>Nos produits écologiques</h1>
    <div class="filters">
      <select v-model="selectedCategory" @change="fetchProducts">
        <option value="">Toutes les catégories</option>
        <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
      </select>
    </div>
    <div class="product-list">
      <div v-for="product in products.data" :key="product.id" class="product-card">
        <img :src="product.image || '/placeholder.png'" :alt="product.name" />
        <h3>{{ product.name }}</h3>
        <p class="price">{{ product.price }} €</p>
        <p class="stock" :class="{ out: !product.stock }">
          {{ product.stock > 0 ? 'Disponible' : 'Épuisé' }}
        </p>
        <div class="actions">
          <router-link :to="`/produits/${product.id}`">Voir</router-link>
          <button @click="addToCart(product.id)" :disabled="!product.stock">
            Ajouter
          </button>
        </div>
      </div>
    </div>
    <div class="pagination">
      <button @click="prevPage" :disabled="!products.prev_page_url">Précédent</button>
      <span>Page {{ products.current_page }} / {{ products.last_page }}</span>
      <button @click="nextPage" :disabled="!products.next_page_url">Suivant</button>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '../services/api';
import { useCartStore } from '../stores/cart';

const products = ref({ data: [], current_page: 1, last_page: 1 });
const categories = ref([]);
const selectedCategory = ref('');
const cart = useCartStore();

const fetchProducts = async () => {
  const params = new URLSearchParams();
  if (selectedCategory.value) params.append('category_id', selectedCategory.value);
  params.append('page', products.value.current_page || 1);

  const { data } = await api.get(`/products?${params}`);
  products.value = data;
};

const fetchCategories = async () => {
  const { data } = await api.get('/categories');
  categories.value = data;
};

const addToCart = async (productId) => {
  await cart.addToCart(productId, 1);
  alert('Produit ajouté au panier!');
};

const nextPage = () => {
  if (products.value.next_page_url) {
    products.value.current_page++;
    fetchProducts();
  }
};

const prevPage = () => {
  if (products.value.prev_page_url) {
    products.value.current_page--;
    fetchProducts();
  }
};

onMounted(() => {
  fetchProducts();
  fetchCategories();
});
</script>

<style scoped>
.products {
  padding: 2rem;
}
.filters {
  margin-bottom: 2rem;
}
.filters select {
  padding: 0.5rem;
  border: 1px solid #ddd;
  border-radius: 4px;
}
.product-list {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 2rem;
}
.product-card {
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 1rem;
  text-align: center;
}
.product-card img {
  max-width: 100%;
  height: 150px;
  object-fit: cover;
}
.price {
  font-weight: bold;
  color: #2ecc71;
}
.stock.out {
  color: red;
}
.actions {
  display: flex;
  gap: 0.5rem;
  justify-content: center;
  margin-top: 1rem;
}
.actions a,
.actions button {
  padding: 0.5rem 1rem;
  background: #2ecc71;
  color: white;
  text-decoration: none;
  border-radius: 4px;
  border: none;
  cursor: pointer;
}
.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 1rem;
  margin-top: 2rem;
}
.pagination button:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}
</style>