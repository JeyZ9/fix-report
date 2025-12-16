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

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="mb-3">
            <input type="text" id="search" class="form-control" placeholder="Search...">
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead class="table-primary text-uppercase">
                    <tr>
                        <th>ลำดับ</th>
                        <th>ชื่อ</th>
                        <th>ประเภทอุปกรณ์</th>
                        <th>รายละเอียด</th>
                        <th>สถานะ</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="activityTable">
                    <?php foreach ($reports as $index => $act): ?>
                        <tr>
                            <td>
                                <?= $index + 1 ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($act['name']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($act['type']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($act['description']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($act['status']) ?>
                            </td>
                            <td>
                                <a href="index.php?controller=report&action=updateStatus&id=<?= $act['id'] ?>"
                                    class="btn btn-sm btn-outline-warning me-1" title="แก้ไข">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="index.php?controller=report&action=delete&id=<?= $act['id'] ?>"
                                    class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('คุณแน่ใจว่าจะลบกิจกรรมนี้?')" title="ลบ">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>