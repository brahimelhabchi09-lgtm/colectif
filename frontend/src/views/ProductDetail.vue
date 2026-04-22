<template>
  <div class="product-detail-container container animate-fade-in">
    <div class="product-detail glass" v-if="product">
      <div class="image-section">
        <img :src="product.image || '/placeholder.png'" :alt="product.name" />
        <div v-if="product.is_eco_friendly" class="eco-badge">🌿 100% Écologique</div>
      </div>
      
      <div class="info-section">
        <div class="breadcrumbs">
          <router-link to="/produits">Produits</router-link> / <span class="current">{{ product.category?.name || 'Général' }}</span>
        </div>
        
        <h1 class="gradient-text">{{ product.name }}</h1>
        <p class="description">{{ product.description }}</p>
        
        <div class="price-stock">
          <p class="price">{{ product.price }} €</p>
          <p class="stock-badge" :class="{ out: !product.stock }">
            {{ product.stock > 0 ? `En stock (${product.stock})` : 'Épuisé' }}
          </p>
        </div>
        
        <div class="actions">
          <div class="quantity-wrapper">
            <button @click="if(quantity > 1) quantity--" class="qty-btn">-</button>
            <input v-model.number="quantity" type="number" min="1" :max="product.stock" readonly />
            <button @click="if(quantity < product.stock) quantity++" class="qty-btn">+</button>
          </div>
          
          <button @click="addToCart" :disabled="!product.stock" class="btn-primary">
            Ajouter au panier
          </button>
        </div>
      </div>
    </div>
    
    <div v-else class="loading-state glass">
      <div class="spinner"></div>
      <p>Chargement des détails du produit...</p>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import api from '../services/api';
import { useCartStore } from '../stores/cart';

const route = useRoute();
const product = ref(null);
const quantity = ref(1);
const cart = useCartStore();

const fetchProduct = async () => {
  try {
    const { data } = await api.get(`/products/${route.params.id}`);
    product.value = data;
  } catch (error) {
    console.error(error);
  }
};

const addToCart = async () => {
  await cart.addToCart(product.value.id, quantity.value);
  alert('Produit ajouté au panier!');
};

onMounted(fetchProduct);
</script>

<style scoped>
.product-detail-container {
  padding: 4rem 2rem;
  display: flex;
  justify-content: center;
}

.product-detail {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 4rem;
  padding: 3rem;
  border-radius: 24px;
  max-width: 1000px;
  width: 100%;
}

.image-section {
  position: relative;
  border-radius: 16px;
  overflow: hidden;
  background: #1a1e23;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.image-section img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.5s ease;
}

.image-section:hover img {
  transform: scale(1.05);
}

.eco-badge {
  position: absolute;
  top: 1.5rem;
  left: 1.5rem;
  background: rgba(69, 162, 158, 0.9);
  color: #fff;
  padding: 0.5rem 1rem;
  border-radius: 30px;
  font-weight: 600;
  backdrop-filter: blur(4px);
  box-shadow: 0 4px 15px rgba(69, 162, 158, 0.3);
}

.info-section {
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.breadcrumbs {
  margin-bottom: 1rem;
  font-size: 0.9rem;
  color: #8c92a0;
}

.breadcrumbs a {
  color: var(--primary);
  text-decoration: none;
}

.breadcrumbs a:hover {
  text-decoration: underline;
}

.current {
  color: var(--text-main);
}

.info-section h1 {
  font-size: 2.5rem;
  margin-bottom: 1.5rem;
}

.description {
  font-size: 1.1rem;
  line-height: 1.7;
  color: #a0a6b5;
  margin-bottom: 2rem;
}

.price-stock {
  display: flex;
  align-items: center;
  gap: 2rem;
  margin-bottom: 2.5rem;
}

.price {
  font-size: 2.2rem;
  font-weight: 700;
  color: var(--primary);
  margin: 0;
}

.stock-badge {
  background: rgba(69, 162, 158, 0.2);
  color: var(--primary);
  padding: 0.5rem 1rem;
  border-radius: 8px;
  font-weight: 600;
  margin: 0;
}

.stock-badge.out {
  background: rgba(220, 53, 69, 0.2);
  color: #ff6b6b;
}

.actions {
  display: flex;
  gap: 1.5rem;
  align-items: stretch;
}

.quantity-wrapper {
  display: flex;
  align-items: center;
  background: rgba(31, 40, 51, 0.8);
  border: 1px solid var(--card-border);
  border-radius: 8px;
  overflow: hidden;
}

.qty-btn {
  background: transparent;
  border: none;
  color: var(--text-highlight);
  font-size: 1.2rem;
  width: 40px;
  height: 100%;
  cursor: pointer;
  transition: var(--transition);
}

.qty-btn:hover {
  background: rgba(102, 252, 241, 0.1);
  color: var(--primary);
}

.quantity-wrapper input {
  width: 50px;
  text-align: center;
  background: transparent;
  border: none;
  color: var(--text-highlight);
  font-size: 1.1rem;
  font-family: var(--font-family);
  font-weight: 600;
  outline: none;
}

.loading-state {
  padding: 4rem;
  text-align: center;
  border-radius: 16px;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 1.5rem;
}

.spinner {
  width: 40px;
  height: 40px;
  border: 4px solid rgba(102, 252, 241, 0.1);
  border-top-color: var(--primary);
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

@media (max-width: 900px) {
  .product-detail {
    grid-template-columns: 1fr;
    gap: 3rem;
    padding: 2rem;
  }
}
</style>