<?php include("includes/auth.php"); ?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#313338] text-white">

<div class="flex">

    <!-- Sidebar -->
    <div class="w-64 bg-[#1e1f22] h-screen p-6 flex flex-col justify-between">

        <div>
            <h2 class="text-xl font-bold mb-8">My App</h2>

            <nav class="space-y-3">
                <a href="dashboard.php"
                   class="block p-2 rounded hover:bg-[#2b2d31] transition">
                   Dashboard
                </a>

                <a href="users.php"
                   class="block p-2 rounded hover:bg-[#2b2d31] transition">
                   User List
                </a>
            </nav>
        </div>

        <div>
            <a href="logout.php"
               class="block p-2 rounded bg-[#ED4245] hover:bg-red-600 text-center transition">
               Logout
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-10">
        <h1 class="text-3xl font-bold">
            Welcome, <?= $_SESSION['user']['username']; ?>
        </h1>

        <div class="mt-6 bg-[#2b2d31] p-6 rounded-xl shadow">
            <p class="text-gray-400">
                This is your upgraded Discord-themed dashboard.
            </p>
        </div>
    </div>

</div>

</body>
</html>