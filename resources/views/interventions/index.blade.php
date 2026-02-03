<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Garage | Interventions</title>
    @vite(['resources/css/register.css', 'resources/js/app.js'])
    <style>
        /* 1. Correction Globale pour le Scroll */
        html, body {
            margin: 0;
            padding: 0;
            display: block; /* Important : enlève le flex du body */
            height: auto !important; /* Permet au body de grandir avec le contenu */
            min-height: 100vh;
            background-color: #0f172a;
            overflow-y: auto !important; /* Force le scroll vertical */
        }

        /* 2. Navbar Horizontale Fixe en haut */
        nav {
            width: 100%;
            position: fixed; /* Reste en haut au scroll */
            top: 0;
            left: 0;
            background: var(--glass);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            box-sizing: border-box;
            z-index: 1000;
        }

        /* 3. Ajustement du contenu pour ne pas être caché sous la nav */
        .main-content { 
            padding: 120px 40px 40px 40px; /* 120px en haut pour laisser la place à la nav */
            max-width: 1000px; 
            margin: 0 auto; 
        }

        .nav-logo { font-weight: bold; font-size: 1.5rem; color: #818cf8; }
        .nav-links a {
            color: white;
            text-decoration: none;
            background: var(--primary);
            padding: 8px 16px;
            border-radius: 8px;
            transition: 0.3s;
        }
        .nav-links a:hover { filter: brightness(1.2); transform: scale(1.05); }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }
        .stat-card h3 { margin: 0; font-size: 0.85rem; color: #94a3b8; text-transform: uppercase; }
        .stat-card .value { font-size: 1.8rem; font-weight: bold; margin: 10px 0; }
        .text-green { color: #4ade80; }
        .text-blue { color: #818cf8; }
        .text-danger { color: #f87171; }
        .status-badge { font-size: 0.8rem; padding: 4px 12px; border-radius: 20px; background: rgba(255,255,255,0.1); color: #94a3b8; }

        /* Table container */
        .table-container {
            background: var(--glass);
            border-radius: 20px;
            padding: 20px;
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            overflow-x: auto; /* Scroll horizontal si tableau trop large */
        }
        table { width: 100%; border-collapse: collapse; color: white; }
        th { text-align: left; padding: 15px; border-bottom: 2px solid #334155; color: #94a3b8; }
        td { padding: 15px; border-bottom: 1px solid #1e293b; }
        
        .btn-edit { color: #fbbf24; text-decoration: none; margin-right: 15px; font-weight: bold; }
        .btn-delete { color: #f87171; background: none; border: none; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="blob"></div>
    
    <nav>
        <div class="nav-logo">🔧 GarageAdmin</div>
        <div class="nav-links">
            <a href="{{ route('interventions.create') }}">+ Créer une intervention</a>
            <a href="{{ route('interventions.historique') }}"> Historique</a>
                    </div>
    </nav>

    <div class="main-content">
        <h2 style="margin-bottom: 25px; color: white;">Tableau de Bord</h2>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Catalogue</h3>
                <div class="value text-green">{{ number_format($montantTotal, 0, ',', ' ') }} Ar</div>
                <span class="status-badge">Valeur cumulée</span>
            </div>

            <div class="stat-card">
                <h3>Clients Inscrits</h3>
                <div class="value text-blue">{{ $nombreClients }}</div>
                <span class="status-badge">Hors staff garage</span>
            </div>

            <div class="stat-card">
                <h3>État de l'Atelier</h3>
                <div class="value {{ $placesLibres > 0 ? 'text-green' : 'text-danger' }}">
                    {{ $enCours }} / {{ $capaciteMax }}
                </div>
                <span class="status-badge">
                    {{ $placesLibres > 0 ? "Disponible ($placesLibres places)" : "COMPLET" }}
                </span>
            </div>
        </div>

        @if(session('success'))
            <div style="background: rgba(34, 197, 94, 0.2); color: #4ade80; padding: 15px; border-radius: 10px; margin-bottom: 20px; border: 1px solid rgba(34, 197, 94, 0.3);">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-container">
            <h3 style="color: #94a3b8; margin-bottom: 15px; font-size: 1rem;">Liste des Interventions</h3>
            @if($interventions->isEmpty())
                <p style="color:white; text-align:center; padding: 20px;">Aucune intervention disponible.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Prix (Ar)</th>
                            <th>Durée</th>
                            <th>Actions</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($interventions as $intervention)
                        <tr>
                            <td>{{ $intervention->nom }}</td>
                            <td style="font-weight: bold; color: #4ade80;">{{ number_format($intervention->prix, 2, ',', ' ') }}</td>
                            <td>{{ $intervention->duree_secondes }}s</td>
                            <td>
                                <div style="display: flex; align-items: center;">
                                    <a href="{{ route('interventions.edit', $intervention->id) }}" class="btn-edit">Modifier</a>
                                    <form action="{{ route('interventions.destroy', $intervention->id) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-delete">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                            <td>
    <form action="{{ route('interventions.toggle', $intervention->id) }}" method="POST">
        @csrf
        <button type="submit" style="background:none; border:none; cursor:pointer;">
            @if($intervention->is_active)
                <span style="color: #4ade80;">● Disponible</span>
            @else
                <span style="color: #f87171;">○ Non disponible</span>
            @endif
        </button>
    </form>
</form>
</td>
</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</body>
</html>