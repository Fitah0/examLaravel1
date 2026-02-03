<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer une intervention</title>
    @vite(['resources/css/register.css', 'resources/js/app.js'])
</head>
<body>
    <div class="blob"></div>
    <div class="card-container">
        <div class="form-card">
            <h2>Nouvelle Intervention</h2>
            <form action="{{ route('interventions.store') }}" method="POST">
                @csrf
                <div class="input-group">
                    <label>Nom</label>
                    <input type="text" name="nom" required>
                </div>
                <div class="input-group">
                    <label>Prix (Ar)</label>
                    <input type="number" step="0.01" name="prix" required>
                </div>
                <div class="input-group">
                    <label>Durée (Secondes)</label>
                    <input type="number" name="duree_secondes" required>
                </div>
                <button type="submit">Enregistrer</button>
            </form>
        </div>
    </div>
</body>
</html>