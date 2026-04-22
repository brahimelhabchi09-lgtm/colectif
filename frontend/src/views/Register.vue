<template>
  <div class="auth-form">
    <h2>Inscription</h2>
    <form @submit.prevent="handleRegister">
      <div class="form-group">
        <label>Nom</label>
        <input v-model="name" type="text" required />
      </div>
      <div class="form-group">
        <label>Email</label>
        <input v-model="email" type="email" required />
      </div>
      <div class="form-group">
        <label>Mot de passe</label>
        <input v-model="password" type="password" required />
      </div>
      <div class="form-group">
        <label>Confirmer le mot de passe</label>
        <input v-model="passwordConfirmation" type="password" required />
      </div>
      <button type="submit" :disabled="loading">
        {{ loading ? 'Inscription...' : "S'inscrire" }}
      </button>
      <p v-if="error" class="error">{{ error }}</p>
    </form>
    <p>Déjà un compte? <router-link to="/login">Se connecter</router-link></p>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const name = ref('');
const email = ref('');
const password = ref('');
const passwordConfirmation = ref('');
const loading = ref(false);
const error = ref('');
const router = useRouter();
const auth = useAuthStore();

const handleRegister = async () => {
  if (password.value !== passwordConfirmation.value) {
    error.value = 'Les mots de passe ne correspondent pas';
    return;
  }
  loading.value = true;
  error.value = '';
  try {
    await auth.register(name.value, email.value, password.value);
    router.push('/');
  } catch (e) {
    error.value = e.response?.data?.message || 'Erreur d\'inscription';
  } finally {
    loading.value = false;
  }
};
</script>

<style scoped>
.auth-form {
  max-width: 400px;
  margin: 2rem auto;
  padding: 2rem;
}
.form-group {
  margin-bottom: 1rem;
}
.form-group label {
  display: block;
  margin-bottom: 0.5rem;
}
.form-group input {
  width: 100%;
  padding: 0.5rem;
  border: 1px solid #ddd;
  border-radius: 4px;
}
button {
  width: 100%;
  padding: 0.75rem;
  background: #2ecc71;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}
button:disabled {
  opacity: 0.6;
}
.error {
  color: red;
  margin-top: 1rem;
}
</style>