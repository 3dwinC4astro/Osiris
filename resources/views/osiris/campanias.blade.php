@include('layout.nav')

<meta name="csrf-token" content="{{ csrf_token() }}">

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="titulo_osiris">Gestión de Campañas</h1>
            @include('layout.msj')

            <div class="card mb-4">
                <div class="card-header">
                    <div class="button-container">
                        @if(auth()->user()->hasRole('administrador') || auth()->user()->hasRole('mercadeo'))
                            <button class="custom-button" data-bs-toggle="modal" data-bs-target="#createCampaniaModal">
                                <i class="fas fa-plus-circle button-icon"></i>
                                <span>Agregar Campaña</span>
                            </button>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Nombre Campaña</th>
                                    <th>Fecha de Inicio</th>
                                    <th>Fecha de Fin</th>
                                    <th>Días</th>
                                    <th>Total Interesados</th>
                                    <th>Estado</th>
                                    @if(auth()->user()->hasRole('administrador') || auth()->user()->hasRole('mercadeo'))
                                        <th>Acciones</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Modal para crear una nueva campaña -->
            @if(auth()->user()->hasRole('administrador') || auth()->user()->hasRole('mercadeo'))
            <div class="modal fade" id="createCampaniaModal" tabindex="-1" aria-labelledby="createCampaniaModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form action="{{ route('osiris.campanias.store') }}" method="POST" id="createCampaniaForm">
                        @csrf
                        <input type="hidden" name="cod_usuario" value="{{ auth()->id() }}">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="createCampaniaModalLabel">
                                    <i class="fas fa-bullhorn me-2"></i>Agregar Nueva Campaña
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="nombre_campania" class="form-label">
                                            <i class="fas fa-tag me-1"></i>Nombre de la Campaña *
                                        </label>
                                        <input type="text" class="form-control" id="nombre_campania" name="nombre_campania" required 
                                               maxlength="255" placeholder="Ingrese el nombre de la campaña">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="fecha_inicio" class="form-label">
                                            <i class="fas fa-calendar-plus me-1"></i>Fecha de Inicio *
                                        </label>
                                        <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" required>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="fecha_fin" class="form-label">
                                            <i class="fas fa-calendar-minus me-1"></i>Fecha de Fin *
                                        </label>
                                        <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" required>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-1"></i>Cancelar
                                </button>
                                <button type="submit" class="btn btn-primary" id="btnGuardarCampania">
                                    <i class="fas fa-save me-1"></i>Guardar Campaña
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal para editar campaña -->
            <div class="modal fade" id="editCampaniaModal" tabindex="-1" aria-labelledby="editCampaniaModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form id="editCampaniaForm" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="edit_cod_campania" name="cod_campania">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editCampaniaModalLabel">
                                    <i class="fas fa-edit me-2"></i>Editar Campaña
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="edit_nombre_campania" class="form-label">
                                            <i class="fas fa-tag me-1"></i>Nombre de la Campaña *
                                        </label>
                                        <input type="text" class="form-control" id="edit_nombre_campania" name="nombre_campania" required
                                               maxlength="255" placeholder="Ingrese el nombre de la campaña">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_fecha_inicio" class="form-label">
                                            <i class="fas fa-calendar-plus me-1"></i>Fecha de Inicio *
                                        </label>
                                        <input type="date" class="form-control" id="edit_fecha_inicio" name="fecha_inicio" required>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_fecha_fin" class="form-label">
                                            <i class="fas fa-calendar-minus me-1"></i>Fecha de Fin *
                                        </label>
                                        <input type="date" class="form-control" id="edit_fecha_fin" name="fecha_fin" required>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-1"></i>Cancelar
                                </button>
                                <button type="button" class="btn btn-primary" id="btnActualizarCampania">
                                    <i class="fas fa-save me-1"></i>Actualizar Campaña
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </main>
</div>

<!-- Modal de confirmación -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="confirmModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirmar Acción
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="confirmMessage">
                ¿Está seguro de realizar esta acción?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Cancelar
                </button>
                <button type="button" class="btn btn-warning" id="confirmAction">
                    <i class="fas fa-check me-1"></i>Confirmar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    // Configurar CSRF token para peticiones AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Función para validar fechas
    function validarFechas(fechaInicio, fechaFin) {
        const inicio = new Date(fechaInicio);
        const fin = new Date(fechaFin);

        if (fin <= inicio) {
            return 'La fecha de fin debe ser posterior a la fecha de inicio.';
        }
        
        return null;
    }

    // Función para mostrar errores de validación
    function mostrarError(input, mensaje) {
        input.addClass('is-invalid');
        input.next('.invalid-feedback').text(mensaje);
    }

    // Función para limpiar errores de validación
    function limpiarErrores(form) {
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').text('');
    }

    // Función para mostrar alertas
    function showAlert(message, type = 'info') {
        const alertClass = `alert-${type}`;
        const iconClass = type === 'danger' ? 'fa-exclamation-circle' : 
                         type === 'success' ? 'fa-check-circle' : 
                         type === 'warning' ? 'fa-exclamation-triangle' : 'fa-info-circle';
        
        const alert = $(`
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                <i class="fas ${iconClass} me-2"></i>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `);
        
        $('.titulo_osiris').after(alert);
        
        // Auto-dismiss después de 5 segundos
        setTimeout(() => {
            alert.alert('close');
        }, 5000);
    }

    // Función para mostrar modal de confirmación
    function showConfirmModal(message, callback) {
        $('#confirmMessage').text(message);
        $('#confirmModal').modal('show');
        
        $('#confirmAction').off('click').on('click', function() {
            $('#confirmModal').modal('hide');
            if (callback) callback();
        });
    }

    // Función para mostrar loading en botones
    function showButtonLoading(buttonSelector) {
        const button = $(buttonSelector);
        const originalHtml = button.html();
        button.data('original-html', originalHtml);
        button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Procesando...');
    }

    // Función para ocultar loading en botones
    function hideButtonLoading(buttonSelector) {
        const button = $(buttonSelector);
        const originalHtml = button.data('original-html');
        if (originalHtml) {
            button.prop('disabled', false).html(originalHtml);
        }
    }

    // Inicializar DataTables
    const table = $('#datatablesSimple').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        autoWidth: false,
        ordering: false,
        ajax: {
            url: '{{ route("osiris.campanias.api") }}',
            type: 'GET',
            beforeSend: function() {
                $('.preloader').show();
            },
            complete: function() {
                $('.preloader').hide();
            },
            error: function(xhr, error, code) {
                console.error('Error al cargar datos:', error);
                showAlert('Error al cargar los datos. Por favor, recargue la página.', 'danger');
            }
        },
        columns: [
            { 
                data: 'nombre_campania', 
                orderable: false,
                render: function(data, type, row) {
                    return data ? data : '-';
                }
            },
            { 
                data: 'fecha_inicio', 
                orderable: false,
                render: function(data, type, row) {
                    if (data && type === 'display') {
                        const fecha = new Date(data);
                        return fecha.toLocaleDateString('es-ES');
                    }
                    return data ? data : '-';
                }
            },
            { 
                data: 'fecha_fin', 
                orderable: false,
                render: function(data, type, row) {
                    if (data && type === 'display') {
                        const fecha = new Date(data);
                        return fecha.toLocaleDateString('es-ES');
                    }
                    return data ? data : '-';
                }
            },
            { 
                data: 'dias', 
                orderable: false,
                render: function(data, type, row) {
                    return data ? data : '0';
                }
            },
            { 
                data: 'total_aspirantes', 
                orderable: false,
                render: function(data, type, row) {
                    return data ? parseInt(data).toLocaleString('es-ES') : '0';
                }
            },
            {
                data: 'estado',
                orderable: false,
                render: function(data, type, row) {
                    if (data === 'Activo') {
                        return '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Activo</span>';
                    } else {
                        return '<span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i>Inactivo</span>';
                    }
                }
            },
            @if(auth()->user()->hasRole('administrador') || auth()->user()->hasRole('mercadeo'))
            {
                data: null,
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    const editBtn = `<button class="btn btn-sm btn-outline-primary me-1 boton_editar" 
                                           title="Modificar" 
                                           data-cod="${data.cod_campania}" 
                                           data-nombre="${data.nombre_campania || ''}" 
                                           data-inicio="${data.fecha_inicio || ''}" 
                                           data-fin="${data.fecha_fin || ''}">
                                        <i class="fas fa-edit"></i>
                                     </button>`;
                    
                    let statusBtn = '';
                    if (data.estado === 'Activo') {
                        statusBtn = `<button type="button" class="boton_inactivar_icon" 
                                           title="Inactivar campaña" 
                                           onclick="handleStatusChange('${data.nombre_campania}', '/campañas/${data.cod_campania}/inactivar', 'inactivar')">
                                        <i class="fas fa-toggle-off"></i>
                                     </button>`;
                    } else {
                        statusBtn = `<button type="button" class="boton_activar_icon" 
                                           title="Activar campaña" 
                                           onclick="handleStatusChange('${data.nombre_campania}', '/campañas/${data.cod_campania}/activar', 'activar')">
                                        <i class="fas fa-toggle-on"></i>
                                     </button>`;
                    }
                    
                    return `<div class="d-flex gap-1">${editBtn}${statusBtn}</div>`;
                }
            }
            @endif
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
            search: "Buscar:",
            zeroRecords: "No se encontraron campañas",
            info: "Mostrando _START_ a _END_ de _TOTAL_ campañas",
            infoEmpty: "Mostrando 0 a 0 de 0 campañas",
            infoFiltered: "(filtrado de _MAX_ campañas totales)",
            paginate: {
                first: "Primero",
                last: "Último",
                next: "Siguiente",
                previous: "Anterior"
            },
            lengthMenu: "Mostrar _MENU_ campañas por página"
        },
        pageLength: 25,
        scrollX: true
    });

    // Funciones globales para manejar edición y cambio de estado
    @if(auth()->user()->hasRole('administrador') || auth()->user()->hasRole('mercadeo'))
    window.handleStatusChange = function(campaniaName, url, action) {
        const actionText = action === 'activar' ? 'activar' : 'inactivar';
        showConfirmModal(`¿Está seguro de ${actionText} la campaña "${campaniaName}"?`, function() {
            showButtonLoading('#confirmAction');
            
            const form = $('<form>', {
                method: 'POST',
                action: url
            });
            form.append($('<input>', {
                type: 'hidden',
                name: '_token',
                value: $('meta[name="csrf-token"]').attr('content')
            }));
            
            $('body').append(form);
            form.submit();
        });
    };
    @endif

    // Recalcular el diseño dinámicamente
    $(window).on('resize', function() {
        table.columns.adjust();
    });

    table.on('draw', function() {
        table.columns.adjust();
    });

    // Validación de fechas en tiempo real
    $('#fecha_inicio, #fecha_fin').on('change', function() {
        const fechaInicio = $('#fecha_inicio').val();
        const fechaFin = $('#fecha_fin').val();
        
        if (fechaInicio && fechaFin) {
            const error = validarFechas(fechaInicio, fechaFin);
            if (error) {
                mostrarError($('#fecha_fin'), error);
            } else {
                limpiarErrores($('#createCampaniaForm'));
            }
        }
    });

    // Validación para modal de edición
    $('#edit_fecha_inicio, #edit_fecha_fin').on('change', function() {
        const fechaInicio = $('#edit_fecha_inicio').val();
        const fechaFin = $('#edit_fecha_fin').val();
        
        if (fechaInicio && fechaFin) {
            const error = validarFechas(fechaInicio, fechaFin);
            if (error) {
                mostrarError($('#edit_fecha_fin'), error);
            } else {
                limpiarErrores($('#editCampaniaForm'));
            }
        }
    });

    // Validación del formulario de agregar
    $('#createCampaniaForm').on('submit', function(e) {
        e.preventDefault();
        
        limpiarErrores($(this));
        let isValid = true;
        
        // Validar nombre
        const nombre = $('#nombre_campania').val().trim();
        if (!nombre) {
            mostrarError($('#nombre_campania'), 'El nombre de la campaña es obligatorio.');
            isValid = false;
        } else if (nombre.length < 3) {
            mostrarError($('#nombre_campania'), 'El nombre debe tener al menos 3 caracteres.');
            isValid = false;
        }
        
        // Validar fechas
        const fechaInicio = $('#fecha_inicio').val();
        const fechaFin = $('#fecha_fin').val();
        
        if (!fechaInicio) {
            mostrarError($('#fecha_inicio'), 'La fecha de inicio es obligatoria.');
            isValid = false;
        }
        
        if (!fechaFin) {
            mostrarError($('#fecha_fin'), 'La fecha de fin es obligatoria.');
            isValid = false;
        }
        
        if (fechaInicio && fechaFin) {
            const error = validarFechas(fechaInicio, fechaFin);
            if (error) {
                mostrarError($('#fecha_fin'), error);
                isValid = false;
            }
        }
        
        if (isValid) {
            showButtonLoading('#btnGuardarCampania');
            this.submit();
        } else {
            showAlert('Por favor, corrija los errores en el formulario', 'warning');
        }
    });

    // Manejador para el botón editar
    $('#datatablesSimple').on('click', '.boton_editar', function() {
        const codCampania = $(this).data('cod');
        const nombreCampania = $(this).data('nombre') || '';
        const fechaInicio = $(this).data('inicio') || '';
        const fechaFin = $(this).data('fin') || '';
        
        // Limpiar errores previos
        limpiarErrores($('#editCampaniaForm'));
        
        // Poblar el formulario
        $('#edit_cod_campania').val(codCampania);
        $('#edit_nombre_campania').val(nombreCampania);
        $('#edit_fecha_inicio').val(fechaInicio);
        $('#edit_fecha_fin').val(fechaFin);
        
        // Configurar la URL de acción
        $('#editCampaniaForm').attr('action', '/campañas/' + codCampania);
        
        // Mostrar el modal
        $('#editCampaniaModal').modal('show');
    });

    // Manejador para el botón actualizar
    $('#btnActualizarCampania').click(function() {
        const form = $('#editCampaniaForm');
        
        limpiarErrores(form);
        let isValid = true;
        
        // Validar nombre
        const nombre = $('#edit_nombre_campania').val().trim();
        if (!nombre) {
            mostrarError($('#edit_nombre_campania'), 'El nombre de la campaña es obligatorio.');
            isValid = false;
        } else if (nombre.length < 3) {
            mostrarError($('#edit_nombre_campania'), 'El nombre debe tener al menos 3 caracteres.');
            isValid = false;
        }
        
        // Validar fechas
        const fechaInicio = $('#edit_fecha_inicio').val();
        const fechaFin = $('#edit_fecha_fin').val();
        
        if (!fechaInicio) {
            mostrarError($('#edit_fecha_inicio'), 'La fecha de inicio es obligatoria.');
            isValid = false;
        }
        
        if (!fechaFin) {
            mostrarError($('#edit_fecha_fin'), 'La fecha de fin es obligatoria.');
            isValid = false;
        }
        
        if (fechaInicio && fechaFin) {
            const error = validarFechas(fechaInicio, fechaFin);
            if (error) {
                mostrarError($('#edit_fecha_fin'), error);
                isValid = false;
            }
        }
        
        if (isValid) {
            showButtonLoading('#btnActualizarCampania');
            form.submit();
        } else {
            showAlert('Por favor, corrija los errores en el formulario', 'warning');
        }
    });

    // Limpiar formularios al cerrar modales
    $('#createCampaniaModal, #editCampaniaModal').on('hidden.bs.modal', function() {
        const form = $(this).find('form');
        form[0].reset();
        limpiarErrores(form);
        
        // Restaurar botones
        hideButtonLoading('#btnGuardarCampania');
        hideButtonLoading('#btnActualizarCampania');
    });
});
</script>