<?php
    unset($_SESSION);
    session_start();
    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        header("Location: auth.php");
    }
    include 'connect.php';
    $stmt = $pdo->query("SELECT * FROM users");
    $users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель | Управление пользователями</title>
    <link rel="stylesheet" href="./admin.css">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1 class="admin-title">Управление пользователями</h1>
            <button class="logout-btn">Выйти</button>
        </div>
        
        <table class="users-table">
            <tr><th>ID</th><th>Username</th><th>Email</th><th>Actions</th></tr>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?php echo $u['id']; ?></td>
                    <td><?php echo $u['username']; ?></td>
                    <td><?php echo $u['email']; ?></td>
                    <td>
                        <button class="edit-btn" onclick="editUser(<?php echo $u['id']; ?>)">Edit</button>
                        <button class="delete-btn" onclick="deleteUser(<?php echo $u['id']; ?>)">Delete</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        
        <div class="table-footer">
            <button class="add-user-btn">Добавить пользователя</button>
            <div class="pagination">
                <button class="page-btn active">1</button>
                <button class="page-btn">2</button>
                <button class="page-btn">3</button>
                <button class="page-btn">→</button>
            </div>
        </div>
    </div>
</body>
</html>