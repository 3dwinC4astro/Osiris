
<div class="modal fade" id="{{$id}}" tabindex="-1" aria-labelledby="{{$id}}Label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="{{$id}}Label">{{ $titulo }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{ $mensaje }}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ $botonCancelar ?? 'Cancelar' }}</button>
                <button type="button" class="btn {{ $tipoBoton ?? 'btn-danger' }}" onclick="{{ $accion }}">{{ $botonConfirmar ?? 'Confirmar' }}</button>
            </div>
        </div>
    </div>
</div>