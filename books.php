<?php
// books.php — View All Books (Read + Delete from CRUD)
session_start();
require_once 'php/db.php';

$msg = '';

// Handle Delete (if logged in)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!isset($_SESSION['user'])) {
        $msg = '<div class="alert alert-error">⚠️ You must be logged in to delete books.</div>';
    } else {
        $del_id = (int)$_POST['delete_id'];
        $stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
        $stmt->bind_param('i', $del_id);
        if ($stmt->execute()) {
            $msg = '<div class="alert alert-success">✅ Book deleted successfully.</div>';
        } else {
            $msg = '<div class="alert alert-error">❌ Failed to delete book.</div>';
        }
    }
}

// Search / filter
$search = trim($_GET['search'] ?? '');
$genre  = trim($_GET['genre'] ?? '');

$sql = "SELECT * FROM books WHERE 1=1";
$params = []; $types = '';

if ($search !== '') {
    $sql .= " AND (title LIKE ? OR author LIKE ?)";
    $like = "%$search%";
    $params[] = $like; $params[] = $like;
    $types .= 'ss';
}
if ($genre !== '') {
    $sql .= " AND genre = ?";
    $params[] = $genre;
    $types .= 's';
}

$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$books = $stmt->get_result();

// Get all genres for filter dropdown
$genres_result = $conn->query("SELECT DISTINCT genre FROM books ORDER BY genre");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BookVault — All Books</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'php/nav.php'; ?>

<div class="container">
  <h2 class="section-title">All Books</h2>
  <p class="section-sub">Browse, search, and manage the complete library collection</p>

  <?= $msg ?>

  <!-- SEARCH + FILTER (JS live filter + PHP server filter) -->
  <form method="GET" action="books.php" class="search-bar">
    <input type="text" name="search" placeholder="🔍 Search by title or author…"
           value="<?= htmlspecialchars($search) ?>" id="search-input">
    <select name="genre" style="background:var(--card);border:1px solid var(--border);border-radius:8px;color:var(--text);padding:11px 14px;font-family:Verdana,sans-serif;font-size:0.9rem;outline:none;cursor:pointer;">
      <option value="">All Genres</option>
      <?php if ($genres_result): while ($g = $genres_result->fetch_assoc()): ?>
        <option value="<?= htmlspecialchars($g['genre']) ?>"
          <?= $genre === $g['genre'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($g['genre']) ?>
        </option>
      <?php endwhile; endif; ?>
    </select>
    <button type="submit" class="btn btn-primary">Filter</button>
    <a href="books.php" class="btn btn-secondary">Clear</a>
  </form>

  <!-- BOOKS TABLE -->
  <div class="table-wrap">
    <table class="data-table" id="books-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Title</th>
          <th>Author</th>
          <th>Genre</th>
          <th>Year</th>
          <th>Added By</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($books && $books->num_rows > 0):
          $i = 1;
          while ($book = $books->fetch_assoc()): ?>
          <tr class="book-row">
            <td><?= $i++ ?></td>
            <td><strong><?= htmlspecialchars($book['title']) ?></strong>
              <?php if ($book['description']): ?>
              <br><small class="text-muted"><?= htmlspecialchars(substr($book['description'],0,60)) ?>…</small>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($book['author']) ?></td>
            <td><span class="genre-tag"><?= htmlspecialchars($book['genre']) ?></span></td>
            <td><?= $book['year'] ?></td>
            <td><?= htmlspecialchars($book['added_by'] ?? 'Anonymous') ?></td>
            <td>
              <a href="edit_book.php?id=<?= $book['id'] ?>" class="btn btn-secondary" style="padding:6px 12px;font-size:0.8rem;">Edit</a>
              <?php if (isset($_SESSION['user'])): ?>
              <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this book?')">
                <input type="hidden" name="delete_id" value="<?= $book['id'] ?>">
                <button type="submit" class="btn btn-danger" style="padding:6px 12px;font-size:0.8rem;">Delete</button>
              </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile;
        else: ?>
          <tr><td colspan="7" style="text-align:center; padding:32px; color:var(--muted);">
            No books found. <a href="add_book.php">Add the first one!</a>
          </td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="text-center mt-32">
    <a href="add_book.php" class="btn btn-primary">+ Add New Book</a>
  </div>
</div>

<footer>
  <p>&copy; <?= date('Y') ?> <strong>BookVault</strong> — Built with PHP, MySQL, HTML, CSS & JavaScript</p>
</footer>

<script>
// Live client-side filter (JavaScript DOM manipulation)
document.getElementById('search-input').addEventListener('input', function() {
  const term = this.value.toLowerCase();
  const rows = document.querySelectorAll('.book-row');
  rows.forEach(row => {
    const text = row.textContent.toLowerCase();
    row.style.display = text.includes(term) ? '' : 'none';
  });
});
</script>

</body>
</html>
