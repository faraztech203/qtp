
<?php

// Database connection
$conn = new mysqli("localhost", "root", "", "school");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Student data
$id = 123;
$name = "Ahmed";
$email = "ali@gmail.com";

// Update query
$sql = "UPDATE Students SET FullName = ?, Email = ? WHERE StudentID = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL Error: " . $conn->error);
}

$stmt->bind_param("ssi", $name, $email, $id);

// Execute query
if ($stmt->execute()) {

    if ($stmt->affected_rows > 0) {
        echo "Student Updated Successfully!";
    } else {
        // Check if student exists
        $check = $conn->prepare(
            "SELECT StudentID FROM Students WHERE StudentID = ?"
        );

        $check->bind_param("i", $id);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            echo "Student already has the same information. No changes needed!";
        } else {
            echo "Student ID not found!";
        }

        $check->close();
    }

} else {
    echo "Update Failed: " . $stmt->error;
}

// Close connection
$stmt->close();
$conn->close();

?>
