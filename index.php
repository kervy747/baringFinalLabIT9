<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

include 'db.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM students WHERE studentID = $id");
    header("Location: index.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM students");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="styles/general.css">
  <link rel="stylesheet" href="styles/form.css">
  <title>Student Records</title>
</head>
<body>

  <h1>Student Records</h1>
  <button class="addStudButton" onclick="window.location.href='addStud.php'">Add Student +</button>

  <div class="student-list">
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
      <div class="student-card">
        <div class="card-header">
          <strong><?= htmlspecialchars($row['studentName']) ?></strong>
          <div class="dropdown">
            <button class="dropdown-btn" onclick="toggleDropdown(this)">... ▾</button>
            <div class="dropdown-menu">
              <a href="editStud.php?id=<?= $row['studentID'] ?>">✏️ Edit</a>
              <a href="index.php?delete=<?= $row['studentID'] ?>" onclick="return confirm('Delete this student?')">🗑️ Delete</a>
            </div>
          </div>
        </div>
        <p><?= htmlspecialchars($row['mail']) ?></p>
        <p><?= htmlspecialchars($row['studentID']) ?></p>
        <p><?= htmlspecialchars($row['Course']) ?></p>
      </div>
    <?php endwhile; ?>
  </div>

  <a href="logout.php" class="logout-btn">➜ Logout</a>

  <script>
    function toggleDropdown(btn) {
      const menu = btn.nextElementSibling;
      // Close all other open dropdowns
      document.querySelectorAll('.dropdown-menu.show').forEach(m => {
        if (m !== menu) m.classList.remove('show');
      });
      menu.classList.toggle('show');
    }

    document.addEventListener('click', function(e) {
      if (!e.target.classList.contains('dropdown-btn')) {
        document.querySelectorAll('.dropdown-menu.show').forEach(m => m.classList.remove('show'));
      }
    });
  </script>
</body>
</html>