<?php
// admin_filter.php

// 1. НАЛАШТУВАННЯ
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'db.php';

if (!isset($conn)) { die("❌ Помилка: Немає з'єднання з БД."); }

$query = $_GET['q'] ?? '';      
$type  = $_GET['type'] ?? '';   
$id    = $_GET['id'] ?? '';     

$matches = []; 
$dossier = []; 

// ==========================================
// 1. ПОШУК (Книги, Автори, Юзери, Жанри)
// ==========================================
if ($query && empty($id)) {
    $param = "%$query%";
    
    // Книги
    $sql = "SELECT id, title as name, 'book' as type, CONCAT(price, ' грн') as info FROM books WHERE title LIKE '$param'";
    $res = $conn->query($sql);
    if($res) $matches = array_merge($matches, $res->fetch_all(MYSQLI_ASSOC));

    // Автори
    $sql = "SELECT id, full_name as name, 'author' as type, country as info FROM authors WHERE full_name LIKE '$param'";
    $res = $conn->query($sql);
    if($res) $matches = array_merge($matches, $res->fetch_all(MYSQLI_ASSOC));

    // Користувачі
    $sql = "SELECT id, username as name, 'user' as type, role as info FROM users WHERE username LIKE '$param'";
    $res = $conn->query($sql);
    if($res) $matches = array_merge($matches, $res->fetch_all(MYSQLI_ASSOC));

    // Жанри
    $sql = "SELECT id, genre_name as name, 'genre' as type, 'Категорія' as info FROM genres WHERE genre_name LIKE '$param'";
    $res = $conn->query($sql);
    if($res) $matches = array_merge($matches, $res->fetch_all(MYSQLI_ASSOC));
}

// ==========================================
// 2. ФОРМУВАННЯ ДОСЬЄ
// ==========================================
if ($id && $type) {
    
    // === ВАРІАНТ: КНИГА ===
    if ($type == 'book') {
        $res = $conn->query("SELECT b.*, a.full_name, a.id as author_id, a.country, g.genre_name, g.id as genre_id 
                             FROM books b 
                             LEFT JOIN authors a ON b.author_id=a.id 
                             LEFT JOIN genres g ON b.genre_id=g.id 
                             WHERE b.id = $id");
        $data = $res->fetch_assoc();

        if ($data) {
            $dossier['title'] = $data['title'];
            $dossier['subtitle'] = "Деталі книги";
            
            // Інфо: Назва книги веде на admin.php (Таблиця книг)
            $dossier['info'] = [
                'Назва' => '<a href="admin.php?search='.urlencode($data['title']).'" target="_blank" class="text-decoration-none fw-bold">'.$data['title'].' <i class="fa-solid fa-table"></i></a>',
                'Ціна' => $data['price'] . ' грн',
                'Рік' => $data['publication_year'],
                'ID книги' => $data['id']
            ];
            
            // Автор -> admin_authors.php
            $dossier['related_author'] = [
                'Автор' => '<a href="admin_authors.php?search='.urlencode($data['full_name']).'" target="_blank" class="text-decoration-none fw-bold">'.$data['full_name'].' <i class="fa-solid fa-external-link-alt small"></i></a>',
                'Країна' => $data['country']
            ];
            // Жанр -> admin_genres.php
            $dossier['related_genre'] = [
                'Жанр' => '<a href="admin_genres.php?search='.urlencode($data['genre_name']).'" target="_blank" class="text-decoration-none">'.$data['genre_name'].' 🔗</a>'
            ];

            // Замовлення
            $res = $conn->query("SELECT o.id, o.customer_name, o.status, o.total_price, u.role
                                 FROM orders o 
                                 LEFT JOIN users u ON o.customer_name = u.username 
                                 WHERE o.book_id = $id 
                                 ORDER BY o.order_date DESC LIMIT 5");
            if($res) $dossier['orders'] = $res->fetch_all(MYSQLI_ASSOC);

            // Відгуки
            $res = $conn->query("SELECT r.user_name, r.rating, r.comment 
                                 FROM reviews r 
                                 WHERE r.book_id = $id LIMIT 5");
            if($res) $dossier['reviews'] = $res->fetch_all(MYSQLI_ASSOC);
            $dossier['reviews_title'] = "Відгуки про книгу";

            // Підтримка -> admin_messages.php (загальна таблиця повідомлень)
            $res = $conn->query("SELECT user_name, message, status FROM support_messages WHERE book_id = $id LIMIT 5");
            if($res) $dossier['messages'] = $res->fetch_all(MYSQLI_ASSOC);
            $dossier['messages_title'] = "Питання по книзі";
        }
    }

    // === ВАРІАНТ: АВТОР ===
    elseif ($type == 'author') {
        $res = $conn->query("SELECT * FROM authors WHERE id = $id");
        $data = $res->fetch_assoc();
        
        if ($data) {
            $dossier['title'] = $data['full_name'];
            $dossier['subtitle'] = "Досьє автора";
            
            // Інфо: ПІБ веде на admin_authors.php
            $dossier['info'] = [
                'ПІБ' => '<a href="admin_authors.php?search='.urlencode($data['full_name']).'" target="_blank" class="text-decoration-none fw-bold">'.$data['full_name'].' <i class="fa-solid fa-user-pen"></i></a>',
                'Країна' => $data['country'],
                'ID автора' => $data['id']
            ];

            // Книги
            $res = $conn->query("SELECT id, title, price FROM books WHERE author_id = $id");
            if($res) $dossier['books_list'] = $res->fetch_all(MYSQLI_ASSOC);

            // Жанри -> admin_genres.php
            $res = $conn->query("SELECT DISTINCT g.genre_name FROM genres g JOIN books b ON b.genre_id = g.id WHERE b.author_id = $id LIMIT 1");
            $g_data = $res->fetch_assoc();
            if ($g_data) {
                $dossier['related_genre'] = [
                    'Основний жанр' => '<a href="admin_genres.php?search='.urlencode($g_data['genre_name']).'" target="_blank" class="text-decoration-none">'.$g_data['genre_name'].' 🔗</a>'
                ];
            }

            // Замовлення
            $res = $conn->query("SELECT o.id, o.customer_name, o.status, o.total_price, u.role
                                 FROM orders o 
                                 JOIN books b ON o.book_id = b.id 
                                 LEFT JOIN users u ON o.customer_name = u.username
                                 WHERE b.author_id = $id 
                                 ORDER BY o.order_date DESC LIMIT 5");
            if($res) $dossier['orders'] = $res->fetch_all(MYSQLI_ASSOC);

            // Відгуки
            $res = $conn->query("SELECT r.user_name, r.rating, r.comment 
                                 FROM reviews r 
                                 WHERE r.author_id = $id LIMIT 5");
            if($res) $dossier['reviews'] = $res->fetch_all(MYSQLI_ASSOC);
            $dossier['reviews_title'] = "Відгуки про автора";

            // Підтримка
            $res = $conn->query("SELECT user_name, message, status FROM support_messages WHERE author_id = $id LIMIT 5");
            if($res) $dossier['messages'] = $res->fetch_all(MYSQLI_ASSOC);
            $dossier['messages_title'] = "Питання про автора";
        }
    }
    
    // === ВАРІАНТ: ЮЗЕР ===
    elseif ($type == 'user') {
        $res = $conn->query("SELECT * FROM users WHERE id = $id");
        $data = $res->fetch_assoc();
        if ($data) {
            $dossier['title'] = $data['username'];
            $dossier['subtitle'] = "Профіль користувача";
            // Логін -> admin_users.php
            $dossier['info'] = [
                'Логін' => '<a href="admin_users.php?search='.urlencode($data['username']).'" target="_blank" class="text-decoration-none">'.$data['username'].' <i class="fa-solid fa-users-gear"></i></a>',
                'Роль' => $data['role'], 
                'ID' => $data['id']
            ];
            
            $u_name = $conn->real_escape_string($data['username']);

            // Orders
            $res = $conn->query("SELECT id, customer_name, status, total_price FROM orders WHERE customer_name = '$u_name' ORDER BY order_date DESC LIMIT 5");
            if($res) $dossier['orders'] = $res->fetch_all(MYSQLI_ASSOC);

            // Reviews
            $res = $conn->query("SELECT r.rating, r.comment, b.title as book_name, a.full_name as author_name 
                                 FROM reviews r 
                                 LEFT JOIN books b ON r.book_id = b.id
                                 LEFT JOIN authors a ON r.author_id = a.id
                                 WHERE r.user_name = '$u_name' LIMIT 5");
            if($res) $dossier['reviews'] = $res->fetch_all(MYSQLI_ASSOC);
            $dossier['reviews_title'] = "Залишені відгуки";
            
            // Support
            $res = $conn->query("SELECT message, status FROM support_messages WHERE user_name = '$u_name' LIMIT 5");
            if($res) $dossier['messages'] = $res->fetch_all(MYSQLI_ASSOC);
            $dossier['messages_title'] = "Звернення у підтримку";

            // Books (History)
            $res = $conn->query("SELECT b.title, b.price FROM books b JOIN orders o ON o.book_id = b.id WHERE o.customer_name = '$u_name' LIMIT 5");
            if($res) $dossier['books_list'] = $res->fetch_all(MYSQLI_ASSOC);
            
            // Genre
            $res = $conn->query("SELECT g.genre_name FROM genres g JOIN books b ON b.genre_id = g.id JOIN orders o ON o.book_id = b.id WHERE o.customer_name = '$u_name' LIMIT 1");
            $g_data = $res->fetch_assoc();
            if ($g_data) {
                $dossier['related_genre'] = [
                    'Інтерес' => '<a href="admin_genres.php?search='.urlencode($g_data['genre_name']).'" target="_blank" class="text-decoration-none">'.$g_data['genre_name'].' 🔗</a>'
                ];
            }

            // Author
            $res = $conn->query("SELECT a.full_name FROM authors a 
                                 JOIN books b ON b.author_id = a.id 
                                 JOIN orders o ON o.book_id = b.id 
                                 WHERE o.customer_name = '$u_name' LIMIT 1");
            $a_data = $res->fetch_assoc();
            if ($a_data) {
                $dossier['related_author'] = [
                    'Читає автора' => '<a href="admin_authors.php?search='.urlencode($a_data['full_name']).'" target="_blank" class="text-decoration-none">'.$a_data['full_name'].' <i class="fa-solid fa-user-pen"></i></a>'
                ];
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Розумна Вибірка</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body { background-color: #f3f4f6; font-family: 'Segoe UI', sans-serif; }
        .hero-search { background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%); padding: 40px 20px; border-radius: 0 0 30px 30px; color: white; margin-bottom: 30px; box-shadow: 0 10px 30px rgba(44, 62, 80, 0.3); }
        .custom-card { border: none; border-radius: 16px; background: white; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden; margin-bottom: 24px; transition: transform 0.2s; }
        .result-card:hover { transform: translateY(-3px); cursor: pointer; }
        .dossier-header { background: #2c3e50; color: white; padding: 30px; border-radius: 16px 16px 0 0; }
        .section-title { font-weight: 700; font-size: 0.9rem; text-transform: uppercase; color: #6b7280; margin-bottom: 15px; display: flex; align-items: center; gap: 10px; }
        .info-label { font-size: 0.7rem; text-transform: uppercase; color: #9ca3af; font-weight: 700; margin-bottom: 4px; }
        .info-value { font-size: 1.1rem; font-weight: 600; color: #1f2937; }
        .table-custom thead th { background-color: #f9fafb; color: #6b7280; font-size: 0.75rem; text-transform: uppercase; border-bottom: 1px solid #e5e7eb; }
        .table-custom tbody td { vertical-align: middle; font-size: 0.95rem; }
        .type-badge { width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-size: 1.2rem; }
        .bg-author { background: #e0e7ff; color: #6366f1; }
        .bg-user { background: #d1fae5; color: #10b981; }
        .bg-order { background: #fef3c7; color: #f59e0b; }
        .bg-book { background: #fce7f3; color: #ec4899; }
        .bg-genre { background: #e9d5ff; color: #9333ea; }
        a.text-decoration-none:hover { text-decoration: underline !important; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="admin.php">⬅️ Назад в Адмінку</a>
  </div>
</nav>

<div class="hero-search text-center">
    <h2 class="fw-bold mb-2"><i class="fa-solid fa-magnifying-glass-chart me-2"></i> Розумна Вибірка</h2>
    <form method="GET" class="d-flex justify-content-center">
        <div class="input-group input-group-lg shadow-lg" style="max-width: 600px; border-radius: 50px; overflow: hidden;">
            <span class="input-group-text bg-white border-0 ps-4"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
            <input type="text" name="q" class="form-control border-0" placeholder="Введіть запит..." value="<?= htmlspecialchars($query) ?>" autocomplete="off">
            <button class="btn btn-dark px-4 fw-bold" type="submit" style="background-color: #1f2937;">Знайти</button>
        </div>
    </form>
</div>

<div class="container pb-5">

    <?php if ($query && empty($id)): ?>
        <div class="row g-3">
            <?php if (count($matches) === 0): ?>
                <div class="col-12 text-center py-5"><h5 class="text-muted">Нічого не знайдено.</h5></div>
            <?php endif; ?>
            <?php foreach ($matches as $m): ?>
            <div class="col-md-6 col-lg-4">
                <a href="?q=<?=urlencode($query)?>&id=<?=$m['id']?>&type=<?=$m['type']?>" class="text-decoration-none">
                    <div class="custom-card result-card p-3 d-flex align-items-center h-100">
                        <div class="type-badge me-3 bg-<?= $m['type'] ?>">
                             <?php if($m['type']=='author') echo '✍️'; elseif($m['type']=='user') echo '👤'; elseif($m['type']=='book') echo '📕'; else echo '📦'; ?>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars($m['name']) ?></h6>
                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;"><?= $m['type'] ?> • <?= $m['info'] ?></small>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?> 
    
    <?php if ($id && !empty($dossier['title'])): ?>
        
        <div class="custom-card mb-4" style="border-radius: 16px;">
            <div class="dossier-header d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge bg-primary bg-opacity-25 text-primary border border-primary border-opacity-25 mb-2 text-uppercase fw-bold px-3"><?= strtoupper($type) ?></span>
                    <h2 class="fw-bold mb-0"><?= $dossier['title'] ?></h2>
                    <small class="text-white-50"><?= $dossier['subtitle'] ?? '' ?></small>
                </div>
                <a href="admin_filter.php?q=<?=urlencode($query)?>" class="btn btn-outline-light btn-sm rounded-pill px-4 fw-bold">✖ Закрити</a>
            </div>
            
            <div class="p-4">
                <div class="row g-4">
                    <?php foreach($dossier['info'] as $key => $val): ?>
                        <div class="col-md-3">
                            <div class="info-label"><?= $key ?></div>
                            <div class="info-value"><?= $val ?? '-' ?></div>
                        </div>
                    <?php endforeach; ?>
                    
                    <?php if(isset($dossier['related_author'])): ?>
                        <div class="col-md-3">
                            <div class="info-label">
                                <?php echo ($type == 'user') ? 'ЧИТАЄ АВТОРА' : 'АВТОР'; ?>
                            </div>
                            <div class="info-value text-primary"><?= array_values($dossier['related_author'])[0] ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(isset($dossier['related_genre'])): ?>
                        <div class="col-md-3">
                            <div class="info-label">ЖАНР</div>
                            <div class="info-value text-info"><?= array_values($dossier['related_genre'])[0] ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <?php if(isset($dossier['orders'])): ?>
                <div class="col-lg-6">
                    <div class="custom-card h-100">
                        <div class="card-body p-4">
                            <div class="section-title text-primary"><i class="fa-solid fa-cart-shopping"></i> ЗАМОВЛЕННЯ</div>
                            <?php if(!empty($dossier['orders'])): ?>
                                <table class="table table-hover table-custom mb-0">
                                    <thead><tr><th>Клієнт</th><th>Статус</th><th class="text-end">Ціна</th></tr></thead>
                                    <tbody>
                                        <?php foreach($dossier['orders'] as $ord): ?>
                                        <tr>
                                            <td class="fw-bold">
                                                <a href="admin_users.php?search=<?= urlencode($ord['customer_name']) ?>" target="_blank" class="text-dark text-decoration-none">
                                                    <?= $ord['customer_name'] ?? '-' ?>
                                                </a>
                                                <?php if(isset($ord['role'])): ?>
                                                    <span class="badge bg-secondary opacity-50 ms-1" style="font-size: 0.65rem;"><?= $ord['role'] ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="admin_orders.php" target="_blank" class="text-decoration-none">
                                                    <span class="badge bg-light text-dark border"><?= $ord['status'] ?? 'OK' ?> <i class="fa-solid fa-up-right-from-square" style="font-size:0.7em"></i></span>
                                                </a>
                                            </td>
                                            <td class="text-end fw-bold"><?= $ord['total_price'] ?> ₴</td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <p class="text-muted small">Немає даних.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if(isset($dossier['reviews'])): ?>
                <div class="col-lg-6">
                    <div class="custom-card h-100">
                        <div class="card-body p-4">
                            <div class="section-title text-warning">
                                <i class="fa-solid fa-star"></i> <?= $dossier['reviews_title'] ?? 'ВІДГУКИ' ?>
                            </div>
                            <?php if(!empty($dossier['reviews'])): ?>
                                <ul class="list-group list-group-flush">
                                <?php foreach($dossier['reviews'] as $rev): ?>
                                    <li class="list-group-item px-0 border-light">
                                        <div class="d-flex justify-content-between">
                                            <a href="admin_users.php?search=<?= urlencode($rev['user_name'] ?? '') ?>" target="_blank" class="text-dark text-decoration-none fw-bold">
                                                <?= $rev['user_name'] ?? 'User' ?>:
                                            </a>
                                            <span class="text-warning small"><?php for($i=0; $i<$rev['rating']; $i++) echo '★'; ?></span>
                                        </div>
                                        <?php if(isset($rev['book_name'])): ?>
                                            <small class="text-muted d-block">Книга: "<?= $rev['book_name'] ?>"</small>
                                        <?php elseif(isset($rev['author_name'])): ?>
                                            <small class="text-muted d-block">Про автора: "<?= $rev['author_name'] ?>"</small>
                                        <?php endif; ?>
                                        
                                        <a href="reviews.php" target="_blank" class="text-decoration-none text-secondary">
                                            <div class="small fst-italic mt-1">"<?= $rev['comment'] ?>"</div>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p class="text-muted small">Немає відгуків.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if(isset($dossier['books_list']) || isset($dossier['book_details'])): ?>
                <?php $b_data = $dossier['books_list'] ?? $dossier['book_details']; ?>
                <div class="col-lg-6">
                    <div class="custom-card h-100">
                        <div class="card-body p-4">
                            <div class="section-title text-danger"><i class="fa-solid fa-book"></i> КНИГИ</div>
                            <ul class="list-group list-group-flush">
                                <?php foreach($b_data as $b): ?>
                                    <li class="list-group-item px-0 border-light">
                                        <i class="fa-solid fa-book-open text-muted me-2"></i> 
                                        <a href="admin.php?search=<?= urlencode($b['title']) ?>" target="_blank" class="text-dark text-decoration-none">
                                            <?= $b['title'] ?>
                                        </a>
                                         (<?= $b['price'] ?> грн)
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if(isset($dossier['messages'])): ?>
                <div class="col-lg-6">
                    <div class="custom-card h-100">
                        <div class="card-body p-4">
                            <div class="section-title text-danger">
                                <a href="admin_messages.php" target="_blank" class="text-decoration-none" style="color: inherit;">
                                    <i class="fa-solid fa-envelope"></i> <?= $dossier['messages_title'] ?? 'ПІДТРИМКА' ?> <i class="fa-solid fa-link small opacity-50"></i>
                                </a>
                            </div>
                            <?php if(!empty($dossier['messages'])): ?>
                                <ul class="list-group list-group-flush">
                                <?php foreach($dossier['messages'] as $msg): ?>
                                    <li class="list-group-item px-0 border-light small">
                                        <span class="badge bg-<?= $msg['status']=='Replied'?'success':'danger'?> mb-1"><?= $msg['status'] ?></span>
                                        <div class="mt-1">
                                            <a href="admin_users.php?search=<?= urlencode($msg['user_name'] ?? '') ?>" target="_blank" class="text-dark text-decoration-none">
                                                <strong><?= $msg['user_name'] ?? 'User' ?>:</strong>
                                            </a> 
                                            <?= $msg['message'] ?>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p class="text-muted small">Немає повідомлень.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>