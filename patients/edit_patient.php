<?php
session_start();
require_once '../config/db.php';

// Get patient ID from URL
$id = $_GET['id'] ?? 0;

if (empty($id) || !is_numeric($id)) {
    header('Location: index.php');
    exit;
}

// Fetch patient data
$stmt = $conn->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$patient = $result->fetch_assoc();
$stmt->close();

if (!$patient) {
    header('Location: index.php');
    exit;
}

// Handle form errors from previous submission
$errors = $_SESSION['errors'] ?? [];
$old_data = $_SESSION['old_data'] ?? $patient;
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
    <title>Edit Patient</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 min-h-screen">

    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-4">
            <h1 class="text-2xl font-bold text-gray-800">Edit Patient</h1>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto">

            <!-- Back Button -->
            <div class="mb-6">
                <a href="index.php" class="inline-flex items-center text-emerald-600 hover:text-emerald-700">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Patients
                </a>
            </div>

            <!-- Edit Form -->
            <div class="bg-white rounded-xl shadow-sm border p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-6">
                    Edit Patient: <?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?>
                </h2>

                <form action="update_patient.php" method="POST" class="space-y-4">
                    <input type="hidden" name="id" value="<?php echo $patient['id']; ?>">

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

                    <!-- Gender -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Gender *
                        </label>
                        <select name="gender"
                            class="w-full px-3 py-2 border rounded-lg <?php echo isset($errors['gender']) ? 'border-red-500' : ''; ?>"
                            required>
                            <option value="">Select Gender</option>
                            <option value="Male" <?php echo ($old_data['gender'] ?? '') == 'Male' ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo ($old_data['gender'] ?? '') == 'Female' ? 'selected' : ''; ?>>Female</option>
                            <option value="chle7" <?php echo ($old_data['gender'] ?? '') == 'chle7' ? 'selected' : ''; ?>>chle7</option>
                        </select>
                        <?php if (isset($errors['gender'])): ?>
                            <p class="text-red-500 text-sm mt-1"><?php echo $errors['gender']; ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Phone Number *
                        </label>
                        <input type="tel"
                            name="phone"
                            value="<?php echo htmlspecialchars($old_data['phone']); ?>"
                            class="w-full px-3 py-2 border rounded-lg <?php echo isset($errors['phone']) ? 'border-red-500' : ''; ?>"
                            required>
                        <?php if (isset($errors['phone'])): ?>
                            <p class="text-red-500 text-sm mt-1"><?php echo $errors['phone']; ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Email Address *
                        </label>
                        <input type="email"
                            name="email"
                            value="<?php echo htmlspecialchars($old_data['email']); ?>"
                            class="w-full px-3 py-2 border rounded-lg <?php echo isset($errors['email']) ? 'border-red-500' : ''; ?>"
                            required>
                        <?php if (isset($errors['email'])): ?>
                            <p class="text-red-500 text-sm mt-1"><?php echo $errors['email']; ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Date of Birth -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Date of Birth *
                        </label>
                        <input type="date"
                            name="date_of_birth"
                            value="<?php echo htmlspecialchars($old_data['date_of_birth']); ?>"
                            class="w-full px-3 py-2 border rounded-lg <?php echo isset($errors['date_of_birth']) ? 'border-red-500' : ''; ?>"
                            required>
                        <?php if (isset($errors['date_of_birth'])): ?>
                            <p class="text-red-500 text-sm mt-1"><?php echo $errors['date_of_birth']; ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Buttons -->
                    <div class="pt-6 flex space-x-3">
                        <button type="submit"
                            class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-3 px-4 rounded-lg transition duration-200">
                            Update Patient
                        </button>
                        <a href="index.php"
                            class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-3 px-4 rounded-lg text-center transition duration-200">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>

    <script>
        // Set max date to today for date of birth
        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.querySelector('input[name="date_of_birth"]');
            const today = new Date().toISOString().split('T')[0];
            dateInput.max = today;
        });
    </script>

</body>

</html>