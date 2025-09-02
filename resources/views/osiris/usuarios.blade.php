<meta name="csrf-token" content="{{ csrf_token() }}">


@include('layout.nav')

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="titulo_osiris">Gestión de Usuarios</h1>
            
             @include('layout.msj')

            <div class="card mb-4">
                <div class="card-header">
                    <div class="button-container">
                        <button class="custom-button" data-bs-toggle="modal" data-bs-target="#createUserModal">
                            <i class="fas fa-plus-circle button-icon"></i>
                            <span>Agregar Usuario</span>
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Correo</th>
                                    <th>Programa</th>
                                    <th>Último Acceso</th>
                                    <th>Rol</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Modal para crear un nuevo usuario -->
            <div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form action="{{ route('osiris.usuarios.store') }}" method="POST" id="createUserForm">
                        @csrf
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="createUserModalLabel">
                                    <i class="fas fa-user-plus me-2"></i>Agregar Nuevo Usuario
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="nombres" class="form-label">
                                            <i class="fas fa-user me-1"></i>Nombres Completos *
                                        </label>
                                        <input type="text" class="form-control" id="nombres" name="nombres" required 
                                               placeholder="Ingrese los nombres completos">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="correo" class="form-label">
                                            <i class="fas fa-envelope me-1"></i>Correo Institucional *
                                        </label>
                                        <input type="email" class="form-control" id="correo" name="correo" required 
                                               placeholder="usuario@umariana.edu.co">
                                        <div class="form-text">Debe ser un correo con dominio @umariana.edu.co</div>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="cod_programa" class="form-label">
                                            <i class="fas fa-graduation-cap me-1"></i>Programa Académico
                                        </label>
                                        <select class="form-select" id="cod_programa" name="cod_programa">
                                            <option value="">Seleccionar programa (opcional)</option>
                                            @foreach($programas as $programa)
                                                <option value="{{ $programa->cod_programa }}">{{ $programa->nombre_programa }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-1"></i>Cancelar
                                </button>
                                <button type="submit" class="btn btn-primary" id="btnGuardar">
                                    <i class="fas fa-save me-1"></i>Guardar Usuario
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal para editar usuario -->
            <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form id="editUserForm" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editUserModalLabel">
                                    <i class="fas fa-user-edit me-2"></i>Editar Usuario
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body" id="editModalBody">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="edit_nombres" class="form-label">
                                            <i class="fas fa-user me-1"></i>Nombres Completos *
                                        </label>
                                        <input type="text" class="form-control" id="edit_nombres" name="nombres" required>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="edit_correo" class="form-label">
                                            <i class="fas fa-envelope me-1"></i>Correo Institucional *
                                        </label>
                                        <input type="email" class="form-control" id="edit_correo" name="correo" required>
                                        <div class="form-text">Debe ser un correo con dominio @umariana.edu.co</div>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="edit_cod_programa" class="form-label">
                                            <i class="fas fa-graduation-cap me-1"></i>Programa Académico
                                        </label>
                                        <select class="form-select" id="edit_cod_programa" name="cod_programa">
                                            <option value="">Seleccionar programa (opcional)</option>
                                            @foreach($programas as $programa)
                                                <option value="{{ $programa->cod_programa }}">{{ $programa->nombre_programa }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-1"></i>Cancelar
                                </button>
                                <button type="submit" class="btn btn-primary" id="btnActualizar">
                                    <i class="fas fa-save me-1"></i>Actualizar Usuario
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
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

    // Datos de roles pasados desde el controlador
    const roles = @json($roles ?? []);
    
    // Variables globales
    let pendingForm = null;
    let table;

    // Inicializar DataTable
    table = $('#datatablesSimple').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        autoWidth: false,
        scrollX: true,
        ajax: {
            url: '{{ route("osiris.usuarios.get") }}',
            error: function(xhr, error, code) {
                console.error('Error en DataTables:', error);
                showAlert('Error al cargar los datos de la tabla', 'danger');
            }
        },
        columns: [
            { 
                data: 'nombres', 
                name: 'nombres',
                width: '20%'
            },
            { 
                data: 'correo', 
                name: 'correo',
                width: '20%'
            },
            { 
                data: 'programa', 
                name: 'programa',
                width: '18%'
            },
            { 
                data: 'ultimo_acceso', 
                name: 'ultimo_acceso',
                width: '15%'
            },
            {
                data: 'rol',
                name: 'rol',
                width: '12%',
                orderable: false,
                render: function(data, type, row) {
                    let options = '<option value="">Sin rol</option>';
                    roles.forEach(function(rol) {
                        const selected = data === rol.name ? 'selected' : '';
                        options += `<option value="${rol.id}" ${selected}>${rol.name}</option>`;
                    });
                    
                    return `
                        <form action="/usuarios/${row.id}/rol" method="POST" id="roleForm_${row.id}">
                            <input type="hidden" name="_token" value="${$('meta[name="csrf-token"]').attr('content')}">
                            <input type="hidden" name="_method" value="PUT">
                            <select name="rol" class="form-select role-select" onchange="handleRoleChange('${row.nombres}', this.form)">
                                ${options}
                            </select>
                        </form>
                    `;
                }
            },
            { 
                data: 'estado', 
                name: 'estado',
                width: '8%',
                render: function(data, type, row) {
                    const isActive = data === 'Activo';
                    const badgeClass = isActive ? 'bg-success' : 'bg-danger';
                    const icon = isActive ? 'fa-check-circle' : 'fa-times-circle';
                    return `<span class="badge ${badgeClass}"><i class="fas ${icon} me-1"></i>${data}</span>`;
                }
            },
            {
                data: null,
                name: 'acciones',
                width: '7%',
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    const isActive = row.estado === 'Activo';
                    const actionButton = isActive ?
                        `<button type="button" class="boton_inactivar_icon" title="Inactivar usuario" 
                                onclick="handleStatusChange('${row.nombres}', '/usuarios/${row.id}/inactivar', 'inactivar')">
                            <i class="fas fa-user-times"></i>
                        </button>` :
                        `<button type="button" class="boton_activar_icon" title="Activar usuario" 
                                onclick="handleStatusChange('${row.nombres}', '/usuarios/${row.id}/activar', 'activar')">
                            <i class="fas fa-user-check"></i>
                        </button>`;
                    
                    return `
                        <div class="d-flex gap-2 justify-content-center">
                            <button class="boton_editar" title="Editar usuario" onclick="loadEditModal(${row.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            ${actionButton}
                        </div>
                    `;
                }
            }
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
            search: "Buscar:",
            zeroRecords: "No se encontraron usuarios",
            info: "Mostrando _START_ a _END_ de _TOTAL_ usuarios",
            infoEmpty: "Mostrando 0 a 0 de 0 usuarios",
            infoFiltered: "(filtrado de _MAX_ usuarios totales)",
            paginate: {
                first: "Primero",
                last: "Último",
                next: "Siguiente",
                previous: "Anterior"
            },
            lengthMenu: "Mostrar _MENU_ usuarios por página"
        },
        pageLength: 25,
        order: [[0, 'asc']],
        columnDefs: [
            { targets: [4, 6], orderable: false },
            { targets: [6], searchable: false }
        ]
    });

    // Funciones globales
    window.loadEditModal = function(userId) {
        const originalContent = $('#editModalBody').html();
        
        // Mostrar loading
        $('#editModalBody').html(`
            <div class="text-center py-4">
                <div class="loading-spinner mx-auto mb-3"></div>
                <p>Cargando datos del usuario...</p>
            </div>
        `);
        $('#editUserModal').modal('show');
        
        $.ajax({
            url: `/usuarios/${userId}`,
            method: 'GET',
            success: function(data) {
                // Restaurar contenido original
                $('#editModalBody').html(originalContent);
                
                // Llenar formulario
                $('#edit_nombres').val(data.nombres);
                $('#edit_correo').val(data.correo);
                $('#edit_cod_programa').val(data.cod_programa || '');
                $('#editUserForm').attr('action', `/usuarios/${userId}`);
            },
            error: function(xhr) {
                $('#editUserModal').modal('hide');
                const message = xhr.responseJSON?.message || 'Error desconocido';
                showAlert(`Error al cargar los datos del usuario: ${message}`, 'danger');
            }
        });
    };

    window.handleRoleChange = function(userName, form) {
        showConfirmModal(`¿Está seguro de cambiar el rol del usuario ${userName}?`, function() {
            showButtonLoading('#confirmAction');
            form.submit();
        });
    };

    window.handleStatusChange = function(userName, url, action) {
        const actionText = action === 'activar' ? 'activar' : 'inactivar';
        showConfirmModal(`¿Está seguro de ${actionText} al usuario ${userName}?`, function() {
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

    // Validación de correo institucional
    function validateInstitutionalEmail(input) {
        const email = input.val().trim();
        if (email && !email.endsWith('@umariana.edu.co')) {
            input.addClass('is-invalid');
            input.siblings('.invalid-feedback').text('El correo debe ser del dominio @umariana.edu.co');
            return false;
        } else {
            input.removeClass('is-invalid').addClass('is-valid');
            return true;
        }
    }

    // Eventos de validación en tiempo real
    $('#correo, #edit_correo').on('blur', function() {
        validateInstitutionalEmail($(this));
    });

    $('#nombres, #edit_nombres').on('blur', function() {
        const nombres = $(this).val().trim();
        if (nombres.length < 2) {
            $(this).addClass('is-invalid');
            $(this).siblings('.invalid-feedback').text('Los nombres deben tener al menos 2 caracteres');
        } else {
            $(this).removeClass('is-invalid').addClass('is-valid');
        }
    });

    // Validación antes de enviar formularios
    $('#createUserForm, #editUserForm').on('submit', function(e) {
        const form = $(this);
        const isEdit = form.attr('id') === 'editUserForm';
        const correoInput = isEdit ? $('#edit_correo') : $('#correo');
        const nombresInput = isEdit ? $('#edit_nombres') : $('#nombres');
        
        let isValid = true;
        
        // Validar nombres
        if (nombresInput.val().trim().length < 2) {
            nombresInput.addClass('is-invalid');
            nombresInput.siblings('.invalid-feedback').text('Los nombres son obligatorios');
            isValid = false;
        }
        
        // Validar correo
        if (!validateInstitutionalEmail(correoInput)) {
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            showAlert('Por favor, corrija los errores en el formulario', 'warning');
            return false;
        }
        
        // Mostrar loading en botón
        const button = isEdit ? '#btnActualizar' : '#btnGuardar';
        showButtonLoading(button);
    });

    // Limpiar formulario al cerrar modal de crear
    $('#createUserModal').on('hidden.bs.modal', function() {
        $('#createUserForm')[0].reset();
        $('#createUserForm .is-valid, #createUserForm .is-invalid').removeClass('is-valid is-invalid');
        hideButtonLoading('#btnGuardar');
    });

    // Limpiar formulario al cerrar modal de editar
    $('#editUserModal').on('hidden.bs.modal', function() {
        $('#editUserForm .is-valid, #editUserForm .is-invalid').removeClass('is-valid is-invalid');
        hideButtonLoading('#btnActualizar');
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

