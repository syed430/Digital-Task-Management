<?php
session_start();
include "../db.php"; // Database connection file

// Check if employee is logged in
if (!isset($_SESSION['employee_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch tasks assigned to the employee
$employee_id = $_SESSION['employee_id'];
$stmt = $conn->prepare("SELECT id, task_name, task_description, creation_date, due_date, status FROM tasks WHERE employee_id = ?");
$stmt->bind_param("s", $employee_id);
$stmt->execute();
$result = $stmt->get_result();

$tasks = [];
while ($task_row = $result->fetch_assoc()) {
    $tasks[] = $task_row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Tasks</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex flex-col items-center justify-center min-h-screen p-6">

    <div class="w-full max-w-4xl bg-white p-8 rounded-xl shadow-lg animate-fadeIn">
        <h1 class="text-3xl font-bold text-gray-800 text-center mb-6">
            Welcome, <?php echo htmlspecialchars($_SESSION['employee_name']); ?>
        </h1>

        <h2 class="text-xl font-semibold text-gray-600 text-center mb-4">Your Tasks</h2>

        <?php if (count($tasks) > 0) { ?>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border rounded-lg shadow-md">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="px-4 py-2 text-left">Task Name</th>
                            <th class="px-4 py-2 text-left">Description</th>
                            <th class="px-4 py-2 text-left">Creation Date</th>
                            <th class="px-4 py-2 text-left">Due Date</th>
                            <th class="px-4 py-2 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tasks as $task) { ?>
                            <tr class="border-t hover:bg-gray-100">
                                <td class="px-4 py-2"><?php echo htmlspecialchars($task['task_name']); ?></td>
                                <td class="px-4 py-2"><?php echo htmlspecialchars($task['task_description']); ?></td>
                                  <td class="px-4 py-2"><?php echo htmlspecialchars($task['creation_date']); ?></td>
                                <td class="px-4 py-2"><?php echo htmlspecialchars($task['due_date']); ?></td>
                                <td class="px-4 py-2">
                                <span class="px-3 py-1 rounded-lg text-white text-sm font-semibold
                                    <?php 
                                        if ($task['status'] == '') echo 'bg-green-500';
                                        $status = trim($task['status']); // Remove any extra whitespace
                                        if ($status == 'Completed') {
                                            echo 'bg-green-500';
                                        } elseif ($status == 'pending') {
                                            echo 'bg-gray-500';
                                        } elseif ($status == 'Canceled') {
                                            echo 'bg-red-500';
                                        } elseif ($status == 'In Progress') {
                                            echo 'bg-yellow-500';
                                        } else {
                                            echo 'bg-orange-500'; // Add a default class for unexpected status
                                        }
                                    ?>">
                                    <?php echo htmlspecialchars($task['status']); ?>
                                <!-- </span>
                                    <span class="px-3 py-1 rounded-lg text-sm font-semibold <?php echo $status_colors[$status] ?? 'bg-gray-500'; ?>">
                                        <?php echo ucfirst($task['status']); ?>
                                    </span> -->
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } else { ?>
            <p class="text-gray-600 text-center mt-4">No tasks assigned to you at the moment.</p>
        <?php } ?>

        <div class="flex justify-center mt-6">
            <button onclick="window.location.href='logout.php'"
                class="px-6 py-2 bg-red-500 text-white rounded-lg hover:bg-red-700 transition">
                Logout
            </button>
        </div>
    </div>

    <script>
        function fadeInAnimation() {
            document.querySelector('.animate-fadeIn').style.opacity = 0;
            setTimeout(() => {
                document.querySelector('.animate-fadeIn').style.opacity = 1;
                document.querySelector('.animate-fadeIn').style.transform = "translateY(0)";
            }, 200);
        }

        window.onload = fadeInAnimation;
    </script>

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
