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

// Initialize errors array
$errors = [];
$old_data = $_POST;

// Validate and sanitize inputs
// Accept both current and legacy form field names for compatibility
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? ($_POST['phone_number'] ?? ''));
$specialty = trim($_POST['specialty'] ?? ($_POST['specialization'] ?? ''));
$department_id = $_POST['department_id'] ?? ($_POST['id_departement'] ?? '');

// Validate First Name
if (empty($first_name)) {
    $errors['first_name'] = 'First name is required';
} elseif (!preg_match('/^[a-zA-Z\s]{2,100}$/', $first_name)) {
    $errors['first_name'] = 'First name must be 2-100 letters only';
}

// Validate Last Name
if (empty($last_name)) {
    $errors['last_name'] = 'Last name is required';
} elseif (!preg_match('/^[a-zA-Z\s]{2,100}$/', $last_name)) {
    $errors['last_name'] = 'Last name must be 2-100 letters only';
}

// Validate Email (optional but must be valid if provided)
if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Invalid email address';
}

// Validate Phone (optional but must be valid format if provided)
if (!empty($phone) && !preg_match('/^[0-9\s\-\+\(\)]{10,50}$/', $phone)) {
    $errors['phone'] = 'Invalid phone number format';
}

// Validate Specialty
if (empty($specialty)) {
    $errors['specialty'] = 'Specialty is required';
} elseif (strlen($specialty) < 2 || strlen($specialty) > 150) {
    $errors['specialty'] = 'Specialty must be 2-150 characters';
}

// Validate Department
if (empty($department_id) || !is_numeric($department_id)) {
    $errors['department_id'] = 'Please select a valid department';
} else {
    // Check if department exists
    $check_dept = $conn->prepare("SELECT id FROM departments WHERE id = ?");
    $check_dept->bind_param("i", $department_id);
    $check_dept->execute();
    $check_dept->store_result();
    
    if ($check_dept->num_rows == 0) {
        $errors['department_id'] = 'Selected department does not exist';
    }
    $check_dept->close();
}

// Check if email already exists (only if email is provided)
if (!empty($email) && !isset($errors['email'])) {
    $check_email = $conn->prepare("SELECT id FROM doctors WHERE email = ?");
    $check_email->bind_param("s", $email);
    $check_email->execute();
    $check_email->store_result();
    
    if ($check_email->num_rows > 0) {
        $errors['email'] = 'Email already exists';
    }
    $check_email->close();
}

// Check if phone already exists (only if phone is provided)
if (!empty($phone) && !isset($errors['phone'])) {
    $check_phone = $conn->prepare("SELECT id FROM doctors WHERE phone = ?");
    $check_phone->bind_param("s", $phone);
    $check_phone->execute();
    $check_phone->store_result();
    
    if ($check_phone->num_rows > 0) {
        $errors['phone'] = 'Phone number already exists';
    }
    $check_phone->close();
}

// If there are errors, redirect back with error messages
if (!empty($errors)) {
    // Keep compatibility with legacy form field keys used in the UI
    if (isset($errors['specialty']) && !isset($errors['specialization'])) {
        $errors['specialization'] = $errors['specialty'];
    }
    if (isset($errors['phone']) && !isset($errors['phone_number'])) {
        $errors['phone_number'] = $errors['phone'];
    }
    if (isset($errors['department_id']) && !isset($errors['id_departement'])) {
        $errors['id_departement'] = $errors['department_id'];
    }

    $_SESSION['errors'] = $errors;
    $_SESSION['old_data'] = $old_data;
    header('Location: index.php');
    exit;
}

// Set current timestamp
$current_time = date('Y-m-d H:i:s');

// All validation passed, insert into database
try {
    $stmt = $conn->prepare("INSERT INTO doctors (first_name, last_name, email, phone, specialty, department_id, created_at, updated_at) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    if ($stmt === false) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }

    // ensure department id is integer
    $department_id = is_numeric($department_id) ? intval($department_id) : 0;

    $stmt->bind_param("sssssiss", 
        $first_name, 
        $last_name, 
        $email, 
        $phone, 
        $specialty, 
        $department_id, 
        $current_time, 
        $current_time
    );

    if ($stmt->execute()) {
        $_SESSION['message'] = 'Doctor added successfully!';
        $_SESSION['message_type'] = 'success';
    } else {
        throw new Exception("Execute failed: " . $stmt->error);
    }

    $stmt->close();
    
} catch (Exception $e) {
    $_SESSION['message'] = 'Error adding doctor: ' . $e->getMessage();
    $_SESSION['message_type'] = 'error';
}

// Redirect back to index
header('Location: index.php');