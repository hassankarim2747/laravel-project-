@extends('layouts.app')

@section('content')
<h1>Inscription Médecin</h1>
<form action="{{ route('medecin.register') }}" method="POST">
    @csrf
    <div>
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required>
        @error('nom') <span>{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="prenom">Prénom :</label>
        <input type="text" id="prenom" name="prenom" value="{{ old('prenom') }}" required>
        @error('prenom') <span>{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="specialite">Spécialité :</label>
        <input type="text" id="specialite" name="specialite" value="{{ old('specialite') }}" required>
        @error('specialite') <span>{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="adresse">Adresse :</label>
        <input type="text" id="adresse" name="adresse" value="{{ old('adresse') }}" required>
        @error('adresse') <span>{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="ville">Ville :</label>
        <input type="text" id="ville" name="ville" value="{{ old('ville') }}" required>
        @error('ville') <span>{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="telephone">Téléphone :</label>
        <input type="text" id="telephone" name="telephone" value="{{ old('telephone') }}" required>
        @error('telephone') <span>{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="numCertificat">Numéro de Certificat :</label>
        <input type="text" id="numCertificat" name="numCertificat" value="{{ old('numCertificat') }}" required>
        @error('numCertificat') <span>{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="email">Email :</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        @error('email') <span>{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required>
        @error('password') <span>{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="password_confirmation">Confirmer le mot de passe :</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required>
    </div>
    <div>
        <button type="submit">S'inscrire</button>
    </div>
</form>
@endsection
