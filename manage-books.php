<?php
  require_once './common/functions.php';
  require_login([LIBRARIAN_ROLE]);
  $page_title = 'Διαχείριση Βιβλίων | Bookiepedia';
  $page_description = 'Η σελίδα διαχείρισης βιβλίων για τους βιβλιοθηκονόμους του Bookiepedia. Η ενότητα βρίσκεται υπό προετοιμασία.';
  require './common/header.php';
?>

<main class="page-content">
    <h1>Διαχείριση Βιβλίων</h1>
    <p>Η σελίδα είναι διαθέσιμη. Οι λειτουργίες θα προστεθούν στο Part B.</p>
    <a href="./dashboard">Επιστροφή στον πίνακα ελέγχου</a>
</main>

<?php require './common/footer.php'; ?>
