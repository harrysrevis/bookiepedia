<?php

require_once './common/functions.php';

if (isset($_SESSION['user_id'])) {
    redirect('./dashboard');
}

$hide_sidebar = true;
$page_title = 'Είσοδος Χρήστη | Bookiepedia';
$page_description = 'Συνδεθείτε στον λογαριασμό σας στο Bookiepedia με το email και τον κωδικό πρόσβασής σας.';

$error_text = '';
$email = trim(post_value('email'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    $password = post_value('password');

    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 254 ||
        $password === '' ||
        strlen($password) > 72
    ) {
        $error_text = 'Εισάγετε ένα έγκυρο email και κωδικό πρόσβασης.';
    } else {
        require './common/db.php';

        $stmt = $conn->prepare(
            'SELECT id, username, password, role_id FROM users WHERE email = ?'
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();

        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);

            $_SESSION = [
                'user_id' => $user['id'],
                'username' => $user['username'],
                'role_id' => $user['role_id']
            ];

            redirect('./dashboard');
        }

        $error_text = 'Μη έγκυρο email ή κωδικός πρόσβασης.';
    }
}

require './common/header.php';
?>

<main class="login-page">
    <section class="login-card" aria-labelledby="login-title">
        <a class="login-brand" href="./">
            <i class="bi bi-book-half" aria-hidden="true"></i> Bookiepedia
        </a>
        <h1 id="login-title">Καλωσήρθατε</h1>
        <p class="login-intro">Συνδεθείτε για να συνεχίσετε</p>

        <form class="login-form" action="./login" method="post">
            <input type="hidden" name="csrf_token" value="<?= escape_html(csrf_token()) ?>">

            <?php if (isset($_GET['registered'])): ?>
                <p role="status">Επιτυχής δημιουργία λογαριασμού! Συνδεθείτε για να ξεκινήσετε.</p>
            <?php endif; ?>

            <div class="login-field">
                <label for="email">Email</label>
                <input
                    class="input"
                    id="email"
                    name="email"
                    type="email"
                    placeholder="you@example.com"
                    autocomplete="username"
                    maxlength="254"
                    value="<?= escape_html($email) ?>"
                    required
                >
            </div>

            <div class="login-field">
                <label for="password">Κωδικός Πρόσβασης</label>
                <input
                    class="input"
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <?php if ($error_text): ?>
                <p class="form-error" role="alert">
                    <?= escape_html($error_text) ?>
                </p>
            <?php endif; ?>

            <button class="login-button" type="submit">Είσοδος</button>
        </form>

        <div class="login-note">
            Δεν έχετε λογαριασμό; <a href="./register">Εγγραφή</a>
        </div>
    </section>
</main>

<?php require './common/footer.php'; ?>
