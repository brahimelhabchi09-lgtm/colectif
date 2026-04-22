<template>
  <div class="home">
    <h1>Bienvenue sur EasyColoc</h1>
    <p>Votre boutique écologique</p>
    <router-link to="/produits" class="btn">Voir les produits</router-link>
  </div>
</template>

<script setup>
</script>

<style scoped>
.home {
  text-align: center;
  padding: 2rem;
}
.btn {
  display: inline-block;
  padding: 1rem 2rem;
  background: #2ecc71;
  color: white;
  text-decoration: none;
  border-radius: 4px;
  margin-top: 1rem;
}
</style>