<?php
require_once './common/functions.php';

if (isset($_SESSION['user_id'])) {
    redirect('./dashboard');
}

$hide_sidebar = true;
$page_title = 'Δημιουργία Λογαριασμού | Bookiepedia';
$page_description = 'Δημιουργήστε λογαριασμό στο Bookiepedia με τα στοιχεία σας και τον ειδικό κωδικό εγγραφής.';

$errors = [];
$username = trim(post_value('username'));
$email = trim(post_value('email'));
$password = post_value('password');
$role = '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    $role = post_value('role_id');
    $code = trim(post_value('code'));

    if (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
        $errors[] = 'Το όνομα χρήστη σας πρέπει να είναι μεταξύ 3 και 50 χαρακτήρων.';
    }

    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Εισάγετε έγκυρη διεύθυνση email.';
    }

    if (
        !preg_match('/^.{8,}$/us', $password) ||
        strlen($password) > 72 ||
        strpos($password, "\0") !== false
    ) {
        $errors[] = 'Εισάγετε έναν κωδικό έως 8 χαρακτήρες';
    }

    if ($role !== '1' && $role !== '2') {
        $errors[] = 'Επιλέξτε έναν έγκυρο ρόλο.';
    } elseif ($role === '1' && $code !== MEMBER_PASS) {
        $errors[] = 'Μη έγκυρος κωδικός για το Μέλος.';
    } elseif ($role === '2' && $code !== LIBR_PASS) {
        $errors[] = 'Μη έκγυρος κωδικός για Βιβλιοθηκονόμος.';
    }

    if (!$errors) {
        require './common/db.php';

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role_id = $role;

        try {
            $stmt = $conn->prepare(
                'INSERT INTO users (username, email, password, role_id) VALUES (?, ?, ?, ?)'
            );
            $stmt->bind_param('sssi', $username, $email, $hash, $role_id);
            $stmt->execute();
            $stmt->close();

            redirect('./login.php?registered=1');
        } catch (mysqli_sql_exception $error) {
            if ($error->getCode() === 1062) {
                $errors[] = 'Το email υπάρχει ήδη.';
            } else {
                error_log($error->getMessage());
                $errors[] = 'Κάτι πήγε στραβά. Παρακαλούμε δοκιμάστε αργότερα.';
            }
        }
    }
}

require './common/header.php';
?>

<main class="login-page">
    <section class="login-card" aria-labelledby="register-title">
        <a class="login-brand" href="./">
            <i class="bi bi-book-half" aria-hidden="true"></i> Bookiepedia
        </a>
        <h1 id="register-title">Νέος στο Bookiepedia;</h1>
        <p class="login-intro">Γίνετε μέλος</p>

        <form class="login-form" action="./register" method="post">
            <input type="hidden" name="csrf_token" value="<?= escape_html(csrf_token()) ?>">

            <?php if ($errors): ?>
                <ul class="form-errors" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <li><?= escape_html($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <div class="group">
                <div class="login-field flex-1">
                    <label for="username">Όνομα Χρήστη</label>
                    <input
                        class="input"
                        id="username"
                        name="username"
                        type="text"
                        autocomplete="username"
                        minlength="3"
                        maxlength="50"
                        value="<?= escape_html($username) ?>"
                        required
                    >
                </div>

                <div class="login-field flex-1">
                    <label for="email">Email</label>
                    <input
                        class="input"
                        id="email"
                        name="email"
                        type="email"
                        placeholder="you@example.com"
                        autocomplete="email"
                        maxlength="254"
                        value="<?= escape_html($email) ?>"
                        required
                    >
                </div>
            </div>

            <div class="group">
                <div class="login-field flex-1">
                    <label for="password">Κωδικός Πρόσβασης</label>
                    <input
                        class="input"
                        id="password"
                        name="password"
                        type="password"
                        placeholder="Τουλάχιστον 8 χαρακτήρες"
                        autocomplete="new-password"
                        minlength="8"
                        maxlength="72"
                        required
                    >
                </div>

                <div class="login-field flex-1">
                    <label for="code">Ειδικός Κωδικός</label>
                    <input class="input" id="code" name="code" placeholder="Εισάγετε τον ειδικό κωδικό" required>
                </div>
            </div>

            <div class="login-field">
                <label for="role_id">Ρόλος</label>
                <select class="input" id="role_id" name="role_id" required>
                    <option value="1" <?= $role === '1' ? 'selected' : '' ?>>Μέλος</option>
                    <option value="2" <?= $role === '2' ? 'selected' : '' ?>>Βιβλιοθηκονόμος</option>
                </select>
            </div>

            <button class="login-button" type="submit">Δημιουργία Λογαριασμού</button>
        </form>

        <div class="login-note">
            Έχετε λογαριασμό; <a href="./login">Είσοδος</a>
        </div>
    </section>
</main>

<?php require './common/footer.php'; ?>
