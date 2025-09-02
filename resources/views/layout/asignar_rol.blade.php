<!-- Modal General de Confirmación -->
<div class="modal fade" id="generalConfirmationModal" tabindex="-1" aria-labelledby="generalConfirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="generalConfirmationModalLabel">Confirmar Acción</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalBodyContent">
                ¿Estás seguro de realizar esta acción?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmActionButton">Confirmar</button>
            </div>
        </div>
    </div>
</div>

<script>
function prepareModal(message, form) {
    // Cambiar el contenido del cuerpo del modal
    document.getElementById('modalBodyContent').innerHTML = message;

    // Asignar el formulario que se debe enviar al botón de confirmación
    document.getElementById('confirmActionButton').onclick = function() {
        form.submit();  // Envía el formulario cuando se confirma
    };

    // Abrir el modal
    var modal = new bootstrap.Modal(document.getElementById('generalConfirmationModal'));
    modal.show();
}
</script>
