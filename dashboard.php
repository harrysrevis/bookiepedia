<?php

require_once './common/functions.php';

require_login();

$page_title = 'Πίνακας Ελέγχου | Bookiepedia';
$page_description = 'Η αρχική σελίδα του λογαριασμού σας στο Bookiepedia, με πρόσβαση στις ενότητες της βιβλιοθήκης.';

require './common/header.php';
?>

<main class="page-content">
    <h1>Καλώς ήρθες, <?= escape_html($_SESSION['username']) ?>!</h1>
    <p>Ρόλος: <?= $_SESSION['role_id'] === LIBRARIAN_ROLE ? 'Βιβλιοθηκονόμος' : 'Μέλος' ?></p>
    <p>Επιλέξτε βιβλία, κρατήσεις ή δανεισμούς από το μενού.</p>
    <p class="text-dimmed">Οι λειτουργίες διαχείρισης θα προστεθούν στο Part B.</p>
</main>

<?php require './common/footer.php'; ?>
