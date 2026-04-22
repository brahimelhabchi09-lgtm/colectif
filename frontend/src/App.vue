<template>
  <div id="app">
    <nav class="navbar glass">
      <div class="nav-container">
        <div class="logo">
          <span class="gradient-text">EasyColoc</span>
        </div>
        <div class="nav-links">
          <router-link to="/" exact-active-class="active">Accueil</router-link>
          <router-link to="/produits" exact-active-class="active">Produits</router-link>
          <router-link to="/login" exact-active-class="active" class="btn-login">Connexion</router-link>
        </div>
      </div>
    </nav>
    <main class="main-content">
      <router-view v-slot="{ Component }">
        <transition name="fade" mode="out-in">
          <component :is="Component" />
        </transition>
      </router-view>
    </main>
  </div>
</template>

<style scoped>
.navbar {
  position: sticky;
  top: 0;
  z-index: 100;
  width: 100%;
  border-bottom: 1px solid var(--card-border);
  border-right: none;
  border-left: none;
  border-top: none;
  border-radius: 0;
}

.nav-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 1rem 2rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.logo {
  font-size: 1.8rem;
  font-weight: 700;
  letter-spacing: 1px;
}

.nav-links {
  display: flex;
  gap: 2rem;
  align-items: center;
}

.nav-links a {
  color: var(--text-main);
  text-decoration: none;
  font-weight: 500;
  font-size: 1.1rem;
  transition: var(--transition);
  position: relative;
}

.nav-links a:not(.btn-login)::after {
  content: '';
  position: absolute;
  width: 0;
  height: 2px;
  bottom: -4px;
  left: 0;
  background-color: var(--primary);
  transition: var(--transition);
}

.nav-links a:not(.btn-login):hover::after,
.nav-links a.active:not(.btn-login)::after {
  width: 100%;
}

.nav-links a:hover,
.nav-links a.active {
  color: var(--primary);
}

.btn-login {
  background: rgba(102, 252, 241, 0.1);
  border: 1px solid var(--primary);
  padding: 0.5rem 1.5rem;
  border-radius: 8px;
  color: var(--primary);
}

.btn-login:hover,
.btn-login.active {
  background: var(--primary);
  color: var(--bg-color) !important;
  box-shadow: 0 4px 15px var(--primary-glow);
}

.main-content {
  flex: 1;
  display: flex;
  flex-direction: column;
}

/* Page Transitions */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>