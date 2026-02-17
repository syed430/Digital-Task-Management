<?php
session_start();
include "../db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $employee_id = trim($_POST['employee_id']);
    $employee_name = trim($_POST['employee_name']);

    // Fetch employee details based on Employee ID
    $stmt = $conn->prepare("SELECT employee_name FROM employees WHERE employee_id = ?");
    $stmt->bind_param("s", $employee_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (strcasecmp($row['employee_name'], $employee_name) === 0) { // Case-insensitive name check
            $_SESSION['employee_id'] = $employee_id;
            $_SESSION['employee_name'] = $row['employee_name'];

            // Redirect to task list page
            header("Location: task_list.php");
            exit;
        } else {
            $error_message = "❌ Employee Name does not match!";
        }
    } else {
        $error_message = "❌ Employee ID not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<!-- <body class="bg-gray-100 flex flex-col items-center justify-center min-h-screen p-6"> -->
<body class="bg-gradient-to-r from-blue-500 via-purple-600 to-pink-500 bg-cover bg-fixed flex items-center justify-center min-h-screen">


    <!-- Banner Image -->
    <div class="w-full max-w-md">
</div>

    <!-- Login Form -->
    <!-- <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-lg animate-fadeIn"> -->
    <div id="card" class="bg-white bg-opacity-30 backdrop-blur-lg p-8 rounded-xl  shadow-xl w-full max-w-md  text-start animate-fadeIn">

        <h1 class="text-2xl font-bold text-gray-800 text-center mb-6">Employee Login</h1>

        <?php if (!empty($error_message)) { ?>
            <p class="text-red-500 text-center font-semibold mb-4"><?php echo $error_message; ?></p>
        <?php } ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block font-semibold text-gray-700">Employee ID:</label>
                <input type="text" name="employee_id" required 
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
            </div>

            <div>
                <label class="block font-semibold text-gray-700">Employee Name:</label>
                <input type="text" name="employee_name" required 
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
            </div>

            <div class="flex justify-between">
                <button type="submit" class="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-700 transition">
                    Fetch Details
                </button>
                <button type="button" onclick="window.location.href='../index.php'"
                    class="px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-500 transition">
                    Back To Homepage
                </button>
            </div>
        </form>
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
        #card
        {
            margin-right:30%;
        }
    </style>

</body>
</html>
