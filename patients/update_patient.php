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

// Initialize errors array
$errors = [];
$old_data = $_POST;

// Validate and sanitize inputs
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$gender = trim($_POST['gender'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$date_of_birth = trim($_POST['date_of_birth'] ?? '');

// Validation (same as process_patient.php)
if (empty($first_name)) $errors['first_name'] = 'First name is required';
elseif (!preg_match('/^[a-zA-Z\s]{2,50}$/', $first_name)) $errors['first_name'] = 'First name must be 2-50 letters only';

if (empty($last_name)) $errors['last_name'] = 'Last name is required';
elseif (!preg_match('/^[a-zA-Z\s]{2,50}$/', $last_name)) $errors['last_name'] = 'Last name must be 2-50 letters only';

if (empty($gender) || !in_array($gender, ['Male', 'Female', 'chle7'])) {
    $errors['gender'] = 'Please select a valid gender';
}

if (empty($phone)) $errors['phone'] = 'Phone number is required';
elseif (!preg_match('/^[0-9]{10,15}$/', $phone)) $errors['phone'] = 'Phone number must be 10-15 digits';

if (empty($email)) $errors['email'] = 'Email is required';
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Invalid email address';

if (empty($date_of_birth)) $errors['date_of_birth'] = 'Date of birth is required';
elseif (strtotime($date_of_birth) === false || strtotime($date_of_birth) > time()) {
    $errors['date_of_birth'] = 'Invalid date of birth';
}

// Check if email already exists (excluding current patient)
if (!isset($errors['email'])) {
    $check_email = $conn->prepare("SELECT id FROM patients WHERE email = ? AND id != ?");
    $check_email->bind_param("si", $email, $id);
    $check_email->execute();
    $check_email->store_result();
    
    if ($check_email->num_rows > 0) {
        $errors['email'] = 'Email already exists';
    }
    $check_email->close();
}

// If there are errors, redirect back
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old_data'] = $old_data;
    header("Location: edit_patient.php?id=$id");
    exit;
}

// Update patient
try {
    $stmt = $conn->prepare("UPDATE patients 
                            SET first_name = ?, last_name = ?, gender = ?, 
                                phone = ?, email = ?, date_of_birth = ? 
                            WHERE id = ?");
    
    $stmt->bind_param("ssssssi", $first_name, $last_name, $gender, $phone, $email, $date_of_birth, $id);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = 'Patient updated successfully!';
        $_SESSION['message_type'] = 'success';
        header('Location: index.php');
    } else {
        throw new Exception("Database error: " . $stmt->error);
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    $_SESSION['message'] = 'Error updating patient: ' . $e->getMessage();
    $_SESSION['message_type'] = 'error';
    header("Location: edit_patient.php?id=$id");
}

exit;