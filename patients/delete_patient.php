<?php
session_start();
require_once '../config/db.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['message'] = 'Invalid request method';
    $_SESSION['message_type'] = 'error';
    header('Location: index.php');
    exit;
}

// Get patient ID
$id = $_POST['id'] ?? 0;

if (empty($id) || !is_numeric($id)) {
    $_SESSION['message'] = 'Invalid patient ID';
    $_SESSION['message_type'] = 'error';
    header('Location: index.php');
    exit;
}

// Delete patient
try {
    $stmt = $conn->prepare("DELETE FROM patients WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $_SESSION['message'] = 'Patient deleted successfully!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Patient not found';
            $_SESSION['message_type'] = 'error';
        }
    } else {
        throw new Exception("Database error: " . $stmt->error);
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    $_SESSION['message'] = 'Error deleting patient: ' . $e->getMessage();
    $_SESSION['message_type'] = 'error';
}

// Redirect back to index
header('Location: index.php');
exit;