<?php

require_once __DIR__ . '/../models/StaffModel.php';

class StaffController
{
    private StaffModel $model;

    public function __construct()
    {
        $this->model = new StaffModel();
    }

    public function login(): void
    {
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if ($this->model->checkLogin($username, $password)) {
                $_SESSION['logged_in'] = true;
                header('Location: index.php?page=dashboard');
                exit;
            } else {
                $message = 'Please enter a valid username and password.';
            }
        }

        require __DIR__ . '/../views/login.php';
    }

    public function register(): void
    {
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if ($name !== '' && $username !== '' && $email !== '' && $password !== '') {
                $this->model->registerStaff($name, $username, $email, $password);
                $message = 'Registration successful! You can now log in.';
            } else {
                $message = 'All fields are required.';
            }
        }

        require __DIR__ . '/../views/register.php';
    }

    public function dashboard(): void
    {
        $this->requireLogin();
        $counts = $this->model->getOrderCounts();
        $user = $this->model->getStaffUser();
        require __DIR__ . '/../views/dashboard.php';
    }

    public function orders(): void
    {
        $this->requireLogin();
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $orderId = $_POST['order_id'] ?? '';
            $status = $_POST['status'] ?? 'Pending';
            $this->model->updateOrderStatus($orderId, $status);
            $message = "Order {$orderId} updated to {$status}.";
        }

        $orders = $this->model->getOrders();
        require __DIR__ . '/../views/orders.php';
    }

    public function notes(): void
    {
        $this->requireLogin();
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $orderId = $_POST['order_id'] ?? '';
            $note = trim($_POST['note'] ?? '');
            $this->model->updateOrderNote($orderId, $note);
            $message = "Note saved for {$orderId}.";
        }

        $orders = $this->model->getOrders();
        require __DIR__ . '/../views/notes.php';
    }

    public function delivery(): void
    {
        $this->requireLogin();
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $orderId = $_POST['order_id'] ?? '';
            $address = trim($_POST['address'] ?? '');
            $courier = trim($_POST['courier'] ?? '');
            $this->model->updateOrderDelivery($orderId, $address, $courier);
            $message = "Delivery updated for {$orderId}.";
        }

        $orders = $this->model->getOrders();
        require __DIR__ . '/../views/delivery.php';
    }

    public function completed(): void
    {
        $this->requireLogin();
        $completedOrders = $this->model->getCompletedOrders();
        require __DIR__ . '/../views/completed.php';
    }

    public function profile(): void
    {
        $this->requireLogin();
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $this->model->updateProfile($name, $email, $phone);
            $message = 'Profile updated successfully.';
        }

        $user = $this->model->getStaffUser();
        require __DIR__ . '/../views/profile.php';
    }

    public function logout(): void
    {
        $_SESSION['logged_in'] = false;
        header('Location: index.php?page=login');
        exit;
    }

    private function requireLogin(): void
    {
        if (empty($_SESSION['logged_in'])) {
            header('Location: index.php?page=login');
            exit;
        }
    }
}
