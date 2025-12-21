<?php
require_once __DIR__ . '/config.php';

// Ensure session started by config.php

if (!empty($_POST)) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username !== '' && $password !== '') {
        try {
            $conn = getDBConnection();
            $stmt = $conn->prepare("SELECT id, username, password_hash FROM users WHERE username = ? OR email = ?");
            $stmt->bind_param('ss', $username, $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows === 1) {
                $user = $result->fetch_assoc();
                $stored = $user['password_hash'] ?? $user['password'] ?? '';
                $passwordOk = false;

                if ($stored) {
                    if (password_verify($password, $stored)) {
                        $passwordOk = true;
                    } else {
                        // Legacy fallback for plaintext passwords
                        if (hash_equals($stored, $password)) {
                            $passwordOk = true;
                        }
                    }
                }

                if ($passwordOk) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    // Redirect to dashboard in project root
                    header('Location: ../dashboard.php');
                    exit();
                }
            }

            // On failure, redirect back to login
            header('Location: index.php');
            exit();
        } catch (Exception $e) {
            // Log or ignore; redirect back to login
            header('Location: index.php');
            exit();
        }
    }
}
?>