<template>
  <div>
    <nav>
      <router-link to="/">EasyColoc</router-link> |
      <router-link to="/produits">Produits</router-link> |
      <router-link to="/login">Login</router-link>
    </nav>
    <router-view />
  </div>
</template>

<style>
body {
  margin: 0;
  font-family: Arial, sans-serif;
}
nav {
  padding: 1rem;
  background: #2ecc71;
}
nav a {
  color: white;
  margin: 0 0.5rem;
}
</style>