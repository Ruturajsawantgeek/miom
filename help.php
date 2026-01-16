<?php
session_start();
$users = json_decode(file_get_contents("users.json"), true);
$is_logged_in = isset($_SESSION['u']);
$current_user = $is_logged_in ? $_SESSION['u'] : null;
?>
<!DOCTYPE html>
<html>
<head>
    <title>ranni - Help</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .help-section { background: #fff; border: 1px solid #ddd; padding: 20px; margin-bottom: 20px; }
        .help-section h2 { color: #00f; margin-top: 0; }
        .help-list { list-style: none; padding: 0; font-size: 13px; }
        .help-list li { margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #eee; }
        .help-list strong { color: #333; display: block; margin-bottom: 5px; }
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
            <div class="help-section">
                <h2>frequently asked questions</h2>
                <ul class="help-list">
                    <li>
                        <strong>what is ranni?</strong>
                        it's a tiny corner of the internet for you and your friends to share what you're up to.
                    </li>
                    <li>
                        <strong>how do i post?</strong>
                        once you're logged in, use the box on the right of the home page. you can use the rich text editor to add images and links!
                    </li>
                    <li>
                        <strong>what are the statuses?</strong>
                        you can set your status to online, away, dnd (do not disturb), or offline from your profile settings.
                    </li>
                    <li>
                        <strong>can i reply to people?</strong>
                        yes! you can reply to any post or even reply to other people's replies to start a thread.
                    </li>
                </ul>
            </div>
        </div>

        <div class="right">
            <div class="sidebar-info">
                <h4>need more help?</h4>
                <p>if your question isn't answered here, feel free to reach out!</p>
                <p>mail: <span style="color:red; font-weight:bold;">vee@child.pizza</span></p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
