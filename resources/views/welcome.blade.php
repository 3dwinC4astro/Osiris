<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OSIRIS</title>
 
    <style>
        :root {
            --primary-color: #033963;
            --secondary-color: #0468BF;
            --accent-color: #05AFF2;
            --dark-color: #02253D;
            --light-color: #f8f9fa;
            --transition: all 0.3s ease-in-out;
        }
        body, html {
            height: 100%;
            margin: 0;
            font-family: Arial, sans-serif;
            position: relative;
        }
        
        /* Fondo con capa borrosa */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("{{ asset('images/backgraund.webp') }}") no-repeat center center fixed;
            background-size: cover;
            filter: blur(5px);
            z-index: -2;
        }
        
        /* Overlay para oscurecer ligeramente el fondo */
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.3);
            z-index: -1;
        }

        .main-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            padding: 20px;
            position: relative;
        }

        /* Partículas */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        /* Partículas que siguen el cursor */
        .cursor-particle {
            position: absolute;
            pointer-events: none;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.6);
            box-shadow: 0 0 10px rgba(5, 175, 242, 0.8);
            transform: translate(-50%, -50%);
            transition: width 0.3s, height 0.3s, opacity 0.8s;
            z-index: 1000;
        }

        /* Login card más pequeña */
        .login-card {
            width: 400px;
            height: 450px;
            background-color: rgba(3, 57, 99, 0.8);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 25px;
            border-radius: 25px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            /* Efectos de relieve */
            background-image: 
                linear-gradient(120deg, rgba(255, 255, 255, 0.1) 0%, transparent 40%),
                radial-gradient(circle at top right, rgba(255, 255, 255, 0.1), transparent 60%);
        }

        .brand-logo {
            width: 250px;
            height: auto;
            margin-bottom: 20px;
        }

        .login-heading, .login-subheading {
            color: white;
            margin: 5px 0;
            text-align: center;
        }

        .login-heading {
            font-size: 22px;
            margin-bottom: 8px;
        }

        .login-subheading {
            font-size: 16px;
            margin-bottom: 20px;
        }

        .title-container {
            text-align: center;
            margin: 0 0 20px 0;
            width: 100%;
        }

        .app-title {
            font-size: 48px;
            font-weight: 700;
            letter-spacing: 3px;
            margin: 0;
            background: linear-gradient(135deg, var(--accent-color), #ffffff);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            position: relative;
            text-transform: uppercase;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
            transition: var(--transition);
        }

        .app-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, transparent, var(--accent-color), transparent);
            border-radius: 2px;
        }

        .app-title:hover {
            transform: scale(1.05);
            filter: drop-shadow(0 4px 8px rgba(5, 175, 242, 0.6));
        }

        .login-button {
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            color: white;
            border: none;
            padding: 16px 32px;
            border-radius: 50px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            margin-top: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(5, 175, 242, 0.4);
            position: relative;
            overflow: hidden;
            width: 280px;
        }

        .login-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(5, 175, 242, 0.6);
        }

        .login-button:active {
            transform: translateY(1px);
        }

        .login-button img {
            width: 24px;
            height: 24px;
            margin-right: 12px;
            filter: brightness(0) invert(1);
        }

        #page-loader {
            position: fixed;
            width: 100%;
            height: 100%;
            background: #033963;
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        #page-loader p {
            color: white;
            font-size: 28px;
        }
        
        /* Glow effect for the title */
        @keyframes glow {
            0% { text-shadow: 0 0 5px rgba(5, 175, 242, 0.5); }
            50% { text-shadow: 0 0 20px rgba(5, 175, 242, 0.8); }
            100% { text-shadow: 0 0 5px rgba(5, 175, 242, 0.5); }
        }
        
        /* Media queries for responsiveness */
        @media (max-width: 768px) {
            .login-card {
                width: 85%;
                max-width: 380px;
                height: auto;
                padding: 35px 20px;
            }
            
            .app-title {
                font-size: 42px;
            }
        }
        
        @media (max-width: 480px) {
            .login-card {
                padding: 25px 15px;
            }
            
            .app-title {
                font-size: 36px;
            }
            
            .login-button {
                width: 100%;
                padding: 14px 20px;
            }
            
            .brand-logo {
                width: 200px;
            }
        }
        
        /* Keyframes para las partículas */
        @keyframes float-up {
            0% { transform: translateY(0) rotate(0deg); opacity: 0; }
            50% { opacity: 0.8; }
            100% { transform: translateY(-100vh) rotate(360deg); opacity: 0; }
        }
    </style>
</head>
<body>
@include('layout.alerta')
    <!-- Loader -->
    <div id="page-loader">
        <p>Cargando...</p>
    </div>

    <!-- Partículas -->
    <div class="particles" id="particles"></div>

    <!-- Contenido -->
    <div class="main-container" style="display: none;" id="mainContent">
        <div class="login-card">
            <img src="{{ asset('images/logo_mariana.png') }}" alt="Logo OSIRIS" class="brand-logo" loading="lazy">
            <div class="title-container">
                <h1 class="app-title">OSIRIS</h1>
            </div>
           
            <h3 class="login-heading">Hola, bienvenido</h3>
            <p class="login-subheading">Inicie sesión con su cuenta</p>
            <a href="{{ route('google.login') }}" class="login-button">
                <img src="{{ asset('images/logo_google.png') }}" alt="Icono Google" loading="lazy">
                Iniciar con Google
            </a>
        </div>
    </div>

    <script>
        // Función para crear las partículas
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 50; // Cantidad de partículas
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                
                // Estilo aleatorio para cada partícula
                const size = Math.random() * 6 + 2; // Tamaño entre 2px y 8px
                const posX = Math.random() * 100; // Posición X aleatoria
                const delay = Math.random() * 10; // Retraso aleatorio
                const duration = Math.random() * 10 + 10; // Duración entre 10s y 20s
                
                particle.style.cssText = `
                    position: absolute;
                    width: ${size}px;
                    height: ${size}px;
                    background: rgba(255, 255, 255, ${Math.random() * 0.5 + 0.3});
                    border-radius: 50%;
                    left: ${posX}%;
                    bottom: -20px;
                    animation: float-up ${duration}s linear ${delay}s infinite;
                    box-shadow: 0 0 ${size * 1.5}px rgba(5, 175, 242, 0.7);
                `;
                
                particlesContainer.appendChild(particle);
            }
        }

        // Variables para las partículas que siguen al cursor
        let mouseX = 0;
        let mouseY = 0;
        const cursorParticles = [];
        const maxParticles = 25; // Número máximo de partículas siguiendo al cursor

        // Función para crear partículas que siguen al cursor
        function createCursorParticle(e) {
            mouseX = e.clientX;
            mouseY = e.clientY;

            // Crear nueva partícula
            const particle = document.createElement('div');
            particle.className = 'cursor-particle';
            
            // Tamaño y opacidad aleatorios
            const size = Math.random() * 12 + 4; // Tamaño entre 4px y 16px
            const opacity = Math.random() * 0.5 + 0.3; // Opacidad entre 0.3 y 0.8
            
            // Color aleatorio con tonos azules de la paleta de la aplicación
            const colors = ['rgba(4, 104, 191, ' + opacity + ')', 'rgba(5, 175, 242, ' + opacity + ')', 'rgba(3, 57, 99, ' + opacity + ')'];
            const color = colors[Math.floor(Math.random() * colors.length)];
            
            particle.style.width = size + 'px';
            particle.style.height = size + 'px';
            particle.style.background = color;
            particle.style.left = mouseX + 'px';
            particle.style.top = mouseY + 'px';
            
            document.body.appendChild(particle);
            cursorParticles.push({
                element: particle,
                x: mouseX,
                y: mouseY,
                size: size,
                speedX: Math.random() * 4 - 2, // Velocidad X aleatoria entre -2 y 2
                speedY: Math.random() * 4 - 2, // Velocidad Y aleatoria entre -2 y 2
                life: 100 // Tiempo de vida de la partícula
            });
            
            // Limitar el número de partículas
            if (cursorParticles.length > maxParticles) {
                // Eliminar la partícula más antigua
                const oldParticle = cursorParticles.shift();
                oldParticle.element.remove();
            }
        }

        // Función para actualizar las partículas que siguen al cursor
        function updateCursorParticles() {
            for (let i = 0; i < cursorParticles.length; i++) {
                const p = cursorParticles[i];
                
                // Actualizar posición con velocidad
                p.x += p.speedX;
                p.y += p.speedY;
                
                // Reducir el tiempo de vida
                p.life -= 2;
                
                // Actualizar el estilo de la partícula
                p.element.style.left = p.x + 'px';
                p.element.style.top = p.y + 'px';
                p.element.style.opacity = p.life / 100;
                
                // Si la partícula ha expirado, eliminarla
                if (p.life <= 0) {
                    p.element.remove();
                    cursorParticles.splice(i, 1);
                    i--;
                }
            }
            
            requestAnimationFrame(updateCursorParticles);
        }

        window.addEventListener('load', () => {
            document.getElementById('page-loader').style.display = 'none';
            document.getElementById('mainContent').style.display = 'flex';
            
            // Añadir animación de brillo al título
            const appTitle = document.querySelector('.app-title');
            appTitle.style.animation = 'glow 2s ease-in-out infinite';
            
            // Crear partículas
            createParticles();
            
            // Iniciar la animación de las partículas del cursor
            updateCursorParticles();
        });

        // Evento para detectar el movimiento del mouse
        document.addEventListener('mousemove', (e) => {
            // Crear partícula solo cada cierto tiempo para evitar sobrecargar
            if (Math.random() > 0.5) {
                createCursorParticle(e);
            }
            
            mouseX = e.clientX;
            mouseY = e.clientY;
        });
    </script>
</body>
</html>