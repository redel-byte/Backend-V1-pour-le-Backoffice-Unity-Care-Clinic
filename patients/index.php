<?php
session_start();
require_once '../config/db.php';

// Handle form errors from previous submission
$errors = $_SESSION['errors'] ?? [];
$old_data = $_SESSION['old_data'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_data']);

// Get all patients
$sql = "SELECT id, first_name, last_name, gender, phone, email, date_of_birth 
        FROM patients 
        ORDER BY id DESC";
$result = $conn->query($sql);
$patients = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Management</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="../assets/js/patient.js"></script>
    <style>
        .error-message {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        input.error,
        select.error {
            border-color: #dc2626;
            background-color: #fef2f2;
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen">

    <!-- Header -->
    <?php include "../header.php" ?>

    <main class="container mx-auto px-4 py-8">

        <!-- Stats Section -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex items-center">
                    <div class="bg-emerald-100 p-3 rounded-lg">
                        <i class="fas fa-users text-emerald-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Total Patients</p>
                        <p class="text-2xl font-bold"><?php echo count($patients); ?></p>
                    </div>
                    <button type="submit" id="add_patient-btn"
                        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-3 px-4 rounded-lg transition duration-200">
                        Add Patient
                    </button>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->

        <!--Popup Left Column: Add Patient Form -->
        <div id="popup" class="lg:col-span-1 hidden">
            <div class="bg-white rounded-xl shadow-sm border p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-6">Add New Patient</h2>

                <form action="process_patient.php" method="POST" class="space-y-4">
                    <!-- First Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            First Name *
                        </label>
                        <input type="text"
                            name="first_name"
                            value="<?php echo htmlspecialchars($old_data['first_name'] ?? ''); ?>"
                            class="w-full px-3 py-2 border rounded-lg <?php echo isset($errors['first_name']) ? 'error' : ''; ?>"
                            placeholder="John"
                            required>
                        <?php if (isset($errors['first_name'])): ?>
                            <p class="error-message"><?php echo $errors['first_name']; ?></p>
                        <?php endif; ?>
                    </div>
                    <!-- Last Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Last Name *
                        </label>
                        <input type="text"
                            name="last_name"
                            value="<?php echo htmlspecialchars($old_data['last_name'] ?? ''); ?>"
                            class="w-full px-3 py-2 border rounded-lg <?php echo isset($errors['last_name']) ? 'error' : ''; ?>"
                            placeholder="Doe"
                            required>
                        <?php if (isset($errors['last_name'])): ?>
                            <p class="error-message"><?php echo $errors['last_name']; ?></p>
                        <?php endif; ?>
                    </div>
                    <!-- Gender -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Gender *
                        </label>
                        <select name="gender"
                            class="w-full px-3 py-2 border rounded-lg <?php echo isset($errors['gender']) ? 'error' : ''; ?>"
                            required>
                            <option value="">Select Gender</option>
                            <option value="Male" <?php echo ($old_data['gender'] ?? '') == 'Male' ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo ($old_data['gender'] ?? '') == 'Female' ? 'selected' : ''; ?>>Female</option>
                            <option value="chle7" <?php echo ($old_data['gender'] ?? '') == 'chle7' ? 'selected' : ''; ?>>chle7</option>
                        </select>
                        <?php if (isset($errors['gender'])): ?>
                            <p class="error-message"><?php echo $errors['gender']; ?></p>
                        <?php endif; ?>
                    </div>
                    <!-- Phone -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Phone Number *
                        </label>
                        <input type="tel"
                            name="phone"
                            value="<?php echo htmlspecialchars($old_data['phone'] ?? ''); ?>"
                            class="w-full px-3 py-2 border rounded-lg <?php echo isset($errors['phone']) ? 'error' : ''; ?>"
                            placeholder="212612345678"
                            required>
                        <?php if (isset($errors['phone'])): ?>
                            <p class="error-message"><?php echo $errors['phone']; ?></p>
                        <?php endif; ?>
                    </div>
                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Email Address *
                        </label>
                        <input type="email"
                            name="email"
                            value="<?php echo htmlspecialchars($old_data['email'] ?? ''); ?>"
                            class="w-full px-3 py-2 border rounded-lg <?php echo isset($errors['email']) ? 'error' : ''; ?>"
                            placeholder="john@example.com"
                            required>
                        <?php if (isset($errors['email'])): ?>
                            <p class="error-message"><?php echo $errors['email']; ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Date of Birth -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Date of Birth *
                        </label>
                        <input type="date"
                            name="date_of_birth"
                            value="<?php echo htmlspecialchars($old_data['date_of_birth'] ?? ''); ?>"
                            class="w-full px-3 py-2 border rounded-lg <?php echo isset($errors['date_of_birth']) ? 'error' : ''; ?>"
                            required>
                        <?php if (isset($errors['date_of_birth'])): ?>
                            <p class="error-message"><?php echo $errors['date_of_birth']; ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-4">
                        <button type="submit"
                            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-3 px-4 rounded-lg transition duration-200">
                            Add Patient
                        </button>
                    </div>

                </form>
            </div>
        </div>
        <!-- Right Column: Patients List -->
        <div class="lg:col-span-2 grow-1">
            <div class="bg-white rounded-xl shadow-sm border">

                <!-- Table Header -->
                <div class="px-6 py-4 border-b">
                    <h2 class="text-xl font-bold text-gray-800">Patients List</h2>
                    <p class="text-sm text-gray-600 mt-1">Showing all registered patients</p>
                </div>

                <!-- Patients Table -->
                <div class="overflow-x-auto">
                    <?php if (empty($patients)): ?>
                        <div class="text-center py-12">
                            <div class="text-gray-400 mb-4">
                                <i class="fas fa-users text-5xl"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-700 mb-2">No patients yet</h3>
                            <p class="text-gray-500">Add your first patient using the form on the left</p>
                        </div>
                    <?php else: ?>
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gender</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Age</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($patients as $patient):
                                    // Calculate age
                                    $birth_date = new DateTime($patient['date_of_birth']);
                                    $today = new DateTime();
                                    $age = $birth_date->diff($today)->y;
                                ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            #<?php echo $patient['id']; ?>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                <?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?>
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                <?php echo htmlspecialchars($patient['email']); ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    <?php echo $patient['gender'] == 'Male' ? 'bg-blue-100 text-blue-800' : ($patient['gender'] == 'Female' ? 'bg-pink-100 text-pink-800' : 'bg-gray-100 text-gray-800'); ?>">
                                                <?php echo $patient['gender']; ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo htmlspecialchars($patient['phone']); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo $age; ?> years
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <!-- Edit Button -->
                                                <a href="edit_patient.php?id=<?php echo $patient['id']; ?>"
                                                    class="text-blue-600 hover:text-blue-900 inline-flex items-center">
                                                    <i class="fas fa-edit mr-1"></i> Edit
                                                </a>

                                                <!-- Delete Form -->
                                                <form action="delete_patient.php"
                                                    method="POST"
                                                    class="inline"
                                                    onsubmit="return confirm('Are you sure you want to delete this patient?');">
                                                    <input type="hidden" name="id" value="<?php echo $patient['id']; ?>">
                                                    <button type="submit"
                                                        class="text-red-600 hover:text-red-900 inline-flex items-center">
                                                        <i class="fas fa-trash mr-1"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>
    <!-- Replace with your actual Font Awesome kit or use CDN -->

    <!-- Simple JavaScript for message auto-hide -->
    <script>
        // Auto-hide success message after 5 seconds
        setTimeout(function() {
            const message = document.getElementById('message');
            if (message) {
                message.style.transition = 'opacity 0.5s';
                message.style.opacity = '0';
                setTimeout(() => message.remove(), 500);
            }
        }, 5000);

        // Set max date to today for date of birth
        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.querySelector('input[name="date_of_birth"]');
            const today = new Date().toISOString().split('T')[0];
            dateInput.max = today;
        });
    </script>

</body>

</html>