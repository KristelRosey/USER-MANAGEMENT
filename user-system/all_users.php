<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if (!((bool)$_SESSION['user']['is_admin'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Users</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(to right, #2c5364, #203a43, #0f2027);
    color: #fff;
}
.sidebar {
    min-width: 200px;
    max-width: 200px;
    background: rgba(0,0,0,0.85);
    min-height: 100vh;
}
.sidebar a {
    color: #fff;
    text-decoration: none;
}
.sidebar a:hover {
    background: #facc15;
    color: #000;
}
.main-content {
    padding: 20px;
}
.table-dark {
    background-color: rgba(255,255,255,0.1);
}
</style>
</head>
<body>
<div class="d-flex">

    <div class="sidebar d-flex flex-column p-3">
        <h4 class="text-warning mb-4">Admin Panel</h4>
        <a href="index.php" class="p-2 mb-2 rounded d-block">Dashboard</a>
        <a href="all_users.php" class="p-2 mb-2 rounded d-block">All Users</a>
        <a href="logout.php" class="p-2 mt-auto rounded d-block bg-danger text-center">Logout</a>
    </div>


    <div class="main-content flex-grow-1">
        <div class="container-fluid">
            <h3 class="mb-3 text-warning">All Registered Users</h3>
            <input id="search" class="form-control mb-3" placeholder="🔍 Search users...">
            <table class="table table-dark table-striped text-center align-middle">
                <thead>
                    <tr>
                        <th>ID</th><th>Username</th><th>Firstname</th><th>Lastname</th><th>Admin</th><th>Date Added</th>
                    </tr>
                </thead>
                <tbody id="usersTable"></tbody>
            </table>
        </div>
    </div>
</div>

<script>
async function loadUsers() {
    const res = await fetch('api.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({action: 'get_users'})
    });
    const data = await res.json();
    if(!data.success){
        Swal.fire({ icon: 'error', text: data.message });
        return;
    }
    const tbody = document.getElementById('usersTable');
    tbody.innerHTML = '';
    data.users.forEach(u => {
        const row = `<tr>
            <td>${u.id}</td>
            <td>${u.username}</td>
            <td>${u.firstname}</td>
            <td>${u.lastname}</td>
            <td>${u.is_admin ? '✅' : '❌'}</td>
            <td>${u.date_added}</td>
        </tr>`;
        tbody.insertAdjacentHTML('beforeend', row);
    });
}
document.getElementById('search').addEventListener('input', e => {
    const term = e.target.value.toLowerCase();
    document.querySelectorAll('#usersTable tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(term) ? '' : 'none';
    });
});
loadUsers();
</script>
</body>
</html>
