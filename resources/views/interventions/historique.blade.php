<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des Ventes</title>
    @vite(['resources/css/register.css', 'resources/js/app.js'])
    <style>
        /* On réutilise ton style dark/glass */
        body { background-color: #0f172a; color: white; padding: 40px; font-family: sans-serif; }
        .container { max-width: 1000px; margin: 0 auto; }
        .glass-card { 
            background: rgba(255, 255, 255, 0.05); 
            backdrop-filter: blur(10px); 
            padding: 25px; 
            border-radius: 20px; 
            border: 1px solid rgba(255,255,255,0.1); 
        }
        .total-box { font-size: 1.5rem; color: #4ade80; margin-bottom: 20px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; color: #94a3b8; padding: 12px; border-bottom: 2px solid #334155; }
        td { padding: 12px; border-bottom: 1px solid #1e293b; }
        .badge { background: #818cf8; padding: 4px 10px; border-radius: 10px; font-size: 0.8rem; }
        .btn-back { color: #818cf8; text-decoration: none; display: inline-block; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('interventions.index') }}" class="btn-back">← Retour au Catalogue</a>
        
        <div class="glass-card">
            <h2>Historique des Réparations</h2>
            <div class="total-box">
                Chiffre d'Affaires Total : {{ number_format($chiffreAffaire, 0, ',', ' ') }} Ar
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Client</th>
                        <th>Intervention</th>
                        <th>Prix Encaissé</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reparations as $reparation)
                        <tr>
                            <td>{{ $reparation->created_at->format('d/m/Y H:i') }}</td>
                            <td><span class="badge">{{ $reparation->user->name }}</span></td>
                            <td>{{ $reparation->intervention->nom }}</td>
                            <td style="color: #4ade80;">{{ number_format($reparation->prix_applique, 0, ',', ' ') }} Ar</td>
<td>
    @if($reparation->statut == 'en_cours')
        <form action="{{ route('reparations.terminer', $reparation->id) }}" method="POST">
            @csrf
            <button type="submit" style="background: #4ade80; color: #0f172a; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer; font-weight: bold;">
                ✓ Terminer
            </button>
        </form>
    @else
        <span style="color: #94a3b8;">✅ Terminée</span>
    @endif
</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 30px; color: #94a3b8;">Aucune vente enregistrée pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>