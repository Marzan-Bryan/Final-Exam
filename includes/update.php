<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    $name = $conn->real_escape_string($_POST['name']);
    $surname = $conn->real_escape_string($_POST['surname']);
    $middlename = $conn->real_escape_string($_POST['middlename']);
    $address = $conn->real_escape_string($_POST['address']);
    $contact_number = $conn->real_escape_string($_POST['contact']);

    $sql = "UPDATE students SET 
            name = '$name', 
            surname = '$surname', 
            middlename = '$middlename', 
            address = '$address', 
            contact_number = '$contact_number' 
            WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../index.php?status=updated");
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
