<?php
// about.php — About Page (with JavaScript Quiz - DHTML feature)
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BookVault — About</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'php/nav.php'; ?>

<div class="container">

  <!-- ABOUT SECTION -->
  <div class="about-grid">
    <div class="about-text fade-up">
      <h2 class="section-title">About BookVault</h2>
      <p>
        BookVault is a fully functional online library management system built as a capstone
        project for the Web Technologies course. It demonstrates the integration of HTML, CSS,
        JavaScript, PHP, and MySQL in a real-world web application.
      </p>
      <p>
        Users can browse the collection, add new books, register/login, and send messages
        through the contact form. The system uses sessions to remember logged-in users and
        cookies to track the last visited page.
      </p>
      <p>
        This project covers all six levels of Bloom's Taxonomy — from recalling basic HTML
        syntax to designing and developing a full-stack web application from scratch.
      </p>

      <h3 style="color:var(--accent);margin:24px 0 12px;">Technologies Used</h3>
      <ul class="feature-list">
        <li><span>🌐</span> HTML5 — Semantic structure, forms, accessibility</li>
        <li><span>🎨</span> CSS3 — Responsive layout, Box Model, Flexbox, animations</li>
        <li><span>⚡</span> JavaScript — DOM manipulation, form validation, quiz, counters</li>
        <li><span>🐘</span> PHP — Server-side logic, sessions, cookies, file uploads</li>
        <li><span>🗄️</span> MySQL — CRUD operations, user authentication, data storage</li>
        <li><span>🐙</span> GitHub — Version control, deployment, README documentation</li>
      </ul>
    </div>

    <div class="fade-up">
      <h2 class="section-title">Features</h2>
      <ul class="feature-list">
        <li><span>✅</span> Browse and search the book collection</li>
        <li><span>✅</span> Add new books with cover image upload</li>
        <li><span>✅</span> User registration and login system</li>
        <li><span>✅</span> Session-based authentication</li>
        <li><span>✅</span> Cookie-based last-page tracking</li>
        <li><span>✅</span> Interactive book quiz (JavaScript)</li>
        <li><span>✅</span> Client-side form validation</li>
        <li><span>✅</span> Contact form with database storage</li>
        <li><span>✅</span> Fully responsive on all devices</li>
        <li><span>✅</span> CRUD operations on book database</li>
      </ul>
    </div>
  </div>

  <!-- ===== JAVASCRIPT QUIZ SECTION ===== -->
  <div style="margin-top: 56px;">
    <h2 class="section-title">📖 Book Knowledge Quiz</h2>
    <p class="section-sub">Test your literary knowledge! — Interactive JavaScript Feature</p>

    <div class="quiz-box">
      <div class="quiz-progress" id="quiz-progress"></div>
      <p class="quiz-question" id="quiz-question">Loading quiz...</p>
      <div class="quiz-options" id="quiz-options"></div>
      <div id="quiz-result" style="display:none; margin-top:20px;"></div>
      <div id="quiz-next" style="display:none; margin-top:16px;">
        <button class="btn btn-primary" onclick="nextQuestion()">Next Question →</button>
      </div>
    </div>

    <div style="text-align:center; margin-top:16px;">
      <p class="text-muted">Score: <span id="score-display">0</span> / <span id="total-display">0</span></p>
    </div>
  </div>

</div>

<footer>
  <p>&copy; <?= date('Y') ?> <strong>BookVault</strong> — Built with PHP, MySQL, HTML, CSS & JavaScript</p>
</footer>

<script>
// ===== JAVASCRIPT QUIZ — DHTML Feature =====
const questions = [
  {
    q: "Who wrote 'To Kill a Mockingbird'?",
    options: ["Harper Lee", "John Steinbeck", "Ernest Hemingway", "Mark Twain"],
    answer: 0
  },
  {
    q: "In which year was '1984' by George Orwell published?",
    options: ["1945", "1949", "1953", "1961"],
    answer: 1
  },
  {
    q: "Which book features the character 'Jay Gatsby'?",
    options: ["The Sun Also Rises", "Of Mice and Men", "The Great Gatsby", "Brave New World"],
    answer: 2
  },
  {
    q: "Who is the author of 'Pride and Prejudice'?",
    options: ["Charlotte Brontë", "Emily Brontë", "Jane Austen", "Virginia Woolf"],
    answer: 2
  },
  {
    q: "What genre is 'The Alchemist' by Paulo Coelho?",
    options: ["Mystery", "Horror", "Adventure / Philosophical", "Science Fiction"],
    answer: 2
  }
];

let current = 0, score = 0, answered = false;

function buildProgress() {
  const prog = document.getElementById('quiz-progress');
  prog.innerHTML = '';
  questions.forEach((_, i) => {
    const dot = document.createElement('div');
    dot.className = 'quiz-dot' + (i < current ? ' done' : '');
    prog.appendChild(dot);
  });
}

function loadQuestion() {
  if (current >= questions.length) { showFinalResult(); return; }
  answered = false;
  const q = questions[current];
  document.getElementById('quiz-question').textContent = `Q${current+1}. ${q.q}`;
  document.getElementById('quiz-result').style.display = 'none';
  document.getElementById('quiz-next').style.display = 'none';

  const opts = document.getElementById('quiz-options');
  opts.innerHTML = '';
  q.options.forEach((opt, i) => {
    const btn = document.createElement('button');
    btn.className = 'quiz-option';
    btn.textContent = opt;
    btn.addEventListener('click', () => selectAnswer(i, btn));
    opts.appendChild(btn);
  });
  buildProgress();
}

function selectAnswer(selected, btn) {
  if (answered) return;
  answered = true;

  const q = questions[current];
  const allBtns = document.querySelectorAll('.quiz-option');

  allBtns.forEach((b, i) => {
    if (i === q.answer) b.classList.add('correct');
    b.disabled = true;
  });

  const res = document.getElementById('quiz-result');
  if (selected === q.answer) {
    score++;
    btn.classList.add('correct');
    res.innerHTML = '<div class="alert alert-success">✅ Correct! Well done.</div>';
  } else {
    btn.classList.add('wrong');
    res.innerHTML = '<div class="alert alert-error">❌ Wrong! The correct answer was: <strong>' + q.options[q.answer] + '</strong></div>';
  }

  res.style.display = 'block';
  document.getElementById('quiz-next').style.display = 'block';
  document.getElementById('score-display').textContent = score;
  document.getElementById('total-display').textContent = current + 1;
}

function nextQuestion() {
  current++;
  loadQuestion();
}

function showFinalResult() {
  const pct = Math.round((score / questions.length) * 100);
  let msg = pct >= 80 ? '🏆 Excellent! You\'re a book expert!' :
            pct >= 60 ? '📚 Good job! Keep reading!' :
                        '📖 Keep learning! Try again soon.';
  document.getElementById('quiz-question').textContent = 'Quiz Complete!';
  document.getElementById('quiz-options').innerHTML = '';
  document.getElementById('quiz-result').style.display = 'none';
  document.getElementById('quiz-next').innerHTML = `
    <div class="alert alert-info" style="text-align:center;">
      <strong>Final Score: ${score} / ${questions.length} (${pct}%)</strong><br>${msg}
    </div>
    <button class="btn btn-secondary" onclick="restartQuiz()" style="margin-top:12px;">🔄 Restart Quiz</button>
  `;
  document.getElementById('quiz-next').style.display = 'block';
  buildProgress();
}

function restartQuiz() {
  current = 0; score = 0;
  document.getElementById('score-display').textContent = 0;
  document.getElementById('total-display').textContent = 0;
  loadQuestion();
}

// Start the quiz
loadQuestion();
</script>

</body>
</html>
