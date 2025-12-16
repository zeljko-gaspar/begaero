<?php
session_start();
$timeout_duration = 6000; // 100 minuta
// Ako postoji vreme poslednje aktivnosti
if (
    isset($_SESSION['LAST_ACTIVITY']) &&
    (time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration
) {
    session_unset();     // ukloni sve session varijable
    session_destroy();   // uništi sesiju
    header("Location: login.php");
    exit;
}

// Ažuriraj vreme poslednje aktivnosti
$_SESSION['LAST_ACTIVITY'] = time();

// Provera da li je korisnik logovan
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

// odredi koja stranica se učitava
$page = $_GET['page'] ?? 'home';

// whitelist stranica (da sprečiš direktan unos random fajlova)
$allowed = ['home', 'export-foreign', 'export-airserbia', 'import', 'billing-import', 'billing-export', 'gatepass', 'delivery', 'mail', 'tracing', 'pir', 'schedule', 'working-hours', 'salary', 'commute', 'other', 'notes', 'flight-announcements-export', 'flight-announcements-import', 'flights', 'paletes', 'uld', 'declarations', 'earnings', 'stats', 'parameters', 'downloads', 'locations'];

if (!in_array($page, $allowed)) {
    $page = 'home'; // fallback
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no" />
    <link rel="icon" type="image/png" sizes="32x32" href="images/fav.png" />
    <title>CARGO | BEG Aero</title>
    <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- custom -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include "views/header.php"; ?>
    <?php include "views/$page.php"; ?>
    <?php include 'views/footer.php'; ?>
    <div class="loader-container">
        <div class="loader-left-part"></div>
        <div class="loader-logo-holder">
            <img src="images/logo.png" class="img-fluid loader-img" alt="CARGO" title="CARGO">
        </div>
        <div class="loader-right-part"></div>
    </div>
    <script src='https://storage.ko-fi.com/cdn/scripts/overlay-widget.js'></script>
    <script>
        kofiWidgetOverlay.draw('zeljkogaspar', {
            'type': 'floating-chat',
            'floating-chat.donateButton.text': 'Podrži me',
            'floating-chat.donateButton.background-color': '#00b9fe',
            'floating-chat.donateButton.text-color': '#fff'
        });
    </script>
    <script src="js/custom.js?ver=1.0.0"></script>
    <script>
        let timeout;
        // Funkcija koja resetuje timer
        function resetTimer() {
            clearTimeout(timeout);
            // Podesi timer na 600 sekundi/ 10 minuta (60000 ms)
            timeout = setTimeout(() => {
                location.reload(); // refresh stranice
            }, 600000);
        }
        // Event listeneri za aktivnost korisnika
        window.onload = resetTimer;
        document.onmousemove = resetTimer;
        document.onkeydown = resetTimer;
        document.ontouchstart = resetTimer;
        document.onclick = resetTimer;
        document.onscroll = resetTimer;
    </script>
</body>

</html>