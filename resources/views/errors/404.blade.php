<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página no encontrada</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Segoe UI', sans-serif;
            overflow: hidden;
        }

        .container-404 {
            text-align: center;
            padding: 2rem;
            animation: fadeIn 1s ease-in;
            position: relative;
            width: 100%;
            max-width: 800px;
        }

        .game-area {
            width: 100%;
            height: 300px;
            position: relative;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }

        .player {
            position: absolute;
            bottom: 0;
            left: 50px;
            font-size: 4rem;
            color: #ff4444;
            transition: bottom 0.1s;
        }

        .obstacle {
            position: absolute;
            bottom: 0;
            right: -50px;
            width: 30px;
            height: 50px;
            background: #2c3e50;
            border-radius: 5px;
            animation: moveObstacle 2s linear infinite;
        }

        .error-title {
            font-size: 2.5rem;
            color: #2c3e50;
            margin: 1rem 0;
        }

        .error-message {
            font-size: 1.2rem;
            color: #7f8c8d;
            max-width: 500px;
            margin: 0 auto 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-home, .btn-restart {
            display: inline-block;
            padding: 12px 30px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            opacity: 0.5;
            pointer-events: none;
            margin: 0 10px;
        }

        .btn-home.active, .btn-restart.active {
            opacity: 1;
            pointer-events: auto;
        }

        .btn-home:hover, .btn-restart:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
            background: #2980b9;
        }

        .score {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 1.2rem;
            color: #2c3e50;
        }

        /* Animaciones */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes moveObstacle {
            from { right: -50px; }
            to { right: 100%; }
        }

        @keyframes victoryDance {
            0% { transform: scale(1) rotate(0deg); }
            25% { transform: scale(1.2) rotate(10deg); }
            50% { transform: scale(1) rotate(-10deg); }
            75% { transform: scale(1.2) rotate(10deg); }
            100% { transform: scale(1) rotate(0deg); }
        }

        .victory {
            animation: victoryDance 1s ease infinite;
        }

        /* Responsividad */
        @media (max-width: 768px) {
            .player {
                font-size: 3rem;
            }
            .game-area {
                height: 200px;
            }
            .btn-home, .btn-restart {
                padding: 10px 20px;
                margin: 0 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container-404">
        <h2 class="error-title">¡Oops! Página no encontrada</h2>
        <div class="game-area">
            <div class="player" id="player">404</div>
            <div class="obstacle" id="obstacle"></div>
            <div class="score" id="score">Puntuación: 0</div>
        </div>
        <p class="error-message">¡Salta con ESPACIO o clic para evitar el obstáculo! Llega a 5 puntos para volver.</p>
        <div class="button-container">
            <a href="/dashboard" class="btn-home" id="homeBtn">Volver al inicio</a>
            <a href="#" class="btn-restart active" id="restartBtn">Volver a empezar</a>
        </div>
    </div>

    <script>
        const player = document.getElementById('player');
        const obstacle = document.getElementById('obstacle');
        const homeBtn = document.getElementById('homeBtn');
        const restartBtn = document.getElementById('restartBtn');
        const scoreDisplay = document.getElementById('score');
        const message = document.querySelector('.error-message');
        let isJumping = false;
        let score = 0;
        let gameActive = true;

        // Función para reiniciar el juego
        function resetGame() {
            gameActive = true;
            score = 0;
            scoreDisplay.textContent = `Puntuación: ${score}`;
            player.classList.remove('victory');
            player.style.bottom = '0px';
            obstacle.style.animation = 'moveObstacle 2s linear infinite';
            obstacle.style.right = '-50px';
            homeBtn.classList.remove('active');
            message.textContent = '¡Salta con ESPACIO o clic para evitar el obstáculo! Llega a 5 puntos para volver.';
            message.style.color = '#7f8c8d';
        }

        // Función de salto
        function jump() {
            if (!isJumping && gameActive) {
                isJumping = true;
                let position = 0;
                const jumpHeight = 150;

                const jumpUp = setInterval(() => {
                    if (position >= jumpHeight) {
                        clearInterval(jumpUp);
                        const jumpDown = setInterval(() => {
                            if (position <= 0) {
                                clearInterval(jumpDown);
                                isJumping = false;
                            }
                            position -= 5;
                            player.style.bottom = position + 'px';
                        }, 20);
                    }
                    position += 5;
                    player.style.bottom = position + 'px';
                }, 20);
            }
        }

        // Detectar colisión
        function checkCollision() {
            const playerRect = player.getBoundingClientRect();
            const obstacleRect = obstacle.getBoundingClientRect();

            if (
                playerRect.right > obstacleRect.left &&
                playerRect.left < obstacleRect.right &&
                playerRect.bottom > obstacleRect.top
            ) {
                gameActive = false;
                obstacle.style.animation = 'none';
                obstacle.style.right = `${obstacleRect.left - document.querySelector('.game-area').getBoundingClientRect().left}px`;
                message.textContent = '¡Oh no! Has chocado. Presiona "Volver a empezar".';
                message.style.color = '#ff4444';
                setTimeout(resetGame, 2000); // Reinicia automáticamente después de 2 segundos
            }
        }

        // Actualizar puntuación con animación de victoria
        function updateScore() {
            if (gameActive) {
                score++;
                scoreDisplay.textContent = `Puntuación: ${score}`;
                if (score >= 5) {
                    gameActive = false;
                    obstacle.style.animation = 'none';
                    obstacle.style.right = '-50px';
                    player.classList.add('victory');
                    message.textContent = '¡Victoria! El 404 celebra tu habilidad.';
                    message.style.color = '#2ecc71';
                    homeBtn.classList.add('active');
                }
            }
        }

        // Controles
        document.addEventListener('keydown', (e) => {
            if (e.code === 'Space') jump();
        });
        document.addEventListener('click', jump);

        // Bucle del juego
        setInterval(checkCollision, 10);
        setInterval(() => {
            if (!isJumping && gameActive) updateScore();
        }, 1000);

        // Botón de regreso
        homeBtn.addEventListener('click', (e) => {
            if (!gameActive && score >= 10) {
                e.preventDefault();
                document.querySelector('.container-404').style.animation = 'fadeIn 1s reverse';
                setTimeout(() => {
                    window.location.href = '/dashboard';
                }, 800);
            }
        });

        // Botón de reinicio
        restartBtn.addEventListener('click', (e) => {
            e.preventDefault();
            resetGame();
        });
    </script>
</body>
</html>