@include('layout.nav')

<div id="layoutSidenav_content">
    <main>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <meta name="csrf-token" content="{{ csrf_token() }}">
            <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@0.7.0/dist/chartjs-plugin-datalabels.min.js"></script>
            <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet">
            <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
            <style>
.chart-container {
    position: relative;
    width: 100%;
    max-height: 100%;
    overflow: hidden;
    background-color: #ffffff;
    border-radius: 12px;
    border: 2px solid #e2e8f0;
    padding: 24px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05), 0 10px 20px rgba(0, 0, 0, 0.05);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}


.select2-container {
    width: 100% !important;
    border-radius: 8px;
    border: 1px solid #d1d5db;
    transition: border-color 0.2s ease;
}

.select2-container:focus-within {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

table {
    width: 100%;
    table-layout: auto;
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 12px;
    overflow: hidden;
    border: 2px solid #e2e8f0;
}

th, td {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    padding: 16px;
    border-bottom: 1px solid #e2e8f0;
}

th {
    background-color: #f8fafc;
    font-weight: 600;
    color: #1f2937;
}

@media (max-width: 768px) {
    .chart-container {
        height: auto !important;
        padding: 16px;
    }

    th, td {
        font-size: 0.875rem;
        padding: 12px;
    }
}

/* Estilos del botón PNG */
.png-button {
    display: flex;
    align-items: center;
    background: linear-gradient(135deg, #1e3a8a, #3b82f6);
    color: white;
    font-size: 14px;
    padding: 8px 16px;
    border-radius: 8px;
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border: none;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.png-button i {
    margin-right: 6px;
    font-size: 16px;
}

.png-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    background: linear-gradient(135deg, #1e40af, #60a5fa);
}

.png-button:active {
    transform: translateY(0);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    background: linear-gradient(135deg, #1e3a8a, #2563eb);
}

/* Estilos para las cards */
.bg-white {
    background-color: #ffffff;
    border-radius: 12px;
    border: 2px solid #e2e8f0;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}



/* Estilos para botones de filtro y descargar */
button[id="resetFilters"], button[id="applyFilters"], button[onclick*="exportAllChartsToPDF"] {
    border-radius: 8px;
    padding: 10px 20px;
    font-weight: 500;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

button[id="resetFilters"] {
    border: 2px solid #d1d5db;
    background-color: #ffffff;
    color: #374151;
}

button[id="resetFilters"]:hover {
    background-color: #f3f4f6;
    transform: translateY(-2px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

button[id="applyFilters"], button[onclick*="exportAllChartsToPDF"] {
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    border: none;
    color: white;
}

button[id="applyFilters"]:hover, button[onclick*="exportAllChartsToPDF"]:hover {
    background: linear-gradient(135deg, #4338ca, #6d28d9);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}

/* Estilo para el botón de cargar más */
button[id="loadMoreMunicipios"] {
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    border-radius: 8px;
    padding: 8px 16px;
    color: white;
    font-weight: 500;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

button[id="loadMoreMunicipios"]:hover {
    background: linear-gradient(135deg, #4338ca, #6d28d9);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}

            </style>
        </head>
        <body class="bg-gray-100 font-sans">

            
            <div class="container mx-auto px-4 py-8 max-w-7xl">
                <!-- Filtros -->
                <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                    <h2 class="text-lg font-semibold mb-4 text-gray-800">Filtros</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                        <div>
                            <label for="campaniaFilter" class="block text-sm font-medium text-gray-700 mb-2">Campaña</label>
                            <select id="campaniaFilter" class="select2-multi w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500" multiple>
                                @foreach ($campanias as $campania)
                                    <option value="{{ $campania->cod_campania }}">{{ $campania->nombre_campania }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="programaFilter" class="block text-sm font-medium text-gray-700 mb-2">Programa</label>
                            <select id="programaFilter" class="select2-multi w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500" multiple>
                               @if(auth()->user()->roles->first()->name === 'docente' || auth()->user()->roles->first()->name === 'director')
    @foreach ($programas as $programa)
        @if($programa->cod_programa === auth()->user()->cod_programa)
            <option value="{{ $programa->cod_programa }}">{{ $programa->nombre_programa }}</option>
        @endif
    @endforeach
@else
    @foreach ($programas as $programa)
        <option value="{{ $programa->cod_programa }}">{{ $programa->nombre_programa }}</option>
    @endforeach
@endif
                            </select>
                        </div>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row justify-start sm:justify-end gap-4 mt-6">
                        <button id="resetFilters" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition duration-150 ease-in-out">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Limpiar
                        </button>
                        <button id="applyFilters" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition duration-150 ease-in-out">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            Aplicar
                        </button>
                    </div>
                </div>

               

                <button onclick="exportAllChartsToPDF()" class="inline-flex items-center bg-indigo-600 text-white px-3 py-2 rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition duration-200 ease-in-out text-sm font-medium mb-4">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l3 3m-3-3v12" />
    </svg>
    Descargar PDF
</button>

                <!-- Gráfico Principal - Interesados por Programa -->
                <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold text-gray-800">Interesados por Programa</h2>
                        <button onclick="exportChartAsPNG('programChart', 'aspirantes_por_programa')" class="png-button">
                            <i class="fas fa-image"></i> Descargar
                        </button>
                    </div>
                    <div class="chart-container" style="height: 600px;">
                        <canvas id="programChart"></canvas>
                    </div>
                </div>

                <!-- Segunda fila de gráficos -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <!-- Gráfico de Géneros -->
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-xl font-semibold text-gray-800">Distribución por Género</h2>
                            <button onclick="exportChartAsPNG('genderChart', 'aspirantes_genero')" class="png-button">
                                <i class="fas fa-image"></i> Descargar
                            </button>
                        </div>
                        <div class="chart-container" style="height: 300px;">
                            <canvas id="genderChart"></canvas>
                        </div>
                    </div>

                    <!-- Gráfico de Rangos de Edad -->
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-xl font-semibold text-gray-800">Rangos de Edad</h2>
                            <button onclick="exportChartAsPNG('ageChart', 'aspirantes_por_edad')" class="png-button">
                                <i class="fas fa-image"></i> Descargar
                            </button>
                        </div>
                        <div class="chart-container" style="height: 300px;">
                            <canvas id="ageChart"></canvas>
                        </div>
                    </div>

                    <!-- Gráfico de Estados -->
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-xl font-semibold text-gray-800">Estados de Interesados</h2>
                            <button onclick="exportChartAsPNG('stateChart', 'aspirantes_por_estado')" class="png-button">
                                <i class="fas fa-image"></i> Descargar
                            </button>
                        </div>
                        <div class="chart-container" style="height: 300px;">
                            <canvas id="stateChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Tercera fila de gráficos -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Gráfico de Facultades -->
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-xl font-semibold text-gray-800">Interesados por Facultad</h2>
                            <button onclick="exportChartAsPNG('facultyChart', 'aspirantes_por_facultad')" class="png-button">
                                <i class="fas fa-image"></i> Descargar
                            </button>
                        </div>
                        <div class="chart-container" style="height: 400px;">
                            <canvas id="facultyChart"></canvas>
                        </div>
                    </div>

                    <!-- Gráfico de Últimas 5 Campañas -->
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-xl font-semibold text-gray-800">Últimas 5 Campañas</h2>
                            <button onclick="exportChartAsPNG('recentCampaniasChart', 'aspirantes_por_campaña')" class="png-button">
                                <i class="fas fa-image"></i> Descargar
                            </button>
                        </div>
                        <div class="chart-container" style="height: 400px;">
                            <canvas id="recentCampaniasChart"></canvas>
                        </div>
                    </div>
                </div>


                <!-- Cuarta fila - Tabla de Municipios -->
                <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                    <h2 class="text-xl font-semibold mb-4 text-gray-800">Top 10 Municipios con Mayor Cantidad de Interesados</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-600 uppercase tracking-wider border-b">Nombre del Municipio</th>
                                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-600 uppercase tracking-wider border-b">Departamento</th>
                                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-600 uppercase tracking-wider border-b">Total Interesados</th>
                                </tr>
                            </thead>
                            <tbody id="municipiosTableBody"></tbody>
                        </table>
                    </div>
                    <div class="mt-4 text-center">
                    <button id="loadMoreMunicipios" class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition duration-150 ease-in-out text-sm font-medium hidden">
                        Ver más <svg class="w-4 h-4 ml-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    </div>
                </div>
            </div>




            <script>
    function exportChartAsPNG(chartId, fileName) {
        const canvas = document.getElementById(chartId);
        if (!canvas) {
            alert('No se encontró el gráfico');
            return;
        }

        const fecha = new Date();
        const año = fecha.getFullYear();
        const mes = String(fecha.getMonth() + 1).padStart(2, '0'); // Meses de 0 a 11
        const dia = String(fecha.getDate()).padStart(2, '0');
        const hora = String(fecha.getHours()).padStart(2, '0');
        const minutos = String(fecha.getMinutes()).padStart(2, '0');
        const segundos = String(fecha.getSeconds()).padStart(2, '0');

        // Formato del nombre del archivo con fecha y hora
        const nombreArchivo = `${fileName}-${año}-${mes}-${dia}-${hora}-${minutos}-${segundos}.png`;

        const link = document.createElement('a');
        link.href = canvas.toDataURL('image/png');
        link.download = nombreArchivo;
        link.click();
    }
</script>





<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
    // Función para establecer fondo blanco en el canvas
    function setCanvasBackground(canvas) {
        const ctx = canvas.getContext('2d');
        ctx.save();
        ctx.globalCompositeOperation = 'destination-over';
        ctx.fillStyle = 'white';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.restore();
    }

    // Función para escalar el canvas
    function upscaleCanvas(canvas) {
        const tempCanvas = document.createElement('canvas');
        const scale = 2; // Escala 2x
        tempCanvas.width = canvas.width * scale;
        tempCanvas.height = canvas.height * scale;
        const ctx = tempCanvas.getContext('2d');
        ctx.drawImage(canvas, 0, 0, tempCanvas.width, tempCanvas.height);
        return tempCanvas;
    }

    async function exportAllChartsToPDF() {
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF('p', 'mm', 'a4');
        
        const charts = [
            { id: 'programChart', title: 'Interesados por Programa' },
            { id: 'genderChart', title: 'Interesados por Género' },
            { id: 'ageChart', title: 'Interesados por Edad' },
            { id: 'stateChart', title: 'Interesados por Estado' },
            { id: 'facultyChart', title: 'Interesados por Facultad' },
            { id: 'recentCampaniasChart', title: 'Interesados por Campañas Recientes' }
        ];
        
        let posY = 10;

        for (let i = 0; i < charts.length; i++) {
            const chartInfo = charts[i];
            const canvas = document.getElementById(chartInfo.id);
            if (canvas) {
                // Escalar y establecer fondo blanco
                const scaledCanvas = upscaleCanvas(canvas);
                setCanvasBackground(scaledCanvas);
                
                // Exportar con mayor calidad
                const imgData = scaledCanvas.toDataURL('image/jpeg', 0.8);
                
                // Configurar tamaño
                let chartWidth, chartHeight;
                const pageWidth = pdf.internal.pageSize.getWidth();
                const aspectRatio = canvas.width / canvas.height;
                
                if (i === 0) {
                    chartWidth = pageWidth - 20;
                    chartHeight = chartWidth / aspectRatio;
                } else {
                    chartWidth = 75;
                    chartHeight = chartWidth / aspectRatio;
                }
                
                const xCentered = (pageWidth - chartWidth) / 2;
                
                pdf.setFontSize(12);
                pdf.text(chartInfo.title, 10, posY + 5);
                pdf.addImage(imgData, 'JPEG', xCentered, posY + 10, chartWidth, chartHeight);
                
                posY += (chartHeight + 25);
                
                if (posY + chartHeight + 25 > pdf.internal.pageSize.getHeight()) {
                    pdf.addPage();
                    posY = 10;
                }
            }
        }
        
        const fecha = new Date();
        const año = fecha.getFullYear();
        const mes = String(fecha.getMonth() + 1).padStart(2, '0'); // Meses de 0 a 11
        const dia = String(fecha.getDate()).padStart(2, '0');
        const hora = String(fecha.getHours()).padStart(2, '0');
        const minutos = String(fecha.getMinutes()).padStart(2, '0');
        const segundos = String(fecha.getSeconds()).padStart(2, '0');

        // Formato: Osiris-Informes-YYYY-MM-DD-HH-MM-SS.pdf
        const nombreArchivo = `Osiris-Informes-${año}-${mes}-${dia}-${hora}-${minutos}-${segundos}.pdf`;

        pdf.save(nombreArchivo, { compress: true, precision: 2 });

    }
</script>



            <script>
                // Registrar el plugin de datalabels globalmente
                Chart.plugins.register(ChartDataLabels);

                document.addEventListener('DOMContentLoaded', function () {
                    // Inicializar Select2
                    $('.select2-multi').select2({
                        placeholder: "Seleccionar opciones",
                        allowClear: true,
                        width: '100%'
                    });

                    let chartInstances = {
                        program: null,
                        gender: null,
                        age: null,
                        state: null,
                        faculty: null,
                        recentCampanias: null
                    };

                    let municipiosLimit = 10;

                    function initializeCharts() {
                        updateCharts({
                            programas: [],
                            generos: [],
                            edades: [],
                            estados: [],
                            facultades: [],
                            campanias: [],
                            municipios: []
                        });
                    }

                    function updateCharts(data) {
                        updateProgramChart(data.programas);
                        updateGenderChart(data.generos);
                        updateAgeChart(data.edades);
                        updateStateChart(data.estados);
                        updateFacultyChart(data.facultades);
                        updateRecentCampaniasChart(data.campanias);
                        updateMunicipiosTable(data.municipios);
                    }




                    const chartColors = {
    primaryBlue: {
        background: 'rgba(29, 0, 192, 0.69)',
        border: 'rgb(0, 0, 0)'
    },
    vividPurple: {
        background: 'rgba(138, 92, 246, 0.61)',
        border: 'rgba(139, 92, 246, 1)'
    },
    warmOrange: {
        background: 'rgba(249, 115, 22, 0.6)',
        border: 'rgba(249, 115, 22, 1)'
    },
    tealGradient: {
        base: 'rgba(45, 212, 191, 0.6)',
        border: 'rgba(45, 212, 191, 1)'
    },
    pieColors: [
        { background: 'rgba(59, 130, 246, 0.6)', border: 'rgba(59, 130, 246, 1)' }, // Blue
        { background: 'rgba(236, 72, 153, 0.6)', border: 'rgba(236, 72, 153, 1)' }, // Pink
        { background: 'rgba(34, 197, 94, 0.6)', border: 'rgba(34, 197, 94, 1)' }   // Green
    ],
    polarColors: [
        'rgba(59, 130, 246, 0.7)',   // Blue
        'rgba(236, 72, 153, 0.7)',   // Pink
        'rgba(34, 197, 94, 0.7)',    // Green
        'rgba(249, 115, 22, 0.7)',   // Orange
        'rgba(139, 92, 246, 0.7)',   // Purple
        'rgba(251, 191, 36, 0.7)'    // Yellow
    ]
};

function updateProgramChart(programas) {
    const ctx = document.getElementById('programChart').getContext('2d');
    if (chartInstances.program) chartInstances.program.destroy();

    // Crear el gradiente
    const gradient = ctx.createLinearGradient(0, 0, 0, 400); // Gradiente vertical (ajusta las coordenadas según necesites)
    gradient.addColorStop(0, '#87CEEB'); // Azul claro
    gradient.addColorStop(1, '#1D00C0'); // Azul oscuro

    chartInstances.program = new Chart(ctx, {
        type: 'horizontalBar',
        data: {
            labels: programas.map(p => p.nombre),
            datasets: [{
                label: 'Cantidad de Interesados',
                data: programas.map(p => p.count),
                backgroundColor: gradient, // Usar el gradiente como fondo
                borderColor: chartColors.primaryBlue.border,
                borderWidth: 1,
                barThickness: 15,
                barPercentage: 0.6,
                categoryPercentage: 0.7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: {
                    left: 10,
                    right: 10,
                    top: 10,
                    bottom: 10
                }
            },
            scales: {
                xAxes: [{
                    ticks: { 
                        beginAtZero: true, 
                        fontColor: '#1e293b' 
                    }
                }],
                yAxes: [{
                    ticks: {
                        autoSkip: false,
                        maxRotation: 0,
                        minRotation: 0,
                        fontColor: '#000',
                        fontSize: 10,
                        padding: 10
                    },
                    barPercentage: 0.6,
                    categoryPercentage: 0.7,
                    gridLines: {
                        display: false
                    }
                }]
            },
            plugins: {
                datalabels: {
                    anchor: 'center',
                    align: 'center',
                    formatter: (value) => value,
                    color: '#FFF',
                    font: { size: 12 }
                }
            }
        }
    });
}

function updateGenderChart(generos) {
    const ctx = document.getElementById('genderChart').getContext('2d');
    if (chartInstances.gender) chartInstances.gender.destroy();
    chartInstances.gender = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: generos.map(g => g.nombre),
            datasets: [{
                data: generos.map(g => g.count),
                backgroundColor: chartColors.pieColors.map(c => c.background),
                borderColor: chartColors.pieColors.map(c => c.border),
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: {
                position: 'right',
                labels: { fontColor: '#1e293b', fontSize: 12 }
            },
            plugins: {
                datalabels: {
                    formatter: (value) => value,
                    color: '#ffffff',
                    font: { weight: 'bold', size: 12 }
                }
            }
        }
    });
}

function updateAgeChart(edades) {
    const ctx = document.getElementById('ageChart').getContext('2d');
    if (chartInstances.age) chartInstances.age.destroy();
    chartInstances.age = new Chart(ctx, {
        type: 'polarArea',
        data: {
            labels: edades.map(a => a.nombre),
            datasets: [{
                data: edades.map(a => a.count),
                backgroundColor: chartColors.polarColors,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: {
                position: 'right',
                labels: { fontColor: '#1e293b', fontSize: 10 }
            },
            plugins: {
                datalabels: {
                    formatter: (value) => value,
                    color: '#ffffff',
                    font: { weight: 'bold', size: 12 }
                }
            }
        }
    });
}

function updateStateChart(estados) {
    const ctx = document.getElementById('stateChart').getContext('2d');
    if (chartInstances.state) chartInstances.state.destroy();
    chartInstances.state = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: estados.map(s => s.nombre),
            datasets: [{
                label: 'Interesados por Estado',
                data: estados.map(s => s.count),
                backgroundColor: chartColors.vividPurple.background,
                borderColor: chartColors.vividPurple.border,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                yAxes: [{
                    ticks: { beginAtZero: true, fontColor: '#1e293b' }
                }],
                xAxes: [{
                    ticks: { fontColor: '#1e293b' }
                }]
            },
            plugins: {
                datalabels: {
                    anchor: 'center',
                    align: 'center',
                    formatter: (value) => value,
                    color: '#000',
                    font: { weight: 'bold', size: 12 }
                }
            }
        }
    });
}

function updateFacultyChart(facultades) {
    const ctx = document.getElementById('facultyChart').getContext('2d');
    if (chartInstances.faculty) chartInstances.faculty.destroy();
    chartInstances.faculty = new Chart(ctx, {
        type: 'horizontalBar',
        data: {
            labels: facultades.map(f => f.nombre),
            datasets: [{
                label: 'Cantidad de Interesados',
                data: facultades.map(f => f.count),
                backgroundColor: chartColors.warmOrange.background,
                borderColor: chartColors.warmOrange.border,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                xAxes: [{
                    ticks: { beginAtZero: true, fontColor: '#1e293b' }
                }],
                yAxes: [{
                    ticks: {
                        autoSkip: false,
                        maxRotation: 0,
                        minRotation: 0,
                        fontColor: '#1e293b'
                    }
                }]
            },
            plugins: {
                datalabels: {
                    anchor: 'center',
                    align: 'center',
                    formatter: (value) => value,
                    color: '#000',
                    font: { weight: 'bold', size: 12 }
                }
            }
        }
    });
}

function updateRecentCampaniasChart(campanias) {
    const ctx = document.getElementById('recentCampaniasChart').getContext('2d');
    if (chartInstances.recentCampanias) chartInstances.recentCampanias.destroy();
    chartInstances.recentCampanias = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: campanias.map(c => c.nombre),
            datasets: [{
                label: 'Cantidad de Interesados',
                data: campanias.map(c => c.count),
                backgroundColor: function(context) {
                    const index = context.dataIndex;
                    const value = context.dataset.data[index];
                    const max = Math.max(...context.dataset.data) || 1;
                    const alpha = (value / max) * 0.6 + 0.2;
                    return `rgba(45, 212, 191, ${alpha})`;
                },
                borderColor: chartColors.tealGradient.border,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                yAxes: [{
                    ticks: { beginAtZero: true, fontColor: '#1e293b' }
                }],
                xAxes: [{
                    ticks: { fontColor: '#1e293b' }
                }]
            },
            plugins: {
                datalabels: {
                    anchor: 'center',
                    align: 'center',
                    formatter: (value) => value,
                    color: '#000',
                    font: { weight: 'bold', size: 12 }
                }
            }
        }
    });
}

                    function updateMunicipiosTable(municipios) {
                        const tableBody = document.getElementById('municipiosTableBody');
                        tableBody.innerHTML = '';

                        const topMunicipios = municipios.slice(0, municipiosLimit);
                        topMunicipios.forEach((municipio, index) => {
                            const row = document.createElement('tr');
                            if (index % 2 === 0) row.classList.add('bg-gray-50');
                            row.innerHTML = `
                                <td class="py-3 px-6 border-b border-gray-200">${municipio.nombre}</td>
                                <td class="py-3 px-6 border-b border-gray-200">${municipio.departamento}</td>
                                <td class="py-3 px-6 border-b border-gray-200">${municipio.count}</td>
                            `;
                            tableBody.appendChild(row);
                        });

                        document.getElementById('loadMoreMunicipios').style.display = 
                            municipiosLimit >= municipios.length ? 'none' : 'inline-block';
                    }

function loadFilteredData() {
    const campaniaValues = $('#campaniaFilter').val() || [];
    let programaValues = $('#programaFilter').val() || [];

    // Verificar si el usuario tiene rol de docente o director
    // Asumiendo que tienes una variable global con la información del usuario autenticado
    // Ajusta estas variables según tu implementación
    const userRole = window.authUser?.role || '{{ auth()->user()->roles->first()->name ?? 'Sin rol' }}';
    const userCodPrograma = window.authUser?.cod_programa || '{{ auth()->user()->cod_programa ?? "" }}';

    // Debug: Imprimir rol y programa en consola
    console.log('Rol del usuario:', userRole);
    console.log('Código de programa del usuario:', userCodPrograma);

    if (userRole === 'docente' || userRole === 'director') {
        console.log('Usuario es docente o director, aplicando filtro de programa:', userCodPrograma);
        programaValues = [userCodPrograma];
    } else {
        console.log('Usuario no es docente ni director, manteniendo filtros originales');
    }

    fetch('{{ route("informes.data") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            campanias: campaniaValues,
            programas: programaValues
        })
    })
    .then(response => {
        if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
        return response.json();
    })
    .then(data => updateCharts(data))
    .catch(error => {
        console.error('Error al cargar los datos:', error);
        alert('Error al cargar los datos. Por favor, intenta de nuevo.');
    });
}



                    document.getElementById('loadMoreMunicipios').addEventListener('click', function() {
                        municipiosLimit += 10;
                        loadFilteredData();
                    });

                    document.getElementById('applyFilters').addEventListener('click', loadFilteredData);
                    
                    document.getElementById('resetFilters').addEventListener('click', function() {
                        $('#campaniaFilter').val(null).trigger('change');
                        $('#programaFilter').val(null).trigger('change');
                        loadFilteredData();
                    });

                    initializeCharts();
                    loadFilteredData();
                });
            </script>
            
        </body>
        </html>
    </main>
</div>