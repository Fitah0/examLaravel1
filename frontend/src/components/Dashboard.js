import React from 'react';

const Dashboard = ({ garage, historique, setView, supprimerService, ouvrirModification }) => {
  return (
    <div style={{animation: 'fadeIn 0.5s ease'}}>
      <div style={styles.grid}>
        <div className="glass" style={styles.statBox}>
          <p style={styles.label}>ÉTAT DE L'ATELIER</p>
          <h2 style={{color: garage.stats.is_full ? '#ff7675' : '#55efc4'}}>
            {garage.stats.occupation} / {garage.stats.capacite_max}
          </h2>
        </div>
        <div className="glass" style={styles.statBox}>
          <p style={styles.label}>TOTAL CATALOGUE</p>
          <h2 style={{color: '#fdcb6e'}}>{garage.catalogue.reduce((a, b) => a + parseFloat(b.prix), 0).toLocaleString()} Ar</h2>
        </div>
      </div>

      <div className="glass" style={{padding:'25px', marginTop:'40px'}}>
        <h3>Interventions (Madagascar)</h3>
        <table style={styles.table}>
          <thead>
            <tr style={{textAlign:'left', color:'#b2bec3'}}>
              <th>Désignation</th><th>Prix</th><th>Actions</th>
            </tr>
          </thead>
          <tbody>
            {garage.catalogue.map(item => (
              <tr key={item.id} style={styles.tr}>
                <td>{item.nom}</td>
                <td style={{color:'#55efc4'}}>{parseFloat(item.prix).toLocaleString()} Ar</td>
                <td>
                  <button onClick={() => ouvrirModification(item)} style={{color:'#feca57', background:'none', border:'none', cursor:'pointer'}}>Modifier</button>
                  <button onClick={() => supprimerService(item.id)} style={{color:'#ff7675', background:'none', border:'none', cursor:'pointer', marginLeft:'10px'}}>Supprimer</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
};

const styles = {
  grid: { display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '20px' },
  statBox: { padding: '30px', textAlign: 'center' },
  label: { fontSize: '11px', color: '#b2bec3', fontWeight: 'bold' },
  table: { width: '100%', borderCollapse: 'collapse', marginTop:'20px' },
  tr: { borderBottom: '1px solid #1e1e3f', height:'50px' }
};

export default Dashboard;