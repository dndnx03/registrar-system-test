<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Document Request</title>
</head>
<body>
  <h2>Request a Document</h2>
  <form method="post" action="save_request.php">
    Select Student:
    <select name="student_id" required>
      <?php
      $result = $mysqli->query("SELECT id, first_name, last_name FROM personal_info");
      while($row = $result->fetch_assoc()) {
        echo "<option value='{$row['id']}'>{$row['first_name']} {$row['last_name']}</option>";
      }
      ?>
    </select><br>
    
    Document Type:
    <select name="request_type" required>
      <option value="Form 137">Form 137</option>
      <option value="Good Moral">Good Moral</option>
    </select><br>
    
    Purpose:<br>
    <textarea name="purpose" required></textarea><br>
    
    <button type="submit">Submit Request</button>
  </form>
</body>
</html>