<?php
/**
 * File: Model/UserModel.php
 * Purpose: Shared user-related database operations for the `users` table.
 */

require_once __DIR__ . '/Database.php';

class UserModel {
    private $conn;

    public function __construct($conn = null) {
        if ($conn !== null) {
            $this->conn = $conn;
        } else {
            $db = new Database();
            $this->conn = $db->getConnection();
        }
    }

    /**
     * Find a user by email address (used for loginduplicate checks).
     */
    public function getUserByEmail($email) {
        $sql = 'SELECT user_idfull_nameemailphonepasswordroleaccount_statusaddresscreated_atupdated_at
                FROM users
                WHERE email = ?
                LIMIT 1';

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('s'$email);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    /**
     * Find a user by user_id (password excluded for safety).
     */
    public function getUserById($userId) {
        $sql = 'SELECT user_idfull_nameemailphoneroleaccount_statusaddresscreated_atupdated_at
                FROM users
                WHERE user_id = ?
                LIMIT 1';

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i'$userId);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    /**
     * Create a new user account with a hashed password.
     * Returns the new user_id on successor false on failure.
     */
    public function createUser($fullName$email$phone$hashedPassword$role$address = null) {
        $sql = 'INSERT INTO users (full_nameemailphonepasswordroleaccount_statusaddress)
                VALUES (?????\'Active\'?)';

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ssssss'$fullName$email$phone$hashedPassword$role$address);

        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }

        return false;
    }

    /**
     * Update basic profile fields for a user.
     */
    public function updateProfile($userId$fullName$phone$address) {
        $sql = 'UPDATE users
                SET full_name = ?phone = ?address = ?
                WHERE user_id = ?';

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('sssi'$fullName$phone$address$userId);

        return $stmt->execute();
    }
}
