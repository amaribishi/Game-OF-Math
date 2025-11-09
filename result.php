<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rezultatet - Math Challenge</title>
    <link rel="stylesheet" href="css/result.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">
                <span>🧮</span>
                <span>Math Challenge</span>
            </div>
            <h1 class="page-title">Rezultatet e Lojës</h1>
            <p class="page-subtitle">Shikoni performancën tuaj në këtë sfidë matematikore</p>
        </header>

        <main>
            <div class="results-card">
                <!-- Trophy for excellent performance -->
                <div class="trophy-container" id="trophy-container">
                    <!-- Trophy will be shown via JavaScript for high scores -->
                </div>

                <div class="score-header">
                    <div class="final-score" id="final-score">0</div>
                    <div class="score-label">Pikët e Grumbulluara</div>
                    <div class="performance-message" id="performance-message">Filloni të luani për të parë rezultatet!</div>
                </div>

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
                        <div class="stat-value time-stat" id="time-spent">0s</div>
                        <div class="stat-label">Kohë e Shpenzuar</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value accuracy-stat" id="accuracy-rate">0%</div>
                        <div class="stat-label">Saktësi</div>
                    </div>
                </div>

                <div class="progress-section">
                    <h3 class="section-title">Saktësia e Përgjigjeve</h3>
                    <div class="progress-bar-container">
                        <div class="progress-bar accuracy-bar" id="accuracy-bar" style="width: 0%"></div>
                    </div>
                    <div class="progress-labels">
                        <span>0%</span>
                        <span>50%</span>
                        <span>100%</span>
                    </div>
                </div>

                <div class="details-section">
                    <h3 class="section-title">Detaje të Lojës</h3>
                    <div class="details-grid">
                        <div class="detail-item">
                            <span class="detail-label">Niveli i Vështirësisë:</span>
                            <span class="detail-value" id="difficulty-level">Lehtë</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Pyetje të Përgjigjura:</span>
                            <span class="detail-value" id="total-questions">0</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Pikë për Pyetje:</span>
                            <span class="detail-value" id="points-per-question">10</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Data dhe Ora:</span>
                            <span class="detail-value" id="game-date">-</span>
                        </div>
                    </div>
                </div>

                <div class="actions">
                    <a href="game.php" class="btn btn-primary">Luaj Përsëri</a>
                    <a href="welcome.php" class="btn btn-outline">Kthehu në Faqen Kryesore</a>
                    <button class="btn btn-secondary" id="share-btn">Ndaj me Miqtë</button>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Funksioni për të marrë të dhënat e ruajtura nga loja
        function getGameData() {
            // Në një aplikacion real, këto do të merreshin nga localStorage ose një server
            // Për demonstrim, do të përdorim të dhëna të simuluara
            const savedData = localStorage.getItem('mathChallengeResults');
            
            if (savedData) {
                return JSON.parse(savedData);
            } else {
                // Kthejmë të dhëna të simuluara nëse nuk ka të dhëna të ruajtura
                return {
                    score: 75,
                    correctAnswers: 7,
                    incorrectAnswers: 3,
                    totalQuestions: 10,
                    timeSpent: 142,
                    difficulty: 'medium',
                    pointsPerQuestion: 10,
                    date: new Date()
                };
            }
        }

        // Funksioni për llogaritjen e saktësisë
        function calculateAccuracy(correct, total) {
            if (total === 0) return 0;
            return Math.round((correct / total) * 100);
        }

        // Funksioni për përcaktimin e mesazhit të performancës
        function getPerformanceMessage(accuracy) {
            if (accuracy >= 90) {
                return "Shkëlqyeshëm! Ju jeni një gjeni matematikor! 🏆";
            } else if (accuracy >= 70) {
                return "Mirë! Ju keni aftësi të mira matematikore! 👍";
            } else if (accuracy >= 50) {
                return "Mesatar. Mund të përmirësoheni me praktikë. 💪";
            } else {
                return "Ju duhet më shumë praktikë. Mos u dorëzoni! 📚";
            }
        }

        // Funksioni për përcaktimin e klasës së performancës
        function getPerformanceClass(accuracy) {
            if (accuracy >= 90) {
                return "excellent";
            } else if (accuracy >= 70) {
                return "good";
            } else {
                return "average";
            }
        }

        // Funksioni për shfaqjen e trofeut për performancë të lartë
        function showTrophy(accuracy) {
            const trophyContainer = document.getElementById('trophy-container');
            
            if (accuracy >= 90) {
                trophyContainer.innerHTML = '<div class="trophy">🏆</div>';
            } else if (accuracy >= 80) {
                trophyContainer.innerHTML = '<div class="trophy">🥈</div>';
            } else if (accuracy >= 70) {
                trophyContainer.innerHTML = '<div class="trophy">🥉</div>';
            }
        }

        // Funksioni për formatimin e kohës
        function formatTime(seconds) {
            const mins = Math.floor(seconds / 60);
            const secs = seconds % 60;
            return `${mins > 0 ? mins + 'm ' : ''}${secs}s`;
        }

        // Funksioni për formatimin e datës
        function formatDate(date) {
            return new Date(date).toLocaleString('sq-AL');
        }

        // Funksioni për përkthimin e nivelit të vështirësisë
        function translateDifficulty(difficulty) {
            const translations = {
                'easy': 'Lehtë',
                'medium': 'Mesatare',
                'hard': 'E Vështirë'
            };
            return translations[difficulty] || difficulty;
        }

        // Funksioni për inicializimin e faqes së rezultateve
        function initResultsPage() {
            const data = getGameData();
            const accuracy = calculateAccuracy(data.correctAnswers, data.totalQuestions);
            
            // Përditësoj të dhënat në faqe
            document.getElementById('final-score').textContent = data.score;
            document.getElementById('correct-answers').textContent = data.correctAnswers;
            document.getElementById('incorrect-answers').textContent = data.incorrectAnswers;
            document.getElementById('total-questions').textContent = data.totalQuestions;
            document.getElementById('time-spent').textContent = formatTime(data.timeSpent);
            document.getElementById('accuracy-rate').textContent = `${accuracy}%`;
            document.getElementById('difficulty-level').textContent = translateDifficulty(data.difficulty);
            document.getElementById('points-per-question').textContent = data.pointsPerQuestion;
            document.getElementById('game-date').textContent = formatDate(data.date);
            
            // Përditësoj shiritin e saktësisë
            document.getElementById('accuracy-bar').style.width = `${accuracy}%`;
            
            // Përditësoj mesazhin e performancës
            const performanceMessage = document.getElementById('performance-message');
            performanceMessage.textContent = getPerformanceMessage(accuracy);
            performanceMessage.className = `performance-message ${getPerformanceClass(accuracy)}`;
            
            // Shfaq trofeun nëse është meritues
            showTrophy(accuracy);
        }

        // Funksioni për ndarjen e rezultateve
        function setupShareButton() {
            document.getElementById('share-btn').addEventListener('click', function() {
                const data = getGameData();
                const accuracy = calculateAccuracy(data.correctAnswers, data.totalQuestions);
                
                const shareText = `Unë sapo përfundova Math Challenge me ${data.score} pikë dhe ${accuracy}% saktësi! Mundesh ti provosh edhe ti?`;
                
                if (navigator.share) {
                    navigator.share({
                        title: 'Rezultatet e mia në Math Challenge',
                        text: shareText,
                        url: window.location.href
                    })
                    .catch(error => console.log('Gabim gjatë ndarjes:', error));
                } else {
                    // Kopjo në clipboard nëse Web Share API nuk mbështetet
                    navigator.clipboard.writeText(shareText)
                        .then(() => {
                            alert('Rezultatet u kopjuan në clipboard! Tani mund t\'i ndani me miqtë.');
                        })
                        .catch(err => {
                            console.error('Gabim gjatë kopjimit: ', err);
                        });
                }
            });
        }

        // Inicializimi kur faqja ngarkohet
        document.addEventListener('DOMContentLoaded', function() {
            initResultsPage();
            setupShareButton();
        });
    </script>
</body>
</html>