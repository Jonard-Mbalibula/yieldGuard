<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/views.php';

global $pdo;

$currentUser = current_user();
if ($currentUser !== null) {
    redirect('dashboard_' . $currentUser['role'] . '.php');
}

$flash = pull_flash();
$mode = 'login';

if (is_post_request()) {
    try {
        verify_csrf();

        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $mode = ($_POST['action'] ?? 'login') === 'signup' ? 'signup' : 'login';

        if ($username === '' || $password === '') {
            throw new RuntimeException('Username and password are required.');
        }

        if ($mode === 'signup') {
            $role = (string) ($_POST['role'] ?? 'farmer');

            if (!in_array($role, APP_ROLES, true)) {
                throw new RuntimeException('Choose a valid account role.');
            }

            $statement = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
            $statement->execute([$username]);

            if ($statement->fetch() !== false) {
                throw new RuntimeException('That username is already in use.');
            }

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $statement = $pdo->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)');
            $statement->execute([$username, $hash, $role]);

            flash('success', 'Account created successfully. Please sign in.');
            redirect('login.php');
        }

        $statement = $pdo->prepare('SELECT username, password, role FROM users WHERE username = ? LIMIT 1');
        $statement->execute([$username]);
        $user = $statement->fetch();

        if ($user === false || !password_verify($password, (string) $user['password'])) {
            throw new RuntimeException('Invalid username or password.');
        }

        $_SESSION['user'] = (string) $user['username'];
        $_SESSION['role'] = (string) $user['role'];

        redirect('dashboard_' . $_SESSION['role'] . '.php');
    } catch (RuntimeException $exception) {
        $flash = [
            'type' => 'error',
            'message' => $exception->getMessage(),
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME); ?> | Secure Access</title>
    <meta name="description" content="Sign in to the yieldGUARD dashboards or create a new project account.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?= e(asset_url('css/app.css')); ?>">
</head>
<body>
<?php render_public_nav(); ?>

<main class="auth-main">
    <section class="auth-layout">
        <article class="auth-showcase panel">
            <p class="eyebrow">Secure portal</p>
            <h1>Professional access for monitoring teams.</h1>
            <p>Use one secure entry point for farmers, warehouse managers, and administrators. The portal now follows cleaner validation, redirection, and session handling.</p>
            <ul class="auth-list">
                <li><i class="fa-solid fa-check"></i> Passwords stored with modern hashing</li>
                <li><i class="fa-solid fa-check"></i> CSRF protection on account actions</li>
                <li><i class="fa-solid fa-check"></i> Consistent dashboard routing by role</li>
            </ul>
        </article>

        <article class="auth-card panel">
            <?php render_flash_banner($flash); ?>
            <p class="eyebrow">Account access</p>
            <h2 data-auth-mode-label><?= $mode === 'signup' ? 'Create an account' : 'Welcome back'; ?></h2>
            <p>Sign in to continue or switch modes to create a new project account.</p>

            <form method="post" class="form-grid" data-auth-form>
                <?= csrf_input(); ?>
                <input type="hidden" name="action" value="<?= e($mode); ?>">

                <div class="input-group">
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" required>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <div class="password-row">
                        <input id="password" name="password" type="password" required>
                        <button type="button" class="toggle-password" data-toggle-password aria-label="Toggle password visibility" aria-pressed="false">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="input-group" data-role-group<?= $mode === 'signup' ? '' : ' hidden'; ?>>
                    <label for="role">Role</label>
                    <select id="role" name="role"<?= $mode === 'signup' ? '' : ' disabled'; ?>>
                        <option value="farmer">Farmer</option>
                        <option value="manager">Warehouse Manager</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>

                <div class="inline-row">
                    <span class="mode-switch">Need a different mode? <button type="button" data-auth-mode-toggle><?= $mode === 'signup' ? 'Switch to login' : 'Switch to signup'; ?></button></span>
                    <button type="submit" class="button" data-submit-label><?= $mode === 'signup' ? 'Create account' : 'Sign in'; ?></button>
                </div>
            </form>
        </article>
    </section>
</main>

<?php render_site_footer(); ?>
<script src="<?= e(asset_url('js/auth.js')); ?>"></script>
</body>
</html>
