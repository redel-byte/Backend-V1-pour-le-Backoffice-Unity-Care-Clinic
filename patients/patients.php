<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Handle POST request (API endpoint)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    header("Content-Type: application/json");
    include '../config/db.php';
    
    $data = json_decode(file_get_contents("php://input"), true);
    if (!$data) {
        echo json_encode(["success" => false, "message" => "No data provided"]);
        exit;
    }
    
    // Validate required fields exist
    $required_fields = ["firstName", "lastName", "gender", "phone", "email", "dateOfBirth"];
    foreach ($required_fields as $field) {
        if (!isset($data[$field]) || empty(trim($data[$field]))) {
            echo json_encode(["success" => false, "message" => ucfirst($field) . " is required"]);
            exit;
        }
    }
    
    // Sanitize inputs
    $first_name = htmlspecialchars(trim($data["firstName"]));
    $last_name = htmlspecialchars(trim($data["lastName"]));
    $gender = in_array($data["gender"], ["Male", "Female", "Other"]) ? $data["gender"] : "Other";
    $phone = preg_replace('/[^0-9]/', '', $data["phone"]);
    $email = filter_var(trim($data["email"]), FILTER_SANITIZE_EMAIL);
    $date_of_birth = $data["dateOfBirth"];
    
    // Validation rules
    $nameRegex = "/^[a-zA-Z\s]{2,50}$/";
    $emailRegex = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
    $phoneRegex = "/^[0-9]{10,15}$/";
    
    // Validate first name
    if (!preg_match($nameRegex, $first_name)) {
        echo json_encode(["success" => false, "message" => "First name must be 2-50 letters only"]);
        exit;
    }
    
    // Validate last name
    if (!preg_match($nameRegex, $last_name)) {
        echo json_encode(["success" => false, "message" => "Last name must be 2-50 letters only"]);
        exit;
    }
    
    // Validate email
    if (!preg_match($emailRegex, $email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["success" => false, "message" => "Invalid email address"]);
        exit;
    }
    
    // Validate phone
    if (!preg_match($phoneRegex, $phone)) {
        echo json_encode(["success" => false, "message" => "Invalid phone number"]);
        exit;
    }
    
    // Validate date of birth
    if (!strtotime($date_of_birth) || strtotime($date_of_birth) > time()) {
        echo json_encode(["success" => false, "message" => "Invalid date of birth"]);
        exit;
    }
    
    // Insert data to database
    $sql = "INSERT INTO patients (first_name, last_name, gender, phone, email, date_of_birth) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        error_log("Prepare failed: " . $conn->error);
        echo json_encode(["success" => false, "message" => "Database error"]);
        exit;
    }
    
    $stmt->bind_param("ssssss", 
        $first_name,
        $last_name,
        $gender,
        $phone,
        $email,
        $date_of_birth
    );
    
    if ($stmt->execute()) {
        $patient_id = $stmt->insert_id;
        echo json_encode([
            "success" => true,
            "message" => "Patient added successfully",
            "patient_id" => $patient_id
        ]);
    } else {
        error_log("Execute failed: " . $stmt->error);
        echo json_encode(["success" => false, "message" => "Failed to add patient"]);
    }
    
    $stmt->close();
    $conn->close();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Profile</title>
    
    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="../assets/js/patient.js" defer></script>
</head>

<body class="bg-slate-100 min-h-screen p-6">
    <?php 
    include "../header.php";
    include "../config/db.php";
    
    $patient_query = "SELECT COUNT(*) as total FROM `patients`";
    $patient_result = mysqli_query($conn, $patient_query);
    $total_patient = mysqli_fetch_assoc($patient_result);
    ?>
    
    <!-- Add Patient Button -->
    <div class="mb-4">
        <button type="button" class="bg-emerald-600 text-white px-4 py-2 rounded-lg shadow hover:bg-emerald-700 transition" id="add_patient-btn">
            + Add Patient
        </button>
        <span class="ml-4 text-gray-600">Total Patients: <?= $total_patient['total'] ?? 0 ?></span>
    </div>
    
    <!-- Patients Table -->
    <div class="overflow-auto rounded-lg border border-gray-200 shadow-sm bg-white">
        <table class="min-w-full border-collapse text-sm text-gray-700">
            <thead class="sticky top-0 bg-emerald-600 text-white uppercase text-xs font-semibold">
                <tr>
                    <th class="px-6 py-3 text-center">ID</th>
                    <th class="px-6 py-3 text-left">First Name</th>
                    <th class="px-6 py-3 text-left">Last Name</th>
                    <th class="px-6 py-3 text-center">Gender</th>
                    <th class="px-6 py-3 text-center">Phone</th>
                    <th class="px-6 py-3 text-left">Email</th>
                    <th class="px-6 py-3 text-center">Age</th>
                    <th class="px-6 py-3 text-center">Actions</th>
                </tr>
            </thead>
            
            <tbody id="patient_table" class="divide-y divide-gray-200">
                <?php
                $patients_query = "SELECT id, first_name, last_name, gender, phone, email, date_of_birth FROM patients ORDER BY id DESC";
                $patients_result = mysqli_query($conn, $patients_query);
                
                while ($row = mysqli_fetch_assoc($patients_result)) {
                    $birth_date = new DateTime($row['date_of_birth']);
                    $today = new DateTime('today');
                    $age = $birth_date->diff($today)->y;
                ?>
                    <tr class="hover:bg-emerald-50 transition">
                        <td class="px-6 py-4 text-center font-medium text-gray-900"><?= $row['id'] ?></td>
                        <td class="px-6 py-4"><?= htmlspecialchars($row['first_name']) ?></td>
                        <td class="px-6 py-4"><?= htmlspecialchars($row['last_name']) ?></td>
                        <td class="px-6 py-4 text-center capitalize"><?= $row['gender'] ?></td>
                        <td class="px-6 py-4 text-center"><?= htmlspecialchars($row['phone']) ?></td>
                        <td class="px-6 py-4"><?= htmlspecialchars($row['email']) ?></td>
                        <td class="px-6 py-4 text-center font-semibold"><?= $age ?></td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="edit_patient.php?id=<?= $row['id'] ?>" 
                                   class="inline-flex items-center px-3 py-1.5 text-xs font-semibold text-blue-700 bg-blue-100 rounded-md hover:bg-blue-200 transition">
                                    ✏️ Edit
                                </a>
                                <form action="delete_patient.php" method="POST" 
                                      onsubmit="return confirm('Are you sure you want to delete this patient?');">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <button type="submit" 
                                            class="inline-flex items-center px-3 py-1.5 text-xs font-semibold text-red-700 bg-red-100 rounded-md hover:bg-red-200 transition">
                                        🗑 Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    
    <!-- Add Patient Modal -->
    <div id="popup" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-2xl max-h-[90vh] overflow-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold">Add New Patient</h2>
                    <button type="button" class="text-2xl font-bold hover:text-gray-700" id="remove-form">×</button>
                </div>
                
                <form id="add-patient-form">
                    <div class="grid md:grid-cols-2 gap-4">
                        <!-- First Name -->
                        <div>
                            <label for="first_name" class="block font-medium mb-1">First Name *</label>
                            <input id="first_name" name="firstName" type="text" placeholder="e.g., John" 
                                   class="w-full p-2 border rounded-md" required>
                            <span class="first_name-error text-red-500 text-sm"></span>
                        </div>
                        
                        <!-- Last Name -->
                        <div>
                            <label for="last_name" class="block font-medium mb-1">Last Name *</label>
                            <input id="last_name" name="lastName" type="text" placeholder="e.g., Doe" 
                                   class="w-full p-2 border rounded-md" required>
                            <span class="last_name-error text-red-500 text-sm"></span>
                        </div>
                    </div>
                    
                    <!-- Gender -->
                    <div class="mt-4">
                        <label for="gender" class="block font-medium mb-1">Gender *</label>
                        <select id="gender" name="gender" class="w-full p-2 border rounded-md" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <!-- Phone -->
                    <div class="mt-4">
                        <label for="phone" class="block font-medium mb-1">Phone *</label>
                        <input id="phone" name="phone" type="tel" placeholder="e.g., 212612345678" 
                               class="w-full p-2 border rounded-md" required>
                        <span class="phone-error text-red-500 text-sm"></span>
                    </div>
                    
                    <!-- Email -->
                    <div class="mt-4">
                        <label for="email" class="block font-medium mb-1">Email *</label>
                        <input id="email" name="email" type="email" placeholder="example@domain.com" 
                               class="w-full p-2 border rounded-md" required>
                        <span class="email-error text-red-500 text-sm"></span>
                    </div>
                    
                    <!-- Date of Birth -->
                    <div class="mt-4">
                        <label for="date_of_birth" class="block font-medium mb-1">Date of Birth *</label>
                        <input id="date_of_birth" name="dateOfBirth" type="date" 
                               class="w-full p-2 border rounded-md" required>
                        <span class="date_of_birth-error text-red-500 text-sm"></span>
                    </div>
                    
                    <!-- Buttons -->
                    <div class="mt-6 flex justify-end space-x-2">
                        <button type="button" id="cancel-patient" 
                                class="px-4 py-2 border rounded-md text-gray-700 hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" id="save-patient" 
                                class="px-4 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700">
                            Save Patient
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <?php include "../footer.php"; ?>
    
    </body>
</html>