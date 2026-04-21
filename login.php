<?php
// login.php — Login & Registration (Sessions + MySQL Auth)
session_start();
require_once 'php/db.php';

// Already logged in
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$login_msg = $register_msg = '';
$login_errors = $reg_errors = [];
$tab = $_GET['tab'] ?? 'login';

// ===== HANDLE LOGIN =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $tab = 'login';
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username) $login_errors['username'] = 'Username required.';
    if (!$password) $login_errors['password'] = 'Password required.';

    if (empty($login_errors)) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user']    = $user['username'];
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['login_time'] = time();

            // Session message for next page
            $_SESSION['flash'] = 'Welcome back, ' . htmlspecialchars($user['username']) . '!';
            header('Location: index.php');
            exit;
        } else {
            $login_msg = '<div class="alert alert-error">❌ Invalid username or password.</div>';
        }
    }
}

// ===== HANDLE REGISTER =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    $tab      = 'register';
    $username = trim($_POST['reg_username'] ?? '');
    $email    = trim($_POST['reg_email']    ?? '');
    $password = $_POST['reg_password']      ?? '';
    $confirm  = $_POST['reg_confirm']       ?? '';

    // Validate
    if (strlen($username) < 3)              $reg_errors['username'] = 'Username must be at least 3 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $reg_errors['email']    = 'Enter a valid email address.';
    if (strlen($password) < 6)              $reg_errors['password'] = 'Password must be at least 6 characters.';
    if ($password !== $confirm)             $reg_errors['confirm']  = 'Passwords do not match.';

    if (empty($reg_errors)) {
        // Check duplicates
        $stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows;

        if ($exists > 0) {
            $register_msg = '<div class="alert alert-error">❌ Username or email already registered.</div>';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT); // PHP built-in
            $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash) VALUES (?,?,?)");
            $stmt->bind_param('sss', $username, $email, $hash);
            if ($stmt->execute()) {
                $register_msg = '<div class="alert alert-success">✅ Account created! You can now <a href="login.php">log in</a>.</div>';
                $tab = 'login';
            } else {
                $register_msg = '<div class="alert alert-error">❌ Registration failed. Try again.</div>';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BookVault — Login</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'php/nav.php'; ?>

<div class="container">
  <h2 class="section-title text-center">Account</h2>
  <p class="section-sub text-center">Login or create a new account</p>

  <!-- TABS -->
  <div style="display:flex; gap:0; max-width:500px; margin:0 auto 28px; border:1px solid var(--border); border-radius:10px; overflow:hidden;">
    <button onclick="showTab('login')" id="tab-login"
      style="flex:1; padding:13px; font-family:Verdana,sans-serif; font-size:0.9rem; cursor:pointer; border:none; transition:all 0.2s;
             background:<?= $tab==='login' ? 'var(--accent)' : 'var(--surface)' ?>;
             color:<?= $tab==='login' ? '#000' : 'var(--muted)' ?>;">
      🔑 Login
    </button>
    <button onclick="showTab('register')" id="tab-register"
      style="flex:1; padding:13px; font-family:Verdana,sans-serif; font-size:0.9rem; cursor:pointer; border:none; transition:all 0.2s;
             background:<?= $tab==='register' ? 'var(--accent)' : 'var(--surface)' ?>;
             color:<?= $tab==='register' ? '#000' : 'var(--muted)' ?>;">
      📝 Register
    </button>
  </div>

  <!-- LOGIN FORM -->
  <div id="panel-login" style="display:<?= $tab==='login' ? 'block' : 'none' ?>;">
    <div class="form-card">
      <h2>Login</h2>
      <?= $login_msg ?>
      <form method="POST" id="login-form" novalidate>
        <input type="hidden" name="action" value="login">

        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" id="l-username" placeholder="your username"
                 class="<?= isset($login_errors['username']) ? 'error' : '' ?>">
          <?php if (isset($login_errors['username'])): ?><p class="error-msg"><?= $login_errors['username'] ?></p><?php endif; ?>
          <p class="error-msg" id="l-username-err"></p>
        </div>

        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" id="l-password" placeholder="••••••"
                 class="<?= isset($login_errors['password']) ? 'error' : '' ?>">
          <?php if (isset($login_errors['password'])): ?><p class="error-msg"><?= $login_errors['password'] ?></p><?php endif; ?>
          <p class="error-msg" id="l-password-err"></p>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;">Login →</button>
      </form>
      <p class="text-muted mt-16 text-center">Demo: <code style="background:var(--surface);padding:2px 8px;border-radius:4px;">demo</code> / <code style="background:var(--surface);padding:2px 8px;border-radius:4px;">demo123</code></p>
    </div>
  </div>

  <!-- REGISTER FORM -->
  <div id="panel-register" style="display:<?= $tab==='register' ? 'block' : 'none' ?>;">
    <div class="form-card">
      <h2>Create Account</h2>
      <?= $register_msg ?>
      <form method="POST" id="reg-form" novalidate>
        <input type="hidden" name="action" value="register">

        <div class="form-group">
          <label>Username</label>
          <input type="text" name="reg_username" id="r-user" placeholder="min. 3 characters"
                 class="<?= isset($reg_errors['username']) ? 'error' : '' ?>">
          <?php if (isset($reg_errors['username'])): ?><p class="error-msg"><?= $reg_errors['username'] ?></p><?php endif; ?>
          <p class="error-msg" id="r-user-err"></p>
        </div>

        <div class="form-group">
          <label>Email</label>
          <input type="email" name="reg_email" id="r-email" placeholder="you@example.com"
                 class="<?= isset($reg_errors['email']) ? 'error' : '' ?>">
          <?php if (isset($reg_errors['email'])): ?><p class="error-msg"><?= $reg_errors['email'] ?></p><?php endif; ?>
          <p class="error-msg" id="r-email-err"></p>
        </div>

        <div class="form-group">
          <label>Password (min. 6 chars)</label>
          <input type="password" name="reg_password" id="r-pass" placeholder="••••••"
                 class="<?= isset($reg_errors['password']) ? 'error' : '' ?>">
          <?php if (isset($reg_errors['password'])): ?><p class="error-msg"><?= $reg_errors['password'] ?></p><?php endif; ?>
          <p class="error-msg" id="r-pass-err"></p>
          <!-- Password strength meter -->
          <div id="strength-bar" style="height:4px;border-radius:2px;margin-top:8px;background:var(--border);overflow:hidden;">
            <div id="strength-fill" style="height:100%;width:0;transition:width 0.3s, background 0.3s;border-radius:2px;"></div>
          </div>
          <p id="strength-text" class="text-muted" style="font-size:0.78rem;margin-top:4px;"></p>
        </div>

        <div class="form-group">
          <label>Confirm Password</label>
          <input type="password" name="reg_confirm" id="r-confirm" placeholder="••••••"
                 class="<?= isset($reg_errors['confirm']) ? 'error' : '' ?>">
          <?php if (isset($reg_errors['confirm'])): ?><p class="error-msg"><?= $reg_errors['confirm'] ?></p><?php endif; ?>
          <p class="error-msg" id="r-confirm-err"></p>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;">Create Account</button>
      </form>
    </div>
  </div>

  <!-- Session info panel -->
  <?php if (isset($_SESSION['login_time'])): ?>
  <div class="alert alert-info" style="max-width:500px;margin:24px auto 0;">
    🕐 Session started at: <?= date('H:i:s', $_SESSION['login_time']) ?>
  </div>
  <?php endif; ?>
</div>

<footer>
  <p>&copy; <?= date('Y') ?> <strong>BookVault</strong></p>
</footer>

<script>
// ===== Tab switcher =====
function showTab(tab) {
  document.getElementById('panel-login').style.display    = tab === 'login'    ? 'block' : 'none';
  document.getElementById('panel-register').style.display = tab === 'register' ? 'block' : 'none';
  document.getElementById('tab-login').style.background    = tab === 'login'    ? 'var(--accent)' : 'var(--surface)';
  document.getElementById('tab-register').style.background = tab === 'register' ? 'var(--accent)' : 'var(--surface)';
  document.getElementById('tab-login').style.color    = tab === 'login'    ? '#000' : 'var(--muted)';
  document.getElementById('tab-register').style.color = tab === 'register' ? '#000' : 'var(--muted)';
}

// ===== Login validation =====
document.getElementById('login-form').addEventListener('submit', function(e) {
  let valid = true;
  document.getElementById('l-username-err').textContent = '';
  document.getElementById('l-password-err').textContent = '';

  if (!document.getElementById('l-username').value.trim()) {
    document.getElementById('l-username-err').textContent = 'Username required.';
    document.getElementById('l-username').classList.add('error');
    valid = false;
  }
  if (!document.getElementById('l-password').value) {
    document.getElementById('l-password-err').textContent = 'Password required.';
    document.getElementById('l-password').classList.add('error');
    valid = false;
  }
  if (!valid) e.preventDefault();
});

// ===== Register validation =====
document.getElementById('reg-form').addEventListener('submit', function(e) {
  let valid = true;
  ['user','email','pass','confirm'].forEach(id => {
    document.getElementById('r-'+id+'-err').textContent = '';
    document.getElementById('r-'+id).classList.remove('error');
  });

  const user    = document.getElementById('r-user').value.trim();
  const email   = document.getElementById('r-email').value.trim();
  const pass    = document.getElementById('r-pass').value;
  const confirm = document.getElementById('r-confirm').value;

  if (user.length < 3)   { document.getElementById('r-user-err').textContent  = 'Min. 3 characters.'; document.getElementById('r-user').classList.add('error');    valid = false; }
  if (!/\S+@\S+\.\S+/.test(email)) { document.getElementById('r-email-err').textContent = 'Valid email required.'; document.getElementById('r-email').classList.add('error');   valid = false; }
  if (pass.length < 6)   { document.getElementById('r-pass-err').textContent  = 'Min. 6 characters.'; document.getElementById('r-pass').classList.add('error');    valid = false; }
  if (pass !== confirm)  { document.getElementById('r-confirm-err').textContent = 'Passwords do not match.'; document.getElementById('r-confirm').classList.add('error'); valid = false; }

  if (!valid) e.preventDefault();
});

// ===== Password strength meter =====
document.getElementById('r-pass').addEventListener('input', function() {
  const val = this.value;
  let strength = 0;
  if (val.length >= 6)               strength++;
  if (/[A-Z]/.test(val))             strength++;
  if (/[0-9]/.test(val))             strength++;
  if (/[^A-Za-z0-9]/.test(val))      strength++;

  const colors = ['','#c44569','#e8a020','#2ecc71','#2ecc71'];
  const labels = ['','Weak','Fair','Strong','Very Strong'];
  const widths = ['0%','25%','50%','75%','100%'];

  document.getElementById('strength-fill').style.width      = widths[strength] || '0%';
  document.getElementById('strength-fill').style.background = colors[strength] || 'transparent';
  document.getElementById('strength-text').textContent      = strength > 0 ? labels[strength] : '';
});
</script>

</body>
</html>
