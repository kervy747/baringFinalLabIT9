<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$error = "";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);
$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE studentID = $id"));

if (!$student) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $studentID   = intval($_POST['studentID']);
    $studentName = mysqli_real_escape_string($conn, trim($_POST['studentName']));
    $mail        = mysqli_real_escape_string($conn, trim($_POST['mail']));
    $course      = mysqli_real_escape_string($conn, trim($_POST['Course']));

    if ($studentID && $studentName && $mail && $course) {
        $sql = "UPDATE students SET studentID=$studentID, studentName='$studentName', mail='$mail', Course='$course' WHERE studentID=$id";
        if (mysqli_query($conn, $sql)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Error updating student.";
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
  <title>Edit Student Record</title>
</head>
<body>
  <div class="form-card">
    <h1>Edit Student Record</h1>

    <?php if ($error): ?>
      <p class="error-msg"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="editStud.php?id=<?= $id ?>">
      <div class="form-group">
        <label>ID Number</label>
        <input type="number" name="studentID" value="<?= htmlspecialchars($student['studentID']) ?>" required>
      </div>
      <div class="form-group">
        <label>Name</label>
        <input type="text" name="studentName" value="<?= htmlspecialchars($student['studentName']) ?>" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="mail" value="<?= htmlspecialchars($student['mail']) ?>" required>
      </div>
      <div class="form-group">
        <label>Course</label>
        <input type="text" name="Course" value="<?= htmlspecialchars($student['Course']) ?>" required>
      </div>
      <button type="submit" class="btn-outline">Save Todo 💾</button>
    </form>
  </div>

  <a href="logout.php" class="logout-btn">➜ Logout</a>
</body>
</html>