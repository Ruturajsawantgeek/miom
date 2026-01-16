<?php
session_start();
$users = json_decode(file_get_contents("users.json"), true);
$posts = json_decode(file_get_contents("posts.json"), true);

$is_logged_in = isset($_SESSION['u']);
$current_user = $is_logged_in ? $_SESSION['u'] : null;

// Track posts and votes per user
$user_post_counts = [];
$user_upvotes_received = [];
foreach ($posts as $post) {
    $u = $post['user'];
    $user_post_counts[$u] = ($user_post_counts[$u] ?? 0) + 1;
    $user_upvotes_received[$u] = ($user_upvotes_received[$u] ?? 0) + ($post['upvotes'] ?? 0);
}

function get_status_color($status) {
    switch ($status) {
        case 'online': return '#0a0';
        case 'away': return '#f80';
        case 'dnd': return '#f00';
        default: return '#888';
    }
}

function get_status_text($status) {
    switch ($status) {
        case 'online': return 'online';
        case 'away': return 'away';
        case 'dnd': return 'do not disturb';
        default: return 'offline';
    }
}

function ago($t) {
    if (!$t) return "never";
    $d = time() - $t;
    if ($d < 60) return "$d sec ago";
    if ($d < 3600) return floor($d / 60) . " min ago";
    if ($d < 86400) return floor($d / 3600) . " hr ago";
    return floor($d / 86400) . " days ago";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>users - ranni</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .user-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            gap:5px;
        }
        .user-card {
            background: #fff;
            border: 1px solid #ddd;
            padding: 15px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            position: relative;
        }
        .user-card-header {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .user-card img {
            width: 45px;
            height: 45px;
            border-radius: 5px;
            border: 1px solid #ccc;
            object-fit: cover;
        }
        .user-info { flex: 1; }
        .user-info h3 {
            margin: 0;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            display: inline-block;
        }
        .user-info p {
            margin: 3px 0 0;
            font-size: 11px;
            color: #666;
            font-style: italic;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .user-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            border-top: 1px solid #f0f0f0;
            padding-top: 10px;
            margin-top: auto;
        }
        .stat-item {
            text-align: center;
        }
        .stat-value {
            font-weight: bold;
            font-size: 14px;
            display: block;
        }
        .stat-label {
            font-size: 9px;
            color: #999;
            text-transform: uppercase;
        }
        .user-footer {
            font-size: 9px;
            color: #bbb;
            display: flex;
            justify-content: space-between;
        }
        .status-tag {
            font-size: 9px;
            padding: 1px 4px;
            border-radius: 3px;
            background: #f5f5f5;
            color: #777;
        }
        @media (max-width: 600px) {
            .user-grid { grid-template-columns: 1fr; }
        }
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
                <?php if($current_user === 'vee'): ?>
                    <a href="admin.php">admin</a>
                <?php endif; ?>
                <?php if($is_logged_in): ?>
                    <a href="logout.php">sign out</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <div class="columns">
        <div class="left">
            <h3 class="section-title">all users</h3>
            <div class="user-grid">
                <?php foreach($users as $username => $data): ?>
                <div class="user-card">
                    <div class="user-card-header">
                        <img src="<?= $data['pfp'] ?: ''.$username ?>" alt="<?= htmlspecialchars($username) ?>">
                        <div class="user-info">
                            <h3>
                                <?= htmlspecialchars($username) ?>
                                <span class="status-dot" style="background: <?= get_status_color($data['status'] ?? 'offline') ?>"></span>
                            </h3>
                            <span class="status-tag"><?= get_status_text($data['status'] ?? 'offline') ?></span>
                            <p><?= htmlspecialchars($data['bio'] ?: 'No bio yet.') ?></p>
                        </div>
                    </div>
                    
                    <div class="user-stats">
                        <div class="stat-item">
                            <span class="stat-value"><?= $user_post_counts[$username] ?? 0 ?></span>
                            <span class="stat-label">posts</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-value"><?= $user_upvotes_received[$username] ?? 0 ?></span>
                            <span class="stat-label">upvotes</span>
                        </div>
                    </div>

                    <div class="user-footer">
                        <span>joined: forever ago</span>
                        <span>seen: <?= ago($data['last_seen'] ?? 0) ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="right">
            <div class="sidebar-info">
                <h4>ranni community</h4>
                <p>check out everyone who is part of our community of the internet retards </p>
                <p>Total users: <?= count($users) ?></p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
