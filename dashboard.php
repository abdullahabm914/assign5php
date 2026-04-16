<?php
session_start();

// Agar session exist nahi karta → wapas login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 flex items-center justify-center h-screen">

<div class="bg-white p-10 rounded-xl shadow-lg text-center">

    <h1 class="text-3xl font-bold text-green-600">
        Welcome back, Admin!
    </h1>

    <p class="mt-4 text-gray-600">
        You are successfully logged in using PHP Session.
    </p>

    <a href="logout.php" class="inline-block mt-6 bg-red-500 text-white px-4 py-2 rounded">
        Logout
    </a>

</div>

</body>
</html>