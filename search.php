
<?php
require_once __DIR__ . '/connect.php';

$query = trim($_GET['q'] ?? '');
$numbers = [];

if ($query !== '') {
    $stmt = $con->prepare("
        SELECT id, number, number_two, price, status, category
        FROM numbers
        WHERE number LIKE ?
        ORDER BY id DESC
    ");

    $stmt->execute(["%{$query}%"]);
    $numbers = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= $query !== '' ? 'نتائج البحث عن ' . e($query) : 'البحث عن الأرقام المميزة' ?>
    </title>

    <link rel="stylesheet" href="/motamkin/css/search.css">
</head>
<body>

<?php require_once __DIR__ . '/header.php'; ?>

<main class="search-page">

    <section class="search-hero">
        <span class="search-label">المتمكن للأرقام المميزة</span>

        <h1>اعثر على رقمك المميز</h1>

        <p>ابحث عن الرقم الذي يناسبك واستكشف الأرقام المتاحة لدينا</p>

        <form action="<?php echo BASE_URL?>/search.php" method="GET" class="search-form">
            <input
                type="search"
                name="q"
                placeholder="اكتب الرقم الذي تبحث عنه..."
                value="<?= e($query) ?>"
                autocomplete="off"
            >

            <button type="submit">
                <span>بحث</span>
            </button>
        </form>
    </section>

    <section class="results-section">

        <?php if ($query === ''): ?>

            <div class="empty-state">
                <div class="empty-icon">⌕</div>
                <h2>ما الرقم الذي تبحث عنه؟</h2>
                <p>أدخل الأرقام أو جزءاً منها في مربع البحث بالأعلى لنجد لك الرقم المناسب.</p>
            </div>

        <?php elseif (empty($numbers)): ?>

            <div class="empty-state">
                <div class="empty-icon">⌕</div>
                <h2>لم نعثر على نتائج</h2>
                <p>
                    لم نجد أرقاماً تطابق بحثك عن
                    <strong><?= e($query) ?></strong>
                </p>
                <a href="/search" class="reset-search">بحث جديد</a>
            </div>

        <?php else: ?>

            <div class="results-heading">
                <div>
                    <h2>نتائج البحث</h2>
                    <p>الأرقام المطابقة لعبارة:
                        <strong><?= e($query) ?></strong>
                    </p>
                </div>

                <span class="results-count">
                    <?= count($numbers) ?> نتيجة
                </span>
            </div>

            <div class="numbers-grid">

                <?php foreach ($numbers as $number): ?>

                    <article class="number-card">

                        <div class="card-top">
                            <span class="status <?= (int)$number['status'] === 0 ? 'available' : 'sold' ?>">
                                <?= (int)$number['status'] === 0 ? 'متاح' : 'تم البيع' ?>
                            </span>

                            <span class="card-cat <?php echo $number['category'] ?>">
                                <?php 
                                    if($number['category'] == 'economic') {
                                       echo  "إقتصادي";
                                    }else if($number['category'] == 'special') {
                                        echo  "مميز";
                                    }else if($number['category'] == 'elite') {
                                        echo  "النخبة";
                                    }else if($number['category'] == 'vip') {
                                        echo  "كبار الشخصيات";
                                    }else if($number['category'] == 'bundle') {
                                        echo  "الطقم";
                                    }
                                ?>
                            </span>
                        </div>

                        <h3 class="phone-number">
                            <?php if($number['number_two']){ ?>
                                    <?= ($number['number']) ?>
                                    - 
                                    <?= ($number['number_two']) ?>

                            <?php }else {?>
                                   <?= ($number['number']) ?>
                            <?php }?>
                        </h3>

                        <div class="card-bottom">
                            <div class="price">
                                <?= number_format((float)$number['price']) ?>
                                <small>ر.س</small>
                            </div>

                            <a href="<?php echo BASE_URL?>/number.php?id=<?= (int)$number['id'] ?>"
                               class="details-btn">
                                التفاصيل
                                <span>←</span>
                            </a>
                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

</main>

<?php require_once __DIR__ . '/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo BASE_URL ?>/js/main.js"></script>
</body>
</html>
