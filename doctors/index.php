<?php
session_start();
require_once '../config/db.php';

// Handle form errors from previous submission
$errors = $_SESSION['errors'] ?? [];
$old_data = $_SESSION['old_data'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_data']);

// Get all doctors with department info
$sql = "SELECT d.id, d.first_name, d.last_name, d.specialty, d.phone, d.email, departments.name 
FROM doctors as d
JOIN departments  ON d.department_id = departments.id
ORDER BY d.id DESC;";
$result = $conn->query($sql);
$doctors = $result->fetch_all(MYSQLI_ASSOC);

// Get all departments for the dropdown
$dept_sql = "SELECT id, name FROM departments ORDER BY name";
$dept_result = $conn->query($dept_sql);
$departments = $dept_result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Management</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- script js fot the dynamique part -->
    <script src="../assets/js/doctor.js" defer></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .error-message {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        input.error,
        select.error,
        textarea.error {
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
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <i class="fas fa-user-md text-blue-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Total Doctors</p>
                        <p class="text-2xl font-bold"><?php echo count($doctors); ?></p>
                    </div>
                </div>
                <button type="submit" id="add_doctor-btn"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition duration-200">
                    Add Doctor
                </button>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 p-5">
            <!--Popup Left Column: Add Doctor Form -->
            <div id="popup" class="lg:col-span-1 hidden">
                <div class="bg-white rounded-xl shadow-sm border p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Add New Doctor</h2>
                    <form action="process_doctor.php" method="POST" class="space-y-4">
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
                                placeholder="Smith"
                                required>
                            <?php if (isset($errors['last_name'])): ?>
                                <p class="error-message"><?php echo $errors['last_name']; ?></p>
                            <?php endif; ?>
                        </div>
                        <!-- Specialization -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Specialization *
                            </label>
                            <input type="text"
                                name="specialization"
                                value="<?php echo htmlspecialchars($old_data['specialization'] ?? ''); ?>"
                                class="w-full px-3 py-2 border rounded-lg <?php echo isset($errors['specialization']) ? 'error' : ''; ?>"
                                placeholder="Cardiology"
                                required>
                            <?php if (isset($errors['specialization'])): ?>
                                <p class="error-message"><?php echo $errors['specialization']; ?></p>
                            <?php endif; ?>
                        </div>
                        <!-- Phone Number -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Phone Number *
                            </label>
                            <input type="tel"
                                name="phone_number"
                                value="<?php echo htmlspecialchars($old_data['phone_number'] ?? ''); ?>"
                                class="w-full px-3 py-2 border rounded-lg <?php echo isset($errors['phone_number']) ? 'error' : ''; ?>"
                                placeholder="212612345678"
                                required>
                            <?php if (isset($errors['phone_number'])): ?>
                                <p class="error-message"><?php echo $errors['phone_number']; ?></p>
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
                                placeholder="john.smith@hospital.com"
                                required>
                            <?php if (isset($errors['email'])): ?>
                                <p class="error-message"><?php echo $errors['email']; ?></p>
                            <?php endif; ?>
                        </div>
                        <!-- Department Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Department
                            </label>
                            <select name="id_departement"
                                class="w-full px-3 py-2 border rounded-lg <?php echo isset($errors['id_departement']) ? 'error' : ''; ?>">
                                <option value="">Select Department</option>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?php echo $dept['id']; ?>"
                                        <?php echo ($old_data['id'] ?? '') == $dept['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($dept['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['id_departement'])): ?>
                                <p class="error-message"><?php echo $errors['id_departement']; ?></p>
                            <?php endif; ?>
                        </div>
                        <!-- Submit Button -->
                        <div class="pt-4">
                            <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition duration-200">
                                Add Doctor
                            </button>
                        </div>

                    </form>
                </div>
            </div>
            <!-- Right Column: Doctors List -->
            <div class="lg:col-span-2 w-full">
                <div class="bg-white rounded-xl shadow-sm border">
                    <!-- Table Header -->
                    <div class="px-6 py-4 border-b">
                        <h2 class="text-xl font-bold text-gray-800">Doctors List</h2>
                        <p class="text-sm text-gray-600 mt-1">Showing all registered doctors</p>
                    </div>
                    <!-- Doctors Table -->
                    <div class="overflow-x-auto">
                        <?php if (empty($doctors)): ?>
                            <div class="text-center py-12">
                                <div class="text-gray-400 mb-4">
                                    <i class="fas fa-user-md text-5xl"></i>
                                </div>
                                <h3 class="text-lg font-medium text-gray-700 mb-2">No doctors yet</h3>
                                <p class="text-gray-500">Add your first doctor using the form on the left</p>
                            </div>
                        <?php else: ?>
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Doctor Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Specialization</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($doctors as $doctor): ?>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                #<?php echo $doctor['id']; ?>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    <?php echo htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']); ?>
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    <?php echo htmlspecialchars($doctor['email']); ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                    <?php echo htmlspecialchars($doctor['specialty']); ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?php echo htmlspecialchars($doctor['phone']); ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?php echo htmlspecialchars($doctor['name'] ?? 'Not assigned'); ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <!-- Edit Button -->
                                                    <a href="edit_doctor.php?id=<?php echo $doctor['id']; ?>"
                                                        class="text-blue-600 hover:text-blue-900 inline-flex items-center">
                                                        <i class="fas fa-edit mr-1"></i> Edit
                                                    </a>
                                                    <!-- Delete Form -->
                                                    <form action="delete_doctor.php"
                                                        method="POST"
                                                        class="inline"
                                                        onsubmit="return confirm('Are you sure you want to delete this doctor?');">
                                                        <input type="hidden" name="doctor_id" value="<?php echo $doctor['id']; ?>">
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
        </div>
    </main>
</body>

</html>