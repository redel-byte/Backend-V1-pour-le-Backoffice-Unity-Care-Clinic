<?php
session_start();
require_once '../config/db.php';

// Get doctor ID from URL
$doctor_id = $_GET['id'] ?? 0;

if (empty($doctor_id) || !is_numeric($doctor_id)) {
    header('Location: index.php');
    exit;
}

// Fetch doctor data
$stmt = $conn->prepare("SELECT * FROM doctors WHERE id = ?");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();
$doctor = $result->fetch_assoc();
$stmt->close();

if (!$doctor) {
    header('Location: index.php');
    exit;
}

// Get all departments for the dropdown
$dept_sql = "SELECT id, name FROM departments ORDER BY name";
$dept_result = $conn->query($dept_sql);
$departments = $dept_result->fetch_all(MYSQLI_ASSOC);

// Handle form errors from previous submission
$errors = $_SESSION['errors'] ?? [];
$old_data = $_SESSION['old_data'] ?? $doctor;
unset($_SESSION['errors'], $_SESSION['old_data']);

// Handle success/error messages
$message = $_SESSION['message'] ?? '';
$message_type = $_SESSION['message_type'] ?? '';
unset($_SESSION['message'], $_SESSION['message_type']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Doctor</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen">
    
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-4">
            <h1 class="text-2xl font-bold text-gray-800">Edit Doctor</h1>
        </div>
    </header>
    
    <main class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto">
            
            <!-- Back Button -->
            <div class="mb-6">
                <a href="index.php" class="inline-flex items-center text-blue-600 hover:text-blue-700">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Doctors
                </a>
            </div>
            
            <!-- Edit Form -->
            <div class="bg-white rounded-xl shadow-sm border p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-6">
                    Edit Doctor: <?php echo htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']); ?>
                </h2>
                
                <form action="update_doctor.php" method="POST" class="space-y-4">
                    <input type="hidden" name="id" value="<?php echo $doctor['id']; ?>">
                    
                    <!-- First Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            First Name *
                        </label>
                        <input type="text" 
                               name="first_name" 
                               value="<?php echo htmlspecialchars($old_data['first_name']); ?>"
                               class="w-full px-3 py-2 border rounded-lg <?php echo isset($errors['first_name']) ? 'border-red-500' : ''; ?>"
                               required>
                        <?php if (isset($errors['first_name'])): ?>
                            <p class="text-red-500 text-sm mt-1"><?php echo $errors['first_name']; ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Last Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Last Name *
                        </label>
                        <input type="text" 
                               name="last_name" 
                               value="<?php echo htmlspecialchars($old_data['last_name']); ?>"
                               class="w-full px-3 py-2 border rounded-lg <?php echo isset($errors['last_name']) ? 'border-red-500' : ''; ?>"
                               required>
                        <?php if (isset($errors['last_name'])): ?>
                            <p class="text-red-500 text-sm mt-1"><?php echo $errors['last_name']; ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Email Address
                        </label>
                        <input type="email" 
                               name="email" 
                               value="<?php echo htmlspecialchars($old_data['email'] ?? ''); ?>"
                               class="w-full px-3 py-2 border rounded-lg <?php echo isset($errors['email']) ? 'border-red-500' : ''; ?>"
                               placeholder="john.smith@hospital.com">
                        <?php if (isset($errors['email'])): ?>
                            <p class="text-red-500 text-sm mt-1"><?php echo $errors['email']; ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Phone -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Phone Number
                        </label>
                        <input type="tel" 
                               name="phone" 
                               value="<?php echo htmlspecialchars($old_data['phone'] ?? ''); ?>"
                               class="w-full px-3 py-2 border rounded-lg <?php echo isset($errors['phone']) ? 'border-red-500' : ''; ?>"
                               placeholder="212612345678">
                        <?php if (isset($errors['phone'])): ?>
                            <p class="text-red-500 text-sm mt-1"><?php echo $errors['phone']; ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Specialty -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Specialty *
                        </label>
                        <input type="text" 
                               name="specialty" 
                               value="<?php echo htmlspecialchars($old_data['specialty']); ?>"
                               class="w-full px-3 py-2 border rounded-lg <?php echo isset($errors['specialty']) ? 'border-red-500' : ''; ?>"
                               required>
                        <?php if (isset($errors['specialty'])): ?>
                            <p class="text-red-500 text-sm mt-1"><?php echo $errors['specialty']; ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Department Selection -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Department *
                        </label>
                        <select name="department_id" 
                                class="w-full px-3 py-2 border rounded-lg <?php echo isset($errors['department_id']) ? 'border-red-500' : ''; ?>"
                                required>
                            <option value="">Select Department</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?php echo $dept['id']; ?>"
                                    <?php echo ($old_data['department_id'] ?? '') == $dept['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($dept['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['department_id'])): ?>
                            <p class="text-red-500 text-sm mt-1"><?php echo $errors['department_id']; ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Buttons -->
                    <div class="pt-6 flex space-x-3">
                        <button type="submit" 
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition duration-200">
                            Update Doctor
                        </button>
                        <a href="index.php" 
                           class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-3 px-4 rounded-lg text-center transition duration-200">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
            
            <!-- Success/Error Message -->
            <?php if ($message): ?>
                <div id="message" class="mt-6 bg-white border-l-4 
                    <?php echo $message_type == 'success' ? 'border-green-500' : 'border-red-500'; ?> 
                    shadow rounded-r-lg p-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <?php if ($message_type == 'success'): ?>
                                <i class="fas fa-check-circle text-green-500"></i>
                            <?php else: ?>
                                <i class="fas fa-exclamation-circle text-red-500"></i>
                            <?php endif; ?>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-800">
                                <?php echo htmlspecialchars($message); ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
        </div>
    </main>
    
</body>
</html>