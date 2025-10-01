<?php
require_once 'db.php';

$result = $mysqli->query("SELECT r.id, p.student_number, p.first_name, p.last_name, r.request_type, r.purpose, r.status 
                          FROM document_requests r
                          JOIN personal_info p ON r.student_id = p.id");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Document Requests</title>
</head>
<body>
  <h2>All Document Requests</h2>
  <table border="1" cellpadding="5">
    <tr>
      <th>ID</th>
      <th>Student Number</th>
      <th>Name</th>
      <th>Request Type</th>
      <th>Purpose</th>
      <th>Status</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['student_number'] ?></td>
        <td><?= $row['first_name'] . " " . $row['last_name'] ?></td>
        <td><?= $row['request_type'] ?></td>
        <td><?= $row['purpose'] ?></td>
        <td><?= $row['status'] ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>