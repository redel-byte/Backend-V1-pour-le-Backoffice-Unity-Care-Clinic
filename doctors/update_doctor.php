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

// Get doctor ID
$doctor_id = $_POST['id'] ?? 0;

if (empty($doctor_id) || !is_numeric($doctor_id)) {
    $_SESSION['message'] = 'Invalid doctor ID';
    $_SESSION['message_type'] = 'error';
    header('Location: index.php');
    exit;
}

// Initialize errors array
$errors = [];
$old_data = $_POST;

// Validate and sanitize inputs
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$specialty = trim($_POST['specialty'] ?? '');
$department_id = $_POST['department_id'] ?? '';

// Validation (same as process_doctor.php)
if (empty($first_name)) $errors['first_name'] = 'First name is required';
elseif (!preg_match('/^[a-zA-Z\s]{2,100}$/', $first_name)) $errors['first_name'] = 'First name must be 2-100 letters only';

if (empty($last_name)) $errors['last_name'] = 'Last name is required';
elseif (!preg_match('/^[a-zA-Z\s]{2,100}$/', $last_name)) $errors['last_name'] = 'Last name must be 2-100 letters only';

if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Invalid email address';
}

if (!empty($phone) && !preg_match('/^[0-9\s\-\+\(\)]{10,50}$/', $phone)) {
    $errors['phone'] = 'Invalid phone number format';
}

if (empty($specialty)) $errors['specialty'] = 'Specialty is required';
elseif (strlen($specialty) < 2 || strlen($specialty) > 150) {
    $errors['specialty'] = 'Specialty must be 2-150 characters';
}

if (empty($department_id) || !is_numeric($department_id)) {
    $errors['department_id'] = 'Please select a valid department';
} else {
    $check_dept = $conn->prepare("SELECT id FROM departments WHERE id = ?");
    $check_dept->bind_param("i", $department_id);
    $check_dept->execute();
    $check_dept->store_result();
    
    if ($check_dept->num_rows == 0) {
        $errors['department_id'] = 'Selected department does not exist';
    }
    $check_dept->close();
}

// Check if email already exists (excluding current doctor)
if (!empty($email) && !isset($errors['email'])) {
    $check_email = $conn->prepare("SELECT id FROM doctors WHERE email = ? AND id != ?");
    $check_email->bind_param("si", $email, $doctor_id);
    $check_email->execute();
    $check_email->store_result();
    
    if ($check_email->num_rows > 0) {
        $errors['email'] = 'Email already exists';
    }
    $check_email->close();
}

// Check if phone already exists (excluding current doctor)
if (!empty($phone) && !isset($errors['phone'])) {
    $check_phone = $conn->prepare("SELECT id FROM doctors WHERE phone = ? AND id != ?");
    $check_phone->bind_param("si", $phone, $doctor_id);
    $check_phone->execute();
    $check_phone->store_result();
    
    if ($check_phone->num_rows > 0) {
        $errors['phone'] = 'Phone number already exists';
    }
    $check_phone->close();
}

// If there are errors, redirect back
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old_data'] = $old_data;
    header("Location: edit_doctor.php?id=$doctor_id");
    exit;
}

// Set current timestamp for updated_at
$updated_time = date('Y-m-d H:i:s');

// Update doctor
try {
    $stmt = $conn->prepare("UPDATE doctors 
                            SET first_name = ?, last_name = ?, email = ?, phone = ?, 
                                specialty = ?, department_id = ?, updated_at = ? 
                            WHERE id = ?");
    
    // Ensure department_id and doctor_id are proper integers
    $department_id = is_numeric($department_id) ? intval($department_id) : 0;
    $doctor_id = is_numeric($doctor_id) ? intval($doctor_id) : 0;

    $stmt->bind_param("sssssisi", 
        $first_name, 
        $last_name, 
        $email, 
        $phone, 
        $specialty, 
        $department_id, 
        $updated_time, 
        $doctor_id
    );
    
    if ($stmt->execute()) {
        $_SESSION['message'] = 'Doctor updated successfully!';
        $_SESSION['message_type'] = 'success';
        header('Location: index.php');
    } else {
        throw new Exception("Database error: " . $stmt->error);
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    $_SESSION['message'] = 'Error updating doctor: ' . $e->getMessage();
    $_SESSION['message_type'] = 'error';
    header("Location: edit_doctor.php?id=$doctor_id");
}

exit;