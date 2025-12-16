<?php
session_name('admin_session');
session_start();

// fiktivni korisnik i lozinka za primer
$validUser = "zeljko";
$validPass = "zgaspar";

if (isset($_POST['username'], $_POST['password'])) {
    if ($_POST['username'] === $validUser && $_POST['password'] === $validPass) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: /admin");
        exit;
    } else {
        $error = "Pogrešan username ili lozinka";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no" />
    <link rel="icon" type="image/png" sizes="32x32" href="../images/fav.png" />
    <title>CARGO | BEG Aero</title>
    <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- custom -->
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="login-page">
    <nav class="navbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="/"><img src="../images/logo.png" alt="CARGO" height="30">CARGO</a>
        </div>
    </nav>
    <main class="form-signin w-100 my-5">
        <div class="container">
            <div class="row">
                <form method="post" class="col-md-4 offset-md-4">
                    <h3 class="h3 mb-3 fw-normal">Uloguj se</h3>
                    <div class="form-floating mb-3">
                        <input type="username" name="username" class="form-control" placeholder="username">
                        <label for="floatingInput">Korisničko ime</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password"> <label
                            for="floatingPassword">Lozinka</label>
                    </div>
                    <button class="btn btn-primary w-100 py-2" type="submit">Uloguj se</button>
                    <p class="text-danger"><?php if (isset($error))
                        echo "<p class='text-danger'>$error</p>"; ?></p>
                </form>

            </div>
            <div class="row">
                <div class="col-md-4 offset-md-4 fs-13">
                    <p><em>Ova web aplikacija razvijena je isključivo u edukativne svrhe, kao deo procesa učenja i
                            usavršavanja njenog autora. Aplikacija nije namenjena komercijalnoj upotrebi niti pružanju
                            profesionalnih usluga. Zabranjeno je svako kopiranje, distribucija ili umnožavanje sadržaja
                            web aplikacije, kako u digitalnom, tako i u štampanom obliku, bez izričite dozvole
                            autora.</em></p>
                </div>
            </div>
        </div>
        l
    </main>
    <?php
    include 'views/footer.php';
    ?>
    <div class="loader-container">
        <div class="loader-left-part"></div>
        <div class="loader-logo-holder">
            <img src="../images/logo.png" class="img-fluid loader-img" alt="CARGO" title="CARGO">
        </div>
        <div class="loader-right-part"></div>
    </div>
</body>
<script src="../js/custom.js?ver=1.0.0"></script>

</html>