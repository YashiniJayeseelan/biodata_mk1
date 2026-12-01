<?php

// Start session
session_start();

// Check whether biodata exists
if (!isset($_SESSION['biodata'])) {
    header("Location: index.php");
    exit();
}

// Get student biodata
$data = $_SESSION['biodata'];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Biodata</title>

    <style>
        body {
            font-family: Arial;
            background-color: #eaf2f8;
            padding: 30px;
        }

        .container {
            background: white;
            width: 500px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
            color: #2874a6;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 12px;
            border: 1px solid #ddd;
        }

        td:first-child {
            font-weight: bold;
            width: 35%;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            background: #2874a6;
            color: white;
            padding: 12px;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Student Biodata</h2>

    <table>

        <tr>
            <td>Full Name</td>
            <td><?php echo htmlspecialchars($data['nama']); ?></td>
        </tr>

        <tr>
            <td>Matric Number</td>
            <td><?php echo htmlspecialchars($data['matrik']); ?></td>
        </tr>

        <tr>
            <td>Semester</td>
            <td><?php echo htmlspecialchars($data['semester']); ?></td>
        </tr>

        <tr>
            <td>Email</td>
            <td><?php echo htmlspecialchars($data['email']); ?></td>
        </tr>

        <tr>
            <td>Phone Number</td>
            <td><?php echo htmlspecialchars($data['telefon']); ?></td>
        </tr>

        <tr>
            <td>Address</td>
            <td><?php echo htmlspecialchars($data['alamat']); ?></td>
        </tr>

    </table>

    <a href="index.php?new=1">Enter New Biodata</a>

</div>

</body>
</html>