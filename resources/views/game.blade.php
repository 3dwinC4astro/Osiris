<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edwin Castro - Piedra, Papel o Tijera</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    body {
      background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
      color: #f0f0f0;
      height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      position: relative;
    }
    
    .container {
      text-align: center;
      position: relative;
      width: 100%;
      max-width: 800px;
      padding: 20px;
      z-index: 5;
    }
    
    .title {
      font-size: 3rem;
      margin-bottom: 0.5rem;
      background: linear-gradient(to right, #e94560, #00f5ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      position: relative;
      font-weight: 800;
      letter-spacing: 2px;
    }
    
    .subtitle {
      font-size: 1.5rem;
      margin-bottom: 2rem;
      color: #e94560;
      font-weight: 300;
    }
    
    .game-area {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-bottom: 2rem;
      backdrop-filter: blur(5px);
      background-color: rgba(26, 26, 46, 0.5);
      padding: 2rem;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .choices {
      display: flex;
      justify-content: center;
      gap: 30px;
      margin-bottom: 2rem;
    }
    
    .choice {
      width: 100px;
      height: 100px;
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 2.5rem;
      background: linear-gradient(135deg, #272741, #20203a);
      border: 2px solid transparent;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }
    
    .choice:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 25px rgba(233, 69, 96, 0.3);
      border-color: #e94560;
    }
    
    .choice::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: radial-gradient(circle, rgba(233, 69, 96, 0.2) 0%, rgba(0, 0, 0, 0) 70%);
      opacity: 0;
      transition: opacity 0.3s;
    }
    
    .choice:hover::after {
      opacity: 1;
    }
    
    .vs-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      width: 100%;
      max-width: 600px;
      margin: 1rem 0;
    }
    
    .player-choice, .computer-choice {
      width: 150px;
      height: 150px;
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 4rem;
      background: linear-gradient(135deg, #272741, #20203a);
      border: 2px solid transparent;
      transition: all 0.5s ease;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }
    
    .vs {
      font-size: 2rem;
      font-weight: bold;
      color: #e94560;
      animation: pulse 1.5s infinite;
    }
    
    .result {
      font-size: 2rem;
      height: 3rem;
      margin: 1rem 0;
      color: #00f5ff;
      text-shadow: 0 0 10px rgba(0, 245, 255, 0.5);
      font-weight: 600;
    }
    
    .score {
      display: flex;
      justify-content: space-around;
      width: 100%;
      max-width: 400px;
      font-size: 1.5rem;
      margin-bottom: 1rem;
      background-color: rgba(26, 26, 46, 0.7);
      padding: 1rem;
      border-radius: 15px;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .score-value {
      font-weight: bold;
      color: #e94560;
    }
    
    .reset-btn {
      background: linear-gradient(135deg, #e94560, #e94560aa);
      color: white;
      border: none;
      padding: 12px 24px;
      border-radius: 30px;
      cursor: pointer;
      font-size: 1rem;
      margin-top: 1rem;
      transition: all 0.3s ease;
      font-weight: bold;
      letter-spacing: 1px;
      box-shadow: 0 5px 15px rgba(233, 69, 96, 0.4);
    }
    
    .reset-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 20px rgba(233, 69, 96, 0.6);
    }
    
    .reset-btn:active {
      transform: translateY(0);
      box-shadow: 0 5px 10px rgba(233, 69, 96, 0.4);
    }
    
    .win-animation {
      animation: win 0.5s ease;
    }
    
    .lose-animation {
      animation: lose 0.5s ease;
    }
    
    .tie-animation {
      animation: tie 0.5s ease;
    }
    
    .name-display {
      position: absolute;
      font-size: 10rem;
      opacity: 0.05;
      color: #fff;
      z-index: 1;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      font-weight: bold;
      letter-spacing: -1px;
      width: 100%;
      white-space: wrap;
      text-align: center;
    }
    
    .info-card {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) scale(0);
      width: 90%;
      max-width: 400px;
      background: rgba(26, 26, 46, 0.95);
      backdrop-filter: blur(10px);
      padding: 2rem;
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
      z-index: 100;
      text-align: center;
      opacity: 0;
      transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      border: 1px solid rgba(233, 69, 96, 0.3);
    }
    
    .info-card.active {
      opacity: 1;
      transform: translate(-50%, -50%) scale(1);
    }
    
    .info-card h2 {
      font-size: 2rem;
      margin-bottom: 1rem;
      background: linear-gradient(to right, #e94560, #00f5ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    
    .info-card p {
      font-size: 1.5rem;
      margin-bottom: 1.5rem;
      color: #fff;
    }
    
    .info-card .info-value {
      font-size: 1.8rem;
      padding: 10px;
      background-color: rgba(233, 69, 96, 0.2);
      border-radius: 10px;
      margin: 10px 0;
      font-weight: bold;
      color: #00f5ff;
      display: block;
      word-break: break-all;
    }
    
    .close-btn {
      background: linear-gradient(135deg, #e94560, #e94560aa);
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 30px;
      cursor: pointer;
      font-size: 1rem;
      margin-top: 1rem;
      transition: all 0.3s ease;
      font-weight: bold;
    }
    
    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: rgba(0, 0, 0, 0.7);
      z-index: 50;
      display: none;
    }
    
    .overlay.active {
      display: block;
    }
    
    .particles {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      overflow: hidden;
      z-index: 0;
    }
    
    .particle {
      position: absolute;
      border-radius: 50%;
      background-color: rgba(233, 69, 96, 0.5);
      pointer-events: none;
    }
    
    .milestone-alert {
      position: fixed;
      top: 20px;
      left: 50%;
      transform: translateX(-50%) translateY(-100px);
      background: linear-gradient(135deg, #e94560, #00f5ff);
      color: white;
      padding: 15px 30px;
      border-radius: 30px;
      font-size: 1.2rem;
      font-weight: bold;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      z-index: 150;
      opacity: 0;
      transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    
    .milestone-alert.active {
      transform: translateX(-50%) translateY(0);
      opacity: 1;
    }
    
    @keyframes win {
      0% { transform: scale(1); border-color: transparent; }
      50% { transform: scale(1.2); border-color: #00f5ff; box-shadow: 0 0 30px #00f5ff; }
      100% { transform: scale(1); border-color: transparent; }
    }
    
    @keyframes lose {
      0% { transform: scale(1); border-color: transparent; }
      50% { transform: scale(0.8); border-color: #e94560; box-shadow: 0 0 30px #e94560; }
      100% { transform: scale(1); border-color: transparent; }
    }
    
    @keyframes tie {
      0% { transform: scale(1); border-color: transparent; }
      50% { transform: scale(1.1); border-color: #ffcc00; box-shadow: 0 0 30px #ffcc00; }
      100% { transform: scale(1); border-color: transparent; }
    }
    
    @keyframes pulse {
      0% { opacity: 0.5; transform: scale(0.95); }
      50% { opacity: 1; transform: scale(1.05); }
      100% { opacity: 0.5; transform: scale(0.95); }
    }
    
    .confetti {
      position: fixed;
      width: 10px;
      height: 10px;
      background-color: #e94560;
      position: absolute;
      top: 0;
      z-index: 100;
      animation: fall linear forwards;
    }
    
    @keyframes fall {
      to {
        transform: translateY(100vh) rotate(720deg);
      }
    }
    
    @media (max-width: 768px) {
      .title {
        font-size: 2rem;
      }
      
      .subtitle {
        font-size: 1rem;
      }
      
      .choice {
        width: 80px;
        height: 80px;
        font-size: 2rem;
      }
      
      .vs-container {
        max-width: 350px;
      }
      
      .player-choice, .computer-choice {
        width: 100px;
        height: 100px;
        font-size: 3rem;
      }
      
      .game-area {
        padding: 1rem;
      }
      
      .name-display {
        font-size: 5rem;
      }
    }
  </style>
</head>
<body>
  <div class="particles"></div>
  <div class="name-display">EDWIN CASTRO</div>
  
  <div class="container">
    <h1 class="title">EDWIN CASTRO</h1>
    <h2 class="subtitle">Piedra, Papel o Tijera</h2>
    
    <div class="game-area">
      <div class="choices">
        <div class="choice" data-choice="piedra">✊</div>
        <div class="choice" data-choice="papel">✋</div>
        <div class="choice" data-choice="tijera">✌️</div>
      </div>
      
      <div class="vs-container">
        <div class="player-choice"></div>
        <div class="vs">VS</div>
        <div class="computer-choice"></div>
      </div>
      
      <div class="result">¡Haz tu elección!</div>
      
      <div class="score">
        <div>Jugador: <span class="score-value player-score">0</span></div>
        <div>Computadora: <span class="score-value computer-score">0</span></div>
      </div>
      
      <button class="reset-btn">Reiniciar juego</button>
    </div>
  </div>
  
  <div class="overlay"></div>
  
  <div class="info-card" id="phoneCard">
    <h2>¡Felicidades!</h2>
    <p>Has alcanzado 10 puntos</p>
    <p>Mi número de celular es:</p>
    <span class="info-value">3134330212</span>
    <button class="close-btn">Cerrar</button>
  </div>
  
  <div class="info-card" id="emailCard">
    <h2>¡Increíble!</h2>
    <p>Has alcanzado 20 puntos</p>
    <p>Mi correo electrónico es:</p>
    <span class="info-value">edwincastro491@gmail.com</span>
    <button class="close-btn">Cerrar</button>
  </div>
  
  <div class="info-card" id="birthdayCard">
    <h2>¡Maestro del juego!</h2>
    <p>Has alcanzado 30 puntos</p>
    <p>Mi fecha de nacimiento es:</p>
    <span class="info-value">3 de marzo del 2001</span>
    <button class="close-btn">Cerrar</button>
  </div>
  
  <div class="milestone-alert">¡Has alcanzado un nuevo nivel!</div>
  
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      // Elementos del DOM
      const choices = document.querySelectorAll('.choice');
      const playerChoice = document.querySelector('.player-choice');
      const computerChoice = document.querySelector('.computer-choice');
      const result = document.querySelector('.result');
      const playerScoreElem = document.querySelector('.player-score');
      const computerScoreElem = document.querySelector('.computer-score');
      const resetBtn = document.querySelector('.reset-btn');
      const overlay = document.querySelector('.overlay');
      const phoneCard = document.getElementById('phoneCard');
      const emailCard = document.getElementById('emailCard');
      const birthdayCard = document.getElementById('birthdayCard');
      const closeButtons = document.querySelectorAll('.close-btn');
      const milestoneAlert = document.querySelector('.milestone-alert');
      
      // Variables del juego
      let playerScore = 0;
      let computerScore = 0;
      let gameActive = true;
      let totalScore = 0;
      let milestones = {
        10: { reached: false, card: phoneCard, message: '¡Has alcanzado 10 puntos! Revelando número de celular.' },
        20: { reached: false, card: emailCard, message: '¡Has alcanzado 20 puntos! Revelando correo electrónico.' },
        30: { reached: false, card: birthdayCard, message: '¡Has alcanzado 30 puntos! Revelando fecha de nacimiento.' }
      };
      
      // Emojis para las opciones
      const emojis = {
        piedra: '✊',
        papel: '✋',
        tijera: '✌️'
      };
      
      // Crear efecto de partículas en el fondo
      createParticles();
      
      // Event listeners
      choices.forEach(choice => {
        choice.addEventListener('click', () => {
          if (!gameActive) return;
          
          const playerSelection = choice.dataset.choice;
          playRound(playerSelection);
        });
      });
      
      resetBtn.addEventListener('click', resetGame);
      
      closeButtons.forEach(button => {
        button.addEventListener('click', () => {
          overlay.classList.remove('active');
          document.querySelectorAll('.info-card').forEach(card => {
            card.classList.remove('active');
          });
          gameActive = true;
        });
      });
      
      // Funciones del juego
      function playRound(playerSelection) {
        // Opciones de la computadora
        const options = ['piedra', 'papel', 'tijera'];
        const computerSelection = options[Math.floor(Math.random() * options.length)];
        
        // Mostrar las elecciones
        playerChoice.innerHTML = emojis[playerSelection];
        playerChoice.className = 'player-choice';
        void playerChoice.offsetWidth; // Trigger reflow para reiniciar la animación
        
        // Simular "pensamiento" de la computadora
        computerChoice.innerHTML = '🤔';
        computerChoice.className = 'computer-choice';
        
        setTimeout(() => {
          computerChoice.innerHTML = emojis[computerSelection];
          
          // Determinar el resultado
          let roundResult;
          
          if (playerSelection === computerSelection) {
            roundResult = 'tie';
            result.textContent = '¡Empate!';
            playerChoice.classList.add('tie-animation');
            computerChoice.classList.add('tie-animation');
          } else if (
            (playerSelection === 'piedra' && computerSelection === 'tijera') ||
            (playerSelection === 'papel' && computerSelection === 'piedra') ||
            (playerSelection === 'tijera' && computerSelection === 'papel')
          ) {
            roundResult = 'win';
            playerScore++;
            totalScore++;
            playerScoreElem.textContent = playerScore;
            result.textContent = '¡Ganaste!';
            playerChoice.classList.add('win-animation');
            computerChoice.classList.add('lose-animation');
            createConfetti(20);
          } else {
            roundResult = 'lose';
            computerScore++;
            computerScoreElem.textContent = computerScore;
            result.textContent = '¡Perdiste!';
            playerChoice.classList.add('lose-animation');
            computerChoice.classList.add('win-animation');
          }
          
          // Verificar hitos
          checkMilestones(totalScore);
          
        }, 500);
      }
      
      function resetGame() {
        playerScore = 0;
        computerScore = 0;
        gameActive = true;
        
        playerScoreElem.textContent = '0';
        computerScoreElem.textContent = '0';
        playerChoice.innerHTML = '';
        computerChoice.innerHTML = '';
        result.textContent = '¡Haz tu elección!';
        
        // No reseteamos el totalScore para que pueda seguir acumulando hasta los hitos
      }
      
      function checkMilestones(score) {
        for (const [threshold, data] of Object.entries(milestones)) {
          if (score >= parseInt(threshold) && !data.reached) {
            data.reached = true;
            showMilestoneAlert(data.message);
            setTimeout(() => {
              showInfoCard(data.card);
            }, 1500);
            break;
          }
        }
      }
      
      function showInfoCard(card) {
        gameActive = false;
        overlay.classList.add('active');
        card.classList.add('active');
      }
      
      function showMilestoneAlert(message) {
        milestoneAlert.textContent = message;
        milestoneAlert.classList.add('active');
        
        setTimeout(() => {
          milestoneAlert.classList.remove('active');
        }, 3000);
      }
      
      function createParticles() {
        const particlesContainer = document.querySelector('.particles');
        const particleCount = 50;
        
        for (let i = 0; i < particleCount; i++) {
          const particle = document.createElement('div');
          particle.className = 'particle';
          
          // Tamaño aleatorio
          const size = Math.random() * 5 + 2;
          particle.style.width = `${size}px`;
          particle.style.height = `${size}px`;
          
          // Posición aleatoria
          particle.style.left = `${Math.random() * 100}%`;
          particle.style.top = `${Math.random() * 100}%`;
          
          // Color aleatorio entre azul y rosa
          const hue = Math.random() > 0.5 ? 340 : 180; // Rosa o azul
          const saturation = 70 + Math.random() * 30;
          const lightness = 50 + Math.random() * 30;
          particle.style.backgroundColor = `hsla(${hue}, ${saturation}%, ${lightness}%, ${Math.random() * 0.6 + 0.2})`;
          
          // Animación de oscilación
          const duration = 3 + Math.random() * 10;
          const delay = Math.random() * 5;
          
          particle.style.animation = `pulse ${duration}s ease-in-out ${delay}s infinite alternate`;
          
          particlesContainer.appendChild(particle);
        }
      }
      
      function createConfetti(amount) {
        for (let i = 0; i < amount; i++) {
          const confetti = document.createElement('div');
          confetti.className = 'confetti';
          
          // Posición aleatoria
          confetti.style.left = `${Math.random() * 100}%`;
          
          // Color aleatorio entre varios colores festivos
          const colors = ['#e94560', '#00f5ff', '#ffcc00', '#4dff4d', '#ff77ff'];
          confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
          
          // Forma aleatoria
          const shapes = ['circle', 'square', 'rectangle'];
          const shape = shapes[Math.floor(Math.random() * shapes.length)];
          
          if (shape === 'circle') {
            confetti.style.borderRadius = '50%';
          } else if (shape === 'rectangle') {
            confetti.style.width = '5px';
            confetti.style.height = '15px';
          }
          
          // Duración y retraso aleatorios
          const duration = 1 + Math.random() * 3;
          const delay = Math.random();
          
          confetti.style.animation = `fall ${duration}s linear ${delay}s forwards`;
          
          document.body.appendChild(confetti);
          
          // Eliminar confeti después de la animación
          setTimeout(() => {
            confetti.remove();
          }, (duration + delay) * 1000);
        }
      }
    });
  </script>
</body>
</html>