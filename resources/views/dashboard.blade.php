@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard de Digitalización</h1>
    </div>

    <!-- Content Row -->
    <div class="row">

        <!-- Total Archivos Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 py-2 border-0 border-start border-primary border-4 shadow-sm">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Archivos</div>
                            <div class="h4 mb-0 font-weight-bold text-dark">{{ number_format($totalFiles) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fa-solid fa-file-export fa-2x text-slate-300 opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Espacio Usado Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 py-2 border-0 border-start border-success border-4 shadow-sm">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Espacio Usado</div>
                            <div class="h4 mb-0 font-weight-bold text-dark">{{ $totalSize }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fa-solid fa-database fa-2x text-slate-300 opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pendientes Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 py-2 border-0 border-start border-info border-4 shadow-sm">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Tareas Pendientes
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-dark">{{ $pendingTasks }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fa-solid fa-list-check fa-2x text-slate-300 opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alertas Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2" style="border-left: 0.25rem solid #f6c23e !important;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Alertas de Sistema</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $systemAlerts }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Estadísticas de Digitalización (Últimos 7 días)</h6>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                    <div class="chart-area" style="height: 300px;">
                        <canvas id="digitizationChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('digitizationChart').getContext('2d');
        const digitizationChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Documentos Digitalizados',
                    data: {!! json_encode($chartData) !!},
                    backgroundColor: 'rgba(59, 130, 246, 0.05)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    pointRadius: 4,
                    pointBackgroundColor: 'rgba(59, 130, 246, 1)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: 'rgba(59, 130, 246, 1)',
                    pointHoverBorderColor: '#fff',
                    pointHitRadius: 10,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        }
                    },
                    y: {
                        ticks: {
                            maxTicksLimit: 5,
                            padding: 10,
                            beginAtZero: true,
                            stepSize: 1
                        },
                        grid: {
                            color: "rgb(234, 236, 244)",
                            zeroLineColor: "rgb(234, 236, 244)",
                            drawBorder: false,
                            borderDash: [2],
                            zeroLineBorderDash: [2]
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: "rgb(255,255,255)",
                        bodyColor: "#858796",
                        titleMarginBottom: 10,
                        titleColor: '#6e707e',
                        titleFont: {
                            size: 14
                        },
                        borderColor: '#dddfeb',
                        borderWidth: 1,
                        xPadding: 15,
                        yPadding: 15,
                        displayColors: false,
                        intersect: false,
                        mode: 'index',
                        caretPadding: 10
                    }
                }
            }
        });
    </script>
@endsection