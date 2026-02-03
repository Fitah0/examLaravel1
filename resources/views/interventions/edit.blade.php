<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier l'intervention | Garage</title>
    @vite(['resources/css/register.css', 'resources/js/app.js'])
</head>
<body>
    <div class="blob"></div>

    <div class="card-container">
        <div class="form-card">
            <h2>Modifier l'intervention</h2>

            {{-- On pointe vers la route 'update' avec l'ID de l'intervention --}}
            <form action="{{ route('interventions.update', $intervention->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- Indispensable pour que Laravel sache que c'est une mise à jour --}}
                
                <div class="input-group">
                    <label>Type d'intervention</label>
                    <input type="text" name="nom" value="{{ $intervention->nom }}" required>
                </div>

                <div class="input-group">
                    <label>Prix (Ar)</label>
                    <input type="number" step="0.01" name="prix" value="{{ $intervention->prix }}" required>
                </div>

                <div class="input-group">
                    <label>Durée de réparation (Secondes)</label>
                    <input type="number" name="duree_secondes" value="{{ $intervention->duree_secondes }}" required>
                </div>

                <button type="submit">ENREGISTRER LES MODIFICATIONS</button> 
            </form>
            
            <p style="text-align: center; margin-top: 15px;">
                <a href="{{ route('interventions.index') }}" style="color: #94a3b8; font-size: 0.8rem; text-decoration: none;">← Annuler et retourner</a>
            </p>
        </div>
    </div>
</body>
</html>