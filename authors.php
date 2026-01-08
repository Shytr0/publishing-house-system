<?php
session_start();
include 'db.php';

$sql = "SELECT authors.*, COUNT(books.id) as book_count 
        FROM authors 
        LEFT JOIN books ON authors.id = books.author_id 
        GROUP BY authors.id
        ORDER BY authors.full_name ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Наші Автори</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; margin: 0; }
        
        .navbar { background-color: #2c3e50; overflow: hidden; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .navbar a { float: left; display: block; color: white; text-align: center; padding: 15px 20px; text-decoration: none; font-weight: 500; transition: 0.3s; }
        .navbar a:hover { background-color: #34495e; color: #f1c40f; }
        .navbar a.active { border-bottom: 3px solid #27ae60; }
        .navbar-right { float: right; }

        .hero-mini { background: linear-gradient(135deg, #2c3e50, #27ae60); color: white; padding: 40px 20px; text-align: center; margin-bottom: 40px; }
        .hero-mini h1 { margin: 0; font-size: 2.5em; }

        .container { max-width: 1200px; margin: auto; padding: 0 20px; padding-bottom: 50px; }
        .authors-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px; }

        .author-card { 
            background: white; border-radius: 12px; padding: 25px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: center;
            transition: transform 0.3s; border: 1px solid #eee; display: flex; flex-direction: column; align-items: center;
        }
        .author-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }

        .avatar-img {
            width: 100px; height: 100px; object-fit: cover; border-radius: 50%;
            margin-bottom: 15px; border: 3px solid #f1c40f;
        }
        .avatar-letter {
            width: 100px; height: 100px; background: #3498db; color: white;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 3em; font-weight: bold; margin-bottom: 15px; border: 3px solid #ecf0f1;
        }

        .author-name { font-size: 1.4em; font-weight: bold; color: #2c3e50; margin-bottom: 5px; }
        .author-country { color: #7f8c8d; font-size: 0.9em; margin-bottom: 15px; }
        
        .btn-group { display: flex; gap: 10px; width: 100%; margin-top: auto; }
        .btn { flex: 1; padding: 10px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 0.9em; cursor: pointer; border: none; transition: 0.3s; }
        .btn-bio { background: #ecf0f1; color: #2c3e50; }
        .btn-bio:hover { background: #bdc3c7; }
        .btn-books { background: #2c3e50; color: white; }
        .btn-books:hover { background: #34495e; }

        .modal {
            display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5); backdrop-filter: blur(5px);
        }
        .modal-content {
            background-color: white; margin: 10% auto; padding: 30px; border-radius: 10px;
            width: 50%; max-width: 600px; position: relative;
            box-shadow: 0 5px 30px rgba(0,0,0,0.3); animation: slideDown 0.3s;
        }
        @keyframes slideDown { from {transform: translateY(-50px); opacity: 0;} to {transform: translateY(0); opacity: 1;} }
        
        .close-btn { position: absolute; top: 15px; right: 20px; font-size: 2em; cursor: pointer; color: #aaa; }
        .close-btn:hover { color: #333; }
        .bio-text { line-height: 1.6; color: #444; text-align: left; margin-top: 20px; }
    </style>
</head>
<body>

<div class="navbar">
  <a href="index.php">🏠 Головна</a>
  <a href="authors.php" class="active">✍️ Автори</a>
  <a href="contacts.php">📞 Підтримка</a>
  <a href="reviews.php">⭐ Відгуки</a>
  <?php if(isset($_SESSION['role']) && $_SESSION['role'] != 'client'): ?>
      <a href="admin.php" style="color: #f1c40f;">⚙️ Адмінка</a>
  <?php endif; ?>
  <div class="navbar-right">
    <?php if(isset($_SESSION['username'])): ?>
        <a href="profile.php" style="background-color: #34495e;">👤 Кабінет</a>
        <a href="logout.php" style="background-color: #555;">Вихід</a>
    <?php else: ?>
        <a href="register.php" style="background-color: #3498db;">📝 Реєстрація</a>
        <a href="login.php" style="background-color: #27ae60;">🔒 Вхід</a>
    <?php endif; ?>
  </div>
</div>

<div class="hero-mini">
    <h1>✍️ Наші Автори</h1>
    <p>Біографії та творчий шлях</p>
</div>

<div class="container">
    <div class="authors-grid">
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="author-card">
                
                <?php if($row['photo']): ?>
                    <img src="uploads/<?php echo $row['photo']; ?>" class="avatar-img">
                <?php else: ?>
                    <div class="avatar-letter"><?php echo mb_substr($row['full_name'], 0, 1); ?></div>
                <?php endif; ?>

                <div class="author-name"><?php echo $row['full_name']; ?></div>
                <div class="author-country">📍 <?php echo $row['country']; ?></div>

                <div class="btn-group">
                    <button class="btn btn-bio" onclick="openModal(<?php echo $row['id']; ?>)">📖 Біографія</button>
                    
                    <a href="index.php?search=<?php echo urlencode($row['full_name']); ?>" class="btn btn-books">Книги (<?php echo $row['book_count']; ?>)</a>
                </div>
            </div>

            <div id="modal-<?php echo $row['id']; ?>" class="modal">
                <div class="modal-content">
                    <span class="close-btn" onclick="closeModal(<?php echo $row['id']; ?>)">&times;</span>
                    <h2><?php echo $row['full_name']; ?></h2>
                    <hr style="border:0; border-top:1px solid #eee;">
                    <div class="bio-text">
                        <?php echo $row['bio'] ? nl2br($row['bio']) : "Інформація про біографію поки відсутня."; ?>
                    </div>
                </div>
            </div>

        <?php endwhile; ?>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById('modal-' + id).style.display = 'block';
    }
    function closeModal(id) {
        document.getElementById('modal-' + id).style.display = 'none';
    }
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = "none";
        }
    }
</script>

</body>
</html>