
<?php

require_once __DIR__ . '/connect.php';

// استقبال ID الرقم
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// التحقق من صحة ID
if (!$id || $id < 1) {
    http_response_code(404);
    exit('الرقم غير موجود');
}

// جلب بيانات الرقم
$stmt = $con->prepare("
    SELECT *
    FROM numbers
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);
$number = $stmt->fetch(PDO::FETCH_ASSOC);

// التحقق من وجود الرقم
if (!$number) {
    http_response_code(404);
    exit('الرقم غير موجود');
}

// تجهيز البيانات
$phoneNumber = htmlspecialchars($number['number'], ENT_QUOTES, 'UTF-8');
$phoneNumbertwo = htmlspecialchars($number['number_two'], ENT_QUOTES, 'UTF-8');

$price = number_format((float) $number['price']);

$isAvailable = (int) $number['status'] === 0;

$statusText = $isAvailable ? 'متاح للبيع' : 'تم البيع';

$statusClass = $isAvailable ? 'available' : 'sold';

// بيانات SEO
$pageTitle = "الرقم {$phoneNumber} | المتمكن";
$pageDescription = "تعرف على تفاصيل الرقم {$phoneNumber} وسعره وحالة توفره لدى المتمكن.";
require_once __DIR__ . '/header.php';

?>

    <main class="number-details-container">

        <div class="number-details-card">

            <div class="number-status <?= $statusClass ?>">
                <?= $statusText ?>
            </div>

            <span class="number-label">الرقم المميز</span>

            <div class="number-value">
                <?php if($phoneNumbertwo) {?>
                        <?= $phoneNumber ?>
                        <span>-</span>
                        <?= $phoneNumbertwo ?> 
                <?php }else { ?>
                    <h1>
                        <?= $phoneNumber ?>
                    </h1>
                <?php }?>
            </div>

            <div class="number-price">

                <span>السعر</span>

                <strong>
                    <?= $price ?> ريال
                </strong>

            </div>

            <div class="number-info">

                <div>
                    <span>حالة الرقم</span>
                    <strong><?= $statusText ?></strong>
                </div>

                <div>
                    <span>الفئة</span>
                    <span class="number-card <?php echo $number['category'] ?>">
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

            </div>

            <?php if ($isAvailable): ?>

                <a href="https://wa.link/jm23mv"
                   class="contact-button"
                   target="_blank"
                   rel="noopener noreferrer">

                    تواصل لشراء الرقم

                </a>

            <?php else: ?>

                <div class="sold-message">
                    عذراً، هذا الرقم تم بيعه.
                </div>

            <?php endif; ?>

        </div>

    </main>

    <?php require_once __DIR__ . '/footer.php'; ?>
    <script src="js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
