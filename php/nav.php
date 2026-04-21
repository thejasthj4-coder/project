<?php
// nav.php — shared navigation include
$current = basename($_SERVER['PHP_SELF']);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set last visited page cookie
setcookie('last_page', $current, time() + (86400 * 30), '/');
?>
<nav>
  <div class="nav-inner">
    <div class="nav-logo">📚 BookVault</div>
    <button class="hamburger" id="hamburger" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
    <ul class="nav-links" id="nav-links">
      <li><a href="index.php"    class="<?= $current==='index.php'    ?'active':'' ?>">Home</a></li>
      <li><a href="about.php"    class="<?= $current==='about.php'    ?'active':'' ?>">About</a></li>
      <li><a href="books.php"    class="<?= $current==='books.php'    ?'active':'' ?>">Books</a></li>
      <li><a href="add_book.php" class="<?= $current==='add_book.php' ?'active':'' ?>">Add Book</a></li>
      <li><a href="contact.php"  class="<?= $current==='contact.php'  ?'active':'' ?>">Contact</a></li>
      <?php if (isset($_SESSION['user'])): ?>
        <li><a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['user']) ?>)</a></li>
      <?php else: ?>
        <li><a href="login.php"  class="<?= $current==='login.php'   ?'active':'' ?>">Login</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>
<script>
  document.getElementById('hamburger').addEventListener('click', function() {
    document.getElementById('nav-links').classList.toggle('open');
  });
</script>
