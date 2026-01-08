<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

if (!isset($_GET['id'])) { header("Location: admin_authors.php"); exit(); }
$id = $_GET['id'];

$author = $conn->query("SELECT * FROM authors WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $country = $conn->real_escape_string($_POST['country']);
    $bio = $conn->real_escape_string($_POST['bio']);

    if (isset($_FILES['author_photo']) && $_FILES['author_photo']['error'] == 0) {
        $upload_dir = "uploads/";
        $file_name = time() . "_" . basename($_FILES["author_photo"]["name"]);
        $target_file = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES["author_photo"]["tmp_name"], $target_file)) {
            $sql = "UPDATE authors SET full_name='$name', contact_email='$email', country='$country', bio='$bio', photo='$file_name' WHERE id=$id";
        }
    } else {
        $sql = "UPDATE authors SET full_name='$name', contact_email='$email', country='$country', bio='$bio' WHERE id=$id";
    }

    if ($conn->query($sql)) {
        header("Location: admin_authors.php"); 
        exit();
    } else {
        echo "Помилка: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Редагування автора</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; padding-top: 50px; }
        .form-card { background: white; padding: 30px; border-radius: 10px; width: 450px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-top: 5px solid #27ae60; }
        h2 { margin-top: 0; color: #2c3e50; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; font-family: inherit; }
        button { width: 100%; padding: 12px; background-color: #27ae60; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 16px; }
        button:hover { background-color: #219150; }
        .back-link { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #7f8c8d; }
        
        .current-photo { text-align: center; margin-bottom: 15px; }
        .current-photo img { width: 100px; height: 100px; object-fit: cover; border-radius: 50%; border: 3px solid #eee; }
    </style>
</head>
<body>

<div class="form-card">
    <h2>✏️ Редагувати автора</h2>
    
    <div class="current-photo">
        <?php if($author['photo']): ?>
            <img src="uploads/<?php echo $author['photo']; ?>">
            <p style="font-size:0.9em; color:#888;">Поточне фото</p>
        <?php else: ?>
            <div style="width:100px; height:100px; background:#ddd; border-radius:50%; margin:auto; line-height:100px; color:#888;">Без фото</div>
        <?php endif; ?>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <label>Ім'я:</label>
        <input type="text" name="full_name" value="<?php echo htmlspecialchars($author['full_name']); ?>" required>

        <label>Країна:</label>
        <input type="text" name="country" value="<?php echo htmlspecialchars($author['country']); ?>">

        <label>Email (для адміна):</label>
        <input type="text" name="email" value="<?php echo htmlspecialchars($author['contact_email']); ?>">

        <label>Біографія:</label>
        <textarea name="bio" rows="5"><?php echo htmlspecialchars($author['bio']); ?></textarea>

        <label style="font-weight:bold; color:#2c3e50;">Змінити фото (необов'язково):</label>
        <input type="file" name="author_photo" accept="image/*">

        <button type="submit">Зберегти зміни</button>
    </form>
    
    <a href="admin_authors.php" class="back-link">Скасувати</a>
</div>

</body>
</html>