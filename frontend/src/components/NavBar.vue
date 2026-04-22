<template>
  <nav class="navbar">
    <router-link to="/">EasyColoc</router-link>
    <div class="links">
      <router-link to="/produits">Produits</router-link>
      <router-link v-if="auth.isAuthenticated" to="/panier">
        Panier
        <span v-if="cart.itemCount > 0" class="badge">{{ cart.itemCount }}</span>
      </router-link>
      <router-link v-if="auth.isAuthenticated && auth.isAdmin" to="/admin">Admin</router-link>
      <router-link v-if="auth.isAuthenticated" to="/profil">Profil</router-link>
      <router-link v-if="!auth.isAuthenticated" to="/login">Connexion</router-link>
    </div>
  </nav>
</template>

<script setup>
import { useAuthStore } from '../stores/auth';
import { useCartStore } from '../stores/cart';

const auth = useAuthStore();
const cart = useCartStore();
</script>

<style scoped>
.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 2rem;
  background: #2ecc71;
}
.navbar a {
  color: white;
  text-decoration: none;
  margin-left: 1rem;
}
.badge {
  display: inline-block;
  padding: 0.25rem 0.5rem;
  background: white;
  color: #2ecc71;
  border-radius: 50%;
  font-size: 0.75rem;
  margin-left: 0.25rem;
}
</style>