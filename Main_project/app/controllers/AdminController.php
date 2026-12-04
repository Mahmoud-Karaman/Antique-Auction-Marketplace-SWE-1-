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

    public function approveCurator(): void
    {
        $adminModel = new Admin();
        $this->runAjaxAction(
            fn(string $id): bool => $adminModel->approveCurator($id),
            'Curator approved.'
        );
    }

    public function rejectCurator(): void
    {
        $adminModel = new Admin();
        $this->runAjaxAction(
            fn(string $id): bool => $adminModel->rejectCurator($id),
            'Curator rejected and removed.'
        );
    }

    public function pendingItems(): void
    {
        $adminModel = new Admin();
        $items = $adminModel->listPendingItems();

        require __DIR__ . '/../views/Admin/pending-items.php';
    }

    public function approveItem(): void
    {
        $adminModel = new Admin();
        $this->runAjaxAction(
            fn(string $id): bool => $adminModel->approveItem($id),
            'Item approved and published.'
        );
    }

    public function rejectItem(): void
    {
        $adminModel = new Admin();
        $this->runAjaxAction(
            fn(string $id): bool => $adminModel->rejectItem($id),
            'Pending item rejected and removed.'
        );
    }

    public function liveWallItems(): void
    {
        $adminModel = new Admin();
        $items = $adminModel->listApprovedItems();

        require __DIR__ . '/../views/Admin/live-wall-items.php';
    }

    public function removeItem(): void
    {
        $adminModel = new Admin();
        $this->runAjaxAction(
            fn(string $id): bool => $adminModel->removeItem($id),
            'Item removed from the live wall.'
        );
    }

    public function allUsers(): void
    {
        $adminModel = new Admin();
        $users =$adminModel->listAllCollectors();

        require __DIR__ . '/../views/Admin/all-users.php';
    }

    private function runAjaxAction(callable $action, string $successMessage): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->sendJsonResponse(405, [
                'success' => false,
                'message' => 'This action requires a POST request.',
            ]);
        }

        if (!isset($_POST['id']) || !is_string($_POST['id']) || trim($_POST['id']) === '') {
            $this->sendJsonResponse(400, [
                'success' => false,
                'message' => 'A valid record ID is required.',
            ]);
        }

        try {
            if (!$action(trim($_POST['id']))) {
                $this->sendJsonResponse(409, [
                    'success' => false,
                    'message' => 'The record was not found or is no longer in the expected status.',
                ]);
            }
        } catch (mysqli_sql_exception $error) {
            error_log('Admin action failed: ' . $error->getMessage());
            $this->sendJsonResponse(500, [
                'success' => false,
                'message' => 'The action could not be completed because of a database error.',
            ]);
        }

        $this->sendJsonResponse(200, [
            'success' => true,
            'message' => $successMessage,
        ]);
    }

    private function sendJsonResponse(int $status, array $response): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($response);
        exit;
    }
}