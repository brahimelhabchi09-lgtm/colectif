<template>
  <div class="cart">
    <h1>Mon panier</h1>
    <div v-if="items.length === 0">Votre panier est vide</div>
    <div v-else>
      <div v-for="item in items" :key="item.id" class="cart-item">
        <img :src="item.product?.image || '/placeholder.png'" :alt="item.product?.name" />
        <div class="item-info">
          <h3>{{ item.product?.name }}</h3>
          <p>{{ item.product?.price }} €</p>
        </div>
        <div class="quantity">
          <button @click="updateQty(item.id, item.quantity - 1)">-</button>
          <span>{{ item.quantity }}</span>
          <button @click="updateQty(item.id, item.quantity + 1)">+</button>
        </div>
        <button @click="remove(item.id)" class="remove">Supprimer</button>
      </div>
      <div class="total">
        <strong>Total: {{ total }} €</strong>
      </div>
      <router-link to="/commande" class="btn">Passer la commande</router-link>
    </div>
  </div>
</template>

<script setup>
import { storeToRefs } from 'pinia';
import { onMounted } from 'vue';
import { useCartStore } from '../stores/cart';

const cart = useCartStore();
const { items } = storeToRefs(cart);
const { total } = storeToRefs(cart);

const updateQty = async (id, qty) => {
  if (qty < 1) {
    await cart.removeFromCart(id);
  } else {
    await cart.updateQuantity(id, qty);
  }
};

const remove = async (id) => {
  await cart.removeFromCart(id);
};

onMounted(() => {
  cart.fetchCart();
});
</script>

<style scoped>
.cart {
  padding: 2rem;
  max-width: 800px;
  margin: 0 auto;
}
.cart-item {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1rem;
  border: 1px solid #ddd;
  border-radius: 8px;
  margin-bottom: 1rem;
}
.cart-item img {
  width: 80px;
  height: 80px;
  object-fit: cover;
}
.item-info {
  flex: 1;
}
.quantity {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}
.quantity button {
  width: 30px;
  height: 30px;
  border: 1px solid #ddd;
  background: white;
  cursor: pointer;
}
.remove {
  padding: 0.5rem;
  background: #e74c3c;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}
.total {
  text-align: right;
  font-size: 1.25rem;
  margin: 1rem 0;
}
.btn {
  display: inline-block;
  padding: 1rem 2rem;
  background: #2ecc71;
  color: white;
  text-decoration: none;
  border-radius: 4px;
}
</style>