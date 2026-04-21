<?php
// index.php — Home Page
session_start();
require_once 'php/db.php';

// Fetch total book count
$count_result = $conn->query("SELECT COUNT(*) AS total FROM books");
$total_books  = $count_result->fetch_assoc()['total'] ?? 0;

// Fetch total users
$user_result  = $conn->query("SELECT COUNT(*) AS total FROM users");
$total_users  = $user_result->fetch_assoc()['total'] ?? 0;

// Fetch latest 4 books
$latest = $conn->query("SELECT * FROM books ORDER BY created_at DESC LIMIT 4");

// Count genres
$genre_result = $conn->query("SELECT COUNT(DISTINCT genre) AS total FROM books");
$total_genres = $genre_result->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BookVault — Home</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'php/nav.php'; ?>

<!-- HERO -->
<section class="hero">
  <h1>📚 BookVault</h1>
  <p>Your personal online library. Discover, manage, and explore books across every genre.</p>
  <div class="flex gap-12 wrap" style="justify-content:center;">
    <a href="books.php" class="btn btn-primary">Browse Books</a>
    <a href="add_book.php" class="btn btn-secondary">Add a Book</a>
  </div>
</section>

<!-- STATS -->
<div class="container">
  <div class="stats-row fade-up">
    <div class="stat-box">
      <span class="number" id="stat-books">0</span>
      <span class="label">Books in Library</span>
    </div>
    <div class="stat-box">
      <span class="number" id="stat-genres">0</span>
      <span class="label">Genres</span>
    </div>
    <div class="stat-box">
      <span class="number" id="stat-users">0</span>
      <span class="label">Registered Users</span>
    </div>
  </div>

  <!-- LATEST BOOKS -->
  <h2 class="section-title">Recently Added</h2>
  <p class="section-sub">The latest books added to our collection</p>

  <div class="cards-grid">
    <?php if ($latest && $latest->num_rows > 0): ?>
      <?php while ($book = $latest->fetch_assoc()): ?>
      <div class="book-card fade-up">
        <span class="genre-tag"><?= htmlspecialchars($book['genre']) ?></span>
        <h3><?= htmlspecialchars($book['title']) ?></h3>
        <p class="author">by <?= htmlspecialchars($book['author']) ?></p>
        <p class="year">📅 <?= $book['year'] ?></p>
        <p class="text-muted mt-16" style="font-size:0.85rem;line-height:1.6;">
          <?= htmlspecialchars(substr($book['description'], 0, 90)) ?>…
        </p>
      </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="text-muted">No books yet. <a href="add_book.php">Add the first one!</a></p>
    <?php endif; ?>
  </div>

  <div class="text-center mt-32">
    <a href="books.php" class="btn btn-secondary">View All Books →</a>
  </div>

  <!-- LAST VISIT NOTE (Cookie demo) -->
  <?php if (isset($_COOKIE['last_page']) && $_COOKIE['last_page'] !== 'index.php'): ?>
  <div class="alert alert-info mt-32" style="max-width:500px;">
    🍪 Welcome back! You last visited: <strong><?= htmlspecialchars($_COOKIE['last_page']) ?></strong>
  </div>
  <?php endif; ?>
</div>

<footer>
  <p>&copy; <?= date('Y') ?> <strong>BookVault</strong> — Built with PHP, MySQL, HTML, CSS & JavaScript</p>
</footer>

<script>
// Animated counter for stats
function animateCounter(id, target) {
  let current = 0;
  const step = Math.ceil(target / 40);
  const el = document.getElementById(id);
  const timer = setInterval(() => {
    current = Math.min(current + step, target);
    el.textContent = current;
    if (current >= target) clearInterval(timer);
  }, 40);
}

// PHP passes values to JS
animateCounter('stat-books',  <?= (int)$total_books ?>);
animateCounter('stat-genres', <?= (int)$total_genres ?>);
animateCounter('stat-users',  <?= (int)$total_users ?>);
</script>

</body>
</html>
