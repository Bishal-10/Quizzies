<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/loginForm.php");
    exit();
}
$subject = $_GET['subject'] ?? 'HTML';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($subject) ?> Quiz - Quizzies</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="dashboard.css">
    <style>
        .quiz-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .quiz-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        .progress-container {
            width: 100%;
            height: 8px;
            background-color: #f3f4f6;
            border-radius: 4px;
            margin-bottom: 30px;
            position: relative;
        }
        .progress-fill {
            height: 100%;
            background-color: var(--primary-color);
            border-radius: 4px;
            width: 0%;
            transition: width 0.3s ease;
        }
        .stats-bar {
            display: flex;
            justify-content: space-between;
            background: var(--white);
            padding: 16px 24px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            margin-bottom: 24px;
            font-weight: 600;
        }
        .question-card {
            background: var(--white);
            padding: 40px;
            border-radius: 16px;
            box-shadow: var(--shadow);
            border: 1px solid #f3f4f6;
        }
        .question-text {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 32px;
            color: var(--text-dark);
        }
        .options-grid {
            display: grid;
            gap: 16px;
        }
        .option-btn {
            width: 100%;
            text-align: left;
            padding: 16px 24px;
            background: var(--bg-light);
            border: 2px solid transparent;
            border-radius: 12px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.2s;
            position: relative;
        }
        .option-btn:hover:not(.disabled) {
            background: #eef2ff;
            border-color: #c7d2fe;
        }
        .option-btn.selected {
            border-color: var(--primary-color);
            background: #eff6ff;
        }
        .option-btn.correct {
            background-color: #dcfce7 !important;
            border-color: #22c55e !important;
            color: #15803d;
        }
        .option-btn.wrong {
            background-color: #fee2e2 !important;
            border-color: #ef4444 !important;
            color: #b91c1c;
        }
        .option-btn.disabled {
            cursor: default;
            opacity: 0.7;
        }
        .quiz-actions {
            margin-top: 32px;
            display: flex;
            justify-content: flex-end;
            gap: 16px;
        }
        #next-btn {
            background-color: var(--primary-color);
            color: white;
            font-size: 16px;
            padding: 14px 28px;
            box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.3);
            transition: all 0.2s;
            border: 2px solid transparent;
        }
        #next-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 8px -1px rgba(37, 99, 235, 0.4);
            filter: brightness(1.1);
        }
        .btn {
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            font-size: 16px;
        }
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }
        .btn-secondary {
            background-color: transparent;
            color: var(--text-light);
            border: 1px solid #e5e7eb;
        }
        .btn:disabled {
            background-color: #e5e7eb;
            cursor: not-allowed;
        }
        .difficulty-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 700;
        }
        .diff-Easy { background: #dcfce7; color: #15803d; }
        .diff-Medium { background: #fef3c7; color: #b45309; }
        .diff-Hard { background: #fee2e2; color: #b91c1c; }
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            justify-content: center;
            align-items: center;
            opacity: 1 !important;
            visibility: visible !important;
        }
        .modal-box {
            background: var(--white);
            padding: 30px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 90%;
        }
        .modal-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--text-dark);
        }
        .modal-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="quiz-container">
    <div class="quiz-header">
        <a href="dashboard.php" class="logo" style="text-decoration:none; font-size:20px;"><span>⚡</span> Quizzies</a>
        <button onclick="showQuitModal()" class="btn btn-secondary" style="padding: 8px 16px; font-size:14px;">Quit Quiz</button>
    </div>

    <div class="progress-container">
        <div class="progress-fill" id="progress-bar"></div>
    </div>

    <div class="stats-bar">
        <div>Question: <span id="q-number">1</span>/20</div>
        <div>Difficulty: <span id="diff-badge" class="difficulty-badge diff-Easy">Easy</span></div>
        <div>Time: <span id="timer">00:00</span></div>
    </div>

    <div class="question-card">
        <div class="question-text" id="question-text">Loading question...</div>
        <div class="options-grid" id="options-container">
            <!-- Options will be injected here -->
        </div>
        
        <div class="quiz-actions">
            <button id="next-btn" class="btn btn-primary" onclick="handleNext()" disabled style="opacity:0.5;">Next Question</button>
        </div>
        
    </div>
</div>

<!-- Quit button -->
<div class="modal-overlay" id="quit-modal">
    <div class="modal-box">
        <div class="modal-title">Are you sure to quit?</div>
        <p style="color:var(--text-light); margin-bottom:20px;">Your progress for this session will be lost.</p>
        <div class="modal-actions">
            <button class="btn btn-secondary" onclick="closeQuitModal()">Cancel</button>
            <button class="btn btn-primary" style="background-color:#ef4444; border:none;" onclick="confirmQuit()">Quit</button>
        </div>
    </div>
</div>

<script>
    // Game State
    const MAX_QUESTIONS = 20;
    let currentQuestionIndex = 0;
    let score = 0;
    let attempted = 0;
    let currentDifficulty = 'Easy';
    let historyIds = [];
    let currentQuestionData = null;
    let startTime = Date.now();
    const TIME_LIMIT_SECONDS = 4 * 60; // 4 minutes
    let difficultyLevels = ['Easy', 'Medium', 'Hard'];
    let difficultyHistory = [];
    let selectedAnswerKey = null; // Track current selection
    let recentResults = []; // New Algorithm: store last 3 results

    // Timer
    setInterval(() => {
        let elapsed = Math.floor((Date.now() - startTime) / 1000);
        let remaining = TIME_LIMIT_SECONDS - elapsed;
        
        if(remaining <= 0) {
            remaining = 0;
            finishQuiz();
        }

        let m = Math.floor(remaining / 60).toString().padStart(2, '0');
        let s = (remaining % 60).toString().padStart(2, '0');
        document.getElementById('timer').innerText = `${m}:${s}`;
        
        // Visual warning
        if(remaining < 30) {
            document.getElementById('timer').style.color = '#e11d48';
        }
    }, 1000);

    // Initial Load
    fetchQuestion();

    async function fetchQuestion() {
        // Reset UI
        document.getElementById('options-container').innerHTML = '<div style="text-align:center; color:#666;">Loading...</div>';
        const nextBtn = document.getElementById('next-btn');
        nextBtn.disabled = true;
        nextBtn.style.opacity = '0.5';
        selectedAnswerKey = null;

        // Update Difficulty UI
        const badge = document.getElementById('diff-badge');
        badge.className = `difficulty-badge diff-${currentDifficulty}`;
        badge.innerText = currentDifficulty;

        try {
            const excludeParam = historyIds.join(',');
            const res = await fetch(`fetch_question.php?subject=<?= $subject ?>&difficulty=${currentDifficulty}&exclude=${excludeParam}`);
            const data = await res.json();

            if (data.success) {
                currentQuestionData = data.question;
                renderQuestion(data.question);
            } else {
                alert("Error loading question: " + data.message);
                finishQuiz(); 
            }
        } catch (e) {
            console.error(e);
            alert("Network error.");
        }
    }

    function renderQuestion(q) {
        document.getElementById('question-text').innerText = q.question;
        document.getElementById('q-number').innerText = currentQuestionIndex + 1;
        
        // Update progress bar
        const pct = ((currentQuestionIndex) / MAX_QUESTIONS) * 100;
        document.getElementById('progress-bar').style.width = `${pct}%`;

        const keys = ['A', 'B', 'C', 'D'];
        let html = '';
        
        keys.forEach(key => {
            const optionText = q.options[key]; 
            html += `<button class="option-btn" data-key="${key}" onclick="selectAnswer('${key}', this)">${escapeHtml(optionText)}</button>`;
        });
        
        document.getElementById('options-container').innerHTML = html;
        
        // Update button text if last question
        if(currentQuestionIndex === MAX_QUESTIONS - 1) {
            document.getElementById('next-btn').innerText = "Finish Quiz";
        }
    }

    function escapeHtml(text) {
        if (!text) return text;
        return text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function selectAnswer(key, btnElement) {
        // Remove selected class from all
        document.querySelectorAll('.option-btn').forEach(b => b.classList.remove('selected'));
        
        // Add to clicked
        btnElement.classList.add('selected');
        selectedAnswerKey = key;
        
        // Enable Next
        const nextBtn = document.getElementById('next-btn');
        nextBtn.disabled = false;
        nextBtn.style.opacity = '1';
    }

    function handleNext() {
        if(!selectedAnswerKey) return;
        attempted++;
        const correctKey = currentQuestionData.answer;
        const isCorrect = (selectedAnswerKey === correctKey);
        
        const options = document.getElementById('options-container').children;
        for(let i=0; i<options.length; i++) {
            let btn = options[i];
            let btnKey = btn.getAttribute('data-key');
            
            if(btnKey === selectedAnswerKey) {
                if(isCorrect) {
                     btn.classList.add('correct');
                } else {
                     btn.classList.add('wrong');
                }
            }
            if(btnKey === correctKey && !isCorrect) {
                btn.classList.add('correct');
            }
        }
        // Update Score
        if (isCorrect) {
            score++;
        }
        // Adaptive Logic
        difficultyHistory.push(currentDifficulty);
        updateDifficulty(isCorrect);
        // Record History
        historyIds.push(currentQuestionData.id);
        // Disable button to prevent double submit
        document.getElementById('next-btn').disabled = true;
        // Auto-advance after delay
        setTimeout(loadNextQuestion, 1000); 
    }

    function updateDifficulty(lastCorrect) {
        const levels = ['Easy', 'Medium', 'Hard'];
        
        recentResults.push(lastCorrect);

        
        if (recentResults.length > 3) {
            recentResults.shift();
        }

        const correctCount = recentResults.filter(r => r).length;
        const accuracy = correctCount / recentResults.length;
 
     
        let targetDifficulty;
        if (accuracy > 0.75) targetDifficulty = 'Hard';
        else if (accuracy > 0.4) targetDifficulty = 'Medium';
        else targetDifficulty = 'Easy';

        // Smooth step: move at most 1 level up or down
        let currentIndex = levels.indexOf(currentDifficulty);
        let targetIndex = levels.indexOf(targetDifficulty);

        if (targetIndex > currentIndex) currentIndex++;       // go up by 1 level max
        else if (targetIndex < currentIndex) currentIndex--;  // go down by 1 level max

        currentDifficulty = levels[currentIndex];
    }

    function loadNextQuestion() {
        currentQuestionIndex++;
        if (currentQuestionIndex >= MAX_QUESTIONS) {
            finishQuiz();
        } else {
            fetchQuestion();
        }
    }

    async function finishQuiz() {
        const timeTaken = document.getElementById('timer').innerText;
        const accuracy = Math.round((score / MAX_QUESTIONS) * 100);
        
        // Highest difficulty reached
        let highest = 'Easy';
        if (difficultyHistory.includes('Hard')) highest = 'Hard';
        else if (difficultyHistory.includes('Medium')) highest = 'Medium';
        
        // Avg difficulty
        let sum = 0;
        difficultyHistory.forEach(d => {
            if(d==='Easy') sum+=1;
            else if(d==='Medium') sum+=2;
            else if(d==='Hard') sum+=3;
        });
        let avgVal = sum / difficultyHistory.length || 1;
        let avgTxt = 'Easy';
        if(avgVal > 2.3) avgTxt = 'Hard';
        else if(avgVal > 1.3) avgTxt = 'Medium';

        const payload = {
            subject: '<?= $subject ?>',
            score: score,
            total_questions: MAX_QUESTIONS,
            attempted: attempted,
            accuracy: accuracy,
            time_taken: timeTaken,
            highest_difficulty: highest,
            avg_difficulty: avgTxt
        };co
        try {
            const res = await fetch('save_result.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if(data.success) {
                window.location.href = 'result.php';
            } else {
                alert("Error saving result: " + data.message);
                window.location.href = 'dashboard.php';
            }
        } catch(e) {
            console.error(e);
            alert("Error saving result.");
        }
    }
    function showQuitModal() {
        document.getElementById('quit-modal').style.display = 'flex';
    }
    function closeQuitModal() {
        document.getElementById('quit-modal').style.display = 'none';
    }
    function confirmQuit() {
        window.location.href = 'dashboard.php';
    }
</script>
</body>
</html>
