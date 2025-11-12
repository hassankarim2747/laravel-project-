@extends('layouts.app')

@section('content')
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="/">
            <img src="/images/logo.png" alt="Logo" height="40">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="/medecins">Prendre un rendez-vous</a></li>
                <li class="nav-item dropdown position-relative">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button">Trouver un médecin</a>
                    <ul class="dropdown-menu position-absolute" aria-labelledby="navbarDropdown" style="display: none;">
                        @php
                            $specialites = ['Généraliste', 'Dentiste', 'Cardiologue', 'Dermatologue', 'Pédiatre', 'Ophtalmologue', 'Gynécologue', 'Neurologue', 'Orthopédiste', 'Psychiatre'];
                        @endphp
                        @foreach($specialites as $specialite)
                            <li><a class="dropdown-item" href="#">{{ $specialite }}</a></li>
                           
                        @endforeach
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="/contact">Contactez-nous</a></li>
            </ul>
        </div>
    </div>
</nav>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const dropdown = document.querySelector(".dropdown");
        const menu = dropdown.querySelector(".dropdown-menu");
        
        dropdown.addEventListener("mouseenter", function() {
            menu.style.display = "block";
        });
        
        dropdown.addEventListener("mouseleave", function() {
            menu.style.display = "none";
        });
    });
</script>

<div class="container min-vh-100 d-flex flex-column justify-content-center align-items-center bg-light">
    <h1 class="text-primary fw-bold mb-4">Bienvenue sur MedRendezVous</h1>
    
    <p class="text-secondary text-center mb-4" style="max-width: 600px;">
        Simplifiez la gestion de vos rendez-vous médicaux avec notre plateforme intuitive.
        Prenez, modifiez ou annulez vos rendez-vous en quelques clics.
    </p>
    
    <div class="d-flex gap-3">
        <a href="{{ route('register') }}" class="btn btn-outline-primary">Créer un compte</a>
    </div>
</div>
@endsection
