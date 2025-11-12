@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Connexion Médecin</h2>
    <form method="POST" action="{{ route('medecin.login') }}">
        @csrf
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Mot de passe</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Se connecter</button>
    </form>

    <!-- Bouton pour s'inscrire -->
    <div class="mt-3">
        <p>Vous n'avez pas encore de compte ?</p>
        <a href="{{ route('medecin.register') }}" class="btn btn-success">Créer un compte</a>
    </div>
</div>
@endsection
