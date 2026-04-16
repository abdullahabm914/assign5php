<?php
session_start();

// Agar already logged in hai to direct dashboard
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

// Form submit check
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "1234") {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Foodpanda Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded-xl shadow-lg w-96">

    <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>

    <?php if ($error != "") { ?>
        <p class="text-red-500 text-center mb-4"><?php echo $error; ?></p>
    <?php } ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username"
            class="w-full p-2 mb-3 border rounded">

        <input type="password" name="password" placeholder="Password"
            class="w-full p-2 mb-3 border rounded">

        <button class="w-full bg-green-500 text-white p-2 rounded hover:bg-green-600">
            Login
        </button>
    </form>

</div>

</body>
</html>