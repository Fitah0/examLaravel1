import React, { useEffect, useState } from 'react';
import axios from 'axios';

/* eslint-disable no-unused-vars */

function App() {
  // --- ÉTATS (STATES) ---
  const [view, setView] = useState('dashboard'); 
  const [garage, setGarage] = useState(null);
  const [historique, setHistorique] = useState([]);
  const [message, setMessage] = useState('');
  const [loading, setLoading] = useState(false);

  // Formulaires
  const [formData, setFormData] = useState({ nom: '', prix: '', duree_secondes: '' });
  const [editingItem, setEditingItem] = useState(null);
  const [regData, setRegData] = useState({ nom: '', email: '', password: '', role: 'Client' });

  const API_BASE = "http://localhost:8000";

  // --- CHARGEMENT DES DONNÉES ---
  const fetchData = async () => {
    try {
      const res = await axios.get(`${API_BASE}/garage/status`);
      setGarage(res.data);
      const resHist = await axios.get(`${API_BASE}/garage/historique`);
      setHistorique(resHist.data);
    } catch (err) {
      console.error("Erreur API", err);
    }
  };

  useEffect(() => { fetchData(); }, []);

  // --- ACTIONS ---

  // 1. Inscription
  const handleRegister = async (e) => {
    e.preventDefault();
    setLoading(true);
    try {
      await axios.post(`${API_BASE}/register`, regData);
      setMessage(`Compte ${regData.role} créé avec succès !`);
      await fetchData();
      setTimeout(() => { setView('dashboard'); setMessage(''); }, 2000);
    } catch (err) {
      alert("Erreur lors de l'inscription");
    } finally {
      setLoading(false);
    }
  };

  // 2. Création d'Intervention
  const handleCreate = async (e) => {
    e.preventDefault();
    setLoading(true);
    try {
      await axios.post(`${API_BASE}/garage/intervention`, formData);
      setMessage('Intervention ajoutée au catalogue !');
      setFormData({ nom: '', prix: '', duree_secondes: '' });
      await fetchData();
      setTimeout(() => { setView('dashboard'); setMessage(''); }, 1500);
    } catch (err) {
      alert("Erreur création");
    } finally {
      setLoading(false);
    }
  };

  // 3. Modification
  const ouvrirModification = (item) => {
    setEditingItem(item);
    setFormData({ nom: item.nom, prix: item.prix, duree_secondes: item.duree_secondes });
    setView('edit');
  };

  const handleUpdate = async (e) => {
    e.preventDefault();
    setLoading(true);
    try {
      await axios.put(`${API_BASE}/garage/intervention/${editingItem.id}`, formData);
      setMessage('Mise à jour réussie !');
      await fetchData();
      setTimeout(() => { setView('dashboard'); setMessage(''); }, 1500);
    } catch (err) {
      alert("Erreur modification");
    } finally {
      setLoading(false);
    }
  };

  // 4. Suppression
  const supprimerService = async (id) => {
    if (!window.confirm("Supprimer définitivement cet élément ?")) return;
    setLoading(true);
    try {
      await axios.delete(`${API_BASE}/garage/intervention/${id}`);
      setMessage('Élément supprimé');
      await fetchData();
      setTimeout(() => setMessage(''), 2000);
    } finally {
      setLoading(false);
    }
  };

  if (!garage) return <div style={styles.loading}>Chargement du système...</div>;

  return (
    <div style={styles.body}>
      {/* NAVBAR */}
      <nav style={styles.navbar}>
        <div style={styles.logo} onClick={() => setView('dashboard')}>🔧 GarageAdmin</div>
        <div style={styles.navLinks}>
          <button style={styles.btnSecondary} onClick={() => setView('register')}>S'inscrire</button>
          <button style={styles.btnCreate} onClick={() => setView('create')}>+ Nouvelle Intervention</button>
          <button style={styles.btnHistory} onClick={() => setView('history')}>Historique</button>
        </div>
      </nav>

      <div style={styles.container}>
        {message && <div style={styles.alert}>{message}</div>}

        {/* --- VUE : DASHBOARD --- */}
        {view === 'dashboard' && (
          <>
            <h1 style={styles.mainTitle}>Tableau de Bord</h1>
            <div style={styles.statsGrid}>
              <div style={styles.card}>
                <span style={styles.cardLabel}>VALEUR CATALOGUE</span>
                <div style={styles.cardValue}>{garage.catalogue.reduce((a, b) => a + parseFloat(b.prix), 0).toLocaleString()} Ar</div>
              </div>
              <div style={styles.card}>
                <span style={styles.cardLabel}>CLIENTS ACTIFS</span>
                <div style={styles.cardValue}>{garage.total_clients}</div>
              </div>
              <div style={styles.card}>
                <span style={styles.cardLabel}>OCCUPATION ATELIER</span>
                <div style={{...styles.cardValue, color: garage.stats.is_full ? '#ff4d4d' : '#55efc4'}}>
                  {garage.stats.occupation} / {garage.stats.capacite_max}
                </div>
              </div>
            </div>

            <div style={styles.tableSection}>
              <h3 style={styles.tableTitle}>Catalogue des Interventions</h3>
              <table style={styles.table}>
                <thead>
                  <tr><th>Nom</th><th>Prix</th><th>Durée</th><th>Actions</th></tr>
                </thead>
                <tbody>
                  {garage.catalogue.map(item => (
                    <tr key={item.id} style={styles.tr}>
                      <td>{item.nom}</td>
                      <td style={styles.priceCol}>{parseFloat(item.prix).toLocaleString()} Ar</td>
                      <td>{item.duree_secondes}s</td>
                      <td>
                        <button onClick={() => ouvrirModification(item)} style={styles.btnEdit}>Modifier</button>
                        <button onClick={() => supprimerService(item.id)} style={styles.btnDelete}>Supprimer</button>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </>
        )}

        {/* --- VUE : INSCRIPTION --- */}
        {view === 'register' && (
          <div style={styles.formContainer}>
            <h2 style={styles.formTitle}>Créer un nouveau compte</h2>
            <form onSubmit={handleRegister} style={styles.form}>
              <label style={styles.label}>Nom complet</label>
              <input style={styles.input} type="text" onChange={e => setRegData({...regData, nom: e.target.value})} required />
              
              <label style={styles.label}>Email professionnel</label>
              <input style={styles.input} type="email" onChange={e => setRegData({...regData, email: e.target.value})} required />
              
              <label style={styles.label}>Mot de passe</label>
              <input style={styles.input} type="password" onChange={e => setRegData({...regData, password: e.target.value})} required />
              
              <label style={styles.label}>Rôle système</label>
              <select style={styles.input} value={regData.role} onChange={e => setRegData({...regData, role: e.target.value})}>
                <option value="Client">Client (Standard)</option>
                <option value="garage">Garage (Administrateur)</option>
              </select>
              
              <button type="submit" disabled={loading} style={styles.btnSubmit}>
                {loading ? 'TRAITEMENT EN COURS...' : 'CONFIRMER L\'INSCRIPTION'}
              </button>
              <p onClick={() => setView('dashboard')} style={styles.backBtn}>← Annuler et retourner au bord</p>
            </form>
          </div>
        )}

        {/* --- VUE : CRÉATION --- */}
        {view === 'create' && (
          <div style={styles.formContainer}>
            <h2 style={styles.formTitle}>Ajouter au Catalogue</h2>
            <form onSubmit={handleCreate} style={styles.form}>
              <label style={styles.label}>Nom du service</label>
              <input style={styles.input} type="text" value={formData.nom} onChange={e => setFormData({...formData, nom: e.target.value})} required />
              <label style={styles.label}>Prix (Ar)</label>
              <input style={styles.input} type="number" value={formData.prix} onChange={e => setFormData({...formData, prix: e.target.value})} required />
              <label style={styles.label}>Durée estimée (s)</label>
              <input style={styles.input} type="number" value={formData.duree_secondes} onChange={e => setFormData({...formData, duree_secondes: e.target.value})} required />
              <button type="submit" style={styles.btnSubmit}>ENREGISTRER</button>
              <p onClick={() => setView('dashboard')} style={styles.backBtn}>← Retour</p>
            </form>
          </div>
        )}

        {/* --- VUE : MODIFICATION --- */}
        {view === 'edit' && (
          <div style={styles.formContainer}>
            <h2 style={styles.formTitle}>Mettre à jour : {editingItem?.nom}</h2>
            <form onSubmit={handleUpdate} style={styles.form}>
              <label style={styles.label}>Nom</label>
              <input style={styles.input} type="text" value={formData.nom} onChange={e => setFormData({...formData, nom: e.target.value})} />
              <label style={styles.label}>Prix (Ar)</label>
              <input style={styles.input} type="number" value={formData.prix} onChange={e => setFormData({...formData, prix: e.target.value})} />
              <button type="submit" style={{...styles.btnSubmit, backgroundColor: '#feca57', color: '#000'}}>APPLIQUER LES CHANGEMENTS</button>
              <p onClick={() => setView('dashboard')} style={styles.backBtn}>Annuler</p>
            </form>
          </div>
        )}

        {/* --- VUE : HISTORIQUE --- */}
        {view === 'history' && (
          <div style={styles.historyContainer}>
            <h2 style={styles.historyTitle}>Historique des Ventes</h2>
            <div style={styles.tableSection}>
              <table style={styles.table}>
                <thead><tr><th>Date</th><th>Client</th><th>Service</th><th>Prix</th></tr></thead>
                <tbody>
                  {historique.map(h => (
                    <tr key={h.id} style={styles.tr}>
                      <td>{new Date(h.created_at).toLocaleDateString()}</td>
                      <td>Client #{h.user_id}</td>
                      <td>{h.intervention?.nom}</td>
                      <td style={styles.priceCol}>{parseFloat(h.prix_applique).toLocaleString()} Ar</td>
                    </tr>
                  ))}
                </tbody>
              </table>
              <p onClick={() => setView('dashboard')} style={styles.backBtn}>← Retour au tableau de bord</p>
            </div>
          </div>
        )}
      </div>
    </div>
  );
}

// --- DESIGN CSS ---
const styles = {
  body: { backgroundColor: '#0f172a', color: '#f8fafc', minHeight: '100vh', fontFamily: 'system-ui, sans-serif' },
  loading: { height: '100vh', display: 'flex', justifyContent: 'center', alignItems: 'center', fontSize: '20px' },
  navbar: { display: 'flex', justifyContent: 'space-between', padding: '20px 60px', backgroundColor: '#1e293b', alignItems: 'center', borderBottom: '1px solid #334155' },
  logo: { fontSize: '24px', fontWeight: 'bold', color: '#818cf8', cursor: 'pointer' },
  navLinks: { display: 'flex', gap: '15px' },
  btnCreate: { backgroundColor: '#4f46e5', color: 'white', border: 'none', padding: '10px 20px', borderRadius: '8px', cursor: 'pointer', fontWeight: '600' },
  btnHistory: { backgroundColor: '#7c3aed', color: 'white', border: 'none', padding: '10px 20px', borderRadius: '8px', cursor: 'pointer', fontWeight: '600' },
  btnSecondary: { backgroundColor: 'transparent', color: '#94a3b8', border: '1px solid #475569', padding: '10px 20px', borderRadius: '8px', cursor: 'pointer' },
  container: { padding: '40px 10%' },
  mainTitle: { textAlign: 'center', fontSize: '36px', marginBottom: '40px', fontWeight: '800' },
  statsGrid: { display: 'flex', justifyContent: 'center', gap: '25px', marginBottom: '50px' },
  card: { backgroundColor: '#1e293b', padding: '30px', borderRadius: '20px', width: '250px', textAlign: 'center', border: '1px solid #334155', boxShadow: '0 10px 15px -3px rgba(0,0,0,0.1)' },
  cardLabel: { fontSize: '12px', color: '#94a3b8', fontWeight: 'bold', textTransform: 'uppercase', letterSpacing: '1px' },
  cardValue: { fontSize: '28px', fontWeight: 'bold', color: '#2dd4bf', marginTop: '10px' },
  tableSection: { backgroundColor: '#1e293b', padding: '30px', borderRadius: '20px', border: '1px solid #334155' },
  tableTitle: { marginBottom: '20px', fontSize: '18px', color: '#94a3b8' },
  table: { width: '100%', borderCollapse: 'collapse' },
  tr: { borderBottom: '1px solid #334155', height: '60px' },
  priceCol: { color: '#2dd4bf', fontWeight: 'bold' },
  btnEdit: { color: '#fbbf24', background: 'none', border: 'none', marginRight: '20px', cursor: 'pointer', fontWeight: 'bold' },
  btnDelete: { color: '#ef4444', background: 'none', border: 'none', cursor: 'pointer', fontWeight: 'bold' },
  formContainer: { maxWidth: '500px', margin: '0 auto', backgroundColor: '#1e293b', padding: '45px', borderRadius: '25px', border: '1px solid #334155' },
  formTitle: { textAlign: 'center', marginBottom: '30px', color: '#818cf8' },
  form: { display: 'flex', flexDirection: 'column' },
  label: { marginBottom: '8px', fontSize: '14px', color: '#94a3b8' },
  input: { backgroundColor: '#0f172a', border: '1px solid #334155', padding: '14px', borderRadius: '10px', color: 'white', marginBottom: '20px' },
  btnSubmit: { backgroundColor: '#6366f1', color: 'white', border: 'none', padding: '16px', borderRadius: '12px', cursor: 'pointer', fontWeight: 'bold', fontSize: '15px' },
  backBtn: { textAlign: 'center', color: '#94a3b8', cursor: 'pointer', marginTop: '20px', fontSize: '14px' },
  alert: { backgroundColor: '#064e3b', color: '#34d399', padding: '15px', borderRadius: '10px', marginBottom: '25px', textAlign: 'center', border: '1px solid #065f46' },
  historyTitle: { textAlign: 'center', marginBottom: '30px' }
};

export default App;