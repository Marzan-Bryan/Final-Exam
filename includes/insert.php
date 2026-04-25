<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $surname = $conn->real_escape_string($_POST['surname']);
    $middlename = $conn->real_escape_string($_POST['middlename']);
    $address = $conn->real_escape_string($_POST['address']);
    $contact_number = $conn->real_escape_string($_POST['contact']);

    $sql = "INSERT INTO students (name, surname, middlename, address, contact_number)
            VALUES ('$name', '$surname', '$middlename', '$address', '$contact_number')";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../index.php?status=success");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
} else {
    header("Location: ../index.php");
    exit();
}
?>
