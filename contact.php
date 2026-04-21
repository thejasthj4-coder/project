<?php
// contact.php — Contact Page (Form handling + DB insert)
session_start();
require_once 'php/db.php';

$msg    = '';
$errors = [];
$values = ['name'=>'','email'=>'','subject'=>'','message'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $values = compact('name','email','subject','message');

    // Server-side validation using PHP built-in functions
    if (strlen($name) < 2)
        $errors['name']    = 'Name must be at least 2 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors['email']   = 'Enter a valid email address.';
    if (strlen($message) < 10)
        $errors['message'] = 'Message must be at least 10 characters.';

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?,?,?,?)");
        $stmt->bind_param('ssss', $name, $email, $subject, $message);

        if ($stmt->execute()) {
            $msg = '<div class="alert alert-success">✅ Message sent! We\'ll get back to you at <strong>' . htmlspecialchars($email) . '</strong> soon.</div>';
            $values = ['name'=>'','email'=>'','subject'=>'','message'=>''];
        } else {
            $msg = '<div class="alert alert-error">❌ Failed to send message. Please try again.</div>';
        }
    }
}

// Show all messages if admin logged in
$messages_list = null;
if (isset($_SESSION['user']) && $_SESSION['user'] === 'demo') {
    $messages_list = $conn->query("SELECT * FROM contact_messages ORDER BY submitted_at DESC LIMIT 10");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BookVault — Contact</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'php/nav.php'; ?>

<div class="container">
  <h2 class="section-title">Contact Us</h2>
  <p class="section-sub">Have a question or suggestion? We'd love to hear from you.</p>

  <div class="contact-grid">

    <!-- LEFT: Info -->
    <div class="contact-info fade-up">
      <h2>Get In Touch</h2>
      <p>
        BookVault is a student capstone project. Reach out with any feedback,
        feature requests, or questions about the library system.
      </p>

      <div class="contact-detail">
        <span class="icon">📧</span>
        <span>bookvault@example.com</span>
      </div>
      <div class="contact-detail">
        <span class="icon">🏫</span>
        <span>Web Technologies Lab, CS Department</span>
      </div>
      <div class="contact-detail">
        <span class="icon">⏰</span>
        <span>Mon–Fri, 9 AM – 5 PM</span>
      </div>

      <div style="margin-top:28px; padding:20px; background:var(--card); border:1px solid var(--border); border-radius:var(--radius);">
        <h3 style="color:var(--accent); margin-bottom:12px; font-size:1rem;">Project Info</h3>
        <p class="text-muted">Course: Web Technologies (23CSE404)</p>
        <p class="text-muted">Stack: HTML · CSS · JS · PHP · MySQL</p>
        <p class="text-muted">Instructor: Mir Junaid Rasool</p>
        <p class="text-muted" style="margin-top:8px;">
          Current time: <strong style="color:var(--text);" id="live-clock">--:--:--</strong>
        </p>
      </div>
    </div>

    <!-- RIGHT: Form -->
    <div class="fade-up">
      <div class="form-card" style="margin:0;">
        <h2>Send a Message</h2>

        <?= $msg ?>

        <form method="POST" id="contact-form" novalidate>

          <div class="form-group">
            <label>Your Name *</label>
            <input type="text" name="name" id="c-name"
                   value="<?= htmlspecialchars($values['name']) ?>"
                   placeholder="Full name"
                   class="<?= isset($errors['name']) ? 'error' : '' ?>">
            <?php if (isset($errors['name'])): ?><p class="error-msg"><?= $errors['name'] ?></p><?php endif; ?>
            <p class="error-msg" id="c-name-err"></p>
          </div>

          <div class="form-group">
            <label>Email Address *</label>
            <input type="email" name="email" id="c-email"
                   value="<?= htmlspecialchars($values['email']) ?>"
                   placeholder="you@example.com"
                   class="<?= isset($errors['email']) ? 'error' : '' ?>">
            <?php if (isset($errors['email'])): ?><p class="error-msg"><?= $errors['email'] ?></p><?php endif; ?>
            <p class="error-msg" id="c-email-err"></p>
          </div>

          <div class="form-group">
            <label>Subject</label>
            <input type="text" name="subject" id="c-subject"
                   value="<?= htmlspecialchars($values['subject']) ?>"
                   placeholder="What is this about?">
          </div>

          <div class="form-group">
            <label>Message *</label>
            <textarea name="message" id="c-message" rows="5"
                      placeholder="Write your message here…"
                      class="<?= isset($errors['message']) ? 'error' : '' ?>"><?= htmlspecialchars($values['message']) ?></textarea>
            <?php if (isset($errors['message'])): ?><p class="error-msg"><?= $errors['message'] ?></p><?php endif; ?>
            <p class="error-msg" id="c-message-err"></p>
            <p class="text-muted" id="char-count" style="font-size:0.78rem; margin-top:4px;">0 characters</p>
          </div>

          <button type="submit" class="btn btn-primary" style="width:100%;">📨 Send Message</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Admin: view messages -->
  <?php if ($messages_list && $messages_list->num_rows > 0): ?>
  <div style="margin-top:48px;">
    <h2 class="section-title">📬 Recent Messages (Admin View)</h2>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($m = $messages_list->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($m['name']) ?></td>
            <td><?= htmlspecialchars($m['email']) ?></td>
            <td><?= htmlspecialchars($m['subject'] ?? '—') ?></td>
            <td><?= htmlspecialchars(substr($m['message'],0,60)) ?>…</td>
            <td><?= $m['submitted_at'] ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php endif; ?>
</div>

<footer>
  <p>&copy; <?= date('Y') ?> <strong>BookVault</strong> — Built with PHP, MySQL, HTML, CSS & JavaScript</p>
</footer>

<script>
// ===== Live clock — DOM manipulation =====
function updateClock() {
  const now = new Date();
  const pad = n => String(n).padStart(2,'0');
  document.getElementById('live-clock').textContent =
    pad(now.getHours()) + ':' + pad(now.getMinutes()) + ':' + pad(now.getSeconds());
}
updateClock();
setInterval(updateClock, 1000);

// ===== Character counter =====
document.getElementById('c-message').addEventListener('input', function() {
  document.getElementById('char-count').textContent = this.value.length + ' characters';
});

// ===== Client-side validation =====
document.getElementById('contact-form').addEventListener('submit', function(e) {
  let valid = true;
  ['name','email','message'].forEach(id => {
    document.getElementById('c-'+id+'-err').textContent = '';
    document.getElementById('c-'+id).classList.remove('error');
  });

  const name    = document.getElementById('c-name').value.trim();
  const email   = document.getElementById('c-email').value.trim();
  const message = document.getElementById('c-message').value.trim();

  if (name.length < 2) {
    document.getElementById('c-name-err').textContent = 'Name required (min. 2 chars).';
    document.getElementById('c-name').classList.add('error'); valid = false;
  }
  if (!/\S+@\S+\.\S+/.test(email)) {
    document.getElementById('c-email-err').textContent = 'Valid email required.';
    document.getElementById('c-email').classList.add('error'); valid = false;
  }
  if (message.length < 10) {
    document.getElementById('c-message-err').textContent = 'Message must be at least 10 characters.';
    document.getElementById('c-message').classList.add('error'); valid = false;
  }

  if (!valid) e.preventDefault();
});
</script>

</body>
</html>
