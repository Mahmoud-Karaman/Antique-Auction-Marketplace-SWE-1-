<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Admin.php';

class AdminController extends Controller
{
    public function index(): void
    {
        $this->dashboard();
    }

    public function dashboard(): void
    {
        $adminModel = new Admin();
        $stats = $adminModel->getDashboardStats();

        require __DIR__ . '/../views/Admin/admin-dashboard.php';
    }

    public function curatorApprovals(): void
    {
        $adminModel = new Admin();
        $curators = $adminModel->listPendingCurators();

        require __DIR__ . '/../views/Admin/curator-approvals.php';
    }

    public function pendingItems(): void
    {
        $adminModel = new Admin();
        $items = $adminModel->listPendingItems();

        require __DIR__ . '/../views/Admin/pending-items.php';
    }

    public function liveWallItems(): void
    {
        $adminModel = new Admin();
        $items = $adminModel->listApprovedItems();

        require __DIR__ . '/../views/Admin/live-wall-items.php';
    }

    public function allUsers(): void
    {
        $adminModel = new Admin();
        $users =$adminModel->listAllCollectors();

        require __DIR__ . '/../views/Admin/all-users.php';
    }
}