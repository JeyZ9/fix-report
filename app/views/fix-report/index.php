<?php
ob_start();
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
    <h2 class="mb-0">เเจ้งซ่อมอุปกรณ์</h2>
</div>

<div class="container d-flex gap-3">
    <a class="col p-2 bg-light text-center" style="text-decoration: none;" href="index.php?controller=report&action=showUserReport">
        <p class="text-dark">
            แจ้งซ่อม
        </p>
    </a>
    <a class="col p-2 bg-light text-center" style="text-decoration: none;" href="index.php?controller=report&action=showReport">
        <p class="text-dark">
            ผู้ดูแลระบบ
        </p>
    </a>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>