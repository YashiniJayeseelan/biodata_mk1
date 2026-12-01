<?php

// Start session
session_start();

// Check whether the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Read and save student biodata
    $_SESSION['biodata'] = [
        "nama" => $_POST['nama'],
        "matrik" => $_POST['matrik'],
        "kursus" => $_POST['kursus'],
        "semester" => $_POST['semester'],
        "jantina" => $_POST['jantina'],
        "email" => $_POST['email'],
        "telefon" => $_POST['telefon'],
        "alamat" => $_POST['alamat']
    ];

    // Go to display page
    header("Location: papar.php");
    exit();

} else {

    // Return to form if accessed directly
    header("Location: index.php");
    exit();

}

?>