<template>
  <div class="home-container container">
    <div class="hero-section animate-fade-in">
      <div class="hero-content glass">
        <div class="badge">Boutique Écologique 🌱</div>
        <h1 class="title">
          Bienvenue sur <span class="gradient-text">EasyColoc</span>
        </h1>
        <p class="subtitle">
          Découvrez notre sélection de produits soigneusement choisis pour un mode de vie plus sain et respectueux de notre planète. Achetez malin, achetez vert.
        </p>
        <div class="actions">
          <router-link to="/produits" class="btn-primary">
            Voir les produits <span class="arrow">→</span>
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
</script>

<style scoped>
.home-container {
  display: flex;
  align-items: center;
  justify-content: center;
  flex: 1;
  min-height: 80vh;
}

.hero-section {
  width: 100%;
  max-width: 800px;
}

.hero-content {
  padding: 4rem;
  border-radius: 24px;
  text-align: center;
  position: relative;
  overflow: hidden;
}

.hero-content::before {
  content: '';
  position: absolute;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: radial-gradient(circle at center, rgba(102, 252, 241, 0.05) 0%, transparent 50%);
  pointer-events: none;
}

.badge {
  display: inline-block;
  padding: 0.5rem 1rem;
  background: rgba(69, 162, 158, 0.15);
  border: 1px solid var(--secondary);
  color: var(--primary);
  border-radius: 2rem;
  font-weight: 500;
  font-size: 0.9rem;
  margin-bottom: 1.5rem;
  box-shadow: 0 0 10px rgba(69, 162, 158, 0.1);
}

.title {
  font-size: 4.5rem;
  margin-bottom: 1.5rem;
  line-height: 1.1;
}

.subtitle {
  font-size: 1.2rem;
  color: #8c92a0;
  margin-bottom: 2.5rem;
  max-width: 600px;
  margin-inline: auto;
}

.actions {
  display: flex;
  justify-content: center;
}

.arrow {
  margin-left: 8px;
  transition: transform 0.3s ease;
}

.btn-primary:hover .arrow {
  transform: translateX(4px);
}

@media (max-width: 768px) {
  .hero-content {
    padding: 2.5rem;
  }
  .title {
    font-size: 3rem;
  }
}
</style>