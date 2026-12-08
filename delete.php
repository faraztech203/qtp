
<?php

include 'db.php';

// Get student ID from URL
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Invalid Student ID");
}

$id = (int) $_GET['id'];

// Prepare DELETE query
$stmt = $conn->prepare(
    "DELETE FROM Students WHERE StudentID = ?"
);

// Bind student ID
$stmt->bind_param("i", $id);

// Execute query
if ($stmt->execute()) {

    header("Location: index.php?message=deleted");
    exit;

} else {

    echo "Error deleting student.";

}

?>
