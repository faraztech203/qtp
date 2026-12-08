<?php
include 'db.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Invalid Student ID");
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare(
    "SELECT * FROM Students WHERE StudentID = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student) {
    die("Student not found");
}
?>
<?php

if (isset($_POST['update'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if ($name == "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Please enter a valid name and email.");
    }

    $stmt = $conn->prepare(
        "UPDATE Students
         SET FullName = ?, Email = ?
         WHERE StudentID = ?"
    );

    $stmt->bind_param("ssi", $name, $email, $id);

    if ($stmt->execute()) {
        header("Location: index.php?message=updated");
        exit;
    } else {
        echo "Error updating record. Email may already exist.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>

<body>

<h2>Edit Student Information</h2>

<form method="POST">

    <label>Full Name:</label><br>

    <input type="text" name="name"
    value="<?php echo htmlspecialchars($student['FullName']); ?>"
    required>

    <br><br>

    <label>Email:</label><br>

    <input type="email" name="email"
    value="<?php echo htmlspecialchars($student['Email']); ?>"
    required>

    <br><br>

    <button type="submit" name="update">
        Update Student
    </button>

</form>

</body>
</html>