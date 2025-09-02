<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard de Aspirantes</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
</head>
<body class="bg-gray-900 font-sans">
    <div class="container mx-auto px-4 py-8">
        <!-- Primera fila - Gráficas del primer documento -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Gráfica de Barras -->
            <div class="lg:col-span-2">
                <div class="chart-card p-4 rounded-4 shadow">
                    <h4 class="text-center mb-4 fw-bold">Aspirantes por Programa</h4>
                    <div class="chart-wrapper">
                        <canvas id="aspirantesChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Gráfica de Pastel -->
            <div class="lg:col-span-1">
                <div class="chart-card p-4 rounded-4 shadow">
                    <h4 class="text-center mb-4 fw-bold">Distribución de Género</h4>
                    <div class="chart-wrapper">
                        <canvas id="graficoGenero"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Segunda fila - Gráficas del segundo documento -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Card 1: Top Usuarios -->
            <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300 border border-purple-900">
            <h4 class="text-center mb-4 fw-bold">Top 5 Usuarios con mas seguiminetos</h4>
            <div class="p-4 h-80 flex items-center justify-center">
                    <ul class="space-y-2 w-full">
                        @foreach($topUsuarios as $usuario)
                            <li class="bg-gray-700 rounded-lg p-2 flex justify-between items-center border-l-4 border-purple-500 text-xs">
                                <div class="flex flex-col">
                                    <span class="font-medium text-gray-200 text-xs">
                                        @if($loop->first)
                                            👑 {{ $usuario->usuario }}
                                        @else
                                            {{ $usuario->usuario }}
                                        @endif
                                    </span>
                                    <span class="text-[10px] text-gray-400">{{ $usuario->programa }}</span>
                                </div>
                                <span class="bg-purple-900 text-purple-200 py-1 px-2 rounded-full text-[10px] font-semibold">{{ $usuario->total_seguimientos }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            
            <!-- Card 2: Estados Chart -->
            <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300 border border-blue-900">
            <h4 class="text-center mb-4 fw-bold">Estado del total de aspirantes</h4>
            <div class="p-6 h-80 flex items-center justify-center">
                    <canvas id="estadosChart"></canvas>
                </div>
            </div>
            
            <!-- Card 3: Municipios Chart -->
            <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300 border border-teal-900">
            <h4 class="text-center mb-4 fw-bold">Top 5 Municipios</h4>
            <div class="p-6 h-80 flex items-center justify-center">
                    <canvas id="municipiosChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Registrar el plugin de datalabels
            Chart.register(ChartDataLabels);
            
            // Configuración del tema oscuro para Chart.js
            Chart.defaults.color = '#d1d5db';
            Chart.defaults.borderColor = '#374151';

            // GRÁFICAS DEL PRIMER DOCUMENTO
            // Gráfica de Barras
            var ctxBar = document.getElementById("aspirantesChart").getContext("2d");
            new Chart(ctxBar, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($programas) !!},
                    datasets: [{
                        data: {!! json_encode($totalAspirantesPorPrograma) !!},
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.8)',
                            'rgba(75, 192, 192, 0.8)',
                            'rgba(153, 102, 255, 0.8)',
                            'rgba(255, 159, 64, 0.8)',
                            'rgba(255, 99, 132, 0.8)',
                            'rgba(46, 204, 113, 0.8)'
                        ],
                        borderColor: 'rgba(255, 255, 255, 0.8)',
                        borderWidth: 2,
                        borderRadius: 6,
                        hoverBackgroundColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(153, 102, 255, 1)',
                            'rgba(255, 159, 64, 1)',
                            'rgba(255, 99, 132, 1)',
                            'rgba(46, 204, 113, 1)'
                        ],
                        barPercentage: 0.8,
                        categoryPercentage: 0.7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: {
                            top: 30,
                            bottom: 10
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        datalabels: {
    anchor: 'center',
    align: 'center',
    color: '#fff',
    font: { 
        weight: 'bold', 
        size: 14 
    },
    rotation: -90, // rota el texto 90° hacia arriba
    formatter: (value) => value,
    offset: 0
},

                        tooltip: {
                            backgroundColor: 'rgba(0,0,0,0.8)',
                            titleFont: { size: 14 },
                            bodyFont: { size: 12 },
                            displayColors: false,
                            callbacks: {
                                title: function(tooltipItems) {
                                    return tooltipItems[0].label;
                                },
                                label: function(context) {
                                    return 'Aspirantes: ' + context.parsed.y;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 12
                                },
                                color: '#fff'
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { 
                                color: 'rgba(255, 255, 255, 0.1)',
                                lineWidth: 0.5
                            },
                            ticks: { 
                                stepSize: 1, 
                                color: '#fff', 
                                font: { size: 12 } 
                            }
                        }
                    },
                    animation: {
                        duration: 1500,
                        easing: 'easeOutQuart'
                    }
                }
            });

            // Gráfica de Pastel
            var ctxPie = document.getElementById('graficoGenero').getContext('2d');
            new Chart(ctxPie, {
                type: 'pie',
                data: {
                    labels: {!! json_encode($generos) !!},
                    datasets: [{
                        data: {!! json_encode($totalAspirantesPorGenero) !!},
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.9)',
                            'rgba(255, 99, 132, 0.9)',
                            'rgba(255, 206, 86, 0.9)',
                            'rgba(76, 175, 80, 0.9)',
                            'rgba(153, 102, 255, 0.9)'
                        ],
                        borderWidth: 2,
                        borderColor: 'rgba(255, 255, 255, 0.8)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { 
                                color: '#fff', 
                                font: { size: 12, weight: 'bold' }, 
                                padding: 20,
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        },
                        datalabels: {
                            color: '#fff',
                            font: { weight: 'bold', size: 14 },
                            formatter: (value, ctx) => {
                                const sum = ctx.chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / sum) * 100) + '%';
                                return percentage;
                            },
                            textShadow: '0px 0px 2px rgba(0, 0, 0, 0.5)'
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0,0,0,0.8)',
                            bodyFont: { size: 14 },
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.parsed || 0;
                                    const sum = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((value / sum) * 100);
                                    return label + ': ' + value + ' (' + percentage + '%)';
                                }
                            }
                        }
                    },
                    animation: {
                        animateRotate: true,
                        animateScale: true,
                        duration: 1500,
                        easing: 'easeOutQuart'
                    }
                }
            });

            // GRÁFICAS DEL SEGUNDO DOCUMENTO
            // Colores vibrantes para gráficos en tema oscuro
            const colorPalette = [
                'rgba(167, 139, 250, 0.9)', // Púrpura
                'rgba(96, 165, 250, 0.9)',  // Azul
                'rgba(52, 211, 153, 0.9)',  // Verde
                'rgba(248, 113, 113, 0.9)', // Rojo
                'rgba(251, 191, 36, 0.9)',  // Amarillo
                'rgba(239, 68, 68, 0.9)',   // Rojo intenso
                'rgba(16, 185, 129, 0.9)',  // Verde esmeralda
            ];
            
            // Datos para estados de aspirantes (gráfico de dona)
            const estadosLabels = @json($aspirantesPorEstado->pluck('estado'));
            const estadosData = @json($aspirantesPorEstado->pluck('total_aspirantes'));

            new Chart(document.getElementById('estadosChart'), {
                type: 'doughnut',
                data: {
                    labels: estadosLabels,
                    datasets: [{
                        data: estadosData,
                        backgroundColor: colorPalette,
                        borderWidth: 1,
                        borderColor: '#1f2937',
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 12,
                                padding: 15,
                                font: {
                                    size: 11
                                },
                                color: '#d1d5db'
                            }
                        },
                        title: {
                            display: false
                        }
                    },
                    cutout: '65%'
                }
            });

            // Datos para municipios (gráfico de barras horizontales)
           
            const municipiosLabels = @json($topMunicipios->map(fn($m) => $m->nombre_municipio . ' - ' . $m->nombre_departamento));
            const municipiosData = @json($topMunicipios->pluck('total'));

            new Chart(document.getElementById('municipiosChart'), {
                type: 'bar',
                data: {
                    labels: municipiosLabels,
                    datasets: [{
                        data: municipiosData,
                        backgroundColor: 'rgba(56, 189, 248, 0.7)',
                        borderColor: 'rgba(56, 189, 248, 0.1)',
                        borderWidth: 0,
                        borderRadius: 6,
                        hoverBackgroundColor: 'rgba(56, 189, 248, 0.9)',
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { 
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(75, 85, 99, 0.3)'
                            },
                            ticks: {
                                color: '#d1d5db'
                            }
                        },
                        y: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#d1d5db'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        title: {
                            display: false
                        }
                    }
                }
            });
        });
    </script>

    <style>
        .chart-card {
            background: linear-gradient(145deg, #1e3c72, #2a5298);
            border: none;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3) !important;
            border-radius: 15px !important;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .chart-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.4) !important;
        }

        .chart-wrapper {
            height: 350px;
            position: relative;
        }

        h4 {
            font-size: 1.4rem;
            color: #ffffff;
            text-shadow: 0px 2px 4px rgba(0, 0, 0, 0.3);
            font-weight: 600;
        }
        </style>