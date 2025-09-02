<!-- Contenedor flex para mostrar las tarjetas horizontalmente -->
<div class="d-flex justify-content-between gap-3">
    <div class="card mb-3 flex-grow-1 hover-effect" style="flex-basis: 18%; min-width: 0; background: linear-gradient(to right, #141B65, #3B46A3); color: white;">
        <div class="card-body py-2">
        <p class="card-text total"> {{ $programasPorFacultad['Facultad de Humanidades y Ciencias Sociales'] ?? '0' }} <i class="fas fa-users"></i></p>
        <h5 class="card-title">Facultad de Humanidades y Ciencias Sociales</h5>
        </div>
    </div>
    <div class="card mb-3 flex-grow-1 hover-effect" style="flex-basis: 18%; min-width: 0; background: linear-gradient(to right, #3772FF, #91ABFF); color: white;">
        <div class="card-body py-2">
        <p class="card-text total">{{ $programasPorFacultad['Facultad de Ciencias Contables, Económicas y Administrativas'] ?? '0' }} <i class="fas fa-chart-line"></i></p>
            <h5 class="card-title">Facultad de Ciencias Contables, Económicas y Administrativas</h5>
        </div>
    </div>
    <div class="card mb-3 flex-grow-1 hover-effect" style="flex-basis: 18%; min-width: 0; background: linear-gradient(to right, #DF2935, #FF6B74); color: white;">
        <div class="card-body py-2">
        <p class="card-text total">{{ $programasPorFacultad['Facultad de Educación'] ?? '0' }} <i class="fas fa-graduation-cap"></i></p>
            <h5 class="card-title">Facultad de Educación</h5>
        </div>
    </div>
    <div class="card mb-3 flex-grow-1 hover-effect" style="flex-basis: 18%; min-width: 0; background: linear-gradient(to right, #24A148, #6FD08C); color: white;">
        <div class="card-body py-2">
        <p class="card-text total">{{ $programasPorFacultad['Facultad de Ciencias de la Salud'] ?? '0' }} <i class="fas fa-heartbeat"></i></p>
            <h5 class="card-title">Facultad de Ciencias de la Salud</h5>
        </div>
    </div>
    <div class="card mb-3 flex-grow-1 hover-effect" style="flex-basis: 18%; min-width: 0; background: linear-gradient(to right, #1C1D22, #4A4B55); color: white;">
        <div class="card-body py-2">
        <p class="card-text total"> {{ $programasPorFacultad['Facultad de Ingeniería'] ?? '0' }} <i class="fas fa-cogs"></i></p>
            <h5 class="card-title">Facultad de Ingeniería</h5>
        </div>
    </div>
</div>

<!-- CSS para el efecto hover y agrandar/centrar el número -->
<style>
    .hover-effect {
        transition: transform 0.3s, box-shadow 0.3s;
        border: none;
    }
    .hover-effect:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }

    .card-text {
        font-size: 30px; /* Aumenta el tamaño de la fuente */
        text-align: center; /* Centra el texto */
        font-weight: bold; /* Aumenta el peso de la fuente */
    }
</style>