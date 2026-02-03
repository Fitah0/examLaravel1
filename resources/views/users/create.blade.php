<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
<head>
    @vite(['resources/css/register.css', 'resources/js/app.js'])
</head>
<body>
    <div style="max-width: 400px; margin: 50px auto; font-family: sans-serif;">
        <h2>Créer un compte</h2>

        {{-- Affichage des messages de succès --}}
        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        {{-- Affichage des erreurs de validation (très important pour savoir pourquoi ça bloque) --}}
        @if ($errors->any())
            <div style="color: red; margin-bottom: 20px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- UN SEUL FORMULAIRE ICI --}}
        <form action="/register" method="POST">
            @csrf 
            
            <div style="margin-bottom: 10px;">
                <label>Nom :</label><br>
                <input type="text" name="nom" value="{{ old('nom') }}" required style="width: 100%;">
            </div>

            <div style="margin-bottom: 10px;">
                <label>Email :</label><br>
                <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%;">
            </div>

            <div style="margin-bottom: 10px;">
                <label>Mot de passe :</label><br>
                <input type="password" name="password" required style="width: 100%;">
            </div>

            <div style="margin-bottom: 10px;">
                <label>Rôle :</label><br>
                <select name="role" style="width: 100%;">
                    <option value="client">Client</option>
                    <option value="garage">Garage</option>
                </select>
            </div>

            <button type="submit" >
                S'INSCRIRE
            </button> 
        </form>
    </div>
</body>
</html>