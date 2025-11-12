@extends('layouts.app')

@section('content')
<div class="table-responsive">
    <table class="table table-bordered text-center">
        <thead class="table-dark">
            <tr>
                <th>📆 Jour</th>
                @for ($hour = 8; $hour < 18; $hour++)
                    <th>{{ sprintf('%02d:00', $hour) }}</th>
                    <th>{{ sprintf('%02d:30', $hour) }}</th>
                @endfor
            </tr>
        </thead>
        <tbody>
            @foreach ($disponibilites as $dispo)
                <tr>
                    <td>{{ $dispo->jour }}</td>
                    @for ($hour = 8; $hour < 18; $hour++)
                        @for ($minute = 0; $minute < 60; $minute += 30)
                            @php
                                $timeSlot = sprintf('%02d:%02d:00', $hour, $minute);
                                $isOccupied = ($timeSlot >= $dispo->heure_debut && $timeSlot < $dispo->heure_fin);
                            @endphp
                            <td class="{{ $isOccupied ? 'bg-danger text-white' : 'bg-success text-white' }} clickable-cell"
                                data-dispo-id="{{ $dispo->id }}"
                                data-medecin-id="{{ $dispo->medecin_id }}"
                                data-time-slot="{{ $timeSlot }}"
                                data-is-occupied="{{ $isOccupied ? 'true' : 'false' }}">
                                {{ $timeSlot }}
                            </td>
                        @endfor
                    @endfor
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const cells = document.querySelectorAll('.clickable-cell');

    // Assuming the patient ID is available in a variable (e.g., `patientId`)
    const patientId = {{ $patient->id }};  // Replace with your actual patient ID logic

    cells.forEach(cell => {
        cell.addEventListener('click', function () {
            const isOccupied = cell.getAttribute('data-is-occupied') === 'true';
            const dispoId = cell.getAttribute('data-dispo-id'); // Get the dispo ID
            
            if (isOccupied) {
                // Case rouge : Afficher une erreur
                alert('Le médecin n\'est pas disponible à cette heure.');
            } else {
                // Case verte : Rediriger vers la page de génération PDF
                window.location.href = `/disponibilite/pdf/${dispoId}/${patientId}`;
            }
        });
    });
});

</script>
@endsection
