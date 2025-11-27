<a href="logout.php">Logout</a>
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    echo "Please login first.";
    exit;
}

$sql = "SELECT * FROM posts ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>All Posts</title>
</head>
<body>
  <h2>All Blog Posts</h2>
  <a href="create.php">Create New Post</a> |
  <a href="logout.php">Logout</a>
  <hr>

  <?php
  if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
          echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";
          echo "<p>" . nl2br(htmlspecialchars($row['content'])) . "</p>";
          echo "<small>Created: " . $row['created_at'] . "</small><br>";
          echo "<a href='update.php?id=" . $row['id'] . "'>Edit</a> | ";
          echo "<a href='delete.php?id=" . $row['id'] . "' onclick=\"return confirm('Delete this post?')\">Delete</a>";
          echo "<hr>";
      }
  } else {
      echo "No posts found.";
  }
  ?>
</body>
</html>