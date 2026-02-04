@extends('layouts.sidebar')

@section('content')

<h1 class="text-2xl font-bold mb-6">Tableau de bord</h1>

<!-- STATS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold mb-2">Mes enchères</h3>
        <p class="text-3xl font-bold text-blue-600">{{ $totalBids }}</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold mb-2">Items disponibles</h3>
        <p class="text-3xl font-bold text-green-600">{{ $totalItems }}</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold mb-2">Dernière enchère</h3>
        <p class="text-lg font-medium">
            {{ $lastBid ? $lastBid->created_at->format('d/m/Y H:i') : 'Aucune enchère' }}
        </p>
    </div>

</div>

<!-- GRAPHIQUE -->
<!-- Graphique 1 : Mes enchères par jour -->
<div class="bg-white shadow rounded-lg p-6 mb-6">
    <h3 class="text-lg font-semibold mb-4">Mes enchères par jour</h3>
    @if($bidsCount->count())
        <canvas id="bidsByDayChart" height="120"></canvas>
    @else
        <p class="text-center text-gray-500">Aucune donnée pour le graphique 📉</p>
    @endif
</div>

<!-- Graphique 2 : Top items -->
<div class="bg-white shadow rounded-lg p-6 mb-6">
    <h3 class="text-lg font-semibold mb-4">Top items les plus enchéris</h3>
    @if($itemCounts->count())
        <canvas id="topItemsChart" height="120"></canvas>
    @else
        <p class="text-center text-gray-500">Aucune donnée pour le graphique 📉</p>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const isDark = document.documentElement.classList.contains('dark');
    const fontColor = isDark ? '#e5e7eb' : '#374151';

    // Graphique 1 : Mes enchères par jour
    const ctxDay = document.getElementById('bidsByDayChart');
    if(ctxDay) {
        new Chart(ctxDay.getContext('2d'), {
            type: 'line',
            data: {
                labels: @json($days),
                datasets: [{
                    label: 'Nombre d’enchères',
                    data: @json($bidsCount),
                    borderColor: isDark ? '#60a5fa' : '#2563eb',
                    backgroundColor: isDark ? 'rgba(96,165,250,0.2)' : 'rgba(37,99,235,0.2)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                scales: {
                    x: { ticks: { color: fontColor } },
                    y: { ticks: { color: fontColor }, beginAtZero: true }
                },
                plugins: {
                    legend: { labels: { color: fontColor } }
                }
            }
        });
    }

    // Graphique 2 : Top items
    const ctxItems = document.getElementById('topItemsChart');
    if(ctxItems) {
        new Chart(ctxItems.getContext('2d'), {
            type: 'bar',
            data: {
                labels: @json($itemLabels),
                datasets: [{
                    label: 'Nombre d’enchères',
                    data: @json($itemCounts),
                    backgroundColor: isDark ? '#22c55e' : '#16a34a'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    x: { ticks: { color: fontColor } },
                    y: { ticks: { color: fontColor }, beginAtZero: true }
                },
                plugins: {
                    legend: { labels: { color: fontColor } }
                }
            }
        });
    }
});
</script>

@endsection
