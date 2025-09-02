@include('layout.nav')
  <style>
    :root {

      --accent-color: rgb(5, 177, 230);
      --light-color: #f8f9fa;
      --dark-color: #212529;
    }

    body {
      background-color: #f5f7fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .card {
      border: none;
      border-radius: 10px;
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
    }

    .card-header {
      background-color:rgb(28, 52, 158);   
      color: white;
      border-radius: 10px 10px 0 0 !important;
      padding: 1rem 1.5rem;
    }

    .form-control,
    .form-select {
      border-radius: 6px;
      padding: 0.6rem 0.75rem;
      border: 1px solid #ced4da;
    }

    .form-control:focus,
    .form-select:focus {
      border-color: var(--accent-color);
      box-shadow: 0 0 0 0.2rem rgba(76, 201, 240, 0.25);
    }

    .form-group {
      margin-bottom: 1.2rem;
    }

    .btn-primary {
    background-color:rgb(28, 52, 158);        /* Azul vibrante */
    border-color: #007aff;
    color: white;
    font-size: 1.1rem;                /* Texto un poco más grande */
    padding: 12px 24px;               /* Botón más grande */
    border-radius: 6px;               /* Esquinas redondeadas */
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Sombra sutil */
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background-color:rgb(28, 52, 158);       /* Verde al pasar el mouse */
    border-color: #007aff;
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2); /* Sombra más intensa */
    transform: scale(1.05);           /* Ligeramente más grande */
}


    .btn-secondary {
      background-color: #007aff;
      border-color: #6c757d;
    }

    .sb-sidenav-dark {
      background-color: var(--dark-color);
    }

    .form-label {
      font-weight: 500;
      color: #495057;
    }

    .section-header {
      border-bottom: 2px solid var(--primary-color);
      padding-bottom: 0.5rem;
      margin-bottom: 1.5rem;
      color: var(--primary-color);
    }

    /* Estilos para el área de comentarios */
    .comment-item {
      border-left: 3px solid var(--primary-color);
      padding: 10px 15px;
      margin-bottom: 15px;
      background-color: #f8f9fa;
      border-radius: 0 6px 6px 0;
    }

    .comment-header {
      display: flex;
      justify-content: space-between;
      margin-bottom: 5px;
      font-size: 0.85rem;
    }

    .comment-user {
      font-weight: 600;
      color: var(--primary-color);
    }

    .comment-date {
      color: #6c757d;
    }

    .comment-content {
      margin-top: 5px;
    }

    .comment-estado {
      display: inline-block;
      margin-right: 10px;
      padding: 2px 8px;
      border-radius: 4px;
      font-size: 0.75rem;
      font-weight: 600;
      background-color: #e9ecef;
    }
  </style>


<div id="layoutSidenav_content">
    <main>
        
        @include('layout.msj')
        <div class="container-fluid px-4 mt-4">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
            </div>
                <a href="{{ route('aspirantes.index') }}" style="
    display: inline-flex;
    align-items: center;
    padding: 10px 16px;
    background: linear-gradient(135deg, #224489ff, #4f46e5);
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    font-size: 15px;
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    transition: all 0.2s ease;
    margin-bottom: 16px;">
    <svg style="width: 18px; height: 18px; margin-right: 8px; fill: white;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
        <path d="M15 19l-7-7 7-7"/>
    </svg>
    Regresar
    <style>
        a:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.4);
        }
    </style>
</a>

            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="m-0">{{ $aspirante->nombres_aspirante }} {{ $aspirante->apellidos_aspirante }}</h3>

                  @php
                        $ultimoSeguimiento = $aspirante->seguimientos->sortByDesc('id')->first();
                    @endphp


                    @if($ultimoSeguimiento)
                        <span class="badge bg-primary" style="
                            padding: 6px 10px;
                            font-size: 0.85rem;
                            font-weight: 500;
                            letter-spacing: 0.3px;
                            border-radius: 6px;
                            box-shadow: 0 2px 4px rgba(10, 37, 64, 0.2);
                            text-transform: uppercase;
                            display: inline-flex;
                            align-items: center;"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 8px rgba(10, 37, 64, 0.3)';"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(10, 37, 64, 0.2)';">
                            {{ optional($ultimoSeguimiento->estado)->nombre ?? 'No definido' }}
                        </span>
                    @else
                        <span class="badge bg-secondary">Sin seguimiento</span>
                    @endif
                </div>

                <div class="card-body">
                    <form id="formModificarAspirante{{ $aspirante->id_aspirante }}" method="POST" action="{{ route('aspirantes.update', $aspirante->id_aspirante) }}">
                        @csrf
                        @method('PUT')

                        <h4 class="section-header">Información Personal</h4>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="form-label" for="cod_tipo">Tipo Identificación</label>
                                <select class="form-select" id="cod_tipo" name="cod_tipo">
                                    @foreach($tiposIdentificacion as $tipo)
                                        <option value="{{ $tipo->cod_tipo }}" {{ $aspirante->cod_tipo == $tipo->cod_tipo ? 'selected' : '' }}>
                                            {{ $tipo->nombre_identificacion }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 form-group">
                                <label class="form-label" for="numero_identificacion">Número de Identificación</label>
                                <input type="text" class="form-control" id="numero_identificacion" name="numero_identificacion" value="{{ $aspirante->numero_identificacion }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 form-group">
                                <label class="form-label" for="nombres_aspirante">Nombres</label>
                                <input type="text" class="form-control" id="nombres_aspirante" name="nombres_aspirante" value="{{ $aspirante->nombres_aspirante }}">
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="form-label" for="apellidos_aspirante">Apellidos</label>
                                <input type="text" class="form-control" id="apellidos_aspirante" name="apellidos_aspirante" value="{{ $aspirante->apellidos_aspirante }}">
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="form-label" for="fecha_nacimiento">Fecha de Nacimiento</label>
                                <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" value="{{ $aspirante->fecha_nacimiento }}">
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="form-label" for="cod_genero">Género</label>
                                <select class="form-select" id="cod_genero" name="cod_genero">
                                    <option value="" disabled {{ empty($aspirante->cod_genero) ? 'selected' : '' }}>Selecciona su género</option>
                                    @foreach($generos as $genero)
                                        <option value="{{ $genero->cod_genero }}" {{ $aspirante->cod_genero == $genero->cod_genero ? 'selected' : '' }}>
                                            {{ $genero->nombre_genero }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 form-group">
                                <label class="form-label" for="numero_celular">Número de Celular</label>
                                <input type="tel" class="form-control" id="numero_celular" name="numero_celular" value="{{ $aspirante->numero_celular }}">
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="form-label" for="email_aspirante">Email</label>
                                <input type="email" class="form-control" id="email_aspirante" name="email_aspirante" value="{{ $aspirante->email_aspirante }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 form-group">
                                <label class="form-label" for="cod_departamento">Departamento</label>
                                <select class="form-select" id="cod_departamento" name="cod_departamento">
                                    <option value="" disabled {{ empty($aspirante->cod_departamento) ? 'selected' : '' }}>Selecciona un departamento</option>
                                    @foreach($departamentos as $departamento)
                                        <option value="{{ $departamento->cod_departamento }}" {{ $aspirante->cod_departamento == $departamento->cod_departamento ? 'selected' : '' }}>
                                            {{ $departamento->nombre_departamento }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 form-group">
                                <label class="form-label" for="cod_municipio">Municipio</label>
                                <select class="form-select" id="cod_municipio" name="cod_municipio">
                                    @foreach($municipios as $municipio)
                                        <option value="{{ $municipio->cod_municipio }}" {{ $aspirante->cod_municipio == $municipio->cod_municipio ? 'selected' : '' }}>
                                            {{ $municipio->nombre_municipio }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col form-group">
                                <label class="form-label" for="cod_programa">Programa</label>
                                <input type="text" class="form-control bg-light" id="cod_programa" 
                                    value="{{ $aspirante->programa->nombre_programa }}" readonly>
                                <input type="hidden" name="cod_programa" value="{{ $aspirante->cod_programa }}">
                            </div>

                            <div class="col form-group">
                                <label class="form-label" for="cod_campania">Campaña</label>
                                <select class="form-select" id="cod_campania" name="cod_campania">
                                    <option value="{{ $aspirante->cod_campania }}">{{ $aspirante->campania->nombre_campania ?? 'Selecciona una campaña' }}</option>
                                    @foreach($campanias as $campania)
                                        <option value="{{ $campania->cod_campania }}" {{ $aspirante->cod_campania == $campania->cod_campania ? 'selected' : '' }}>
                                            {{ $campania->nombre_campania }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col form-group">
                                <label class="form-label" for="created_at">Fecha de Creación</label>
                                <input type="text" class="form-control bg-light" id="created_at" value="{{ $aspirante->created_at->format('d-m-Y') }}" readonly>
                            </div>
                            <div class="col form-group">
                                <label class="form-label" for="updated_at">Fecha de Actualización</label>
                                <input type="text" class="form-control bg-light" id="updated_at" value="{{ $aspirante->updated_at->format('d-m-Y') }}" readonly>
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Guardar
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Nueva sección de comentarios -->
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="m-0">Seguimiento</h3>
                </div>
                <div class="card-body">
                   <!-- Formulario para agregar nuevos comentarios -->
                    <form action="{{ route('seguimientos.store') }}" method="POST">
                        @csrf

                        <!-- Campos ocultos -->
                        <input type="hidden" name="id_aspirante" value="{{ $aspirante->id_aspirante }}">
                        <input type="hidden" name="cod_usuario" value="{{ auth()->user()->id }}">
                        <input type="hidden" name="fecha_seguimiento" value="{{ now()->toDateString() }}">

                        <div class="row mb-3">
                            <!-- Observación -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="observacion_seguimiento" class="form-label">Agregar Observación</label>
                                    <textarea 
                                        class="form-control" 
                                        id="observacion_seguimiento" 
                                        name="observacion_seguimiento" 
                                        rows="4" 
                                        required
                                    ></textarea>
                                </div>
                            </div>

                            <!-- Estado y botón -->
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="cod_estado" class="form-label">Estado</label>
                                    <select 
                                        class="form-select" 
                                        id="cod_estado" 
                                        name="cod_estado" 
                                        required
                                    >
                                        <option value="" disabled selected>Selecciona un estado</option>
                                        @foreach($estados as $estado)
                                            <option value="{{ $estado->id }}">{{ $estado->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-plus-circle me-1"></i> Agregar Seguimiento
                                </button>
                            </div>
                        </div>
                    </form>



                    <h4 class="section-header">Historial de Seguimiento</h4>

                    @if($aspirante->seguimientos->isEmpty())
                        <p class="text-muted">No hay seguimientos registrados.</p>
                    @else
                        <ul class="list-group">
                            @foreach($aspirante->seguimientos->sortByDesc('id') as $seguimiento)
                                <li class="list-group-item">
                                    <div class="d-flex justify-content-between">
                                        <strong>
                                            {{ optional($seguimiento->usuario)->nombres ?? 'Usuario desconocido' }}
                                        </strong>
                                        <span class="text-muted">
                                            {{ $seguimiento->fecha_seguimiento ? \Carbon\Carbon::parse($seguimiento->fecha_seguimiento)->format('d/m/Y') : 'Fecha no disponible' }}
                                        </span>
                                    </div>
                                    <p class="mb-1">{{ $seguimiento->observacion_seguimiento }}</p>
                                    <small class="text-primary">
                                        Estado: {{ optional($seguimiento->estado)->nombre ?? 'No definido' }}
                                    </small>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
