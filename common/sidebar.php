<aside id="sidebar" class="sidebar border-end">
    <div class="d-flex flex-column p-3 h-100">
        <a href="./" class="brand fw-bold fs-5 text-decoration-none mb-7">
            <i class="bi bi-book-half" aria-hidden="true"></i> Bookiepedia
        </a>

        <nav class="nav d-flex gap-1" aria-label="Κεντρικό μενού">
            <a href="./" class="nav-link">Αρχική</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="./dashboard" class="nav-link">Πίνακας Ελέγχου</a>
                <a href="./books" class="nav-link">Κατάλογος Βιβλίων</a>

                <?php if ($_SESSION['role_id'] === MEMBER_ROLE): ?>
                    <a href="./reservations" class="nav-link">Οι κρατήσεις μου</a>
                    <a href="./loans" class="nav-link">Οι δανεισμοί μου</a>
                <?php elseif ($_SESSION['role_id'] === LIBRARIAN_ROLE): ?>
                    <a href="./manage-books" class="nav-link">Διαχείριση Βιβλίων</a>
                    <a href="./reservations" class="nav-link">Κρατήσεις</a>
                    <a href="./loans" class="nav-link">Δανεισμοί</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="./login" class="nav-link">Σύνδεση</a>
                <a href="./register" class="nav-link">Εγγραφή</a>
            <?php endif; ?>
        </nav>

        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="mt-auto p-2">
                <p class="fw-semibold small"><?= escape_html($_SESSION['username']) ?></p>
                <form action="./logout" method="post">
                    <input type="hidden" name="csrf_token" value="<?= escape_html(csrf_token()) ?>">
                    <button class="btn btn-outline-danger btn-sm" type="submit">Αποσύνδεση</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</aside>
