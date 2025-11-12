<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <!-- Inclure les styles CSS ici -->
     <style>/* CSS pour le hover */
table tbody tr:hover {
    background-color: #f8f9fa;
    cursor: pointer;
}
</style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        @yield('content')
    </div>
    <li class="nav-item dropdown">

    <ul class="dropdown-menu">
        @php
            $specialites = ['Généraliste', 'Dentiste', 'Cardiologue', 'Dermatologue', 'Pédiatre', 'Ophtalmologue', 'Gynécologue', 'Neurologue', 'Orthopédiste', 'Psychiatre'];
        @endphp
        @foreach($specialites as $specialite)
            <li><a class="dropdown-item" href="{{ route('medecins.index', ['specialite' => $specialite]) }}">{{ $specialite }}</a></li>
        @endforeach
    </ul>
</li>

    <!-- Inclure les scripts JavaScript ici -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>