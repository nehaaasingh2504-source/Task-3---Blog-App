<?php
include 'db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "INSERT INTO posts (title, content) VALUES ('$title', '$content')";

    if ($conn->query($sql)) {
        $message = "<p class='success'>Post Created Successfully!</p>";
    } else {
        $message = "<p class='error'>Failed to create post.</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Create New Post</h2>

<div class="form-box">

<?php if ($message) echo $message; ?>

<form method="POST">
    <label>Title:</label>
    <input type="text" name="title" class="input-box" required>

    <label>Content:</label>
    <textarea name="content" class="textarea-box" required></textarea>

    <button type="submit" class="btn">Create</button>
</form>

</div>
</div>

</body>
</html>