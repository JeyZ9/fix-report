<?php
ob_start();

// $reports = [[
//     "id" => 1,
//     "name" => "wisarut",
//     "type" => "device",
//     "description" => "test",
//     "status" => "Pending"
// ]];

?>

<div class="">
    <h1>รายงานการแจ้งซ่อมทั้งหมด</h1>
</div>

<div class="row row-cols-1 row-cols-md-3 g-4">
    <?php foreach ($reports as $index => $act): ?>
        <div class="col">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between">
                    <span>รายการที่ <?= $index + 1 ?></span>
                    <span class="badge 
                        <?= $act['status'] === 'Pending' ? 'bg-warning text-dark' : 'bg-success' ?>">
                        <?= htmlspecialchars($act['status']) ?>
                    </span>
                </div>

                <div class="card-body">
                    <h5 class="card-title mb-2">
                        <?= htmlspecialchars($act['name']) ?>
                    </h5>

                    <p class="mb-1">
                        <i class="bi bi-cpu"></i>
                        <strong>ประเภท:</strong>
                        <?= htmlspecialchars($act['type']) ?>
                    </p>

                    <p class="text-muted small">
                        <?= htmlspecialchars($act['description']) ?>
                    </p>
                </div>

                <div class="card-footer bg-light text-end">
                    <a href="index.php?controller=activities&action=edit&id=<?= $act['id'] ?>"
                        class="btn btn-sm btn-outline-warning">
                        <i class="bi bi-pencil-square"></i> แก้ไข
                    </a>
                    <a href="index.php?controller=activities&action=delete&id=<?= $act['id'] ?>"
                        class="btn btn-sm btn-outline-danger" onclick="return confirm('คุณแน่ใจว่าจะลบรายการนี้?')">
                        <i class="bi bi-trash"></i> ลบ
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>