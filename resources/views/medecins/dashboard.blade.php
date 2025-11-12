@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Bienvenue, Médecin</h2>
    <form method="POST" action="{{ route('medecin.logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger">Déconnexion</button>
    </form>
</div>
@endsection
