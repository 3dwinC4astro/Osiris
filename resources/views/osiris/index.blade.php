@include('layout.nav')

<!-- Meta tag para CSRF -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="titulo_osiris">Interesados</h1>
            @include('layout.msj')
            
            <!-- Filtros principales -->
            <div class="card mb-3">
                <div class="col-md-3 d-flex align-items-end">
                                <button class="custom-button" data-bs-toggle="modal" data-bs-target="#agregarModal">
                                    <i class="fas fa-user-plus me-2"></i>
                                    Agregar Interesados
                                </button>

                                <form method="GET" action="{{ route('aspirantes.exportar') }}">
    <label>Fecha inicio:</label>
    <input type="date" name="fecha_inicio" required>
    
    <label>Fecha fin:</label>
    <input type="date" name="fecha_fin" required>

    <button type="submit" class="btn btn-success">
        📥 Exportar CSV
    </button>
</form>

                            </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('aspirantes.index') }}" id="filtrosForm">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="filtro_campania" class="form-label fw-semibold">
                                    <i class="fas fa-bullhorn me-2 text-primary"></i>Campaña
                                </label>
                                <select name="filtro_campania" id="filtro_campania" class="form-select">
                                    <option value="">Todas las Campañas</option>
                                    @foreach($campaniasFiltro as $campania)
                                        <option value="{{ $campania->cod_campania }}" {{ $filtroCampania == $campania->cod_campania ? 'selected' : '' }}>
                                            {{ $campania->nombre_campania }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                             
                            <div class="col-md-3">
                                <label for="filtro_programa" class="form-label fw-semibold">
                                    <i class="fas fa-graduation-cap me-2 text-success"></i>Programa
                                </label>
                                <select name="filtro_programa" id="filtro_programa" class="form-select">
                                    <option value="">Todos los Programas</option>
                                    @foreach($programasFiltro as $programa)
                                        <option value="{{ $programa->cod_programa }}" {{ $filtroPrograma == $programa->cod_programa ? 'selected' : '' }}>
                                            {{ $programa->nombre_programa }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filtro_genero" class="form-label fw-semibold">
                                    <i class="fas fa-venus-mars me-2 text-info"></i>Género
                                </label>
                                <select name="filtro_genero" id="filtro_genero" class="form-select">
                                    <option value="">Todos los Géneros</option>
                                    @foreach($generos as $genero)
                                        <option value="{{ $genero->cod_genero }}" {{ $filtroGenero == $genero->cod_genero ? 'selected' : '' }}>
                                            {{ $genero->nombre_genero }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <input type="hidden" id="filtro_estado_hidden" name="filtro_estado" value="{{ $filtroEstado ?? '' }}">
                        </div>
                    </form>
                </div>
            </div>

            <!-- Filtros por estado -->
            <div class="card mb-3">
                <div class="card-body py-3">
                      <div class="d-flex align-items-center mb-2 mb-md-0">
                            <div class="filter-icon-container me-3">
                                <i class="fas fa-filter"></i>
                            </div>
                            <span class="filter-label">Filtros por Estado:</span>
                        </div>
                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                      
                        
                        <div class="d-flex flex-wrap gap-2 mb-2 mb-md-0">
                            <!-- Botón: TODOS -->
                            <button type="button" class="btn-filter" data-filter="">
                                <i class="fas fa-list me-1"></i>
                                <span class="filter-text">Todos</span>
                            </button>

                            <!-- Botón: SIN SEGUIMIENTO -->
                            <button type="button" class="btn-filter" data-filter="sin-seguimiento">
                                <span class="filter-text">Sin seguimiento</span>
                            </button>

                            <!-- Botones por estado -->
                            @foreach($estados as $estado)
                                <button type="button" class="btn-filter" data-filter="{{ $estado->id }}">
                                    <span class="filter-text">{{ $estado->nombre }}</span>
                                </button>
                            @endforeach

                        </div>
                    </div>
 <div class="status-summary">
                            <div class="current-filter">
                                <i class="fas fa-filter me-1"></i>
                                <span id="estado_display">{{ $filtroEstado ?? 'Todos' }}</span>
                            </div>
                            <div class="total-count">
                                <i class="fas fa-users me-1"></i>
                                <span id="total-aspirantes">0</span> Interesados
                            </div>
                        </div>
                    
                </div>
            </div>

            <!-- Tabla principal -->
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="aspirantesTable" class="table table-hover mb-0">
                            <thead class="table-header">
                                <tr>
                                    <th>Identificación</th>
                                    <th>Nombres</th>
                                    <th>Apellidos</th>
                                    <th>Edad</th>
                                    <th>Celular</th>
                                    <th>Correo</th>
                                    <th>Departamento</th>
                                    <th>Municipio</th>
                                    <th>Género</th>
                                    <th>Programa</th>
                                    <th>Registro</th>
                                    <th>Campaña</th>
                                    <th>Estado</th>
                                    <th>Contacto</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Modal Agregar Interesados -->
<div class="modal fade" id="agregarModal" tabindex="-1" aria-labelledby="agregarModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="agregarModalLabel">Agregar Interesados</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formAgregarAspirante" method="POST" action="{{ route('aspirantes.store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="cod_tipo" class="form-label">Tipo de Identificación</label>
                            <select class="form-control" id="cod_tipo" name="cod_tipo" required>
                                @foreach($tiposIdentificacion as $tipo)
                                    <option value="{{ $tipo->cod_tipo }}">{{ $tipo->nombre_identificacion }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="numero_identificacion" class="form-label">Número de Identificación</label>
                            <input type="text" class="form-control" id="numero_identificacion" name="numero_identificacion" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombres_aspirante" class="form-label">Nombres</label>
                            <input type="text" class="form-control" id="nombres_aspirante" name="nombres_aspirante" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="apellidos_aspirante" class="form-label">Apellidos</label>
                            <input type="text" class="form-control" id="apellidos_aspirante" name="apellidos_aspirante" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                            <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="numero_celular" class="form-label">Número de Celular</label>
                            <input type="text" class="form-control" id="numero_celular" name="numero_celular" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email_aspirante" class="form-label">Correo Electrónico</label>
                            <input type="email" class="form-control" id="email_aspirante" name="email_aspirante" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="cod_genero" class="form-label">Género</label>
                            <select class="form-control" id="cod_genero" name="cod_genero" required>
                                @foreach($generos as $genero)
                                    <option value="{{ $genero->cod_genero }}">{{ $genero->nombre_genero }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="cod_departamento" class="form-label">Departamento</label>
                            <select class="form-control" id="cod_departamento" name="cod_departamento" required>
                                <option value="">Selecciona un Departamento</option>
                                @foreach($departamentos as $departamento)
                                    <option value="{{ $departamento->cod_departamento }}">{{ $departamento->nombre_departamento }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="cod_municipio" class="form-label">Municipio</label>
                            <select class="form-control" id="cod_municipio" name="cod_municipio" required>
                                <option value="">Selecciona un Municipio</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="cod_campania" class="form-label">Campaña</label>
                            <select class="form-control" id="cod_campania" name="cod_campania" required>
                                @foreach($campanias as $campania)
                                    <option value="{{ $campania->cod_campania }}">{{ $campania->nombre_campania }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="cod_programa" class="form-label">Programa</label>
                            <select class="form-control" id="cod_programa" name="cod_programa" required>
                                @foreach($programas as $programa)
                                    <option value="{{ $programa->cod_programa }}">{{ $programa->nombre_programa }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="submit" form="formAgregarAspirante" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>
                    Agregar Aspirante
                </button>
            </div>
        </div>
    </div>
</div>

<!-- CSS mejorado -->
<style>
/* Estilos para filtros principales */
.form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}


/* Contenedor de filtros por estado */
.filter-icon-container {
    width: 25px;
    height: 25px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.1rem;
}

.filter-label {
    font-weight: 600;
    color: #495057;
    font-size: 1.1rem;
}

/* Botones de filtro de estado mejorados */
.btn-filter {
    display: inline-flex;
    align-items: center;
    background: white;
    border: 2px solid #e9ecef;
    border-radius: 25px;
    padding: 0.5rem 1rem;
    font-size: 0.75rem;
    font-weight: 500;
    color: #6c757d;
    text-decoration: none;
    transition: all 0.3s ease;
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

.btn-filter:before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    transition: left 0.5s;
}

.btn-filter:hover:before {
    left: 100%;
}

.btn-filter:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    border-color: #667eea;
    color: #667eea;
}

.btn-filter.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
    color: white;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.btn-filter.active:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    color: white;
}

* Resumen de estado */
.status-summary {
    display: flex;
    flex-direction: column;
    align-items: end;
    gap: 0.25rem;
}

.current-filter {
    background: #f8f9fa;
    padding: 0.3rem 0.8rem;
    border-radius: 15px;
    font-size: 0.8rem;
    color: #495057;
    font-weight: 500;
}

.total-count {
    color: #6c757d;
    font-size: 0.9rem;
    font-weight: 500;
}
.filter-count {
    background: rgba(255, 255, 255, 0.2);
    color: inherit;
    border-radius: 12px;
    padding: 0.2rem 0.6rem;
    font-size: 0.75rem;
    font-weight: 600;
    margin-left: 0.5rem;
    min-width: 24px;
    text-align: center;
}

.btn-filter.active .filter-count {
    background: rgba(255, 255, 255, 0.3);
    color: white;
}

.btn-filter:not(.active) .filter-count {
    background: #f8f9fa;
    color: #6c757d;
}



/* Tabla mejorada */
.table-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.table-header th {
    border: none;
    padding: 1rem 0.75rem;
    font-weight: 600;
    font-size: 0.9rem;
    white-space: nowrap;
}

.table td {
    padding: 0.75rem;
    vertical-align: middle;
    border-color: #f1f3f4;
}

.table-hover tbody tr:hover {
    background-color: rgba(102, 126, 234, 0.05);
}

/* Contactos */
.contact-container {
    display: flex;
    align-items: center;
    padding: 8px 12px;
    border-radius: 8px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.whatsapp-contact {
    background: linear-gradient(135deg, rgba(37, 211, 102, 0.1) 0%, rgba(37, 211, 102, 0.05) 100%);
    border-left: 4px solid #25D366;
}

.whatsapp-contact:hover {
    background: linear-gradient(135deg, rgba(37, 211, 102, 0.2) 0%, rgba(37, 211, 102, 0.1) 100%);
    transform: scale(1.02);
}

.email-contact {
    background: linear-gradient(135deg, rgba(234, 67, 53, 0.1) 0%, rgba(234, 67, 53, 0.05) 100%);
    border-left: 4px solid #EA4335;
}

.email-contact:hover {
    background: linear-gradient(135deg, rgba(234, 67, 53, 0.2) 0%, rgba(234, 67, 53, 0.1) 100%);
    transform: scale(1.02);
}

.contact-link {
    margin-right: 10px;
    font-size: 18px;
    text-decoration: none;
}

.whatsapp-contact .contact-link {
    color: #25D366;
}

.email-contact .contact-link {
    color: #EA4335;
}

.contact-text {
    font-weight: 600;
    color: #444;
}

/* Edad y cumpleaños */
.age-container {
    display: flex;
    align-items: center;
    padding: 8px 16px;
    background: linear-gradient(135deg, rgba(52, 152, 219, 0.1) 0%, rgba(52, 152, 219, 0.05) 100%);
    border-radius: 8px;
    border-left: 4px solid #3498db;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.age-text {
    font-weight: bold;
    color: #2c3e50;
}

.birthday-icon {
    animation: bounce 1s infinite;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {
        transform: translateY(0);
    }
    40% {
        transform: translateY(-3px);
    }
    60% {
        transform: translateY(-2px);
    }
}

/* Responsive */
@media (max-width: 992px) {
    .status-summary {
        align-items: start;
        margin-top: 1rem;
        width: 100%;
    }
    
    .d-flex.align-items-center.justify-content-between {
        flex-direction: column;
        align-items: stretch !important;
    }
}

@media (max-width: 768px) {
    .btn-filter {
        font-size: 0.8rem;
        padding: 0.4rem 0.8rem;
    }
    
    .filter-count {
        font-size: 0.7rem;
        padding: 0.1rem 0.4rem;
    }
    
    .table th,
    .table td {
        padding: 0.5rem;
        font-size: 0.85rem;
    }
}
</style>

<!-- Scripts optimizados -->
<script>
$(document).ready(function() {
    var table;
    var estadosCounts = {};
    
    // Inicializar Select2
    $('#filtro_campania, #filtro_programa, #filtro_genero').select2({
        placeholder: 'Selecciona una opción',
        allowClear: true,
        width: '100%'
    });

    // Event listener para los botones de filtro de estado
    $('.btn-filter').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const filter = $(this).data('filter') || '';
        
        // Remover clase active de todos los botones
        $('.btn-filter').removeClass('active');
        
        // Agregar clase active al botón clickeado
        $(this).addClass('active');
        
        // Actualizar el campo hidden
        $('#filtro_estado_hidden').val(filter);
        
        // Actualizar el display de debug
        const displayText = filter === '' ? 'Todos' : 
                           filter === 'sin-seguimiento' ? 'Sin seguimiento' : 
                           $(this).find('.filter-text').text();
        $('#estado_display').text(displayText);
        
        // Recargar la tabla
        if (table) {
            table.ajax.reload(null, false);
        }
    });

    // Función para actualizar contadores
    function actualizarContadores() {
        $.ajax({
            url: '{{ route("aspirantes.api") }}',
            type: 'GET',
            data: {
                get_counts: true,
                filtro_campania: $('#filtro_campania').val(),
                filtro_programa: $('#filtro_programa').val(),
                filtro_genero: $('#filtro_genero').val()
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.counts) {
                    // Actualizar contadores en los botones
                    $('[data-count]').each(function() {
                        const countType = $(this).data('count');
                        const count = response.counts[countType] || 0;
                        $(this).text(count);
                    });
                }
            }
        });
    }

    // Inicializar DataTable
    table = $('#aspirantesTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: false,
        autoWidth: false,
        scrollX: true,
        ajax: {
            url: '{{ route("aspirantes.api") }}',
            type: 'GET',
            data: function(d) {
                d.filtro_campania = $('#filtro_campania').val();
                d.filtro_programa = $('#filtro_programa').val();
                d.filtro_estado = $('#filtro_estado_hidden').val();
                d.filtro_genero = $('#filtro_genero').val();
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        },
        columns: [
            {
                data: 'numero_identificacion',
                render: function(data, type, row) {
                    var url = '{{ route("aspirantes.show", ":id") }}'.replace(':id', row.id_aspirante);
                    return `<a href="${url}" 
                            style="display: block; padding: 8px 16px; color: rgb(121, 126, 135); font-weight: bold; 
                                   text-decoration: none; border-radius: 6px; box-shadow: 0 1px 3px rgba(6, 0, 175, 0.94); 
                                   transition: all 0.3s ease;" 
                            onmouseover="this.style.transform='scale(1.05)'; this.style.color='rgb(60, 64, 70)';" 
                            onmouseout="this.style.transform='scale(1)'; this.style.color='rgb(121, 126, 135)';">
                                ${data}
                            </a>`;
                }
            },
            { data: 'nombres_aspirante' },
            { data: 'apellidos_aspirante' },
            {
                data: 'edad',
                render: function(data, type, row) {
                    if (!row.fecha_nacimiento) {
                        return `<div class="age-container">
                                    <span class="age-text">${data} años</span>
                                </div>`;
                    }

                    try {
                        var partes = row.fecha_nacimiento.split('-');
                        var anio = parseInt(partes[0]);
                        var mes = parseInt(partes[1]) - 1;
                        var dia = parseInt(partes[2]);

                        var fechaNacimiento = new Date(anio, mes, dia);
                        var hoy = new Date();
                        hoy.setHours(0, 0, 0, 0);

                        var cumpleEsteAnio = new Date(hoy.getFullYear(), fechaNacimiento.getMonth(), fechaNacimiento.getDate());
                        var esCumpleanos = hoy.getTime() === cumpleEsteAnio.getTime();

                        var iconoCumpleanos = esCumpleanos
                            ? '<i class="fas fa-birthday-cake birthday-icon" style="color:#e74c3c; margin-left: 8px;" title="¡Hoy es su cumpleaños! 🎂"></i>'
                            : '';

                        return `<div class="age-container">
                                    <span class="age-text">${data} años</span>
                                    ${iconoCumpleanos}
                                </div>`;
                    } catch (error) {
                        return `<div class="age-container">
                                    <span class="age-text">${data} años</span>
                                </div>`;
                    }
                }
            },
            {
                data: 'numero_celular',
                render: function(data) {
                    if (!data) return '<span class="text-muted">N/A</span>';
                    return `<div class="contact-container whatsapp-contact">
                                <a href="https://wa.me/${data.replace(/[^0-9]/g, '')}" target="_blank" class="contact-link">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                                <span class="contact-text">${data}</span>
                            </div>`;
                }
            },
            {
                data: 'email_aspirante',
                render: function(data) {
                    if (!data) return '<span class="text-muted">N/A</span>';
                    return `<div class="contact-container email-contact">
                                <a href="https://mail.google.com/mail/?view=cm&fs=1&to=${data}" target="_blank" class="contact-link">
                                    <i class="fas fa-envelope"></i>
                                </a>
                                <span class="contact-text">${data}</span>
                            </div>`;
                }
            },
            { data: 'departamento' },
            { data: 'municipio' },
            {
                data: 'genero',
                render: function(data) {
                    if (!data) return '<span class="text-muted">N/A</span>';
                    var genero = data.toLowerCase();
                    var colorClass = genero === 'masculino' ? 'text-primary' : 
                                    genero === 'femenino' ? 'text-danger' : 'text-muted';
                    return `<span class="${colorClass} fw-bold">${data}</span>`;
                }
            },
            { data: 'programa' },
            {
                data: 'created_at',
                render: function(data) {
                    return data ? new Date(data).toLocaleDateString('es-ES') : 'N/A';
                }
            },
            { data: 'campania' },
            {
                data: 'estado',
                render: function(data) {
                    return data === 'Activo' ? 
                           '<span class="badge bg-success">Activo</span>' : 
                           '<span class="badge bg-warning">Inactivo</span>';
                }
            },
            {
                data: 'contacto',
                render: function(data) {
                    return data === 'Sin seguimiento' ? 
                           '<span class="badge bg-secondary">Sin seguimiento</span>' : 
                           '<span class="badge bg-primary">' + data + '</span>';
                }
            },
            { data: 'acciones', orderable: false, searchable: false }
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
            search: "Buscar:",
            zeroRecords: "No se encontraron resultados",
            info: "Mostrando _START_ a _END_ de _TOTAL_ Interesados",
            infoEmpty: "Mostrando 0 a 0 de 0 Interesados",
            infoFiltered: "(filtrado de _MAX_ Interesados totales)",
            paginate: {
                first: "Primero",
                last: "Último",
                next: "Siguiente",
                previous: "Anterior"
            },
            lengthMenu: "Mostrar _MENU_ Interesados por página"
        },
        pageLength: 25,
        scrollX: true,
       drawCallback: function(settings) {
    var info = this.api().page.info();
    $('#total-aspirantes').text(info.recordsDisplay);


}


    });

    // Function debounce
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Event listeners para los filtros con debounce
    const reloadTable = debounce(function() {
        table.ajax.reload();
    }, 300);

    $('#filtro_campania, #filtro_programa, #filtro_genero').on('change', reloadTable);

    // Cargar municipios
    $('#cod_departamento').on('change', function() {
        var departamentoId = $(this).val();
        var municipioSelect = $('#cod_municipio');
        
        municipioSelect.empty().append('<option value="">Selecciona un Municipio</option>');
        
        if (departamentoId) {
            $.ajax({
                url: '/api/municipios/' + departamentoId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $.each(data, function(key, municipio) {
                        municipioSelect.append('<option value="' + municipio.cod_municipio + '">' + municipio.nombre_municipio + '</option>');
                    });
                },
                error: function() {
                    alert('Error al cargar los municipios');
                }
            });
        }
    });

    // Cargar contadores iniciales
    actualizarContadores();

    // Ajustar columnas al redimensionar
    $(window).on('resize', function() {
        if (table) {
            table.columns.adjust();
        }
    });
});
</script>