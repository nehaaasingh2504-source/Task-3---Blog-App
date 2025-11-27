<?php
include 'db.php';

// Get Post ID
$id = $_GET['id'];

// Fetch existing post data
$sql = "SELECT * FROM posts WHERE id = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

// Update post when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $updateSql = "UPDATE posts SET title='$title', content='$content' WHERE id=$id";

    if ($conn->query($updateSql) === TRUE) {
        $message = "<p class='success'>Post updated successfully!</p>";
    } else {
        $message = "<p class='error'>Error updating post!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Post</title>
    <link rel="stylesheet" href="style.css">  <!-- IMPORTANT -->
</head>
<body>

<h2>Update Post</h2>

<div class="form-box">

    <?php if(isset($message)) echo $message; ?>

    <form method="POST">
        <label>Title:</label><br>
        <input type="text" name="title" class="input-box" value="<?php echo $row['title']; ?>"><br><br>

        <label>Content:</label><br>
        <textarea name="content" class="textarea-box"><?php echo $row['content']; ?></textarea><br><br>

        <button type="submit" class="btn">Update</button>
    </form>

</div>

</body>
</html>