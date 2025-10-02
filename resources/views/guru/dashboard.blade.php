@extends('layouts.app')

@section('content')
<style>
    /* Tambahkan CSS yang sama seperti dashboard admin */
    :root {
        --primary-color: #1a73e8;
        --success-color: #28a745;
        --warning-color: #ffc107;
        --danger-color: #dc3545;
        --info-color: #17a2b8;
        --background-color: #f5f7fa;
        --card-bg: #ffffff;
        --text-color: #333333;
        --text-light: #666666;
        --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        --border-radius: 0.75rem;
        --spacing-unit: 1rem;
        --transition: all 0.3s ease;
    }

    .alert-success {
        background: linear-gradient(90deg, #d4edda 0%, #c3e6cb 100%);
        border: none;
        color: var(--text-color);
        font-weight: 500;
        padding: var(--spacing-unit) 1.5rem;
        border-radius: var(--border-radius);
        box-shadow: var(--card-shadow);
    }

    .alert-info {
        background: linear-gradient(90deg, #d1ecf1 0%, #bee5eb 100%);
        border: none;
        color: var(--text-color);
        border-radius: var(--border-radius);
        padding: var(--spacing-unit) 1.5rem;
        box-shadow: var(--card-shadow);
    }

    .card-custom {
        background-color: var(--card-bg);
        border: none;
        border-radius: var(--border-radius);
        box-shadow: var(--card-shadow);
        transition: var(--transition);
        overflow: hidden;
    }

    .card-custom:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .form-select {
        border-radius: 0.5rem;
        font-weight: 500;
        padding: 0.5rem 1rem;
        border: 1px solid #ced4da;
        transition: var(--transition);
    }

    .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(26, 115, 232, 0.25);
    }

    .table-responsive {
        margin-top: 1.5rem;
    }

    table {
        border-radius: var(--border-radius);
        overflow: hidden;
        border-collapse: separate;
        border-spacing: 0;
    }

    thead.table-primary {
        background: linear-gradient(90deg, var(--primary-color) 0%, #1565c0 100%);
        color: #fff;
    }

    th, td {
        padding: 0.85rem 1rem;
        vertical-align: middle;
        border: 1px solid #dee2e6;
    }

    th {
        font-weight: 600;
        font-size: 0.95rem;
        letter-spacing: 0.5px;
    }

    td {
        font-size: 0.95rem;
        color: var(--text-color);
    }

    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(0, 0, 0, 0.02);
    }

    h5 {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-color);
        margin-bottom: 0;
    }

    /* Styling untuk canvas grafik (sama seperti dashboard admin) */
    .chart-container {
        position: relative;
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: var(--spacing-unit);
    }

    #nilaiChart {
        width: 100% !important;
        height: 400px !important;
        min-height: 400px !important;
        max-height: 400px;
        aspect-ratio: 16 / 9;
    }

    /* Responsivitas (sama seperti dashboard admin) */
    @media (max-width: 992px) {
        .col-md-4 {
            flex: 0 0 50%;
            max-width: 50%;
            margin-bottom: var(--spacing-unit);
        }

        #nilaiChart {
            height: 350px !important;
            min-height: 350px !important;
        }
    }

    @media (max-width: 768px) {
        .col-md-4 {
            flex: 0 0 100%;
            max-width: 100%;
        }

        .form-select {
            font-size: 0.9rem;
        }

        th, td {
            font-size: 0.9rem;
        }

        #nilaiChart {
            height: 300px !important;
            min-height: 300px !important;
        }
    }

    @media (max-width: 576px) {
        .alert-success, .alert-info {
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
        }

        h5 {
            font-size: 1.1rem;
        }

        #nilaiChart {
            height: 250px !important;
            min-height: 250px !important;
        }
    }
</style>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="mb-4 alert alert-success">
    Selamat datang, <strong>{{ $guru->nama ?? Auth::user()->username }}</strong> (Guru)
</div>

<h2>Dashboard Guru</h2>

@if ($mapel)
    <p>Mengajar: <strong>{{ $mapel->mata_pelajaran }}</strong></p>
@else
    <p>Belum ada data mata pelajaran.</p>
@endif

<div class="mt-4">
    <a href="{{ route('guru.dashboard.edit') }}" class="btn btn-primary">Edit Profil</a>
</div>

<!-- Form Filter Semester -->
<div class="row mb-4 mt-4">
    <div class="col-md-4">
        <form method="GET" action="{{ route('guru.dashboard') }}">
            <select name="semester" class="form-select" onchange="this.form.submit()">
                <option value="Ganjil" {{ $semester == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                <option value="Genap" {{ $semester == 'Genap' ? 'selected' : '' }}>Genap</option>
            </select>
        </form>
    </div>
</div>

<!-- Grafik Batang -->
<div class="row">
    <div class="col-md-12">
        <div class="card card-custom p-4 mb-4">
            @if (empty($labels) || empty($data) || max($data) == 0)
                <div class="alert alert-info">Tidak ada data nilai untuk semester {{ $semester }} atau semua rata-rata nilai adalah 0.</div>
            @else
                <div class="chart-container">
                    <canvas id="nilaiChart"></canvas>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Tabel Rata-Rata Nilai -->
@if (!empty($tableData) && max($data) > 0)
<div class="row">
    <div class="col-md-12">
        <div class="card card-custom p-4">
            <h5>Rata-Rata Nilai per Mata Pelajaran (Semester {{ $semester }})</h5>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-primary">
                        <tr>
                            <th>Mata Pelajaran</th>
                            <th>Rata-Rata Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tableData as $row)
                        <tr>
                            <td>{{ $row['mata_pelajaran'] }}</td>
                            <td>{{ $row['rata_nilai'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Script Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    @if (!empty($labels) && !empty($data) && max($data) > 0)
    const ctx = document.getElementById('nilaiChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Rata-Rata Nilai',
                data: @json($data),
                backgroundColor: @json($colors),
                borderColor: @json($colors),
                borderWidth: 1,
                borderRadius: 6, // Membuat sudut batang melengkung (sama seperti admin)
                borderSkipped: false // Pastikan garis batang ditampilkan
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // Pastikan grafik menyesuaikan ukuran
            plugins: {
                title: {
                    display: true,
                    text: 'Rata-Rata Nilai per Mata Pelajaran (Semester {{ $semester }})', // Tambah semester di judul
                    font: { size: 18, weight: 'bold' }, // Sesuaikan dengan admin
                    padding: { top: 10, bottom: 20 }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            label += context.parsed.y.toFixed(2);
                            return label;
                        }
                    }
                },
                legend: {
                    display: true,
                    position: 'top', // Tambah legend seperti admin
                    labels: {
                        font: { size: 14 },
                        padding: 20
                    }
                }
            },
            layout: {
                padding: {
                    left: 20,
                    right: 20,
                    top: 20,
                    bottom: 50 // Tambah padding bawah untuk label sumbu x
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    title: {
                        display: true,
                        text: 'Rata-Rata Nilai',
                        font: { size: 14, weight: 'bold' } // Sesuaikan dengan admin
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)' // Tambah warna grid seperti admin
                    },
                    ticks: {
                        font: { size: 12 },
                        stepSize: 10 // Langkah 10 seperti admin
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Mata Pelajaran',
                        font: { size: 14, weight: 'bold' } // Sesuaikan dengan admin
                    },
                    grid: {
                        display: false // Sembunyikan grid sumbu x seperti admin
                    },
                    ticks: {
                        font: { size: 12 },
                        autoSkip: false, // Pastikan semua label ditampilkan
                        maxRotation: 45, // Rotasi label seperti admin
                        minRotation: 45
                    },
                    barPercentage: 0.8, // Lebar batang (sama seperti admin)
                    categoryPercentage: 0.9 // Lebar kategori (sama seperti admin)
                }
            }
        }
    });
    @endif
</script>
@endsection