<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $studentID   = intval($_POST['studentID']);
    $studentName = mysqli_real_escape_string($conn, trim($_POST['studentName']));
    $mail        = mysqli_real_escape_string($conn, trim($_POST['mail']));
    $course      = mysqli_real_escape_string($conn, trim($_POST['Course']));

    if ($studentID && $studentName && $mail && $course) {
        $check = mysqli_query($conn, "SELECT studentID FROM students WHERE studentID = $studentID");
        if (mysqli_num_rows($check) > 0) {
            $error = "A student with that ID already exists.";
        } else {
            $sql = "INSERT INTO students (studentID, studentName, mail, Course) VALUES ($studentID, '$studentName', '$mail', '$course')";
            if (mysqli_query($conn, $sql)) {
                header("Location: index.php");
                exit;
            } else {
                $error = "Error saving student.";
            }
        }
    } else {
        $error = "All fields are required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="styles/general.css">
  <link rel="stylesheet" href="styles/form.css">
  <title>Create Student Record</title>
</head>
<body>
  <div class="form-card">
    <h1>Create Student Record</h1>

    <?php if ($error): ?>
      <p class="error-msg"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="addStud.php">
      <div class="form-group">
        <label>ID Number</label>
        <input type="number" name="studentID" required>
      </div>
      <div class="form-group">
        <label>Name</label>
        <input type="text" name="studentName" autocomplete="name" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="mail" required>
      </div>
      <div class="form-group">
        <label>Course</label>
        <input type="text" name="Course" required>
      </div>
      <button type="submit" class="btn-outline">Add Student</button>
    </form>
  </div>

  <a href="logout.php" class="logout-btn">➜ Logout</a>
</body>
</html>