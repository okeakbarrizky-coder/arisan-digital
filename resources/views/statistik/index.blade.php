@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Statistik Keuangan Kelompok</h2>

    {{-- Grafik Total Iuran Per Bulan --}}
    <div class="card mb-4">
        <div class="card-header">Grafik Total Iuran Per Bulan</div>
        <div class="card-body">
            <canvas id="chartIuran"></canvas>
        </div>
    </div>

    {{-- Statistik Pemenang --}}
    <div class="card">
        <div class="card-header">Pemenang Terbanyak</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Anggota ID</th>
                        <th>Jumlah Kemenangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pemenangTerbanyak as $p)
                        <tr>
                            <td>{{ $p->anggota_id }}</td>
                            <td>{{ $p->jumlah }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Chart.js CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('chartIuran').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($bulanLabels) !!},
            datasets: [{
                label: 'Total Iuran (Rp)',
                data: {!! json_encode($totalIuran) !!},
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endsection
