<template>
  <div class="products container animate-fade-in">
    <div class="page-header">
      <h1 class="gradient-text">Nos produits écologiques</h1>
      <p class="subtitle">Des solutions durables pour votre quotidien.</p>
    </div>

    <div class="filters glass">
      <div class="select-wrapper">
        <select v-model="selectedCategory" @change="fetchProducts" class="custom-select">
          <option value="">Toutes les catégories</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
        </select>
      </div>
    </div>

    <div v-if="products.data.length" class="product-list">
      <div v-for="product in products.data" :key="product.id" class="product-card glass">
        <div class="image-wrapper">
          <img :src="product.image || '/placeholder.png'" :alt="product.name" />
          <div class="stock-badge" :class="{ out: !product.stock }">
            {{ product.stock > 0 ? 'Disponible' : 'Épuisé' }}
          </div>
        </div>
        
        <div class="card-content">
          <h3>{{ product.name }}</h3>
          <p class="price">{{ product.price }} €</p>
          
          <div class="actions">
            <router-link :to="`/produits/${product.id}`" class="btn-secondary">Voir</router-link>
            <button @click="addToCart(product.id)" :disabled="!product.stock" class="btn-primary">
              Ajouter
            </button>
          </div>
        </div>
      </div>
    </div>
    
    <div v-else class="empty-state glass">
      <p>Aucun produit trouvé pour la catégorie sélectionnée.</p>
    </div>

    <div class="pagination" v-if="products.last_page > 1">
      <button @click="prevPage" :disabled="!products.prev_page_url" class="btn-secondary">Précédent</button>
      <span class="page-info">Page <span class="highlight">{{ products.current_page }}</span> / {{ products.last_page }}</span>
      <button @click="nextPage" :disabled="!products.next_page_url" class="btn-secondary">Suivant</button>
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

  try {
    const { data } = await api.get(`/products?${params}`);
    products.value = data;
  } catch (error) {
    console.error(error);
  }
};

const fetchCategories = async () => {
  try {
    const { data } = await api.get('/categories');
    categories.value = data;
  } catch (error) {
    console.error(error);
  }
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
.page-header {
  text-align: center;
  margin-bottom: 3rem;
}

.subtitle {
  color: #8c92a0;
  font-size: 1.1rem;
}

.filters {
  display: flex;
  justify-content: center;
  padding: 1.5rem;
  border-radius: 16px;
  margin-bottom: 3rem;
}

.custom-select {
  padding: 0.75rem 1.5rem;
  border-radius: 8px;
  border: 1px solid var(--primary);
  background: rgba(31, 40, 51, 0.8);
  color: var(--text-highlight);
  font-family: var(--font-family);
  font-size: 1rem;
  cursor: pointer;
  outline: none;
  width: 300px;
  transition: var(--transition);
}

.custom-select:focus {
  box-shadow: 0 0 0 2px var(--primary-glow);
}

.product-list {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 2.5rem;
}

.product-card {
  border-radius: 16px;
  overflow: hidden;
  transition: var(--transition);
  display: flex;
  flex-direction: column;
}

.product-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4), 0 0 20px var(--primary-glow);
  border-color: var(--primary);
}

.image-wrapper {
  position: relative;
  height: 200px;
  background: #1a1e23;
  overflow: hidden;
}

.product-card img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.5s ease;
}

.product-card:hover img {
  transform: scale(1.05);
}

.stock-badge {
  position: absolute;
  top: 1rem;
  right: 1rem;
  background: rgba(69, 162, 158, 0.9);
  color: white;
  padding: 0.25rem 0.75rem;
  border-radius: 20px;
  font-size: 0.8rem;
  font-weight: 600;
  backdrop-filter: blur(4px);
}

.stock-badge.out {
  background: rgba(220, 53, 69, 0.9);
}

.card-content {
  padding: 1.5rem;
  display: flex;
  flex-direction: column;
  flex: 1;
}

.product-card h3 {
  font-size: 1.4rem;
  margin-bottom: 0.5rem;
  color: var(--text-highlight);
}

.price {
  font-weight: 700;
  font-size: 1.5rem;
  color: var(--primary);
  margin-bottom: 1.5rem;
}

.actions {
  display: flex;
  gap: 1rem;
  margin-top: auto;
}

.actions > * {
  flex: 1;
  padding: 0.6rem 1rem;
  font-size: 1rem;
}

.empty-state {
  text-align: center;
  padding: 4rem 2rem;
  border-radius: 16px;
  margin: 2rem 0;
}

.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 1.5rem;
  margin-top: 4rem;
  padding-top: 2rem;
  border-top: 1px solid var(--card-border);
}

.page-info {
  font-size: 1.1rem;
  background: rgba(31, 40, 51, 0.6);
  padding: 0.5rem 1rem;
  border-radius: 8px;
  border: 1px solid var(--card-border);
}

.highlight {
  color: var(--primary);
  font-weight: bold;
}
</style>