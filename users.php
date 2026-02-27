<?php include("includes/auth.php"); ?>
<?php 
// 1. Connect to the database
require("config/database.php"); 

// 2. Fetch users from the database
$result = $conn->query("SELECT id, username, email FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>User List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#313338] text-white p-10">

<h1 class="text-2xl font-bold mb-6">Users</h1>

<div class="bg-[#2b2d31] rounded-xl shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-[#1e1f22]">
            <tr>
                <th class="p-4 text-left">ID</th>
                <th class="p-4 text-left">Username</th>
                <th class="p-4 text-left">Email</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        // 3. Loop through each row in the database result
        while($row = $result->fetch_assoc()): 
        ?>
            <tr class="border-t border-gray-700 hover:bg-[#1e1f22] transition">
                <td class="p-4"><?= $row['id']; ?></td>
                <td class="p-4"><?= $row['username']; ?></td>
                <td class="p-4"><?= $row['email']; ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>