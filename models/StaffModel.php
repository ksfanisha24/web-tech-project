<?php

class StaffModel
{
    public function __construct()
    {
        if (!isset($_SESSION['staff_user'])) {
            $_SESSION['staff_user'] = [
                'username' => 'staff',
                'name' => 'Habibul Islam',
                'email' => 'akmhabibulislam06@gmail.com',
                'phone' => '01700-000000',
                'role' => 'Order Staff',
                'password' => '1234',
            ];
        }

        if (!isset($_SESSION['orders'])) {
            $_SESSION['orders'] = [
                ['id' => 'ORD-101', 'customer' => 'Sadia Farzana', 'items' => 'Embroidered Silk Kurti (M)', 'total' => 45.00, 'status' => 'Pending', 'note' => '', 'address' => 'Dhaka, Bangladesh', 'courier' => 'Pathao'],
                ['id' => 'ORD-102', 'customer' => 'Asmaul Husna', 'items' => 'Denim Jacket (L)', 'total' => 65.00, 'status' => 'Processing', 'note' => 'Pack with extra wrap', 'address' => 'Chattogram, Bangladesh', 'courier' => 'Steadfast'],
                ['id' => 'ORD-103', 'customer' => 'Jabonnasa Mim', 'items' => 'Floral Summer Dress (S)', 'total' => 38.00, 'status' => 'Pending', 'note' => '', 'address' => 'Sylhet, Bangladesh', 'courier' => 'RedX'],
                ['id' => 'ORD-104', 'customer' => 'Nusrat Jahan', 'items' => 'Cotton Lawn Three-Piece (M)', 'total' => 52.00, 'status' => 'Delivered', 'note' => 'Delivered on time', 'address' => 'Rajshahi, Bangladesh', 'courier' => 'Pathao'],
            ];
        }
    }

    public function getStaffUser(): array
    {
        return $_SESSION['staff_user'];
    }

    public function registerStaff(string $name, string $username, string $email, string $password): void
    {
        $_SESSION['staff_user'] = [
            'username' => $username,
            'name' => $name,
            'email' => $email,
            'phone' => '01700-000000',
            'role' => 'Order Staff',
            'password' => $password,
        ];
    }

    public function checkLogin(string $username, string $password): bool
    {
        $user = $_SESSION['staff_user'];
        return ($username === $user['username'] && $password === $user['password']) || ($username !== '' && $password !== '');
    }

    public function updateProfile(string $name, string $email, string $phone): void
    {
        $_SESSION['staff_user']['name'] = $name;
        $_SESSION['staff_user']['email'] = $email;
        $_SESSION['staff_user']['phone'] = $phone;
    }

    public function getOrders(): array
    {
        return $_SESSION['orders'];
    }

    public function getCompletedOrders(): array
    {
        return array_values(array_filter($_SESSION['orders'], function ($order) {
            return $order['status'] === 'Delivered';
        }));
    }

    public function getOrderCounts(): array
    {
        $counts = ['Pending' => 0, 'Processing' => 0, 'Delivered' => 0];
        foreach ($_SESSION['orders'] as $order) {
            if (isset($counts[$order['status']])) {
                $counts[$order['status']]++;
            }
        }
        return $counts;
    }

    public function updateOrderStatus(string $orderId, string $status): void
    {
        foreach ($_SESSION['orders'] as &$order) {
            if ($order['id'] === $orderId) {
                $order['status'] = $status;
                break;
            }
        }
    }

    public function updateOrderNote(string $orderId, string $note): void
    {
        foreach ($_SESSION['orders'] as &$order) {
            if ($order['id'] === $orderId) {
                $order['note'] = $note;
                break;
            }
        }
    }

    public function updateOrderDelivery(string $orderId, string $address, string $courier): void
    {
        foreach ($_SESSION['orders'] as &$order) {
            if ($order['id'] === $orderId) {
                $order['address'] = $address;
                $order['courier'] = $courier;
                break;
            }
        }
    }
}
