<?php
// edit_book.php — Edit/Update a Book (Update in CRUD)
session_start();
require_once 'php/db.php';

$msg = '';
$id  = (int)($_GET['id'] ?? 0);

if (!$id) {
    header('Location: books.php');
    exit;
}

// Fetch existing book
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();

if (!$book) {
    header('Location: books.php');
    exit;
}

$errors = [];

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title']       ?? '');
    $author      = trim($_POST['author']      ?? '');
    $genre       = trim($_POST['genre']       ?? '');
    $year        = (int)($_POST['year']       ?? 0);
    $description = trim($_POST['description'] ?? '');

    if (strlen($title)  < 2) $errors['title']  = 'Title required.';
    if (strlen($author) < 2) $errors['author'] = 'Author required.';
    if (strlen($genre)  < 2) $errors['genre']  = 'Genre required.';
    if ($year < 1000 || $year > (int)date('Y')) $errors['year'] = 'Valid year required.';

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE books SET title=?, author=?, genre=?, year=?, description=? WHERE id=?");
        $stmt->bind_param('sssisi', $title, $author, $genre, $year, $description, $id);

        if ($stmt->execute()) {
            $msg = '<div class="alert alert-success">✅ Book updated successfully! <a href="books.php">View all books →</a></div>';
            // Refresh book data
            $stmt2 = $conn->prepare("SELECT * FROM books WHERE id = ?");
            $stmt2->bind_param('i', $id);
            $stmt2->execute();
            $book = $stmt2->get_result()->fetch_assoc();
        } else {
            $msg = '<div class="alert alert-error">❌ Update failed. Try again.</div>';
        }
    }
}

$genres = ['Fiction','Non-Fiction','Fantasy','Science Fiction','Mystery',
           'Thriller','Romance','Horror','Biography','History',
           'Philosophy','Self-Help','Adventure','Classic','Dystopia'];
sort($genres);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BookVault — Edit Book</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'php/nav.php'; ?>

<div class="container">
  <h2 class="section-title">Edit Book</h2>
  <p class="section-sub">Update the details for this book</p>

  <?= $msg ?>

  <div class="form-card" style="max-width:600px;">
    <form method="POST" id="edit-form" novalidate>

      <div class="form-group">
        <label>Book Title *</label>
        <input type="text" name="title" id="title"
               value="<?= htmlspecialchars($book['title']) ?>"
               class="<?= isset($errors['title']) ? 'error' : '' ?>">
        <?php if (isset($errors['title'])): ?><p class="error-msg"><?= $errors['title'] ?></p><?php endif; ?>
        <p class="error-msg" id="title-err"></p>
      </div>

      <div class="form-group">
        <label>Author *</label>
        <input type="text" name="author" id="author"
               value="<?= htmlspecialchars($book['author']) ?>"
               class="<?= isset($errors['author']) ? 'error' : '' ?>">
        <?php if (isset($errors['author'])): ?><p class="error-msg"><?= $errors['author'] ?></p><?php endif; ?>
        <p class="error-msg" id="author-err"></p>
      </div>

      <div class="form-group">
        <label>Genre *</label>
        <select name="genre" id="genre" class="<?= isset($errors['genre']) ? 'error' : '' ?>">
          <option value="">— Select —</option>
          <?php foreach ($genres as $g): ?>
            <option value="<?= htmlspecialchars($g) ?>" <?= $book['genre']===$g ? 'selected':'' ?>>
              <?= htmlspecialchars($g) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <?php if (isset($errors['genre'])): ?><p class="error-msg"><?= $errors['genre'] ?></p><?php endif; ?>
        <p class="error-msg" id="genre-err"></p>
      </div>

      <div class="form-group">
        <label>Year *</label>
        <input type="number" name="year" id="year"
               value="<?= $book['year'] ?>" min="1000" max="<?= date('Y') ?>"
               class="<?= isset($errors['year']) ? 'error' : '' ?>">
        <?php if (isset($errors['year'])): ?><p class="error-msg"><?= $errors['year'] ?></p><?php endif; ?>
        <p class="error-msg" id="year-err"></p>
      </div>

      <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="4"><?= htmlspecialchars($book['description']) ?></textarea>
      </div>

      <div class="flex gap-12 wrap" style="margin-top:8px;">
        <button type="submit" class="btn btn-primary" style="flex:1;">💾 Save Changes</button>
        <a href="books.php" class="btn btn-secondary" style="flex:1;text-align:center;">Cancel</a>
      </div>
    </form>
  </div>
</div>

<footer>
  <p>&copy; <?= date('Y') ?> <strong>BookVault</strong></p>
</footer>

<script>
document.getElementById('edit-form').addEventListener('submit', function(e) {
  let valid = true;
  ['title','author','genre','year'].forEach(id => {
    document.getElementById(id+'-err').textContent = '';
    document.getElementById(id).classList.remove('error');
  });

  const title  = document.getElementById('title').value.trim();
  const author = document.getElementById('author').value.trim();
  const genre  = document.getElementById('genre').value;
  const year   = parseInt(document.getElementById('year').value);

  if (title.length < 2)  { document.getElementById('title-err').textContent  = 'Title required.';  document.getElementById('title').classList.add('error');  valid = false; }
  if (author.length < 2) { document.getElementById('author-err').textContent = 'Author required.'; document.getElementById('author').classList.add('error'); valid = false; }
  if (!genre)            { document.getElementById('genre-err').textContent  = 'Genre required.';  document.getElementById('genre').classList.add('error');  valid = false; }
  if (!year || year < 1000 || year > <?= date('Y') ?>) { document.getElementById('year-err').textContent = 'Valid year required.'; document.getElementById('year').classList.add('error'); valid = false; }

  if (!valid) e.preventDefault();
});
</script>
</body>
</html>
