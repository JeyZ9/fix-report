<?php
require_once __DIR__ . '/../model/report.php';
require_once __DIR__ . '/../model/status.php';
require_once __DIR__ . '/../model/device.php';


class ReportController
{
    public function index()
    {
        $report = new Report();
        $reports = $report->all();
        require_once __DIR__ . '/../views/fix-report/index.php';
    }

    public function showReport()
    {
        $report = new Report();
        $reports = $report->all();
        require_once __DIR__ . '/../views/fix-report/adminReport.php';
    }

    public function showUserReport()
    {
        $report = new Report();
        $reports = $report->all();
        require_once __DIR__ . '/../views/fix-report/userReport.php';
    }

    public function create()
    {
        $status = new Status();
        $getAllStatus = $status->all();
        require_once __DIR__ . '/../model/status.php';
    }

    public function store()
    {
        $report = new Report();
        $report->create($_POST);
        header("Location: userReport.php?controller=report&action=index");
    }
    public function changeStatus()
    {
        if (!isset($_GET['id'], $_POST['status_id'])) {
            return;
        }

        $report = new Report();
        $report->updateStatus($_GET['id'], $_POST['status_id']);

        header("Location: adminReport.php?controller=report&action=showReport");
        exit;
    }
}
?>