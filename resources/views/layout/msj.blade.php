<!-- Incluimos la biblioteca Sweet Alert desde CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.7.32/sweetalert2.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.7.32/sweetalert2.all.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Configuración para detectar mensajes de sesión
        @if(session('success'))
            showSuccessMessage("{{ session('success') }}");
        @endif
        
        @if(session('error'))
            showErrorMessage("{{ session('error') }}");
        @endif
        
        
        // Funciones para mostrar las notificaciones con Sweet Alert
        function showSuccessMessage(message) {
            Swal.fire({
                title: '¡Éxito!',
                text: message,
                icon: 'success',
                confirmButtonColor: '#3085d6',
                timer: 3000,
                timerProgressBar: true,
                width: '450px', // Ajusta el ancho del cuadro
                padding: '10px', // Ajusta el padding
                fontSize: '14px' // Ajusta el tamaño de la fuente
            });
        }
        
        function showErrorMessage(message) {
            Swal.fire({
                title: '¡Error!',
                text: message,
                icon: 'error',
                confirmButtonColor: '#3085d6',
                timer: 3000,
                timerProgressBar: true,
                width: '450px', // Ajusta el ancho del cuadro
                padding: '10px', // Ajusta el padding
                fontSize: '14px' // Ajusta el tamaño de la fuente
            });
        }
    });
</script>
