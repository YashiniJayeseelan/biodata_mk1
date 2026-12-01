<?php
session_start();

// Clear old biodata when starting a new entry
if (isset($_GET['new'])) {
    unset($_SESSION['biodata']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Biodata Form</title>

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

        label {
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 9px;
            margin-top: 6px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        button {
            background: #2874a6;
            color: white;
            padding: 12px;
            border: none;
            width: 100%;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Student Biodata Form</h2>

    <form action="proses.php" method="POST">

        <label>Full Name:</label>
        <input type="text" name="nama" required>

        <label>Matric Number:</label>
        <input type="text" name="matrik" required>

        <label>Semester:</label>
        <select name="semester" required>
            <option value="">-- Select Semester --</option>
            <option value="Semester 1">Semester 1</option>
            <option value="Semester 2">Semester 2</option>
            <option value="Semester 3">Semester 3</option>
            <option value="Semester 4">Semester 4</option>
            <option value="Semester 5">Semester 5</option>
            <option value="Semester 6">Semester 6</option>
        </select>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Phone Number:</label>
        <input type="text" name="telefon" required>

        <label>Address:</label>
        <textarea name="alamat" required></textarea>

        <button type="submit">Submit Biodata</button>

    </form>

</div>

</body>
</html>