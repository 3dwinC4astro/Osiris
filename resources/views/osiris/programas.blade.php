
    <meta name="csrf-token" content="{{ csrf_token() }}">


@include('layout.nav')

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="titulo_osiris">Gestión de Programas Académicos</h1>

            @include('layout.msj')

            <div class="card mb-4">
                <div class="card-header">
                    <div class="button-container">
                        @if(auth()->user()->hasRole('administrador') || auth()->user()->hasRole('mercadeo'))
                            <button class="custom-button" data-bs-toggle="modal" data-bs-target="#createProgramaModal">
                                <i class="fas fa-plus-circle button-icon"></i>
                                <span>Agregar Programa</span>
                            </button>
                        @endif
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Nombre Programa</th>
                                    <th>Tipo Programa</th>
                                    <th>Facultad</th>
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

            <!-- Modal para crear un nuevo programa -->
            @if(auth()->user()->hasRole('administrador') || auth()->user()->hasRole('mercadeo'))
            <div class="modal fade" id="createProgramaModal" tabindex="-1" aria-labelledby="createProgramaModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form action="{{ route('osiris.programas.store') }}" method="POST" id="createProgramaForm">
                        @csrf
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="createProgramaModalLabel">
                                    <i class="fas fa-graduation-cap me-2"></i>Agregar Nuevo Programa
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="nombre_programa" class="form-label">
                                            <i class="fas fa-book me-1"></i>Nombre del Programa *
                                        </label>
                                        <input type="text" class="form-control" id="nombre_programa" name="nombre_programa" required 
                                               placeholder="Ingrese el nombre del programa académico">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="cod_tipo_programa" class="form-label">
                                            <i class="fas fa-tags me-1"></i>Tipo de Programa *
                                        </label>
                                        <select class="form-select" id="cod_tipo_programa" name="cod_tipo_programa" required>
                                            <option value="">Seleccionar tipo</option>
                                            @foreach($tiposPrograma as $tipo)
                                                <option value="{{ $tipo->cod_tipo_programa }}">{{ $tipo->nombre_tipo_programa }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="cod_facultad" class="form-label">
                                            <i class="fas fa-university me-1"></i>Facultad *
                                        </label>
                                        <select class="form-select" id="cod_facultad" name="cod_facultad" required>
                                            <option value="">Seleccionar facultad</option>
                                            @foreach($facultades as $facultad)
                                                <option value="{{ $facultad->cod_facultad }}">{{ $facultad->nombre_facultad }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-1"></i>Cancelar
                                </button>
                                <button type="submit" class="btn btn-primary" id="btnGuardarPrograma">
                                    <i class="fas fa-save me-1"></i>Guardar Programa
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal para editar programa -->
            <div class="modal fade" id="editProgramaModal" tabindex="-1" aria-labelledby="editProgramaModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form id="editProgramaForm" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editProgramaModalLabel">
                                    <i class="fas fa-edit me-2"></i>Editar Programa
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body" id="editModalBody">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="edit_nombre_programa" class="form-label">
                                            <i class="fas fa-book me-1"></i>Nombre del Programa *
                                        </label>
                                        <input type="text" class="form-control" id="edit_nombre_programa" name="nombre_programa" required>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_cod_tipo_programa" class="form-label">
                                            <i class="fas fa-tags me-1"></i>Tipo de Programa *
                                        </label>
                                        <select class="form-select" id="edit_cod_tipo_programa" name="cod_tipo_programa" required>
                                            <option value="">Seleccionar tipo</option>
                                            @foreach($tiposPrograma as $tipo)
                                                <option value="{{ $tipo->cod_tipo_programa }}">{{ $tipo->nombre_tipo_programa }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_cod_facultad" class="form-label">
                                            <i class="fas fa-university me-1"></i>Facultad *
                                        </label>
                                        <select class="form-select" id="edit_cod_facultad" name="cod_facultad" required>
                                            <option value="">Seleccionar facultad</option>
                                            @foreach($facultades as $facultad)
                                                <option value="{{ $facultad->cod_facultad }}">{{ $facultad->nombre_facultad }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-1"></i>Cancelar
                                </button>
                                <button type="submit" class="btn btn-primary" id="btnActualizarPrograma">
                                    <i class="fas fa-save me-1"></i>Actualizar Programa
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

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    // Configurar CSRF token para todas las peticiones AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Variables globales
    let pendingForm = null;
    let table;
    const hasAdminRole = {{ auth()->user()->hasRole('administrador') || auth()->user()->hasRole('mercadeo') ? 'true' : 'false' }};

    // Configurar columnas según permisos
    let columns = [
        { 
            data: 'nombre_programa', 
            name: 'nombre_programa',
            width: '30%'
        },
        { 
            data: 'tipo_programa', 
            name: 'tipo_programa',
            width: '25%'
        },
        { 
            data: 'facultad', 
            name: 'facultad',
            width: '25%'
        },
        { 
            data: 'estado', 
            name: 'estado',
            width: hasAdminRole ? '10%' : '20%',
            render: function(data, type, row) {
                const isActive = data === 'Activo';
                const badgeClass = isActive ? 'bg-success' : 'bg-danger';
                const icon = isActive ? 'fa-check-circle' : 'fa-times-circle';
                return `<span class="badge ${badgeClass}"><i class="fas ${icon} me-1"></i>${data}</span>`;
            }
        }
    ];

    // Agregar columna de acciones solo si tiene permisos
    if (hasAdminRole) {
        columns.push({
            data: null,
            name: 'acciones',
            width: '10%',
            orderable: false,
            searchable: false,
            render: function(data, type, row) {
                const isActive = row.estado === 'Activo';
                const actionButton = isActive ?
                    `<button type="button" class="boton_inactivar_icon" title="Inactivar programa" 
                            onclick="handleStatusChange('${row.nombre_programa}', '/programas/${row.id}/inactivar', 'inactivar')">
                        <i class="fas fa-toggle-off"></i>
                    </button>` :
                    `<button type="button" class="boton_activar_icon" title="Activar programa" 
                            onclick="handleStatusChange('${row.nombre_programa}', '/programas/${row.id}/activar', 'activar')">
                        <i class="fas fa-toggle-on"></i>
                    </button>`;
                
                return `
                    <div class="d-flex gap-2 justify-content-center">
                        <button class="boton_editar" title="Editar programa" onclick="loadEditModal(${row.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        ${actionButton}
                    </div>
                `;
            }
        });
    }

    // Inicializar DataTable
    table = $('#datatablesSimple').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        autoWidth: false,
        scrollX: true,
        ajax: {
            url: '{{ route("osiris.programas.get") }}',
            error: function(xhr, error, code) {
                console.error('Error en DataTables:', error);
                showAlert('Error al cargar los datos de la tabla', 'danger');
            }
        },
        columns: columns,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
            search: "Buscar:",
            zeroRecords: "No se encontraron programas",
            info: "Mostrando _START_ a _END_ de _TOTAL_ programas",
            infoEmpty: "Mostrando 0 a 0 de 0 programas",
            infoFiltered: "(filtrado de _MAX_ programas totales)",
            paginate: {
                first: "Primero",
                last: "Último",
                next: "Siguiente",
                previous: "Anterior"
            },
            lengthMenu: "Mostrar _MENU_ programas por página"
        },
        pageLength: 25,
        order: [[0, 'asc']],
        columnDefs: [
            { targets: hasAdminRole ? [4] : [], orderable: false },
            { targets: hasAdminRole ? [4] : [], searchable: false }
        ]
    });

    // Funciones globales solo si tiene permisos de admin
    if (hasAdminRole) {
        window.loadEditModal = function(programaId) {
            const originalContent = $('#editModalBody').html();
            
            // Mostrar loading
            $('#editModalBody').html(`
                <div class="text-center py-4">
                    <div class="loading-spinner mx-auto mb-3"></div>
                    <p>Cargando datos del programa...</p>
                </div>
            `);
            $('#editProgramaModal').modal('show');
            
            $.ajax({
                url: `/programas/${programaId}`,
                method: 'GET',
                success: function(data) {
                    // Restaurar contenido original
                    $('#editModalBody').html(originalContent);
                    
                    // Llenar formulario
                    $('#edit_nombre_programa').val(data.nombre_programa);
                    $('#edit_cod_tipo_programa').val(data.cod_tipo_programa);
                    $('#edit_cod_facultad').val(data.cod_facultad);
                    $('#editProgramaForm').attr('action', `/programas/${programaId}`);
                },
                error: function(xhr) {
                    $('#editProgramaModal').modal('hide');
                    const message = xhr.responseJSON?.message || 'Error desconocido';
                    showAlert(`Error al cargar los datos del programa: ${message}`, 'danger');
                }
            });
        };

        window.handleStatusChange = function(programName, url, action) {
            const actionText = action === 'activar' ? 'activar' : 'inactivar';
            showConfirmModal(`¿Está seguro de ${actionText} el programa "${programName}"?`, function() {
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
    }

    // Validaciones en tiempo real
    $('#nombre_programa, #edit_nombre_programa').on('blur', function() {
        const nombre = $(this).val().trim();
        if (nombre.length < 3) {
            $(this).addClass('is-invalid');
            $(this).siblings('.invalid-feedback').text('El nombre debe tener al menos 3 caracteres');
        } else {
            $(this).removeClass('is-invalid').addClass('is-valid');
        }
    });

    // Validación de selects
    $('#cod_tipo_programa, #cod_facultad, #edit_cod_tipo_programa, #edit_cod_facultad').on('change', function() {
        if ($(this).val() === '') {
            $(this).addClass('is-invalid');
            $(this).siblings('.invalid-feedback').text('Este campo es obligatorio');
        } else {
            $(this).removeClass('is-invalid').addClass('is-valid');
        }
    });

    // Validación antes de enviar formularios
    $('#createProgramaForm, #editProgramaForm').on('submit', function(e) {
        const form = $(this);
        const isEdit = form.attr('id') === 'editProgramaForm';
        const prefix = isEdit ? 'edit_' : '';
        
        let isValid = true;
        
        // Validar campos requeridos
        const requiredFields = ['nombre_programa', 'cod_tipo_programa', 'cod_facultad'];
        requiredFields.forEach(field => {
            const input = $(`#${prefix}${field}`);
            const value = input.val().trim();
            
            if (!value || value === '') {
                input.addClass('is-invalid');
                input.siblings('.invalid-feedback').text('Este campo es obligatorio');
                isValid = false;
            }
        });
        
        // Validar nombre del programa
        const nombreInput = $(`#${prefix}nombre_programa`);
        if (nombreInput.val().trim().length < 3) {
            nombreInput.addClass('is-invalid');
            nombreInput.siblings('.invalid-feedback').text('El nombre debe tener al menos 3 caracteres');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            showAlert('Por favor, corrija los errores en el formulario', 'warning');
            return false;
        }
        
        // Mostrar loading en botón
        const button = isEdit ? '#btnActualizarPrograma' : '#btnGuardarPrograma';
        showButtonLoading(button);
    });

    // Limpiar formularios al cerrar modales
    $('#createProgramaModal').on('hidden.bs.modal', function() {
        $('#createProgramaForm')[0].reset();
        $('#createProgramaForm .is-valid, #createProgramaForm .is-invalid').removeClass('is-valid is-invalid');
        hideButtonLoading('#btnGuardarPrograma');
    });

    $('#editProgramaModal').on('hidden.bs.modal', function() {
        $('#editProgramaForm .is-valid, #editProgramaForm .is-invalid').removeClass('is-valid is-invalid');
        hideButtonLoading('#btnActualizarPrograma');
    });

    // Funciones auxiliares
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

    function showConfirmModal(message, callback) {
        $('#confirmMessage').text(message);
        $('#confirmModal').modal('show');
        
        $('#confirmAction').off('click').on('click', function() {
            $('#confirmModal').modal('hide');
            if (callback) callback();
        });
    }

    function showButtonLoading(buttonSelector) {
        const button = $(buttonSelector);
        const originalHtml = button.html();
        button.data('original-html', originalHtml);
        button.prop('disabled', true).html('<span class="loading-spinner me-2"></span>Procesando...');
    }

    function hideButtonLoading(buttonSelector) {
        const button = $(buttonSelector);
        const originalHtml = button.data('original-html');
        if (originalHtml) {
            button.prop('disabled', false).html(originalHtml);
        }
    }

    // Redimensionar tabla en cambio de ventana
    $(window).on('resize', function() {
        if (table) {
            table.columns.adjust().responsive.recalc();
        }
    });

    // Auto-dismiss alertas después de cargar la página
    setTimeout(() => {
        $('.alert').each(function() {
            $(this).alert('close');
        });
    }, 10000);
});
</script>
