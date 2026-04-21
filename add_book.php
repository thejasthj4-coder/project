<?php
// add_book.php — Add a New Book (Create in CRUD + File Upload PHP feature)
session_start();
require_once 'php/db.php';

$msg    = '';
$errors = [];
$values = ['title'=>'','author'=>'','genre'=>'','year'=>'','description'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize inputs
    $title       = trim($_POST['title']       ?? '');
    $author      = trim($_POST['author']      ?? '');
    $genre       = trim($_POST['genre']       ?? '');
    $year        = (int)($_POST['year']       ?? 0);
    $description = trim($_POST['description'] ?? '');
    $added_by    = $_SESSION['user'] ?? 'Anonymous';

    $values = compact('title','author','genre','year','description');

    // Server-side validation
    if (strlen($title)  < 2) $errors['title']  = 'Title must be at least 2 characters.';
    if (strlen($author) < 2) $errors['author'] = 'Author name required.';
    if (strlen($genre)  < 2) $errors['genre']  = 'Genre is required.';
    if ($year < 1000 || $year > (int)date('Y')) $errors['year'] = 'Enter a valid year.';

    // File upload (PHP built-in function: move_uploaded_file)
    $cover_image = '';
    if (!empty($_FILES['cover']['name'])) {
        $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
        $ftype   = mime_content_type($_FILES['cover']['tmp_name']);
        $fsize   = $_FILES['cover']['size'];

        if (!in_array($ftype, $allowed)) {
            $errors['cover'] = 'Only JPEG, PNG, GIF, WEBP images allowed.';
        } elseif ($fsize > 2 * 1024 * 1024) {
            $errors['cover'] = 'Image must be under 2MB.';
        } else {
            $ext  = pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION);
            $fname = 'cover_' . time() . '_' . mt_rand(100,999) . '.' . $ext;
            $dest  = 'uploads/' . $fname;
            if (move_uploaded_file($_FILES['cover']['tmp_name'], $dest)) {
                $cover_image = $fname;
            } else {
                $errors['cover'] = 'Upload failed. Check uploads/ folder permissions.';
            }
        }
    }

    // Insert if no errors
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO books (title, author, genre, year, description, cover_image, added_by) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param('sssissa', $title, $author, $genre, $year, $description, $cover_image, $added_by);

        if ($stmt->execute()) {
            $msg = '<div class="alert alert-success">✅ Book "' . htmlspecialchars($title) . '" added successfully! <a href="books.php">View all books →</a></div>';
            $values = ['title'=>'','author'=>'','genre'=>'','year'=>'','description'=>''];
        } else {
            $msg = '<div class="alert alert-error">❌ Database error. Please try again.</div>';
        }
    }
}

// PHP built-in functions demonstration
$current_year  = date('Y');              // date()
$genres_builtin = array_unique([          // array_unique()
    'Fiction','Non-Fiction','Fantasy','Science Fiction','Mystery',
    'Thriller','Romance','Horror','Biography','History',
    'Philosophy','Self-Help','Adventure','Classic','Dystopia'
]);
sort($genres_builtin); // sort()
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BookVault — Add Book</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'php/nav.php'; ?>

<div class="container">
  <h2 class="section-title">Add New Book</h2>
  <p class="section-sub">Fill in the details below to add a book to the library</p>

  <?= $msg ?>

  <div class="form-card" style="max-width:600px;">
    <form method="POST" enctype="multipart/form-data" id="add-form" novalidate>

      <div class="form-group">
        <label for="title">Book Title *</label>
        <input type="text" id="title" name="title"
               value="<?= htmlspecialchars($values['title']) ?>"
               placeholder="e.g. The Catcher in the Rye"
               class="<?= isset($errors['title']) ? 'error' : '' ?>">
        <?php if (isset($errors['title'])): ?>
          <p class="error-msg"><?= $errors['title'] ?></p>
        <?php endif; ?>
        <p class="error-msg" id="title-err"></p>
      </div>

      <div class="form-group">
        <label for="author">Author *</label>
        <input type="text" id="author" name="author"
               value="<?= htmlspecialchars($values['author']) ?>"
               placeholder="e.g. J.D. Salinger"
               class="<?= isset($errors['author']) ? 'error' : '' ?>">
        <?php if (isset($errors['author'])): ?>
          <p class="error-msg"><?= $errors['author'] ?></p>
        <?php endif; ?>
        <p class="error-msg" id="author-err"></p>
      </div>

      <div class="form-group">
        <label for="genre">Genre *</label>
        <select id="genre" name="genre" class="<?= isset($errors['genre']) ? 'error' : '' ?>">
          <option value="">— Select Genre —</option>
          <?php foreach ($genres_builtin as $g): ?>
            <option value="<?= htmlspecialchars($g) ?>"
              <?= $values['genre'] === $g ? 'selected' : '' ?>>
              <?= htmlspecialchars($g) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <?php if (isset($errors['genre'])): ?>
          <p class="error-msg"><?= $errors['genre'] ?></p>
        <?php endif; ?>
        <p class="error-msg" id="genre-err"></p>
      </div>

      <div class="form-group">
        <label for="year">Publication Year *</label>
        <input type="number" id="year" name="year"
               value="<?= htmlspecialchars($values['year']) ?>"
               placeholder="e.g. 1951" min="1000" max="<?= $current_year ?>"
               class="<?= isset($errors['year']) ? 'error' : '' ?>">
        <?php if (isset($errors['year'])): ?>
          <p class="error-msg"><?= $errors['year'] ?></p>
        <?php endif; ?>
        <p class="error-msg" id="year-err"></p>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"
                  placeholder="Brief description of the book…"><?= htmlspecialchars($values['description']) ?></textarea>
      </div>

      <div class="form-group">
        <label for="cover">Cover Image (optional, max 2MB)</label>
        <input type="file" id="cover" name="cover" accept="image/*"
               class="<?= isset($errors['cover']) ? 'error' : '' ?>"
               style="padding:10px;">
        <?php if (isset($errors['cover'])): ?>
          <p class="error-msg"><?= $errors['cover'] ?></p>
        <?php endif; ?>
        <div id="img-preview" style="margin-top:10px; display:none;">
          <img id="preview-img" src="" alt="Preview"
               style="max-width:120px;border-radius:8px;border:1px solid var(--border);">
        </div>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%;">📚 Add Book</button>
    </form>
  </div>

  <!-- PHP Built-in Functions Demo -->
  <div class="alert alert-info" style="max-width:600px; margin: 28px auto 0;">
    <strong>PHP Built-in Functions Used:</strong>
    <code>date()</code>, <code>array_unique()</code>, <code>sort()</code>,
    <code>move_uploaded_file()</code>, <code>mime_content_type()</code>,
    <code>pathinfo()</code>, <code>strlen()</code>, <code>trim()</code>,
    <code>htmlspecialchars()</code>
  </div>
</div>

<footer>
  <p>&copy; <?= date('Y') ?> <strong>BookVault</strong> — Built with PHP, MySQL, HTML, CSS & JavaScript</p>
</footer>

<script>
// ===== CLIENT-SIDE FORM VALIDATION (JavaScript) =====
document.getElementById('add-form').addEventListener('submit', function(e) {
  let valid = true;

  // Clear previous errors
  ['title','author','genre','year'].forEach(id => {
    document.getElementById(id + '-err').textContent = '';
    document.getElementById(id).classList.remove('error');
  });

  const title  = document.getElementById('title').value.trim();
  const author = document.getElementById('author').value.trim();
  const genre  = document.getElementById('genre').value;
  const year   = parseInt(document.getElementById('year').value);

  if (title.length < 2) {
    document.getElementById('title-err').textContent = 'Title must be at least 2 characters.';
    document.getElementById('title').classList.add('error');
    valid = false;
  }
  if (author.length < 2) {
    document.getElementById('author-err').textContent = 'Author name is required.';
    document.getElementById('author').classList.add('error');
    valid = false;
  }
  if (!genre) {
    document.getElementById('genre-err').textContent = 'Please select a genre.';
    document.getElementById('genre').classList.add('error');
    valid = false;
  }
  if (!year || year < 1000 || year > <?= $current_year ?>) {
    document.getElementById('year-err').textContent = 'Enter a valid year between 1000 and <?= $current_year ?>.';
    document.getElementById('year').classList.add('error');
    valid = false;
  }

  if (!valid) e.preventDefault();
});

// Image preview (DOM manipulation)
document.getElementById('cover').addEventListener('change', function() {
  const file = this.files[0];
  if (file && file.type.startsWith('image/')) {
    const reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('preview-img').src = e.target.result;
      document.getElementById('img-preview').style.display = 'block';
    };
    reader.readAsDataURL(file);
  } else {
    document.getElementById('img-preview').style.display = 'none';
  }
});
</script>

</body>
</html>
