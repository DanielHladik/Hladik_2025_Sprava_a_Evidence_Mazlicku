<?php
$page = $_GET['page'] ?? 'home';

require 'header.php';

$path = "pages/$page.php";
if (file_exists($path)) {
    require $path;
} else {
    echo "<div class='container container-narrow py-5'><h3>Stránka nenalezena.</h3></div>";
}

require 'footer.php';
