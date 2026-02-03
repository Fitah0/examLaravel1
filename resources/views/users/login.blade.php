<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion | Mode Sombre</title>
    @vite(['resources/css/register.css', 'resources/js/app.js'])
</head>
<body>
    <div class="blob"></div>
    <div class="card-container">
        <div class="form-card">
            <h2>Connexion</h2>

            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="/login" method="POST">
                @csrf 
                
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="input-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" required>
                </div>

                <button type="submit">SE CONNECTER</button> 
            </form>
            
            <p style="text-align: center; margin-top: 15px; font-size: 0.8rem;">
                Pas encore de compte ? <a href="/register" style="color: #818cf8;">S'inscrire</a>
            </p>
        </div>
    </div>
</body>
</html>