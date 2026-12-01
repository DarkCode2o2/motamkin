
<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../connect.php';

// استقبال كلمة البحث
$q = trim($_GET['q'] ?? '');

if ($q === '' || mb_strlen($q) < 2) {
    echo json_encode([
        'success' => true,
        'results' => []
    ]);
    exit;
}

// منع البحث بكلمات طويلة جداً
$q = mb_substr($q, 0, 30);

try {

    $stmt = $con->prepare("
        SELECT id,number, number_two, price, status, category
        FROM numbers
        WHERE number LIKE :search
        ORDER BY id DESC
        LIMIT 10
    ");

    $stmt->execute([
        'search' => "%{$q}%"
    ]);

    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'results' => $results
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'حدث خطأ أثناء البحث'
    ], JSON_UNESCAPED_UNICODE);
}
