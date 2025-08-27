<?php
session_start();
include "config.php";
include "sec_helpers.php";
if (isset($_POST['but_submit'])) {
    $uname    = trim($_POST['txt_uname'] ?? '');
    $password = $_POST['txt_pwd'] ?? '';

    if ($uname !== '' && $password !== '') {

        // Kiểm tra ML + gửi mail nếu vi phạm
        $cu = guard_input('index.php', 'username', $uname);
        $cp = guard_input('index.php', 'password', $password);

        if (!$cu['ok'] || !$cp['ok']) {
            $why = [];
            if (!$cu['ok']) $why[] = 'username nghi ' . ($cu['label']==1?'SQLi':'XSS');
            if (!$cp['ok']) $why[] = 'password nghi ' . ($cp['label']==1?'SQLi':'XSS');
            $err = "Bị chặn: " . implode(', ', $why) . ".";
        } else {
            $sql = "SELECT id, username, password_hash
                    FROM users
                    WHERE username = '$uname' AND password_hash = '$password'
                    LIMIT 1";
            $result = mysqli_query($con, $sql);
            if ($result === false) {
                $err = "SQL error: " . mysqli_error($con);
            } else {
                $user = mysqli_fetch_assoc($result);
                if ($user) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = (int)$user['id'];
                    $_SESSION['uname']   = $user['username'];
                    header('Location: home.php'); exit;
                } else {
                    $err = "Invalid username or password";
                }
            }
        }
    } else {
        $err = "Please enter username & password";
    }
}
?>
<html>
<head>
    <title>Login</title>
    <link href="style.css" rel="stylesheet" type="text/css">
</head>
<body>
<div class="container">
    <?php if (!empty($err)) echo '<p style="color:red">'.htmlspecialchars($err).'</p>'; ?>
    <form method="post" action="">
        <div class="box" id="div_login">
            <h1>Login</h1>
            <div><input type="text" name="txt_uname" placeholder="Username" required /></div>
            <div><input type="password" name="txt_pwd" placeholder="Password" required /></div>
            <div><input type="submit" value="Submit" name="but_submit" /></div>
        </div>
    </form>
</div>
</body>
</html>
