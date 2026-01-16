<?php
session_start();
$users = json_decode(file_get_contents("users.json"), true);
$posts = json_decode(file_get_contents("posts.json"), true);

$is_logged_in = isset($_SESSION['u']);
$current_user = $is_logged_in ? $_SESSION['u'] : null;

// Admin check
if ($current_user !== 'vee') {
    header("Location: index.php");
    exit;
}

// Handle Admin Actions
if ($_POST) {
    if (isset($_POST['delete_post'])) {
        $post_id = $_POST['post_id'];
        $posts = array_filter($posts, function($p) use ($post_id) {
            return $p['id'] !== $post_id;
        });
        file_put_contents("posts.json", json_encode(array_values($posts), JSON_PRETTY_PRINT));
    }
    if (isset($_POST['delete_user'])) {
        $username = $_POST['username'];
        if ($username !== 'vee') {
            unset($users[$username]);
            file_put_contents("users.json", json_encode($users, JSON_PRETTY_PRINT));
        }
    }
    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>admin - ranni</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-section { background: #fff; border: 1px solid #ddd; padding: 20px; margin-bottom: 20px; }
        .admin-table { width: 100%; border-collapse: collapse; font-size: 12px; }
        .admin-table th, .admin-table td { border: 1px solid #eee; padding: 8px; text-align: left; }
        .admin-table th { background: #f9f9f9; }
        .btn-delete { color: red; cursor: pointer; background: none; border: none; font-size: 12px; padding: 0; }
        .btn-delete:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="container">
    <header>
        <div class="header-content">
            <nav>
                <a href="index.php" class="logo-nav">
                    <img src="logo.png" width="150px">
                </a>
                <a href="index.php">home</a>
                <a href="users_list.php">users</a>
                <a href="https://owo.xo.je">owo</a>
                <a href="help.php">help</a>
                <a href="admin.php">admin</a>
                <?php if($is_logged_in): ?>
                    <a href="logout.php">sign out</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <div class="columns">
        <div class="left">
            <div class="admin-section">
                <h3>manage users</h3>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>username</th>
                            <th>status</th>
                            <th>action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $username => $data): ?>
                        <tr>
                            <td><?= htmlspecialchars($username) ?></td>
                            <td><?= htmlspecialchars($data['status'] ?? 'offline') ?></td>
                            <td>
                                <?php if($username !== 'vee'): ?>
                                <form method="post" onsubmit="return confirm('Delete user?');">
                                    <input type="hidden" name="delete_user" value="1">
                                    <input type="hidden" name="username" value="<?= $username ?>">
                                    <button class="btn-delete">delete</button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="admin-section">
                <h3>manage posts</h3>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>user</th>
                            <th>text</th>
                            <th>action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($posts as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['user']) ?></td>
                            <td style="max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= strip_tags($p['text']) ?></td>
                            <td>
                                <form method="post" onsubmit="return confirm('Delete post?');">
                                    <input type="hidden" name="delete_post" value="1">
                                    <input type="hidden" name="post_id" value="<?= $p['id'] ?>">
                                    <button class="btn-delete">delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="right">
            <div class="sidebar-info">
                <h4>admin panel</h4>
                <p>Welcome, Vee. Use this space to manage the ranni community.</p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
