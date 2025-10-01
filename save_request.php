<?php
require_once 'db.php';

$student_id = $_POST['student_id'];
$request_type = $_POST['request_type'];
$purpose = $_POST['purpose'];

$stmt = $mysqli->prepare("INSERT INTO document_requests (student_id, request_type, purpose) VALUES (?,?,?)");
$stmt->bind_param("iss", $student_id, $request_type, $purpose);

if ($stmt->execute()) {
    echo "✅ Request submitted! <br><a href='request_form.php'>Back</a>";
} else {
    echo "❌ Error: " . $stmt->error;
}
?>