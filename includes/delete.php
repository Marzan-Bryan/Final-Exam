<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);

    $sql = "DELETE FROM students WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../index.php?status=deleted");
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
