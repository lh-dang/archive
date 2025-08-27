<?php
session_start();
include "config.php";
include "sec_helpers.php";

if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$user_id  = (int)$_SESSION['user_id'];
$username = $_SESSION['uname'] ?? 'User';
$notice = "";

/* Logout */
if (isset($_POST['but_logout'])) { session_destroy(); header('Location: index.php'); exit; }

/* Thêm todo */
if (!empty($_POST['new_task']) && trim($_POST['new_task']) !== '') {
    $task = trim($_POST['new_task']);

    $chk = guard_input('home.php', 'new_task', $task); // kiểm tra + gửi mail nếu label 1/2
    if (!$chk['ok']) {
        $notice = ($chk['label']==1 ? "Nội dung giống SQLi" : "Nội dung giống XSS") . ", đã chặn.";
    } else {
        $sql = "INSERT INTO todos (user_id, task) VALUES ($user_id, '$task')";
        $ok  = mysqli_query($con, $sql);
        if ($ok === false) $notice = "SQL error: " . mysqli_error($con);
    }
}

/* Xóa todo */
if (isset($_GET['del'])) {
    $id = (int)$_GET['del'];
    $sql = "DELETE FROM todos WHERE id = $id AND user_id = $user_id";
    mysqli_query($con, $sql);
}

/* Tìm kiếm */
if (!empty($_POST['search_task']) && trim($_POST['search_task']) !== '') {
    $keyword = trim($_POST['search_task']);

    $chk = guard_input('home.php', 'search_task', $keyword);
    if (!$chk['ok']) {
        $notice = "Từ khoá nghi " . ($chk['label']==1?'SQLi':'XSS') . ", đã chặn.";
        $search_sql = "SELECT * FROM todos WHERE user_id = $user_id ORDER BY id DESC";
    } else {
        $search_sql = "SELECT * FROM todos WHERE user_id = $user_id AND task LIKE '%$keyword%' ORDER BY id DESC";
    }
    $result = mysqli_query($con, $search_sql);
} else {
    $result = mysqli_query($con, "SELECT * FROM todos WHERE user_id = $user_id ORDER BY id DESC");
}
?>
<html>
<head>
    <title>Todo List</title>
    <link href="style2.css" rel="stylesheet" type="text/css">
</head>
<body>
<div class="container">
    <div class="box">
        <h1>Homepage</h1>
        <p>Xin chào, <strong><?php echo htmlspecialchars($username); ?></strong> 👋</p>
        <?php if (!empty($notice)) { ?>
            <p style="color:#d33;font-weight:600;"><?php echo htmlspecialchars($notice); ?></p>
        <?php } ?>

        <form method='post' action="">
            <input type="submit" value="Logout" name="but_logout">
        </form>

        <h3>Thêm công việc</h3>
        <form method="post">
            <input type="text" name="new_task" placeholder="Nhập công việc...">
            <button type="submit">Thêm</button>
        </form>

        <h3>Tìm kiếm công việc</h3>
        <form method="post">
            <input type="text" name="search_task" placeholder="Nhập từ khoá...">
            <button type="submit">Tìm</button>
        </form>

        <h3>Danh sách công việc</h3>
        <ul class="todo-list">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <li>
                    <span><?php echo $row['task']; ?></span>
                    <a href="?del=<?php echo (int)$row['id']; ?>">❌</a>
                </li>
            <?php } ?>
        </ul>
    </div>
</div>
</body>
</html>
