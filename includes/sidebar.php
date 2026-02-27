<div class="w-64 bg-[#1e1f22] p-6 hidden md:flex flex-col justify-between">

    <div>
        <h2 class="text-xl font-bold mb-8">My App</h2>

        <nav class="space-y-2">
            <a href="dashboard.php"
               class="block p-2 rounded transition 
               <?= $page == 'dashboard' ? 'bg-[#2b2d31]' : 'hover:bg-[#2b2d31]' ?>">
               Dashboard
            </a>

            <a href="users.php"
               class="block p-2 rounded transition 
               <?= $page == 'users' ? 'bg-[#2b2d31]' : 'hover:bg-[#2b2d31]' ?>">
               User List
            </a>
        </nav>
    </div>

    <a href="logout.php"
       class="block p-2 rounded bg-[#ED4245] hover:bg-red-600 text-center transition">
       Logout
    </a>
</div>