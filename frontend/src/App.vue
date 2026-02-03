<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';

// --- ÉTATS (STATES) ---
const view = ref('dashboard');
const garage = ref(null);
const historique = ref([]);
const message = ref('');
const loading = ref(false);

const API_BASE = "http://localhost:8000";

// Formulaires
const formData = ref({ nom: '', prix: '', duree_secondes: '' });
const regData = ref({ nom: '', email: '', password: '', role: 'Client' });
const editingItem = ref(null);

// --- CHARGEMENT DES DONNÉES ---
const fetchData = async () => {
  try {
    const res = await axios.get(`${API_BASE}/garage/status`);
    garage.value = res.data;
    const resHist = await axios.get(`${API_BASE}/garage/historique`);
    historique.value = resHist.data;
  } catch (err) {
    console.error("Erreur Backend", err);
  }
};

onMounted(fetchData);

// --- CALCULS ---
const totalCatalogue = computed(() => {
  if (!garage.value) return 0;
  return garage.value.catalogue.reduce((a, b) => a + parseFloat(b.prix), 0);
});

// --- ACTIONS ---
const handleRegister = async () => {
  loading.value = true;
  try {
    await axios.post(`${API_BASE}/register`, regData.value);
    message.value = "Inscription réussie !";
    fetchData();
    setTimeout(() => { view.value = 'dashboard'; message.value = ''; }, 2000);
  } catch (err) {
    alert("Erreur Inscription");
  } finally { loading.value = false; }
};

const handleCreate = async () => {
  try {
    await axios.post(`${API_BASE}/garage/intervention`, formData.value);
    message.value = "Service ajouté !";
    fetchData();
    formData.value = { nom: '', prix: '', duree_secondes: '' };
    setTimeout(() => { view.value = 'dashboard'; message.value = ''; }, 1500);
  } catch (err) { alert("Erreur Création"); }
};

const openEdit = (item) => {
  editingItem.value = item;
  formData.value = { ...item };
  view.value = 'edit';
};

const handleUpdate = async () => {
  try {
    await axios.put(`${API_BASE}/garage/intervention/${editingItem.value.id}`, formData.value);
    message.value = "Mis à jour !";
    fetchData();
    setTimeout(() => { view.value = 'dashboard'; message.value = ''; }, 1500);
  } catch (err) { alert("Erreur Update"); }
};

const deleteItem = async (id) => {
  if (!confirm("Supprimer ?")) return;
  await axios.delete(`${API_BASE}/garage/intervention/${id}`);
  fetchData();
};
</script>

<template>
  <div class="app-container">
    <nav class="navbar">
      <div class="logo" @click="view = 'dashboard'">🔧 GarageVue</div>
      <div class="nav-links">
        <button class="btn-secondary" @click="view = 'register'">Inscription</button>
        <button class="btn-primary" @click="view = 'create'">+ Nouveau</button>
        <button class="btn-history" @click="view = 'history'">Historique</button>
      </div>
    </nav>

    <div class="content">
      <div v-if="message" class="alert">{{ message }}</div>

      <div v-if="view === 'dashboard' && garage">
        <div class="stats-grid">
          <div class="card"><span>VALEUR</span><div class="value">{{ totalCatalogue.toLocaleString() }} Ar</div></div>
          <div class="card"><span>CLIENTS</span><div class="value">{{ garage.total_clients }}</div></div>
          <div class="card">
            <span>ATELIER</span>
            <div class="value" :style="{color: garage.stats.is_full ? '#ff4d4d' : '#2dd4bf'}">
              {{ garage.stats.occupation }}/2
            </div>
          </div>
        </div>

        <div class="table-section">
          <table>
            <thead>
              <tr><th>Service</th><th>Prix</th><th style="text-align: right">Actions</th></tr>
            </thead>
            <tbody>
              <tr v-for="item in garage.catalogue" :key="item.id">
                <td>{{ item.nom }}</td>
                <td class="price">{{ parseFloat(item.prix).toLocaleString() }} Ar</td>
                <td style="text-align: right">
                  <button class="btn-edit" @click="openEdit(item)">Modifier</button>
                  <button class="btn-delete" @click="deleteItem(item.id)">Supprimer</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div v-if="view === 'register'" class="form-card">
        <h2>Créer un compte</h2>
        <form @submit.prevent="handleRegister">
          <input v-model="regData.nom" placeholder="Nom complet" required />
          <input v-model="regData.email" type="email" placeholder="Email" required />
          <input v-model="regData.password" type="password" placeholder="Mot de passe" required />
          <select v-model="regData.role">
            <option value="Client">Client</option>
            <option value="garage">Garage (Admin)</option>
          </select>
          <button class="btn-submit" :disabled="loading">{{ loading ? 'Enregistrement...' : 'S\'INSCRIRE' }}</button>
        </form>
      </div>

      <div v-if="view === 'create'" class="form-card">
        <h2>Nouveau Service</h2>
        <form @submit.prevent="handleCreate">
          <input v-model="formData.nom" placeholder="Nom du service" />
          <input v-model="formData.prix" type="number" placeholder="Prix" />
          <button class="btn-submit">ENREGISTRER</button>
        </form>
      </div>
    </div>
  </div>
</template>

<style scoped>
.app-container { background-color: #0f172a; color: white; min-height: 100vh; font-family: sans-serif; }
.navbar { display: flex; justify-content: space-between; padding: 20px 50px; background: #1e293b; align-items: center; }
.logo { font-size: 22px; font-weight: bold; color: #818cf8; cursor: pointer; }
.nav-links { display: flex; gap: 10px; }
.content { padding: 40px; }
.stats-grid { display: flex; gap: 20px; justify-content: center; margin-bottom: 40px; }
.card { background: #1e293b; padding: 20px; border-radius: 12px; width: 200px; text-align: center; border: 1px solid #334155; }
.value { font-size: 24px; font-weight: bold; color: #2dd4bf; margin-top: 10px; }
.table-section { background: #1e293b; padding: 20px; border-radius: 12px; }
table { width: 100%; border-collapse: collapse; }
th { color: #94a3b8; padding: 12px; text-align: left; border-bottom: 2px solid #334155; }
td { padding: 12px; border-bottom: 1px solid #334155; }
.price { color: #2dd4bf; font-weight: bold; }
.btn-primary { background: #6366f1; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
.btn-secondary { background: none; border: 1px solid #475569; color: #94a3b8; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
.btn-edit { color: #fbbf24; background: none; border: none; cursor: pointer; font-weight: bold; }
.btn-delete { color: #ef4444; background: none; border: none; cursor: pointer; font-weight: bold; }
.form-card { max-width: 400px; margin: 0 auto; background: #1e293b; padding: 30px; border-radius: 15px; }
form { display: flex; flexDirection: column; gap: 15px; }
input, select { padding: 12px; border-radius: 8px; border: 1px solid #334155; background: #0f172a; color: white; width: 100%; }
.btn-submit { padding: 15px; background: #6366f1; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; }
.alert { background: #064e3b; color: #34d399; padding: 15px; border-radius: 10px; margin-bottom: 20px; text-align: center; }
</style>