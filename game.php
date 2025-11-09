<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Math Challenge</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navigacioni */
        nav {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        nav ul {
            list-style: none;
            display: flex;
            justify-content: flex-start;
        }

        .back-btn {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        /* Container */
        .container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        /* Game Container */
        .game-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 600px;
            width: 100%;
        }

        .game-container h1 {
            color: #333;
            margin-bottom: 1.5rem;
            font-size: 2.5rem;
        }

        /* Difficulty Selector */
        .difficulty-selector {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .difficulty-btn {
            padding: 0.5rem 1.5rem;
            border: 2px solid #667eea;
            background: white;
            color: #667eea;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .difficulty-btn.active,
        .difficulty-btn:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }

        /* Question Container */
        .question-container {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #667eea;
        }

        #question {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 1rem;
        }

        .timer {
            font-size: 1.1rem;
            color: #e74c3c;
            font-weight: bold;
        }

        /* Input Group */
        .input-group {
            margin-bottom: 1.5rem;
        }

        .input-group input {
            width: 100%;
            padding: 1rem;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1.2rem;
            text-align: center;
            transition: border-color 0.3s ease;
        }

        .input-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        /* Button Group */
        .button-group {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .button-group button {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        #check-btn {
            background: #27ae60;
            color: white;
        }

        #check-btn:hover {
            background: #219a52;
            transform: translateY(-2px);
        }

        #next-btn {
            background: #3498db;
            color: white;
        }

        #next-btn:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        /* Feedback */
        #feedback {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            min-height: 1.5rem;
        }

        /* Score Container */
        .score-container {
            background: #667eea;
            color: white;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 1.2rem;
            font-weight: bold;
        }

        /* Progress Container */
        .progress-container {
            background: #ecf0f1;
            border-radius: 10px;
            height: 10px;
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .progress-bar {
            height: 100%;
            background: #27ae60;
            width: 0%;
            transition: width 0.3s ease;
        }

        /* Results Container */
        .results-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 600px;
            width: 100%;
            display: none;
        }

        .trophy {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .results-container h1 {
            color: #333;
            margin-bottom: 1.5rem;
        }

        .final-score {
            font-size: 3rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 1rem;
        }

        .performance-message {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 2rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .correct-stat { color: #27ae60; }
        .incorrect-stat { color: #e74c3c; }
        .time-stat { color: #3498db; }
        .accuracy-stat { color: #9b59b6; }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }

        .results-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .results-btn {
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .play-again-btn {
            background: #27ae60;
            color: white;
        }

        .play-again-btn:hover {
            background: #219a52;
            transform: translateY(-2px);
        }

        .results-btn a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 1rem 2rem;
        }

        .results-btn:last-child {
            background: #3498db;
        }

        .results-btn:last-child:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        /* Footer */
        footer {
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 2rem;
            margin-top: auto;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .footer-links {
            display: flex;
            gap: 2rem;
        }

        .footer-links a {
            color: white;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: #667eea;
        }

        .copyright {
            color: #ccc;
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .game-container,
            .results-container {
                padding: 1.5rem;
            }
            
            .difficulty-selector {
                flex-direction: column;
                align-items: center;
            }
            
            .button-group {
                flex-direction: column;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .results-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Navigacioni -->
    <nav>
        <ul>
            <li>
                <a href="welcome.php" class="back-btn">Kthehu Mbrapa</a>
            </li>
        </ul>
    </nav>

    <div class="container">
        <!-- Lojë ekzistuese - Math Challenge -->
        <div class="game-container" id="game-container">
            <h1>🧮 Math Challenge</h1>
            
            <div class="difficulty-selector">
                <button class="difficulty-btn active" data-level="easy">Lehtë</button>
                <button class="difficulty-btn" data-level="medium">Mesatare</button>
                <button class="difficulty-btn" data-level="hard">E Vështirë</button>
            </div>
            
            <div class="question-container">
                <p id="question">Pyetja do të shfaqet këtu...</p>
                <div class="timer">Koha: <span id="time">30</span>s</div>
            </div>
            
            <div class="input-group">
                <input type="number" id="answer" placeholder="Shkruaj përgjigjen">
            </div>
            
            <div class="button-group">
                <button id="check-btn">Kontrollo</button>
                <button id="next-btn" style="display: none;">Pyetja Tjetër</button>
            </div>
            
            <p id="feedback"></p>
            
            <div class="score-container">
                <span class="score-label">Pikët:</span>
                <span id="score">0</span>
            </div>
            
            <div class="progress-container">
                <div class="progress-bar" id="progress-bar"></div>
            </div>
        </div>

        <!-- Kontejneri i rezultateve -->
        <div class="results-container" id="results-container">
            <div class="trophy" id="trophy">🏆</div>
            <h1>Rezultatet</h1>
            
            <div class="final-score" id="final-score">0</div>
            <div class="performance-message" id="performance-message">Loja u përfundua!</div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value correct-stat" id="correct-answers">0</div>
                    <div class="stat-label">Përgjigje të Sakta</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value incorrect-stat" id="incorrect-answers">0</div>
                    <div class="stat-label">Përgjigje të Gabuara</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value time-stat" id="total-time">0s</div>
                    <div class="stat-label">Koha e Përgjithshme</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value accuracy-stat" id="accuracy">0%</div>
                    <div class="stat-label">Saktësi</div>
                </div>
            </div>
            
            <div class="results-actions">
                <button class="results-btn play-again-btn" id="play-again-btn">Luaj Përsëri</button>
                <button class="results-btn"><a href="welcome.php" style="color: white; text-decoration: none;">Faqja Kryesore</a></button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="logo">
                <span>🧮</span>
                <span>Math Challenge</span>
            </div>
            <div class="footer-links">      
                <a href="welcome.php">Kryefaqja</a>
                <a href="#about">Rreth Nesh</a>
            </div>
            <p class="copyright">© 2023 Math Challenge. Të gjitha të drejtat e rezervuara.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Variabla e lojës
            let currentDifficulty = 'easy';
            let score = 0;
            let correctAnswers = 0;
            let incorrectAnswers = 0;
            let totalQuestions = 10;
            let currentQuestion = 0;
            let timeLeft = 30;
            let timer;
            let startTime;
            let totalTime = 0;
            let currentAnswer;
            let autoNextTimer;

            // Elementet DOM
            const gameContainer = document.getElementById('game-container');
            const resultsContainer = document.getElementById('results-container');
            const questionElement = document.getElementById('question');
            const timeElement = document.getElementById('time');
            const answerInput = document.getElementById('answer');
            const checkBtn = document.getElementById('check-btn');
            const nextBtn = document.getElementById('next-btn');
            const feedbackElement = document.getElementById('feedback');
            const scoreElement = document.getElementById('score');
            const progressBar = document.getElementById('progress-bar');
            const difficultyBtns = document.querySelectorAll('.difficulty-btn');
            const finalScoreElement = document.getElementById('final-score');
            const correctAnswersElement = document.getElementById('correct-answers');
            const incorrectAnswersElement = document.getElementById('incorrect-answers');
            const totalTimeElement = document.getElementById('total-time');
            const accuracyElement = document.getElementById('accuracy');
            const performanceMessageElement = document.getElementById('performance-message');
            const trophyElement = document.getElementById('trophy');
            const playAgainBtn = document.getElementById('play-again-btn');

            // Konfigurimi i vështirësisë
            const difficultySettings = {
                easy: { range: 10, time: 30, points: 1 },
                medium: { range: 20, time: 25, points: 2 },
                hard: { range: 50, time: 20, points: 3 }
            };

            // Funksioni për gjenerimin e pyetjeve
            function generateQuestion() {
                const settings = difficultySettings[currentDifficulty];
                const num1 = Math.floor(Math.random() * settings.range) + 1;
                const num2 = Math.floor(Math.random() * settings.range) + 1;
                const operators = ['+', '-', '*'];
                const operator = operators[Math.floor(Math.random() * operators.length)];

                let question, answer;
                switch(operator) {
                    case '+':
                        question = `${num1} + ${num2}`;
                        answer = num1 + num2;
                        break;
                    case '-':
                        question = `${Math.max(num1, num2)} - ${Math.min(num1, num2)}`;
                        answer = Math.max(num1, num2) - Math.min(num1, num2);
                        break;
                    case '*':
                        question = `${num1} × ${num2}`;
                        answer = num1 * num2;
                        break;
                }

                return { question, answer };
            }

            // Funksioni për fillimin e lojës
            function startGame() {
                score = 0;
                correctAnswers = 0;
                incorrectAnswers = 0;
                currentQuestion = 0;
                totalTime = 0;
                scoreElement.textContent = '0';
                progressBar.style.width = '0%';
                feedbackElement.textContent = '';
                feedbackElement.style.color = '';
                answerInput.value = '';
                answerInput.disabled = false;
                checkBtn.disabled = false;
                nextBtn.style.display = 'none';

                // Fshi rezultatet dhe shfaq lojën
                resultsContainer.style.display = 'none';
                gameContainer.style.display = 'block';

                generateNewQuestion();
            }

            // Funksioni për gjenerimin e pyetjes së re
            function generateNewQuestion() {
                if (currentQuestion >= totalQuestions) {
                    endGame();
                    return;
                }

                currentQuestion++;
                const questionData = generateQuestion();
                questionElement.textContent = questionData.question;
                currentAnswer = questionData.answer;
                
                // Ruaj kohën e fillimit
                startTime = new Date();
                
                // Rivendos timer
                timeLeft = difficultySettings[currentDifficulty].time;
                timeElement.textContent = timeLeft;
                
                // Nis timer
                clearInterval(timer);
                timer = setInterval(updateTimer, 1000);
                
                // Rivendos input dhe feedback
                answerInput.value = '';
                feedbackElement.textContent = '';
                feedbackElement.style.color = '';
                answerInput.disabled = false;
                checkBtn.disabled = false;
                nextBtn.style.display = 'none';
                answerInput.focus();
                
                // Update progress
                progressBar.style.width = `${(currentQuestion / totalQuestions) * 100}%`;
            }

            // Funksioni për update timer
            function updateTimer() {
                timeLeft--;
                timeElement.textContent = timeLeft;
                
                if (timeLeft <= 0) {
                    clearInterval(timer);
                    handleTimeUp();
                }
            }

            // Funksioni kur koha mbaron
            function handleTimeUp() {
                feedbackElement.textContent = 'Koha mbaroi!';
                feedbackElement.style.color = '#e74c3c';
                incorrectAnswers++;
                answerInput.disabled = true;
                checkBtn.disabled = true;
                nextBtn.style.display = 'none';
                
                // Kalojmë automatikisht në pyetjen tjetër pas 1.5 sekondash
                clearTimeout(autoNextTimer);
                autoNextTimer = setTimeout(() => {
                    generateNewQuestion();
                }, 1500);
            }

            // Funksioni për kontrollin e përgjigjes
            function checkAnswer() {
                clearInterval(timer);
                
                const userAnswer = parseInt(answerInput.value);
                const endTime = new Date();
                const timeTaken = Math.round((endTime - startTime) / 1000);
                totalTime += timeTaken;

                if (userAnswer === currentAnswer) {
                    feedbackElement.textContent = `Saktë! +${difficultySettings[currentDifficulty].points} pikë`;
                    feedbackElement.style.color = '#27ae60';
                    score += difficultySettings[currentDifficulty].points;
                    correctAnswers++;
                } else {
                    feedbackElement.textContent = `Gabim! Përgjigjja e saktë: ${currentAnswer}`;
                    feedbackElement.style.color = '#e74c3c';
                    incorrectAnswers++;
                }

                scoreElement.textContent = score;
                answerInput.disabled = true;
                checkBtn.disabled = true;
                nextBtn.style.display = 'none';
                
                // Kalojmë automatikisht në pyetjen tjetër pas 1.5 sekondash (për të dyja rastet)
                clearTimeout(autoNextTimer);
                autoNextTimer = setTimeout(() => {
                    generateNewQuestion();
                }, 1500);
            }

            // Funksioni për përfundimin e lojës
            function endGame() {
                clearInterval(timer);
                clearTimeout(autoNextTimer);
                
                // Llogarit saktësinë
                const accuracy = Math.round((correctAnswers / totalQuestions) * 100);
                
                // Përcakto mesazhin e performancës
                let performanceMessage = '';
                let trophy = '🏆';
                
                if (accuracy === 100) {
                    performanceMessage = 'Shkëlqyeshëm! Je një gjeni matematikor!';
                    trophy = '🏆';
                } else if (accuracy >= 80) {
                    performanceMessage = 'Shumë mirë! Pothuajse perfekt!';
                    trophy = '🥈';
                } else if (accuracy >= 60) {
                    performanceMessage = 'Mirë! Vazhdo të praktikosh!';
                    trophy = '🥉';
                } else {
                    performanceMessage = 'Mëso më shumë dhe provo përsëri!';
                    trophy = '📚';
                }

                // Update rezultatet
                finalScoreElement.textContent = score;
                correctAnswersElement.textContent = correctAnswers;
                incorrectAnswersElement.textContent = incorrectAnswers;
                totalTimeElement.textContent = totalTime + 's';
                accuracyElement.textContent = accuracy + '%';
                performanceMessageElement.textContent = performanceMessage;
                trophyElement.textContent = trophy;

                // Shfaq rezultatet dhe fshi lojën
                gameContainer.style.display = 'none';
                resultsContainer.style.display = 'block';
            }

            // Event Listeners për butonat e vështirësisë
            difficultyBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    difficultyBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    currentDifficulty = this.dataset.level;
                    startGame();
                });
            });

            // Event Listeners për butonat e lojës
            checkBtn.addEventListener('click', checkAnswer);
            nextBtn.addEventListener('click', generateNewQuestion);
            playAgainBtn.addEventListener('click', startGame);

            // Event Listener për Enter key
            answerInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    if (!checkBtn.disabled) {
                        checkAnswer();
                    }
                }
            });

            // Filloj lojën
            startGame();
        });
    </script>
</body>
</html>