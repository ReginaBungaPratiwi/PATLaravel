@extends('layouts.app')

@section('content')
<style>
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

    .alert-primary {
        background: linear-gradient(90deg, #e3f2fd 0%, #bbdefb 100%);
        border: none;
        color: var(--text-color);
        font-weight: 500;
        padding: var(--spacing-unit) 1.5rem;
        border-radius: var(--border-radius);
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

    .card-custom .d-flex i {
        font-size: 2.5rem;
        margin-right: 1rem;
        transition: var(--transition);
    }

    .card-custom:hover .d-flex i {
        transform: scale(1.1);
    }

    .card-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-light);
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    h4 {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-color);
        margin: 0;
    }

    .btn-outline-primary, .btn-outline-success, .btn-outline-warning, .btn-outline-danger, .btn-outline-info {
        border-width: 2px;
        font-weight: 500;
        padding: 0.5rem 1.25rem;
        border-radius: 0.5rem;
        transition: var(--transition);
    }

    .btn-outline-primary { border-color: var(--primary-color); color: var(--primary-color); }
    .btn-outline-success { border-color: var(--success-color); color: var(--success-color); }
    .btn-outline-warning { border-color: var(--warning-color); color: var(--warning-color); }
    .btn-outline-danger { border-color: var(--danger-color); color: var(--danger-color); }
    .btn-outline-info { border-color: var(--info-color); color: var(--info-color); }

    .btn-outline-primary:hover { background-color: var(--primary-color); color: #fff; }
    .btn-outline-success:hover { background-color: var(--success-color); color: #fff; }
    .btn-outline-warning:hover { background-color: var(--warning-color); color: #fff; }
    .btn-outline-danger:hover { background-color: var(--danger-color); color: #fff; }
    .btn-outline-info:hover { background-color: var(--info-color); color: #fff; }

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

    .alert-info {
        background: linear-gradient(90deg, #d1ecf1 0%, #bee5eb 100%);
        border: none;
        color: var(--text-color);
        border-radius: var(--border-radius);
        padding: var(--spacing-unit) 1.5rem;
        box-shadow: var(--card-shadow);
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

    /* Styling untuk canvas grafik */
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
        max-height: 400px;
        aspect-ratio: 16 / 9;
    }

    /* Responsivitas */
    @media (max-width: 992px) {
        .col-md-4 {
            flex: 0 0 50%;
            max-width: 50%;
            margin-bottom: var(--spacing-unit);
        }

        .card-custom {
            padding: 1.5rem !important;
        }

        h4 {
            font-size: 1.5rem;
        }

        .card-title {
            font-size: 1rem;
        }

        #nilaiChart {
            height: 350px !important;
        }
    }

    @media (max-width: 768px) {
        .col-md-4 {
            flex: 0 0 100%;
            max-width: 100%;
        }

        .card-custom .d-flex i {
            font-size: 2rem;
        }

        .form-select {
            font-size: 0.9rem;
        }

        th, td {
            font-size: 0.9rem;
        }

        #nilaiChart {
            height: 300px !important;
        }
    }

    @media (max-width: 576px) {
        .alert-primary {
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
        }

        h4 {
            font-size: 1.25rem;
        }

        .card-title {
            font-size: 0.9rem;
        }

        .btn-outline-primary, .btn-outline-success, .btn-outline-warning, .btn-outline-danger, .btn-outline-info {
            padding: 0.4rem 1rem;
            font-size: 0.85rem;
        }

        .alert-info {
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
        }

        h5 {
            font-size: 1.1rem;
        }

        #nilaiChart {
            height: 250px !important;
        }
    }
</style>

<div class="mb-4 alert alert-primary">
    <strong>Dashboard Admin</strong> - Anda login sebagai <strong>{{ Auth::user()->username }}</strong>
</div>

<div class="row">
    <div class="col-md-12 mb-5"></div>

    <div class="col-md-4">
        <div class="card card-custom p-4 mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-users fa-2x text-primary mr-3"></i>
                <div>
                    <h5 class="card-title">Total Users</h5>
                    <h4>{{ $userCount }}</h4>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-custom p-4 mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-chalkboard-teacher fa-2x text-success mr-3"></i>
                <div>
                    <h5 class="card-title">Total Guru</h5>
                    <h4>{{ $guruCount }}</h4>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('guru.index') }}" class="btn btn-sm btn-outline-success">Lihat Detail</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-custom p-4 mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-user-graduate fa-2x text-warning mr-3"></i>
                <div>
                    <h5 class="card-title">Total Murid</h5>
                    <h4>{{ $muridCount }}</h4>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('murid.index') }}" class="btn btn-sm btn-outline-warning">Lihat Detail</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-custom p-4 mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-book fa-2x text-danger mr-3"></i>
                <div>
                    <h5 class="card-title">Mata Pelajaran</h5>
                    <h4>{{ $mapelCount }}</h4>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('matapelajaran.index') }}" class="btn btn-sm btn-outline-danger">Lihat Detail</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-custom p-4 mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-clipboard-list fa-2x text-info mr-3"></i>
                <div>
                    <h5 class="card-title">Total Nilai</h5>
                    <h4>{{ $nilaiCount }}</h4>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('nilai.index') }}" class="btn btn-sm btn-outline-info">Lihat Detail</a>
            </div>
        </div>
    </div>
</div>

<!-- Form Filter Semester -->
<div class="row mb-4">
    <div class="col-md-4">
        <form method="GET" action="{{ route('dashboard') }}">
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
                borderRadius: 6, // Membuat sudut batang melengkung
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Rata-Rata Nilai per Mata Pelajaran (Semester {{ $semester }})',
                    font: { size: 18, weight: 'bold' },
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
                    position: 'top',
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
                    bottom: 20
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    title: {
                        display: true,
                        text: 'Rata-Rata Nilai',
                        font: { size: 14, weight: 'bold' }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    },
                    ticks: {
                        font: { size: 12 },
                        stepSize: 10
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Mata Pelajaran',
                        font: { size: 14, weight: 'bold' }
                    },
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: { size: 12 },
                        autoSkip: false, // Pastikan semua label ditampilkan
                        maxRotation: 45,
                        minRotation: 45
                    },
                    barPercentage: 0.8, // Lebar batang dalam kategori
                    categoryPercentage: 0.9 // Lebar kategori dalam sumbu x
                }
            }
        }
    });
    @endif
</script>
@endsection