<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎮 ADIVINA EL NÚMERO - JUEGO FUTURISTA</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Courier New', monospace;
        }

        :root {
            --neon-cyan: #00f3ff;
            --neon-purple: #b967ff;
            --neon-pink: #ff00ff;
            --deep-space: #0a0a15;
            --space-gray: #1a1a2e;
        }

        body {
            background: linear-gradient(135deg, var(--deep-space) 0%, #16213e 100%);
            color: white;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            position: relative;
        }

        /* Efecto de partículas cósmicas */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(2px 2px at 20px 30px, rgba(255,255,255,0.3), transparent),
                radial-gradient(2px 2px at 40px 70px, rgba(255,255,255,0.2), transparent),
                radial-gradient(1px 1px at 90px 40px, rgba(255,255,255,0.3), transparent);
            background-size: 200px 200px;
            z-index: 1;
            animation: starField 20s linear infinite;
        }

        .game-container {
            position: relative;
            z-index: 10;
            background: rgba(15, 15, 30, 0.8);
            padding: 40px;
            border-radius: 20px;
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 
                0 0 50px rgba(0, 243, 255, 0.3),
                inset 0 0 30px rgba(0, 243, 255, 0.1);
            text-align: center;
            max-width: 500px;
            width: 90%;
        }

        .game-title {
            color: var(--neon-cyan);
            font-size: 2.5em;
            margin-bottom: 10px;
            text-shadow: 0 0 20px var(--neon-cyan);
            animation: titleGlow 2s infinite alternate;
        }

        .game-subtitle {
            color: var(--neon-purple);
            margin-bottom: 30px;
            font-size: 1.1em;
        }

        .game-info {
            background: rgba(0, 243, 255, 0.1);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid var(--neon-cyan);
        }

        .range-display {
            font-size: 1.2em;
            color: var(--neon-pink);
            margin: 15px 0;
            text-shadow: 0 0 10px var(--neon-pink);
        }

        .input-container {
            margin: 25px 0;
        }

        .number-input {
            width: 120px;
            padding: 15px;
            font-size: 1.5em;
            text-align: center;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid var(--neon-cyan);
            border-radius: 10px;
            color: white;
            outline: none;
            transition: all 0.3s ease;
        }

        .number-input:focus {
            box-shadow: 0 0 20px var(--neon-cyan);
            transform: scale(1.05);
        }

        .game-button {
            background: linear-gradient(135deg, var(--neon-cyan), var(--neon-purple));
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 1.1em;
            border-radius: 10px;
            cursor: pointer;
            margin: 10px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .game-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 243, 255, 0.4);
        }

        .game-button:active {
            transform: translateY(0);
        }

        .game-button.reset {
            background: linear-gradient(135deg, var(--neon-pink), #ff0066);
        }

        .result-message {
            margin: 20px 0;
            padding: 15px;
            border-radius: 10px;
            font-size: 1.2em;
            font-weight: bold;
            min-height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .result-success {
            background: rgba(0, 255, 0, 0.1);
            color: #00ff00;
            border: 2px solid #00ff00;
            text-shadow: 0 0 10px #00ff00;
        }

        .result-error {
            background: rgba(255, 0, 0, 0.1);
            color: #ff0000;
            border: 2px solid #ff0000;
            text-shadow: 0 0 10px #ff0000;
        }

        .result-info {
            background: rgba(0, 243, 255, 0.1);
            color: var(--neon-cyan);
            border: 2px solid var(--neon-cyan);
            text-shadow: 0 0 10px var(--neon-cyan);
        }

        .stats-container {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
            background: rgba(255, 255, 255, 0.05);
            padding: 15px;
            border-radius: 10px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 1.5em;
            color: var(--neon-cyan);
            font-weight: bold;
        }

        .stat-label {
            font-size: 0.9em;
            color: #aaa;
        }

        .attempts-list {
            max-height: 150px;
            overflow-y: auto;
            margin: 15px 0;
            padding: 10px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
        }

        .attempt-item {
            padding: 5px;
            margin: 3px 0;
            background: rgba(0, 243, 255, 0.1);
            border-radius: 5px;
            font-size: 0.9em;
        }

        .difficulty-selector {
            margin: 15px 0;
        }

        .difficulty-btn {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid var(--neon-purple);
            padding: 8px 15px;
            margin: 0 5px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .difficulty-btn.active {
            background: var(--neon-purple);
            box-shadow: 0 0 15px var(--neon-purple);
        }

        @keyframes starField {
            0% { transform: translateY(0); }
            100% { transform: translateY(-200px); }
        }

        @keyframes titleGlow {
            0% { text-shadow: 0 0 20px var(--neon-cyan); }
            100% { text-shadow: 0 0 30px var(--neon-cyan), 0 0 40px var(--neon-purple); }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .pulse {
            animation: pulse 0.5s ease-in-out;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .game-container {
                padding: 20px;
            }
            
            .game-title {
                font-size: 2em;
            }
            
            .stats-container {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="game-container">
        <h1 class="game-title">🎮 ADIVINA EL NÚMERO</h1>
        <p class="game-subtitle">DEMUESTRA TUS HABILIDADES DE DEDUCCIÓN</p>
        
        <div class="game-info">
            <p>¡Estoy pensando en un número entre <span id="minRange">1</span> y <span id="maxRange">100</span>!</p>
            <p>¿Podrás adivinarlo en la menor cantidad de intentos?</p>
        </div>

        <div class="difficulty-selector">
            <button class="difficulty-btn active" onclick="setDifficulty('easy')">FÁCIL (1-50)</button>
            <button class="difficulty-btn" onclick="setDifficulty('medium')">MEDIO (1-100)</button>
            <button class="difficulty-btn" onclick="setDifficulty('hard')">DIFÍCIL (1-200)</button>
        </div>

        <div class="range-display" id="rangeDisplay">
            Rango actual: 1 - 100
        </div>

        <div class="input-container">
            <input type="number" class="number-input" id="guessInput" min="1" max="100" placeholder="Tu número">
            <br>
            <button class="game-button" onclick="checkGuess()">🎯 ADIVINAR</button>
            <button class="game-button reset" onclick="resetGame()">🔄 REINICIAR</button>
        </div>

        <div class="result-message" id="resultMessage">
            ¡Ingresa tu primer intento!
        </div>

        <div class="stats-container">
            <div class="stat-item">
                <div class="stat-value" id="attemptsCount">0</div>
                <div class="stat-label">INTENTOS</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" id="remainingAttempts">10</div>
                <div class="stat-label">INTENTOS RESTANTES</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" id="bestScore">-</div>
                <div class="stat-label">MEJOR PUNTAJE</div>
            </div>
        </div>

        <div class="attempts-list" id="attemptsList">
            <!-- Aquí se mostrarán los intentos anteriores -->
        </div>

        <div style="margin-top: 20px; font-size: 0.9em; color: #aaa;">
            💡 Consejo: Usa la estrategia de búsqueda binaria para encontrar el número más rápido
        </div>
    </div>

    <script>
        // Variables del juego
        let secretNumber;
        let attempts = 0;
        let maxAttempts = 10;
        let minRange = 1;
        let maxRange = 100;
        let gameActive = true;
        let bestScore = localStorage.getItem('bestScore') || '-';

        // Elementos del DOM
        const guessInput = document.getElementById('guessInput');
        const resultMessage = document.getElementById('resultMessage');
        const attemptsCount = document.getElementById('attemptsCount');
        const remainingAttempts = document.getElementById('remainingAttempts');
        const attemptsList = document.getElementById('attemptsList');
        const rangeDisplay = document.getElementById('rangeDisplay');
        const minRangeSpan = document.getElementById('minRange');
        const maxRangeSpan = document.getElementById('maxRange');
        const bestScoreElement = document.getElementById('bestScore');

        // Inicializar el juego
        function initGame() {
            secretNumber = Math.floor(Math.random() * (maxRange - minRange + 1)) + minRange;
            attempts = 0;
            gameActive = true;
            updateDisplay();
            resultMessage.className = 'result-message result-info';
            resultMessage.textContent = `¡Nuevo juego! Adivina un número entre ${minRange} y ${maxRange}`;
            attemptsList.innerHTML = '';
            bestScoreElement.textContent = bestScore;
        }

        // Configurar dificultad
        function setDifficulty(level) {
            // Remover clase active de todos los botones
            document.querySelectorAll('.difficulty-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Agregar clase active al botón clickeado
            event.target.classList.add('active');
            
            switch(level) {
                case 'easy':
                    minRange = 1;
                    maxRange = 50;
                    maxAttempts = 8;
                    break;
                case 'medium':
                    minRange = 1;
                    maxRange = 100;
                    maxAttempts = 10;
                    break;
                case 'hard':
                    minRange = 1;
                    maxRange = 200;
                    maxAttempts = 12;
                    break;
            }
            
            initGame();
            updateRangeDisplay();
        }

        // Actualizar display del rango
        function updateRangeDisplay() {
            rangeDisplay.textContent = `Rango actual: ${minRange} - ${maxRange}`;
            minRangeSpan.textContent = minRange;
            maxRangeSpan.textContent = maxRange;
            guessInput.min = minRange;
            guessInput.max = maxRange;
            guessInput.placeholder = `Entre ${minRange} y ${maxRange}`;
        }

        // Verificar el intento del jugador
        function checkGuess() {
            if (!gameActive) {
                resultMessage.className = 'result-message result-error';
                resultMessage.textContent = '¡El juego ha terminado! Presiona REINICIAR para jugar otra vez.';
                return;
            }

            const userGuess = parseInt(guessInput.value);
            
            // Validaciones
            if (isNaN(userGuess)) {
                resultMessage.className = 'result-message result-error';
                resultMessage.textContent = '❌ Por favor, ingresa un número válido';
                guessInput.value = '';
                return;
            }

            if (userGuess < minRange || userGuess > maxRange) {
                resultMessage.className = 'result-message result-error';
                resultMessage.textContent = `❌ El número debe estar entre ${minRange} y ${maxRange}`;
                guessInput.value = '';
                return;
            }

            attempts++;
            const remaining = maxAttempts - attempts;

            // Agregar intento a la lista
            const attemptItem = document.createElement('div');
            attemptItem.className = 'attempt-item';
            attemptItem.textContent = `Intento #${attempts}: ${userGuess}`;
            attemptsList.prepend(attemptItem);

            // Verificar si acertó
            if (userGuess === secretNumber) {
                gameActive = false;
                resultMessage.className = 'result-message result-success pulse';
                resultMessage.innerHTML = `🎉 ¡FELICIDADES!<br>Adivinaste el número ${secretNumber} en ${attempts} intentos`;
                
                // Actualizar mejor puntaje
                if (bestScore === '-' || attempts < bestScore) {
                    bestScore = attempts;
                    localStorage.setItem('bestScore', bestScore);
                    bestScoreElement.textContent = bestScore;
                }
            } else if (attempts >= maxAttempts) {
                gameActive = false;
                resultMessage.className = 'result-message result-error';
                resultMessage.innerHTML = `💀 ¡GAME OVER!<br>El número era ${secretNumber}`;
            } else {
                // Dar pista
                if (userGuess < secretNumber) {
                    resultMessage.className = 'result-message result-info';
                    resultMessage.innerHTML = `📈 MÁS ALTO<br>Te quedan ${remaining} intentos`;
                } else {
                    resultMessage.className = 'result-message result-info';
                    resultMessage.innerHTML = `📉 MÁS BAJO<br>Te quedan ${remaining} intentos`;
                }
            }

            updateDisplay();
            guessInput.value = '';
            guessInput.focus();
        }

        // Actualizar la pantalla
        function updateDisplay() {
            attemptsCount.textContent = attempts;
            remainingAttempts.textContent = maxAttempts - attempts;
        }

        // Reiniciar el juego
        function resetGame() {
            initGame();
            guessInput.focus();
        }

        // Permitir usar la tecla Enter
        guessInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                checkGuess();
            }
        });

        // Inicializar el juego al cargar
        document.addEventListener('DOMContentLoaded', function() {
            initGame();
            updateRangeDisplay();
            guessInput.focus();
        });
    </script>
</body>
</html>