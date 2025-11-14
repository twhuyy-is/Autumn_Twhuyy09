<?php
require 'db.php';
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $due_date = $_POST["due_date"];
    $status = $_POST["status"];
    $user_id = $_SESSION["user_id"];

    $stmt = $conn->prepare("INSERT INTO tasks (user_id, title, description, due_date, status) 
                            VALUES (:u, :t, :d, :dd, :s)");
    $stmt->execute([
        'u' => $user_id,
        't' => $title,
        'd' => $description,
        'dd' => $due_date,
        's' => $status
    ]);
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm công việc</title>
	<style>
		body {
		margin: 0;
		font-family: 'Poppins', sans-serif;
		background: linear-gradient(135deg, #a2d9ff, #c3f0ff);
		height: 100vh;
		display: flex;
		justify-content: center;
		align-items: center;
		}

		.wrapper {
			display: flex;
			width: 80%;
			max-width: 900px;
			height: 500px;
			background: white;
			border-radius: 20px;
			overflow: hidden;
			box-shadow: 0 4px 15px rgba(0,0,0,0.2);
		}

		/* Bên trái: GIF */
		.left-side {
			flex: 1;
			background-color: #d8f3ff;
			display: flex;
			justify-content: center;
			align-items: center;
		}

		.left-side .gif-image {
			width: 75%;
			height: auto;
			border-radius: 15px;
		}

		/* Bên phải: Form */
		.right-side {
			flex: 1;
			background-color: #f7fbff;
			display: flex;
			justify-content: center;
			align-items: center;
		}

		.container {
			width: 75%;
			text-align: left; 
		}

		h2 {
			color: #3b7ddd;
			text-align: center;
			margin-bottom: 15px;
			font-size: 22px;
		}

		label {
			display: block;
			margin-top: 10px;
			margin-bottom: 4px;
			font-weight: 500;
			color: #333;
			font-size: 14px;
		}

		input, textarea, select {
			width: 100%;
			padding: 8px;
			margin-bottom: 8px;
			border: 1px solid #ccc;
			border-radius: 8px;
			font-size: 14px;
			box-sizing: border-box;
		}

		textarea {
			height: 80px;
			resize: none;
		}

		button {
			background-color: #4c63e7;
			color: white;
			border: none;
			padding: 8px 18px;
			border-radius: 10px;
			font-size: 15px;
			cursor: pointer;
			margin-top: 8px;
			display: block;
			margin-left: auto;
			margin-right: auto;
		}

		button:hover {
			background-color: #2e47c2;
		}

		a {
			display: block;
			text-align: center;
			margin-top: 8px;
			color: green;
			text-decoration: none;
			font-size: 14px;
		}

		a:hover {
			text-decoration: underline;
		}
	</style>
</head>

<body>
<div class="wrapper">
    <!-- BÊN TRÁI: ẢNH GIF -->
    <div class="left-side">
        <img src="Giao diện/Twhuyylist.gif" alt="Ảnh công việc" class="gif-image">
    </div>

    <!-- BÊN PHẢI: FORM -->
    <div class="right-side">
        <div class="container">
            <h2>THÊM CÔNG VIỆC MỚI</h2>
            <form method="POST">
                <input type="text" name="title" placeholder="Tên công việc" required><br>
                <textarea name="description" placeholder="Mô tả chi tiết công việc"></textarea><br>

                <label for="due_date">Ngày hết hạn</label>
                <input type="date" id="due_date" name="due_date"><br>

                <select name="status" required>
                    <option value="" disabled selected>Chọn trạng thái</option>
                    <option value="pending">Chưa bắt đầu</option>
                    <option value="in progress">Đang tiến hành</option>
                    <option value="completed">Hoàn thành</option>
                </select><br>

                <button type="submit">Thêm</button>
            </form>
            <a href="dashboard.php">← Quay lại</a>
        </div>
    </div>
</div>
</body>
</html>
