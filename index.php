<?php

$show_map = true;
$page_title = 'Bookiepedia | Δημοτική Βιβλιοθήκη';
$page_description = 'Πληροφορίες για τη Δημοτική Βιβλιοθήκη Bookiepedia, το ωράριο λειτουργίας και την τοποθεσία της.';

require './common/header.php';
?>

<main class="page-content">
    <section class="hero">
        <div>
            <p class="text-dimmed">Δημοτική Βιβλιοθήκη Bookiepedia</p>
            <h1>Ένας κόσμος γνώσης για όλους</h1>
            <p>Ανακαλύψτε βιβλία, διαβάστε σε έναν ήσυχο χώρο και γνωρίστε την κοινότητα. Η βιβλιοθήκη προσφέρει συλλογές λογοτεχνίας, επιστημών και παιδικών βιβλίων.</p>
            <a class="login-button button-link" href="./register">Εγγραφή</a>
            <a class="ms-3" href="./login">Σύνδεση</a>
        </div>
        <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=900&q=80" alt="Ράφια γεμάτα βιβλία σε βιβλιοθήκη" width="900" height="600">
    </section>

    <section class="hero info-section">
        <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=700&q=80" alt="Χώρος ανάγνωσης και συλλογή βιβλίων" width="700" height="467" loading="lazy">
        <div>
            <h2>Επισκεφθείτε μας</h2>
            <p>Ανάγνωση, μελέτη και πρόσβαση σε βιβλία για κάθε ηλικία.</p>
            <p>Δευτέρα–Παρασκευή: 09:00–18:00<br>Σάββατο: 10:00–14:00<br>Κυριακή: ΚΛΕΙΣΤΑ</p>
            <p>Ενδεικτική τοποθεσία: Πλατεία Κοτζιά, Αθήνα.<br>Email: <a href="mailto:inquiry@bookiepedia.com?subject=Ερώτηση">inquiry@bookiepedia.com</a></p>
        </div>
    </section>

    <section aria-labelledby="map-title">
        <h2 id="map-title">Πού θα μας βρείτε</h2>
        <div id="library-map" aria-label="Χάρτης τοποθεσίας βιβλιοθήκης"></div>
    </section>
</main>

<?php require './common/footer.php'; ?>
