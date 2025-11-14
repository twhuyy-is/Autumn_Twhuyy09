<?php
require 'db.php';
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET["id"])) {
    die("Thiếu ID công việc!");
}

$id = $_GET["id"];
$user_id = $_SESSION["user_id"];

// Lấy dữ liệu công việc cần sửa
$stmt = $conn->prepare("SELECT * FROM tasks WHERE id = :id AND user_id = :uid");
$stmt->execute(['id' => $id, 'uid' => $user_id]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    die("Không tìm thấy công việc!");
}

// Xử lý cập nhật
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $description = $_POST["description"];
    $due_date = $_POST["due_date"];
    $status = $_POST["status"];

    $stmt = $conn->prepare("UPDATE tasks 
                            SET title = :t, description = :d, due_date = :dd, status = :s 
                            WHERE id = :id AND user_id = :uid");
    $stmt->execute([
        't' => $title,
        'd' => $description,
        'dd' => $due_date,
        's' => $status,
        'id' => $id,
        'uid' => $user_id
    ]);

    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa công việc</title>
	<style>
		{
			margin: 0;
			padding: 0;
			box-sizing: border-box;
			font-family: 'Poppins', sans-serif;
		}

		body {
			height: 100vh;
			display: flex;
			justify-content: center;
			align-items: center;
			/* Gradient pastel xanh dương nhẹ + mint, chuyển động mượt */
			background: linear-gradient(-45deg, #a8c0ff, #d0f4f7, #a0e9fd, #c0f0fc);
			background-size: 400% 400%;
			animation: gradientMove 15s ease infinite;
		}

		/* Container form */
		.container {
			background: #ffffffdd; /* trắng hơi trong suốt */
			padding: 40px 50px;
			border-radius: 15px;
			box-shadow: 0 10px 25px rgba(0,0,0,0.08);
			max-width: 450px;
			width: 100%;
			text-align: center;
			animation: fadeIn 0.6s ease-in-out;
		}


		h2 {
			color: #4e73df;
			margin-bottom: 25px;
		}


		form input[type="text"],
		form textarea,
		form input[type="date"],
		form select {
			width: 100%;
			padding: 12px 15px;
			margin-bottom: 15px;
			border: 1px solid #ccc;
			border-radius: 8px;
			font-size: 15px;
			background-color: #f7f9fc; /* pastel nhẹ */
			transition: 0.3s;
		}

		form input[type="text"]:focus,
		form textarea:focus,
		form input[type="date"]:focus,
		form select:focus {
			border-color: #4e73df;
			outline: none;
			background-color: #fff;
		}

		form textarea {
			resize: vertical;
			min-height: 80px;
		}

		.date-label {
			display: block;
			text-align: left;
			margin-bottom: 5px;
			font-weight: 500;
			color: #4e73df;
			font-size: 14px;
		}

		button[type="submit"] {
			padding: 12px 25px;
			background: #4e73df; 
			color: #fff;
			border: none;
			border-radius: 8px;
			font-size: 16px;
			font-weight: 500;
			cursor: pointer;
			transition: 0.3s;
		}

		button[type="submit"]:hover {
			background: #2e59d9;
		}

		a {
			display: inline-block;
			margin-top: 15px;
			color: #20c997; 
			text-decoration: none;
			font-weight: 500;
			transition: 0.3s;
		}

		a:hover {
			text-decoration: underline;
		}

		/* Animation fadeIn cho container */
		@keyframes fadeIn {
			from {opacity: 0; transform: translateY(-20px);}
			to {opacity: 1; transform: translateY(0);}
		}

		@keyframes gradientMove {
			0% {background-position: 0% 50%;}
			50% {background-position: 100% 50%;}
			100% {background-position: 0% 50%;}
		}

		@media(max-width:500px){
			.container{
				padding: 30px 25px;
			}
			button[type="submit"]{
				width: 100%;
			}
		}
	</style>
</head>

<body>
<div class="container">
    <h2>CHỈNH SỬA CÔNG VIỆC</h2>

    <form method="POST">
        <input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>" required><br>
        <textarea name="description"><?= htmlspecialchars($task['description']) ?></textarea><br>
        <input type="date" name="due_date" value="<?= $task['due_date'] ?>"><br>

        <select name="status">
            <option value="pending" <?= $task['status']=='pending'?'selected':'' ?>>Chưa làm</option>
            <option value="in progress" <?= $task['status']=='in progress'?'selected':'' ?>>Đang làm</option>
            <option value="completed" <?= $task['status']=='completed'?'selected':'' ?>>Hoàn thành</option>
        </select><br>

        <button type="submit">Cập nhật thông tin</button>
    </form>

    <a href="dashboard.php">← Quay lại</a>
</div>
</body>
</html>
