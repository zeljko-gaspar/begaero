<?php
$page = $_GET['page'] ?? 'home';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no" />
    <link rel="icon" type="image/png" sizes="32x32" href="../../images/fav.png" />
    <title>CARGO | BEG Aero</title>
    <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- custom -->
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body class="dashboard-page">
    <?php include "views/header.php"; ?>
    <?php include "views/$page.php"; ?>
    <?php include 'views/footer.php'; ?>
    <div class="loader-container">
        <div class="loader-left-part"></div>
        <div class="loader-logo-holder">
            <img src="../../images/logo.png" class="img-fluid loader-img" alt="CARGO" title="CARGO">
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

    <script src="../../js/custom.js?ver=1.0.0"></script>
</body>

</html>