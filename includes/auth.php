<?php
/**
 * Authentication & authorization helpers.
 * Include AFTER includes/db.php.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Is anyone logged in? */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

/** Current user's role, or null. */
function currentRole(): ?string
{
    return $_SESSION['role'] ?? null;
}

/** Force login; redirect to the login page otherwise. */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: ' . basePath() . 'login.php');
        exit;
    }
}

/** Force a specific role (or array of roles); redirect home otherwise. */
function requireRole($roles): void
{
    requireLogin();
    $roles = is_array($roles) ? $roles : [$roles];
    if (!in_array(currentRole(), $roles, true)) {
        header('Location: ' . basePath() . 'index.php');
        exit;
    }
}

/**
 * Compute the relative path back to the project root from wherever
 * the current script lives (e.g. "student/dashboard.php" -> "../").
 * Used so links/assets work no matter which folder a page is in.
 */
function basePath(): string
{
    $scriptDir = dirname($_SERVER['SCRIPT_NAME']); // e.g. /EasyFind/student
    $depth = substr_count(trim(str_replace('/EasyFind', '', $scriptDir), '/'), '/');
    // Simple heuristic: if we're inside a role subfolder, go up one level.
    $inSubfolder = preg_match('#/(student|landlord|agent|admin)(/|$)#', $scriptDir);
    return $inSubfolder ? '../' : '';
}

/** Attempt to log a user in. Returns true on success. */
function attemptLogin(PDO $pdo, string $email, string $password): array
{
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return [false, 'Invalid email or password.'];
    }

    if ($user['role'] === 'landlord' && $user['status'] === 'pending') {
        return [false, 'Your landlord account is awaiting admin approval.'];
    }

    if ($user['status'] === 'suspended') {
        return [false, 'Your account has been suspended. Contact the administrator.'];
    }

    $_SESSION['user_id']   = $user['id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role']      = $user['role'];
    $_SESSION['email']     = $user['email'];

    return [true, 'Login successful.'];
}

function logout(): void
{
    $_SESSION = [];
    session_destroy();
}

/** Simple HTML-escape shortcut. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
