<template>
  <div class="admin">
    <h1>Administration</h1>
    <div class="tabs">
      <button @click="tab = 'products'" :class="{ active: tab === 'products' }">Produits</button>
      <button @click="tab = 'categories'" :class="{ active: tab === 'categories' }">Catégories</button>
      <button @click="tab = 'orders'" :class="{ active: tab === 'orders' }">Commandes</button>
    </div>

    <div v-if="tab === 'products'" class="panel">
      <h2>Produits</h2>
      <form @submit.prevent="saveProduct" class="form">
        <input v-model="productForm.name" placeholder="Nom" required />
        <textarea v-model="productForm.description" placeholder="Description" required></textarea>
        <input v-model.number="productForm.price" type="number" step="0.01" placeholder="Prix" required />
        <input v-model.number="productForm.stock" type="number" placeholder="Stock" required />
        <input v-model="productForm.image" placeholder="URL de l'image" />
        <select v-model="productForm.category_id" required>
          <option value="">Sélectionner une catégorie</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
        </select>
        <label class="checkbox">
          <input type="checkbox" v-model="productForm.is_eco_friendly" />
          Écologique
        </label>
        <button type="submit">{{ editingProduct ? 'Modifier' : 'Créer' }}</button>
      </form>
      <table>
        <thead>
          <tr>
            <th>Nom</th>
            <th>Prix</th>
            <th>Stock</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="p in products" :key="p.id">
            <td>{{ p.name }}</td>
            <td>{{ p.price }} €</td>
            <td>{{ p.stock }}</td>
            <td>
              <button @click="editProduct(p)">Éditer</button>
              <button @click="deleteProduct(p.id)" class="danger">Supprimer</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="tab === 'categories'" class="panel">
      <h2>Catégories</h2>
      <form @submit.prevent="saveCategory" class="form">
        <input v-model="categoryForm.name" placeholder="Nom" required />
        <textarea v-model="categoryForm.description" placeholder="Description"></textarea>
        <input v-model="categoryForm.image" placeholder="URL de l'image" />
        <button type="submit">{{ editingCategory ? 'Modifier' : 'Créer' }}</button>
      </form>
      <ul>
        <li v-for="cat in categories" :key="cat.id">
          {{ cat.name }}
          <button @click="editCategory(cat)">Éditer</button>
          <button @click="deleteCategory(cat.id)" class="danger">Supprimer</button>
        </li>
      </ul>
    </div>

    <div v-if="tab === 'orders'" class="panel">
      <h2>Commandes</h2>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Total</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="order in orders" :key="order.id">
            <td>#{{ order.id }}</td>
            <td>{{ order.total }} €</td>
            <td>{{ order.status }}</td>
            <td>
              <select :value="order.status" @change="updateOrderStatus(order.id, $event.target.value)">
                <option value="pending">pending</option>
                <option value="processing">processing</option>
                <option value="shipped">shipped</option>
                <option value="delivered">delivered</option>
                <option value="cancelled">cancelled</option>
              </select>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '../services/api';

const tab = ref('products');
const products = ref([]);
const categories = ref([]);
const orders = ref([]);
const editingProduct = ref(null);
const editingCategory = ref(null);

const productForm = ref({ name: '', description: '', price: '', stock: '', category_id: '', image: '', is_eco_friendly: true });
const categoryForm = ref({ name: '', description: '', image: '' });

const fetchData = async () => {
  const [p, c, o] = await Promise.all([
    api.get('/products'),
    api.get('/categories'),
    api.get('/orders'),
  ]);
  products.value = p.data.data;
  categories.value = c.data;
  orders.value = o.data.data;
};

const saveProduct = async () => {
  if (editingProduct.value) {
    await api.put(`/products/${editingProduct.value}`, productForm.value);
  } else {
    await api.post('/products', productForm.value);
  }
  productForm.value = { name: '', description: '', price: '', stock: '', category_id: '' };
  editingProduct.value = null;
  await fetchData();
};

const editProduct = (p) => {
  editingProduct.value = p.id;
  productForm.value = { ...p, is_eco_friendly: p.is_eco_friendly ?? true };
};

const deleteProduct = async (id) => {
  if (confirm('Supprimer ce produit?')) {
    await api.delete(`/products/${id}`);
    await fetchData();
  }
};

const saveCategory = async () => {
  if (editingCategory.value) {
    await api.put(`/categories/${editingCategory.value}`, categoryForm.value);
  } else {
    await api.post('/categories', categoryForm.value);
  }
  categoryForm.value = { name: '' };
  editingCategory.value = null;
  await fetchData();
};

const editCategory = (c) => {
  editingCategory.value = c.id;
  categoryForm.value = { name: c.name };
};

const deleteCategory = async (id) => {
  if (confirm('Supprimer cette catégorie?')) {
    await api.delete(`/categories/${id}`);
    await fetchData();
  }
};

const updateOrderStatus = async (id, status) => {
  await api.put(`/orders/${id}`, { status });
  await fetchData();
};

onMounted(fetchData);
</script>

<style scoped>
.admin {
  padding: 2rem;
}
.tabs {
  display: flex;
  gap: 1rem;
  margin-bottom: 2rem;
}
.tabs button {
  padding: 0.75rem 1.5rem;
  border: 1px solid #ddd;
  background: white;
  cursor: pointer;
}
.tabs button.active {
  background: #2ecc71;
  color: white;
}
.form {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  max-width: 400px;
  margin-bottom: 2rem;
}
.form input,
.form textarea,
.form select {
  padding: 0.5rem;
  border: 1px solid #ddd;
  border-radius: 4px;
}
.checkbox {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}
.checkbox input {
  width: auto;
}
.form button {
  padding: 0.75rem;
  background: #2ecc71;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}
table {
  width: 100%;
  border-collapse: collapse;
}
th,
td {
  padding: 0.75rem;
  border: 1px solid #ddd;
  text-align: left;
}
.danger {
  background: #e74c3c;
  color: white;
  border: none;
  padding: 0.5rem;
  border-radius: 4px;
  cursor: pointer;
}
ul {
  list-style: none;
  padding: 0;
}
li {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.5rem;
  border: 1px solid #ddd;
  margin-bottom: 0.5rem;
}
</style>