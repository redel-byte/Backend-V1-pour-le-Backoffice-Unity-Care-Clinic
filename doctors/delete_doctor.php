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

// Get doctor ID (accept legacy or current field names)
$doctor_id = $_POST['doctor_id'] ?? ($_POST['id'] ?? 0);

if (empty($doctor_id) || !is_numeric($doctor_id)) {
    $_SESSION['message'] = 'Invalid doctor ID';
    $_SESSION['message_type'] = 'error';
    header('Location: index.php');
    exit;
}

// Check if doctor exists and has patients (only if the doctor_patient table exists)
$check_has_patients = false;
$patient_count = 0;

$check_sql = "SELECT COUNT(*) as patient_count FROM doctor_patient WHERE doctor_id = ?";
$check_stmt = $conn->prepare($check_sql);
if ($check_stmt) {
    $check_stmt->bind_param("i", $doctor_id);
    if ($check_stmt->execute()) {
        // Prefer get_result if available, otherwise bind_result
        if (method_exists($check_stmt, 'get_result')) {
            $check_result = $check_stmt->get_result();
            $check_data = $check_result->fetch_assoc();
            $patient_count = intval($check_data['patient_count'] ?? 0);
        } else {
            $check_stmt->bind_result($patient_count);
            $check_stmt->fetch();
            $patient_count = intval($patient_count);
        }
        $check_has_patients = ($patient_count > 0);
    }
    $check_stmt->close();
} else {
    // If the table doesn't exist or prepare failed, skip patient check and proceed with deletion
    // (This keeps behavior tolerant of different DB schemas.)
    $check_has_patients = false;
}

if ($check_has_patients) {
    $_SESSION['message'] = 'Cannot delete doctor: Doctor has assigned patients. Please reassign patients first.';
    $_SESSION['message_type'] = 'error';
    header('Location: index.php');
    exit;
}

// Delete doctor
try {
    $stmt = $conn->prepare("DELETE FROM doctors WHERE id = ?");
    if ($stmt === false) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }

    $stmt->bind_param("i", $doctor_id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $_SESSION['message'] = 'Doctor deleted successfully!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Doctor not found';
            $_SESSION['message_type'] = 'error';
        }
    } else {
        throw new Exception("Execute failed: " . $stmt->error);
    }

    $stmt->close();
    
} catch (Exception $e) {
    $_SESSION['message'] = 'Error deleting doctor: ' . $e->getMessage();
    $_SESSION['message_type'] = 'error';
}

// Redirect back to index
header('Location: index.php');
exit;