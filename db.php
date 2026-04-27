<?php
define("HOST", "localhost");
define("LOGIN", "root");
define("PASSWORD", "");
define("BASE", "nextgen");

$conn = mysqli_connect(HOST, LOGIN, PASSWORD, BASE);

if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

$conn->query("SET CHARACTER SET utf8");