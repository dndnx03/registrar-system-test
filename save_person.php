<?php
require_once 'db.php';

$student_number = $_POST['student_number'];
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$course = $_POST['course'];

$stmt = $mysqli->prepare("INSERT INTO personal_info (student_number, first_name, last_name, email, course) VALUES (?,?,?,?,?)");
$stmt->bind_param("sssss", $student_number, $first_name, $last_name, $email, $course);

if ($stmt->execute()) {
    echo "✅ Student info saved! <br><a href='personal_form.html'>Back</a>";
} else {
    echo "❌ Error: " . $stmt->error;
}
?>