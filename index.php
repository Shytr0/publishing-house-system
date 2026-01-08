<?php
session_start();
include 'db.php';

$genres_list = $conn->query("SELECT * FROM genres ORDER BY genre_name");
$authors_list = $conn->query("SELECT * FROM authors ORDER BY full_name");

$search = isset($_GET['search']) ? $_GET['search'] : "";
$sort = isset($_GET['sort']) ? $_GET['sort'] : "new";
$filter_genre = isset($_GET['genre_id']) ? (int)$_GET['genre_id'] : null;
$filter_author = isset($_GET['author_id']) ? (int)$_GET['author_id'] : null;

$where_clauses = [];
if ($search) $where_clauses[] = "(books.title LIKE '%$search%' OR authors.full_name LIKE '%$search%')";
if ($filter_genre) $where_clauses[] = "books.genre_id = $filter_genre";
if ($filter_author) $where_clauses[] = "books.author_id = $filter_author";

$order_sql = "books.id DESC"; 
if ($sort == 'price_asc') $order_sql = "books.price ASC";
elseif ($sort == 'price_desc') $order_sql = "books.price DESC";
elseif ($sort == 'title_az') $order_sql = "books.title ASC";
elseif ($sort == 'pages_desc') $order_sql = "books.pages DESC"; 
elseif ($sort == 'pages_asc') $order_sql = "books.pages ASC";   
elseif ($sort == 'year_desc') $order_sql = "books.publication_year DESC";
elseif ($sort == 'year_asc') $order_sql = "books.publication_year ASC";

$sql = "SELECT books.*, authors.full_name, genres.genre_name 
        FROM books 
        LEFT JOIN authors ON books.author_id = authors.id
        LEFT JOIN genres ON books.genre_id = genres.id";

if (count($where_clauses) > 0) $sql .= " WHERE " . implode(' AND ', $where_clauses);
$sql .= " ORDER BY $order_sql";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Видавництво "Просвіта"</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; margin: 0; min-height: 100vh; }

        .navbar { background-color: #2c3e50; overflow: hidden; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .navbar a { float: left; display: block; color: white; text-align: center; padding: 15px 20px; text-decoration: none; font-weight: 500; transition: 0.3s; }
        .navbar a:hover { background-color: #34495e; color: #f1c40f; }
        .navbar a.active { border-bottom: 3px solid #27ae60; }
        .navbar-right { float: right; }

        .hero { background: linear-gradient(135deg, #2c3e50, #3498db); color: white; padding: 40px 20px; text-align: center; margin-bottom: 30px; }
        .hero h1 { margin: 0; font-size: 2.5em; letter-spacing: 1px; }
        .hero p { opacity: 0.9; font-size: 1.1em; margin-top: 5px; }

        .main-container { max-width: 1300px; margin: auto; padding: 0 20px 50px 20px; display: flex; gap: 30px; }
        .sidebar { flex: 0 0 250px; }
        .catalog { flex: 1; }

        .filter-box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; border: 1px solid #eee; }
        .filter-title { font-size: 1.1em; font-weight: bold; color: #2c3e50; border-bottom: 2px solid #27ae60; padding-bottom: 10px; margin-bottom: 15px; }
        .filter-list { list-style: none; padding: 0; margin: 0; }
        .filter-list li { margin-bottom: 8px; }
        .filter-list a { text-decoration: none; color: #555; transition: 0.2s; display: block; padding: 5px 8px; border-radius: 4px; }
        .filter-list a:hover { background-color: #f0f0f0; color: #27ae60; }
        .filter-list a.active { background-color: #27ae60; color: white; font-weight: bold; }
        .reset-all { display: block; text-align: center; background: #e74c3c; color: white; padding: 8px; border-radius: 5px; text-decoration: none; font-weight: bold; margin-bottom: 20px; transition: 0.3s; }
        .reset-all:hover { background: #c0392b; }

        .toolbar { background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; gap: 10px; margin-bottom: 20px; border: 1px solid #eee; align-items: center; flex-wrap: wrap; }
        input, select { padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 0.95em; }
        input { flex: 1; min-width: 200px; }
        select { cursor: pointer; background-color: #fff; }
        button { padding: 10px 20px; background-color: #27ae60; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        button:hover { background-color: #219150; }

        .books-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }

        .book-card { background: white; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #eee; transition: transform 0.2s; overflow: hidden; display: flex; flex-direction: column; position: relative; }
        .book-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        
        .card-body { padding: 20px; flex: 1; }

        .tags { margin-bottom: 10px; }
        .genre-tag { display: inline-block; background: #e0f7fa; color: #006064; padding: 3px 8px; border-radius: 12px; font-size: 0.75em; font-weight: bold; margin-right: 5px; }
        .classic-tag { display: inline-block; background: #f1c40f; color: #333; padding: 3px 8px; border-radius: 12px; font-size: 0.75em; font-weight: bold; }

        .book-title { margin: 0 0 10px 0; color: #2c3e50; font-size: 1.3em; line-height: 1.3; }
        .book-author { color: #555; font-weight: bold; margin-bottom: 10px; font-size: 0.95em; }
        
        .details-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 5px; font-size: 0.85em; color: #7f8c8d; margin-top: 10px; background: #f9f9f9; padding: 10px; border-radius: 5px; }
        
        .card-footer { padding: 15px 20px; border-top: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; background: #fcfcfc; }
        .price { font-size: 1.4em; font-weight: bold; color: #27ae60; }
        .buy-btn { background: #34495e; color: white; padding: 8px 20px; border-radius: 5px; text-decoration: none; transition: 0.3s; font-weight: 500; font-size: 0.9em; }
        .buy-btn:hover { background: #2c3e50; }
    </style>
</head>
<body>

<div class="navbar">
  <a href="index.php" class="active">🏠 Головна</a>
  <a href="authors.php">✍️ Автори</a>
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

<div class="hero">
    <h1>Видавництво "ПРОСВІТА"</h1>
    <p>Світ літератури у вашому комп'ютері</p>
</div>

<div class="main-container">
    
    <aside class="sidebar">
        <a href="index.php" class="reset-all">🔄 Скинути всі фільтри</a>

        <div class="filter-box">
            <div class="filter-title">📂 Жанри</div>
            <ul class="filter-list">
                <?php 
                $genres_list->data_seek(0);
                while($g = $genres_list->fetch_assoc()): 
                    $active = ($filter_genre == $g['id']) ? 'active' : '';
                ?>
                    <li><a href="?genre_id=<?php echo $g['id']; ?>&sort=<?php echo $sort; ?>&search=<?php echo $search; ?>" class="<?php echo $active; ?>"><?php echo $g['genre_name']; ?></a></li>
                <?php endwhile; ?>
            </ul>
        </div>

        <div class="filter-box">
            <div class="filter-title">✍️ Автори</div>
            <ul class="filter-list">
                <?php 
                $authors_list->data_seek(0);
                while($a = $authors_list->fetch_assoc()): 
                    $active = ($filter_author == $a['id']) ? 'active' : '';
                ?>
                    <li><a href="?author_id=<?php echo $a['id']; ?>&sort=<?php echo $sort; ?>&search=<?php echo $search; ?>" class="<?php echo $active; ?>"><?php echo $a['full_name']; ?></a></li>
                <?php endwhile; ?>
            </ul>
        </div>
    </aside>

    <section class="catalog">
        
        <form method="GET" action="index.php" class="toolbar">
            <?php if($filter_genre): ?><input type="hidden" name="genre_id" value="<?php echo $filter_genre; ?>"><?php endif; ?>
            <?php if($filter_author): ?><input type="hidden" name="author_id" value="<?php echo $filter_author; ?>"><?php endif; ?>

            <input type="text" name="search" placeholder="Пошук книги..." value="<?php echo htmlspecialchars($search); ?>">
            
            <select name="sort" onchange="this.form.submit()">
                <option value="new" <?php if($sort=='new') echo 'selected'; ?>>📅 Останні надходження</option>
                <option value="year_desc" <?php if($sort=='year_desc') echo 'selected'; ?>>📆 Рік (Новіші)</option>
                <option value="year_asc" <?php if($sort=='year_asc') echo 'selected'; ?>>📆 Рік (Старіші)</option>
                <option value="pages_desc" <?php if($sort=='pages_desc') echo 'selected'; ?>>📖 Обсяг (Товсті)</option>
                <option value="pages_asc" <?php if($sort=='pages_asc') echo 'selected'; ?>>📖 Обсяг (Тонкі)</option>
                <option value="price_asc" <?php if($sort=='price_asc') echo 'selected'; ?>>💰 Від дешевих</option>
                <option value="price_desc" <?php if($sort=='price_desc') echo 'selected'; ?>>💎 Від дорогих</option>
            </select>
            
            <button type="submit">🔍</button>
        </form>

        <h2 style="margin-top:0; border-bottom: 2px solid #eee; padding-bottom:10px; color:#34495e;">
            📚 Каталог книг 
            <small style="color:gray; font-size:0.6em; font-weight:normal;">(Знайдено: <?php echo $result->num_rows; ?>)</small>
        </h2>

        <div class="books-grid">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="book-card">
                        <div class="card-body">
                            <div class="tags">
                                <span class="genre-tag"><?php echo $row["genre_name"]; ?></span>
                                
                                <?php if($row['publication_year'] < 1920): ?>
                                    <span class="classic-tag">📜 КЛАСИКА</span>
                                <?php endif; ?>
                            </div>

                            <h3 class="book-title"><?php echo $row["title"]; ?></h3>
                            <div class="book-author">👤 <?php echo $row["full_name"]; ?></div>
                            
                            <div class="details-grid">
                                <div>📖 <?php echo $row["pages"] ? $row["pages"] : "—"; ?> стор.</div>
                                <div>📅 <?php echo $row["publication_year"]; ?> рік</div>
                                <div>ISBN: <?php echo substr($row["isbn"], -4); ?>...</div>
                                <div>#ID: <?php echo $row["id"]; ?></div>
                            </div>
                        </div>
                        
                        <div class="card-footer">
                            <span class="price"><?php echo $row["price"]; ?> грн</span>
                            <a href="buy.php?id=<?php echo $row['id']; ?>" class="buy-btn">Купити</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1/-1; text-align:center; padding:50px; color:gray; background:white; border-radius:10px;">
                    <h3>😞 За вашим запитом нічого не знайдено.</h3>
                    <p>Спробуйте обрати інший жанр або очистити фільтри.</p>
                </div>
            <?php endif; ?>
        </div>

    </section>
</div>

</body>
</html>