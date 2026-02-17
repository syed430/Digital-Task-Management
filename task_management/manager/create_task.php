<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include "../db.php";

// Check login
if (!isset($_SESSION['manager_id'])) {
    header("Location: login.php");
    exit;
}

$success = "";
$error = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $employee = !empty($_POST['employee']) ? $_POST['employee'] : NULL;
    $creation_date = $_POST['creation_date'];
    $due_date = $_POST['due_date'];
    $status = $_POST['status'];

    // Validation
    if ($due_date < $creation_date) {
        $error = "Due date cannot be earlier than creation date.";
    } else {

        $stmt = $conn->prepare("INSERT INTO tasks 
            (task_name, task_description, employee_id, creation_date, due_date, status) 
            VALUES (?, ?, ?, ?, ?, ?)");

        if (!$stmt) {
            die("Prepare Error: " . $conn->error);
        }

        $stmt->bind_param(
            "ssssss",
            $title,
            $description,
            $employee,
            $creation_date,
            $due_date,
            $status
        );

        if ($stmt->execute()) {
            header("Location: task_list.php");
            exit;
        } else {
            $error = "Execute Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

// Fetch employees
$employee_query = "SELECT employee_id, employee_name FROM employees";
$employees = $conn->query($employee_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Task</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-500 via-purple-600 to-pink-500 flex items-center justify-center min-h-screen">

<div class="bg-white bg-opacity-30 backdrop-blur-lg p-8 rounded-xl shadow-xl w-full max-w-lg animate-fadeIn">

    <h1 class="text-2xl font-bold text-gray-800 text-center mb-6">
        Create New Task
    </h1>

    <?php if ($error): ?>
        <div class="bg-red-500 text-white p-3 rounded mb-4">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">

        <!-- Title -->
        <div>
            <label class="block font-semibold text-gray-700">Task Title:</label>
            <input type="text" name="title" required
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Description -->
        <div>
            <label class="block font-semibold text-gray-700">Task Description:</label>
            <textarea name="description" required
                      class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
        </div>

        <!-- Employee -->
        <div>
            <label class="block font-semibold text-gray-700">Assign Employee:</label>
            <select name="employee"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 text-black">
                <option value="">None</option>
                <?php while ($row = $employees->fetch_assoc()) { ?>
                    <option value="<?php echo htmlspecialchars($row['employee_id']); ?>">
                        <?php echo htmlspecialchars($row['employee_name']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <!-- Dates -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold text-gray-700">Creation Date:</label>
                <input type="date" name="creation_date" required
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block font-semibold text-gray-700">Due Date:</label>
                <input type="date" name="due_date" required
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <!-- Status -->
        <div>
            <label class="block font-semibold text-gray-700">Status:</label>
            <select name="status"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 text-black">
                <option value="In Progress">In Progress</option>
                <option value="Pending">Pending</option>
            </select>
        </div>

        <!-- Buttons -->
        <div class="flex justify-between">
            <button type="submit"
                    class="px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-700">
                Create Task
            </button>

            <button type="button"
                    onclick="window.location.href='task_list.php'"
                    class="px-6 py-2 bg-red-500 text-white rounded-lg hover:bg-red-700">
                Back
            </button>
        </div>
    </form>
</div>

<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn {
    animation: fadeIn 0.8s ease-in-out;
}
</style>

</body>
</html>