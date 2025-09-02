<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <style>
        :root {
            /* Tema claro (por defecto) */
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --primary-light: #3b82f6;
            --secondary: #ec4899;
            --secondary-dark: #db2777;
            --secondary-light: #f472b6;
            --accent: #8b5cf6;
            --bg-primary: #ffffff;
            --bg-secondary: #f8fafc;
            --text-primary: #1f2937;
            --text-secondary: #4b5563;
            --text-muted: #6b7280;
            --border: #d1d5db;
            --success: #22c55e;
            --error: #ef4444;
            --warning: #f59e0b;
            --info: #0ea5e9;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --gradient: linear-gradient(to right, var(--primary), var(--secondary));
        }

        [data-theme="dark"] {
            --primary: #3b82f6;
            --primary-dark: #2563eb;
            --primary-light: #60a5fa;
            --secondary: #f472b6;
            --secondary-dark: #ec4899;
            --secondary-light: #f9a8d4;
            --accent: #a78bfa;
            --bg-primary: #1f2937;
            --bg-secondary: #111827;
            --text-primary: #f9fafb;
            --text-secondary: #e5e7eb;
            --text-muted: #9ca3af;
            --border: #374151;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
            --gradient: linear-gradient(to right, var(--primary), var(--accent));
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: background-color 0.3s, color 0.3s, border-color 0.3s;
        }

        body {
            background-color: var(--bg-secondary);
            color: var(--text-primary);
            line-height: 1.6;
        }

        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background-color: var(--bg-primary);
            border-radius: 12px;
            box-shadow: var(--shadow);
            position: relative;
        }

        h1 {
            font-size: 2.25rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
            text-align: center;
            font-weight: 700;
            position: relative;
            padding-bottom: 10px;
        }

        h1:after {
            content: '';
            position: absolute;
            width: 100px;
            height: 4px;
            background: var(--gradient);
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .form-row {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .form-col {
            flex: 1;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--text-primary);
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
            background-color: var(--bg-primary);
            color: var(--text-primary);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }

        .form-control.error {
            border-color: var(--error);
        }

        .error-message {
            color: var(--error);
            font-size: 0.85rem;
            margin-top: 0.25rem;
            display: none;
        }

        .btn {
            display: inline-block;
            font-weight: 600;
            text-align: center;
            border: none;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            border-radius: 8px;
            transition: all 0.3s;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--gradient);
            color: white;
            box-shadow: 0 4px 6px rgba(37, 99, 235, 0.25);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 14px rgba(37, 99, 235, 0.3);
        }

        .btn-primary:disabled {
            background: #ccc;
            cursor: not-allowed;
            box-shadow: none;
        }

        .btn-secondary {
            background: var(--secondary);
            color: white;
        }

        .btn-secondary:hover {
            background: var(--secondary-dark);
            transform: translateY(-2px);
        }

        .form-action {
            text-align: center;
            margin-top: 2rem;
        }

        .alert {
            position: fixed;
            top: 20px;
            left: 20px;
            padding: 1rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 1000;
            max-width: 350px;
            box-shadow: var(--shadow);
        }

        .alert.show {
            opacity: 1;
        }

        .alert-success {
            background-color: rgba(34, 197, 94, 0.1);
            color: var(--success);
            border-left: 4px solid var(--success);
        }

        .alert-error {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--error);
            border-left: 4px solid var(--error);
        }

        .alert-icon {
            margin-right: 0.75rem;
            font-size: 1.25rem;
        }

        .alert-message {
            flex: 1;
        }

        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.7);
            z-index: 999;
            justify-content: center;
            align-items: center;
        }

        [data-theme="dark"] .loading-overlay {
            background-color: rgba(31, 41, 55, 0.7);
        }

        .loading-spinner {
            width: 3rem;
            height: 3rem;
            border: 4px solid rgba(37, 99, 235, 0.2);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Theme Switcher */
        .theme-switch-wrapper {
            position: absolute;
            top: 1rem;
            right: 1rem;
            display: flex;
            align-items: center;
        }

        .theme-switch {
            display: inline-block;
            height: 28px;
            position: relative;
            width: 54px;
        }

        .theme-switch input {
            display: none;
        }

        .slider {
            background-color: #ccc;
            bottom: 0;
            cursor: pointer;
            left: 0;
            position: absolute;
            right: 0;
            top: 0;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            background-color: white;
            bottom: 4px;
            content: "";
            height: 20px;
            left: 4px;
            position: absolute;
            transition: .4s;
            width: 20px;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: var(--primary);
        }

        input:checked + .slider:before {
            transform: translateX(26px);
        }

        .theme-icon {
            margin-right: 0.5rem;
        }

        /* Input decorations */
        select.form-control {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.75rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            appearance: none;
        }

        /* Decoraciones para inputs con estado específico */
        .form-control:hover {
            border-color: var(--primary-light);
        }

        select.form-control option {
            background-color: var(--bg-primary);
            color: var(--text-primary);
        }

        /* Agregar un poco de estilo a campos con tipos específicos */
        input[type="date"].form-control {
            padding-right: 0.5rem;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .checkbox-group a {
            color: var(--primary);
            text-decoration: none;
        }

        .checkbox-group a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .form-row { flex-direction: column; gap: 0; }
            .container { padding: 1.5rem; margin: 1rem; }
            .theme-switch-wrapper { position: static; justify-content: center; margin-bottom: 1rem; }
        }
    </style>
</head>
<body>
    <div id="loading-overlay" class="loading-overlay">
        <div class="loading-spinner"></div>
    </div>
    <div class="theme-switch-wrapper">
            <span class="theme-icon">Modo Claro</span>
            <label class="theme-switch" for="theme-toggle">
                <input type="checkbox" id="theme-toggle" />
                <span class="slider"></span>
            </label>
            <span class="theme-icon">Modo Oscuro</span>
        </div>

    <div id="alert" class="alert" role="alert">
        <div class="alert-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" id="alert-icon-svg">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
        </div>
        <div class="alert-message" id="alert-message"></div>
    </div>

    <div class="container">
        <h1>Registra tus datos</h1>
        
        <form id="form-aspirante">
            <input type="hidden" name="_token" value="csrf_token_here">
            
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="cod_tipo" class="form-label">Tipo de Documento *</label>
                        <select id="cod_tipo" name="cod_tipo" class="form-control" required></select>
                        <div class="error-message" id="error-cod_tipo">Seleccione un tipo de documento</div>
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label for="numero_identificacion" class="form-label">Número de Identificación *</label>
                        <input type="text" id="numero_identificacion" name="numero_identificacion" class="form-control" required>
                        <div class="error-message" id="error-numero_identificacion">Ingrese un número de identificación válido</div>
                    </div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="nombres_aspirante" class="form-label">Nombres *</label>
                        <input type="text" id="nombres_aspirante" name="nombres_aspirante" class="form-control" required>
                        <div class="error-message" id="error-nombres_aspirante">Ingrese sus nombres</div>
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label for="apellidos_aspirante" class="form-label">Apellidos *</label>
                        <input type="text" id="apellidos_aspirante" name="apellidos_aspirante" class="form-control" required>
                        <div class="error-message" id="error-apellidos_aspirante">Ingrese sus apellidos</div>
                    </div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento *</label>
                        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" class="form-control" required>
                        <div class="error-message" id="error-fecha_nacimiento">Seleccione una fecha válida</div>
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label for="cod_genero" class="form-label">Género *</label>
                        <select id="cod_genero" name="cod_genero" class="form-control" required></select>
                        <div class="error-message" id="error-cod_genero">Seleccione un género</div>
                    </div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="numero_celular" class="form-label">Número Celular *</label>
                        <input type="number" id="numero_celular" name="numero_celular" class="form-control" required>
                        <div class="error-message" id="error-numero_celular">Ingrese un número de teléfono válido</div>
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label for="email_aspirante" class="form-label">Correo Electrónico *</label>
                        <input type="email" id="email_aspirante" name="email_aspirante" class="form-control" required>
                        <div class="error-message" id="error-email_aspirante">Ingrese un correo electrónico válido</div>
                    </div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="cod_departamento" class="form-label">Departamento *</label>
                        <select id="cod_departamento" name="cod_departamento" class="form-control" required></select>
                        <div class="error-message" id="error-cod_departamento">Seleccione un departamento</div>
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label for="cod_municipio" class="form-label">Municipio *</label>
                        <select id="cod_municipio" name="cod_municipio" class="form-control" required></select>
                        <div class="error-message" id="error-cod_municipio">Seleccione un municipio</div>
                    </div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="cod_campania" class="form-label">Campaña *</label>
                        <select id="cod_campania" name="cod_campania" class="form-control" required></select>
                        <div class="error-message" id="error-cod_campania">Seleccione una campaña</div>
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label for="cod_programa" class="form-label">Programa *</label>
                        <select id="cod_programa" name="cod_programa" class="form-control" required></select>
                        <div class="error-message" id="error-cod_programa">Seleccione un programa</div>
                    </div>
                </div>
            </div>

            <div class="form-group checkbox-group">
                <input type="checkbox" id="autorizar_datos" name="autorizar_datos">
                <label for="autorizar_datos">Autorizo el tratamiento de mis datos personales según la </label>
                <a href="https://www.umariana.edu.co/docinstitucionales/politica-proteccion-datos.pdf" target="_blank">Política de Protección de Datos</a>
            </div>
            
            <div class="form-action">
                <button type="submit" class="btn btn-primary" id="submit-btn" disabled>Registrarse</button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Referencias a elementos del DOM
            const form = document.getElementById('form-aspirante');
            const alert = document.getElementById('alert');
            const alertMsg = document.getElementById('alert-message');
            const alertIcon = document.getElementById('alert-icon-svg');
            const loading = document.getElementById('loading-overlay');
            const deptoSelect = document.getElementById('cod_departamento');
            const muniSelect = document.getElementById('cod_municipio');
            const themeToggle = document.getElementById('theme-toggle');
            const autorizarDatos = document.getElementById('autorizar_datos');
            const submitBtn = document.getElementById('submit-btn');
            
            // Verificar tema guardado
            const currentTheme = localStorage.getItem('theme') || 'light';
            if (currentTheme === 'dark') {
                document.body.setAttribute('data-theme', 'dark');
                themeToggle.checked = true;
            }
            
            // Cambiar tema
            themeToggle.addEventListener('change', function() {
                if (this.checked) {
                    document.body.setAttribute('data-theme', 'dark');
                    localStorage.setItem('theme', 'dark');
                } else {
                    document.body.removeAttribute('data-theme');
                    localStorage.setItem('theme', 'light');
                }
            });
            
            // Habilitar/deshabilitar botón de registro
            autorizarDatos.addEventListener('change', function() {
                submitBtn.disabled = !this.checked;
            });

            // Limpiar formulario
            form.reset();
            
            // Cargar catálogos iniciales
            cargarCatalogos();
            
            // Evento cambio de departamento
            deptoSelect.addEventListener('change', () => cargarMunicipios(deptoSelect.value));

            // Validación y envío del formulario
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                
                if (!validarFormulario()) {
                    mostrarAlerta('Por favor, corrija los errores señalados en el formulario.', 'error');
                    return;
                }
                
                if (!autorizarDatos.checked) {
                    mostrarAlerta('Debe autorizar el tratamiento de datos personales.', 'error');
                    return;
                }

                loading.style.display = 'flex';
                
                const data = Object.fromEntries(new FormData(this));
                
                fetch('/api/aspirantes', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data),
                })
                .then(response => {
                    return response.json().then(data => {
                        return { ...data, status: response.status };
                    });
                })
                .then(result => {
                    loading.style.display = 'none';
                    
                    if (result.status === 201) {
                        mostrarAlerta(result.message, 'success');
                        form.reset();
                        cargarCatalogos();
                        autorizarDatos.checked = false;
                        submitBtn.disabled = true;
                    } 
                    else if (result.status === 422 && result.errors) {
                        const firstError = Object.values(result.errors)[0][0];
                        mostrarAlerta(firstError, 'error');
                        
                        Object.keys(result.errors).forEach(campo => {
                            const inputField = document.getElementById(campo);
                            const errorEl = document.getElementById(`error-${campo}`);
                            
                            if (inputField && errorEl) {
                                inputField.classList.add('error');
                                errorEl.textContent = result.errors[campo][0];
                                errorEl.style.display = 'block';
                            }
                        });
                    } 
                    else {
                        const errorMsg = result.error || result.message || 'Ocurrió un error desconocido';
                        mostrarAlerta(errorMsg, 'error');
                    }
                })
                .catch(error => {
                    loading.style.display = 'none';
                    console.error('Error:', error);
                    mostrarAlerta('Error de conexión. Por favor, verifique su conexión a internet e intente nuevamente.', 'error');
                });
            });
            
            function mostrarAlerta(mensaje, tipo) {
                alertMsg.textContent = mensaje;
                alert.className = 'alert show';
                
                if (tipo === 'success') {
                    alert.classList.add('alert-success');
                    alertIcon.innerHTML = `
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    `;
                } else {
                    alert.classList.add('alert-error');
                    alertIcon.innerHTML = `
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12" y2="16"></line>
                    `;
                }
                
                setTimeout(() => {
                    alert.classList.remove('show');
                }, 6000);
            }
            
            function validarFormulario() {
                let isValid = true;
                const campos = form.querySelectorAll('[required]');
                
                campos.forEach(campo => {
                    const errorEl = document.getElementById(`error-${campo.id}`);
                    if (!errorEl) return;
                    
                    if (!campo.value.trim()) {
                        campo.classList.add('error');
                        errorEl.style.display = 'block';
                        isValid = false;
                    } else {
                        campo.classList.remove('error');
                        errorEl.style.display = 'none';
                        
                        if (campo.id === 'email_aspirante' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(campo.value)) {
                            campo.classList.add('error');
                            errorEl.style.display = 'block';
                            errorEl.textContent = 'Ingrese un correo electrónico válido';
                            isValid = false;
                        }
                        
                        if (campo.id === 'numero_celular' && !/^\d{10}$/.test(campo.value.replace(/\D/g, ''))) {
                            campo.classList.add('error');
                            errorEl.style.display = 'block';
                            errorEl.textContent = 'Ingrese un número de celular válido (10 dígitos)';
                            isValid = false;
                        }
                    }
                });
                
                return isValid;
            }
            
            function cargarCatalogos() {
                loading.style.display = 'flex';
                
                const catalogos = [
                    { url: '/api/tipos-documento', id: 'cod_tipo', value: 'cod_tipo', text: 'nombre_identificacion' },
                    { url: '/api/generos', id: 'cod_genero', value: 'cod_genero', text: 'nombre_genero' },
                    { url: '/api/departamentos', id: 'cod_departamento', value: 'cod_departamento', text: 'nombre_departamento' },
                    { url: '/api/campanias', id: 'cod_campania', value: 'cod_campania', text: 'nombre_campania' },
                    { url: '/api/programas', id: 'cod_programa', value: 'cod_programa', text: 'nombre_programa' }
                ];
                
                Promise.all(
                    catalogos.map(cat => 
                        fetch(cat.url)
                            .then(res => {
                                if (!res.ok) throw new Error(`Error al cargar ${cat.url}`);
                                return res.json();
                            })
                            .then(data => ({ ...cat, data }))
                    )
                )
                .then(results => {
                    loading.style.display = 'none';
                    
                    results.forEach(result => {
                        cargarSelect(result.id, result.data, result.value, result.text);
                    });
                    
                    if (deptoSelect.value) {
                        cargarMunicipios(deptoSelect.value);
                    } else {
                        muniSelect.innerHTML = '<option value="">Seleccione un departamento primero</option>';
                    }
                })
                .catch(error => {
                    loading.style.display = 'none';
                    console.error('Error:', error);
                    mostrarAlerta('Error al cargar los datos. Por favor, recargue la página.', 'error');
                });
            }
            
            function cargarMunicipios(codDepartamento) {
                if (!codDepartamento) {
                    muniSelect.innerHTML = '<option value="">Seleccione un departamento primero</option>';
                    return;
                }
                
                loading.style.display = 'flex';
                muniSelect.innerHTML = '<option value="">Cargando municipios...</option>';
                
                fetch(`/api/municipio?cod_departamento=${codDepartamento}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Error al cargar municipios');
                        return response.json();
                    })
                    .then(municipios => {
                        loading.style.display = 'none';
                        muniSelect.innerHTML = '<option value="">Seleccione un municipio</option>';
                        
                        municipios.forEach(muni => {
                            const option = document.createElement('option');
                            option.value = muni.cod_municipio;
                            option.textContent = muni.nombre_municipio;
                            muniSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        loading.style.display = 'none';
                        console.error('Error:', error);
                        muniSelect.innerHTML = '<option value="">Error al cargar municipios</option>';
                        mostrarAlerta('Error al cargar los municipios.', 'error');
                    });
            }

            function cargarSelect(id, datos, valueField, textField) {
                const select = document.getElementById(id);
                select.innerHTML = '<option value="">Seleccione una opción</option>';
                
                datos.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item[valueField];
                    option.textContent = item[textField];
                    select.appendChild(option);
                });
            }
        });
    </script>
</body>
</html>