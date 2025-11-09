// Kodi për lojën Math Challenge
        document.addEventListener('DOMContentLoaded', function() {
            // Variablat e lojës
            let currentQuestion = {};
            let score = 0;
            let questionCount = 0;
            let correctAnswers = 0;
            let incorrectAnswers = 0;
            let timeLeft = 30;
            let timer;
            let totalTime = 0;
            let difficulty = 'easy';
            let autoNextTimeout;
            
            // Elementet DOM për lojën Math Challenge
            const questionElement = document.getElementById('question');
            const answerInput = document.getElementById('answer');
            const checkButton = document.getElementById('check-btn');
            const nextButton = document.getElementById('next-btn');
            const feedbackElement = document.getElementById('feedback');
            const scoreElement = document.getElementById('score');
            const timeElement = document.getElementById('time');
            const progressBar = document.getElementById('progress-bar');
            const difficultyButtons = document.querySelectorAll('.difficulty-btn');
            const gameContainer = document.getElementById('game-container');
            const resultsContainer = document.getElementById('results-container');
            const finalScoreElement = document.getElementById('final-score');
            const correctAnswersElement = document.getElementById('correct-answers');
            const incorrectAnswersElement = document.getElementById('incorrect-answers');
            const totalTimeElement = document.getElementById('total-time');
            const accuracyElement = document.getElementById('accuracy');
            const performanceMessageElement = document.getElementById('performance-message');
            const trophyElement = document.getElementById('trophy');
            const playAgainButton = document.getElementById('play-again-btn');
            
            // Funksionet për lojën Math Challenge
            function generateQuestion() {
                let num1, num2, operation, answer;
                
                // Përcakto vështirësinë
                let maxNum;
                switch(difficulty) {
                    case 'easy':
                        maxNum = 10;
                        break;
                    case 'medium':
                        maxNum = 25;
                        break;
                    case 'hard':
                        maxNum = 50;
                        break;
                }
                
                // Zgjidh një operacion të rastësishëm
                const operations = ['+', '-', '*'];
                operation = operations[Math.floor(Math.random() * operations.length)];
                
                // Gjenero numrat në bazë të operacionit
                if (operation === '+') {
                    num1 = Math.floor(Math.random() * maxNum) + 1;
                    num2 = Math.floor(Math.random() * maxNum) + 1;
                    answer = num1 + num2;
                } else if (operation === '-') {
                    num1 = Math.floor(Math.random() * maxNum) + 1;
                    num2 = Math.floor(Math.random() * num1) + 1;
                    answer = num1 - num2;
                } else if (operation === '*') {
                    num1 = Math.floor(Math.random() * (maxNum/5)) + 1;
                    num2 = Math.floor(Math.random() * (maxNum/5)) + 1;
                    answer = num1 * num2;
                }
                
                currentQuestion = {
                    num1: num1,
                    num2: num2,
                    operation: operation,
                    answer: answer
                };
                
                // Shfaq pyetjen
                questionElement.textContent = `${num1} ${operation} ${num2} = ?`;
                
                // Reset input dhe feedback
                answerInput.value = '';
                feedbackElement.textContent = '';
                answerInput.focus();
                
                // Reset timer
                clearInterval(timer);
                timeLeft = 30;
                timeElement.textContent = timeLeft;
                
                // Nis timer
                timer = setInterval(updateTimer, 1000);
                
                // Përditëso progresin
                updateProgress();
                
                // Aktivizo butonin e kontrollit
                checkButton.disabled = false;
                checkButton.style.display = 'block';
                nextButton.style.display = 'none';
            }
            
            function updateTimer() {
                timeLeft--;
                timeElement.textContent = timeLeft;
                totalTime++;
                
                if (timeLeft <= 0) {
                    clearInterval(timer);
                    feedbackElement.textContent = 'Koha mbaroi! Përgjigja e saktë ishte: ' + currentQuestion.answer;
                    incorrectAnswers++;
                    autoNextQuestion();
                }
            }
            
            function updateProgress() {
                const progress = (questionCount / 10) * 100;
                progressBar.style.width = progress + '%';
            }
            
            function checkAnswer() {
                clearInterval(timer);
                clearTimeout(autoNextTimeout);
                
                const userAnswer = parseInt(answerInput.value);
                
                if (isNaN(userAnswer)) {
                    feedbackElement.textContent = 'Ju lutem shkruani një numër!';
                    return;
                }
                
                if (userAnswer === currentQuestion.answer) {
                    feedbackElement.textContent = 'Përgjigje e saktë! 🎉';
                    score += 10;
                    correctAnswers++;
                } else {
                    feedbackElement.textContent = `Përgjigje e gabuar! Përgjigja e saktë ishte: ${currentQuestion.answer}`;
                    incorrectAnswers++;
                }
                
                scoreElement.textContent = score;
                
                // Çaktivizo butonin e kontrollit
                checkButton.disabled = true;
                
                // Kalim automatik në pyetjen tjetër pas 2 sekondash
                autoNextQuestion();
            }
            
            function autoNextQuestion() {
                // Fshi çdo timeout ekzistues
                clearTimeout(autoNextTimeout);
                
                // Vendos timeout për kalimin automatik
                autoNextTimeout = setTimeout(function() {
                    nextQuestion();
                }, 2000); // 2 sekonda vonesë
            }
            
            function nextQuestion() {
                questionCount++;
                
                if (questionCount >= 10) {
                    endGame();
                    return;
                }
                
                generateQuestion();
            }
            
            function endGame() {
                gameContainer.style.display = 'none';
                resultsContainer.style.display = 'block';
                
                // Llogarit saktësinë
                const accuracy = Math.round((correctAnswers / (correctAnswers + incorrectAnswers)) * 100);
                
                // Përditëso rezultatet
                finalScoreElement.textContent = score;
                correctAnswersElement.textContent = correctAnswers;
                incorrectAnswersElement.textContent = incorrectAnswers;
                totalTimeElement.textContent = totalTime + 's';
                accuracyElement.textContent = accuracy + '%';
                
                // Përcakto mesazhin e performancës
                let message = '';
                let trophy = '🏆';
                
                if (score >= 80) {
                    message = 'Shkëlqyeshëm! Je një gjeni matematikor!';
                    trophy = '🏆';
                } else if (score >= 60) {
                    message = 'Mirë! Ke performuar mirë!';
                    trophy = '🥈';
                } else if (score >= 40) {
                    message = 'Dhe kështu vazhdo! Mund të përmirësohesh akoma më shumë!';
                    trophy = '🥉';
                } else {
                    message = 'Mos u dekurajo! Praktikoni më shumë!';
                    trophy = '💪';
                }
                
                performanceMessageElement.textContent = message;
                trophyElement.textContent = trophy;
            }
            
            function resetGame() {
                score = 0;
                questionCount = 0;
                correctAnswers = 0;
                incorrectAnswers = 0;
                totalTime = 0;
                
                scoreElement.textContent = score;
                gameContainer.style.display = 'block';
                resultsContainer.style.display = 'none';
                
                generateQuestion();
            }
            
            // Event Listeners për lojën Math Challenge
            checkButton.addEventListener('click', checkAnswer);
            
            nextButton.addEventListener('click', nextQuestion);
            
            answerInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    checkAnswer();
                }
            });
            
            difficultyButtons.forEach(button => {
                button.addEventListener('click', function() {
                    difficultyButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    difficulty = this.getAttribute('data-level');
                    resetGame();
                });
            });
            
            playAgainButton.addEventListener('click', resetGame);
            
            // Filloj lojën
            generateQuestion();
        });