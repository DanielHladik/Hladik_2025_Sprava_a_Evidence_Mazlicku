<?php
$current = $_GET["page"] ?? "home";

echo '
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="Logo/logo-black-var.svg">
    <title>Evidence domácích mazlíčků</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top shadow-sm">
    <div class="container container-narrow">
        <a class="navbar-brand text-light fw-bold" href="index.php">
            <img src="Logo/logo-black-var.svg" width="40" class="me-2">
            Mazlíčci
        </a>

        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link '.($current=="home" ? "active" : "").'" href="index.php?page=home">Domů</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link '.($current=="login" ? "active" : "").'" href="index.php?page=login">Přihlášení</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link '.($current=="register" ? "active" : "").'" href="index.php?page=register">Registrace</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

';


// --- Hero sekce jen na homepage ---
if ($current == "home") {
    echo '
    <section class="hero">
        <div class="container container-narrow">
            <h1 class="display-5 fw-bold">Evidence a správa domácích mazlíčků</h1>
            <p class="lead mt-3" style="max-width:700px;margin:auto;">
                Moderní a přehledná aplikace pro ukládání, filtrování a správu informací o vašich zvířecích společnících.
            </p>
        </div>
    </section>
    ';
}

?>
