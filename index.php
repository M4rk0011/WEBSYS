<?php
require __DIR__.'/config/common.php';
if($currentUser) redirect('dashboard.php');
$page='index'; $pageTitle='Sign in'; $authPage=true;
if(is_post()) {
    check_csrf();
    $password = password_value('password');
    $user = one('SELECT id,role,password_hash FROM users WHERE username=?', [post('username')]);
    if ($user && isset(ROLES[$user['role']]) && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['auth_stamp'] = hash('sha256',$user['password_hash']);
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        $_SESSION['must_change_password'] = ($user['role'] === 'resident' && $password === RESIDENT_STARTER_PASSWORD) || one('SELECT user_id FROM temporary_credentials WHERE user_id=?',[$user['id']])!==null;
        // Do not log passwords or other credentials.
        redirect($_SESSION['must_change_password'] ? 'profile.php' : 'dashboard.php');
    }
    $error='Invalid username or password.';
}
require __DIR__.'/partials/header.php';
?>
<main class="auth" id="main-content" tabindex="-1">
    <section class="auth-story">
        <a class="brand" href="index.php">
            <img src="assets/img/lower-general-luna-logo.png" alt="Lower General Luna barangay logo" class="brand-logo">
            <div>BARANGAY LOWER GENERAL LUNA<small>Citizen Services</small></div>
        </a>
        <p class="eyebrow">YOUR VOICE. OUR COMMUNITY.</p>
        <h1>Better services<br>start with <em>you.</em></h1>
        <p>Report a concern, follow its progress, and help improve our community.</p>
        <details class="landing-announcements" id="landing-announcements">
            <summary class="light-link">View community announcements</summary>
            <div class="landing-announcement-panel">
                <?php $news=announcements(); if(!$news): ?><p>No public announcements yet.</p><?php endif; ?>
                <?php foreach($news as $a): ?><article><small><?= e($a['type']) ?> · <?= e(fmtdate($a['created_at'])) ?></small><h3><?= e($a['title']) ?></h3><p><?= nl2br(e($a['body'])) ?></p></article><?php endforeach; ?>
            </div>
        </details>

    </section>
    <section class="auth-card">
        <div class="login-top"><p class="eyebrow">COMMUNITY PORTAL</p></div>
        <h2>Welcome back</h2>
        <p>Sign in with your barangay account. Residents may request an account from the barangay administrator.</p>
        <?php if ($flash !== ""): ?>
            <div class="notice"><?= htmlspecialchars($flash) ?></div>
        <?php endif; 
 if ($error !== ""): ?>
            <div class="notice error" role="alert"><?= htmlspecialchars($error) ?><?php if(local_setup_allowed()): ?> <a href="setup.php">Check local database setup</a><?php endif; ?></div>
        <?php endif; ?>
        <form method="post" action="index.php">
            <!-- CSRF token proves this form came from this browser session. -->
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION["csrf"]) ?>">
            <input type="hidden" name="action" value="login">
            <label>Username
                <input type="text" name="username" value="<?= htmlspecialchars(post("username")) ?>" maxlength="100" required autocomplete="username">
            </label>
            <label>Password
                <input type="password" id="login-password" name="password" required autocomplete="current-password"></label>
            <label class="password-toggle"><input type="checkbox" id="show-password" onclick="document.getElementById('login-password').type=this.checked?'text':'password'"> Show password</label>
            <button class="primary" type="submit">Sign in</button>
        </form>
        <p>Need a resident account? Ask the barangay administrator to find your RBI record and create your login. On first sign-in, you’ll be asked to choose your own password.</p>
    </section>
</main>
<?php require __DIR__ . "/partials/footer.php"; ?>
