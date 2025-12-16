<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบแจ้งซ่อมอุปกรณ์</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
    <div class="container">
        <h1>ระบบแจ้งซ่อมอุปกรณ์</h1>
    </div>
    <div class="container">
    <?php
    if (isset($content))
        echo $content;
    ?>
    </div>

    <footer class="bg-light text-center py-3 mt-4">
        &copy; 2025 ระบบแจ้งซ่อมอุปกรณ์
    </footer>

</body>
</html>