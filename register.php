<?php
session_start();
require("config/database.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hashedPassword);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Email already exists.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#313338] flex items-center justify-center h-screen text-white">

<div class="bg-[#2b2d31] w-96 p-8 rounded-xl shadow-2xl">

    <h2 class="text-2xl font-bold mb-2 text-center">Create an account</h2>
    <p class="text-gray-400 text-sm text-center mb-6">
        Join the community!
    </p>

    <?php if($error): ?>
        <div class="bg-[#ED4245]/20 text-[#ED4245] p-3 rounded mb-4 text-sm">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">

        <div>
            <label class="text-xs text-gray-400 uppercase">Username</label>
            <input type="text" name="username"
                class="w-full mt-1 p-3 rounded bg-[#1e1f22] focus:outline-none focus:ring-2 focus:ring-[#5865F2] transition">
        </div>

        <div>
            <label class="text-xs text-gray-400 uppercase">Email</label>
            <input type="email" name="email"
                class="w-full mt-1 p-3 rounded bg-[#1e1f22] focus:outline-none focus:ring-2 focus:ring-[#5865F2] transition">
        </div>

        <div>
            <label class="text-xs text-gray-400 uppercase">Password</label>
            <input type="password" name="password"
                class="w-full mt-1 p-3 rounded bg-[#1e1f22] focus:outline-none focus:ring-2 focus:ring-[#5865F2] transition">
        </div>

        <button
            class="w-full bg-[#5865F2] hover:bg-[#4752C4] p-3 rounded font-semibold transition duration-200">
            Register
        </button>

    </form>

    <p class="text-sm text-center mt-6 text-gray-400">
        Already have an account?
        <a href="index.php" class="text-[#5865F2] hover:underline">Login</a>
    </p>

</div>

</body>
</html>