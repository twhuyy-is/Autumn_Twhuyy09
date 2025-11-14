<?php
require 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    // Kiểm tra trùng username/email
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = :u OR email = :e");
    $stmt->execute(['u' => $username, 'e' => $email]);
    if ($stmt->rowCount() > 0) {
        $error = "Tên đăng nhập hoặc email đã tồn tại!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, password, email) VALUES (:u, :p, :e)");
        $stmt->execute(['u' => $username, 'p' => $password, 'e' => $email]);
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản</title>
		<style>
				body {
				margin: 0;
				font-family: Arial, sans-serif;

				/* Gradient pastel xanh – hồng chuyển động */
				background: linear-gradient(135deg,
					#bde0fe,
					#ffc8dd,
					#cde8ff,
					#ffd6e8
				);
				background-size: 400% 400%;
				animation: gradientMove 12s ease-in-out infinite;

				height: 100vh;
				display: flex;
				justify-content: center;
				align-items: center;
			}

			/* Animation gradient */
			@keyframes gradientMove {
				0% { background-position: 0% 50%; }
				50% { background-position: 100% 50%; }
				100% { background-position: 0% 50%; }
			}

			.forgot-wrapper {
				width: 100%;
				height: 100vh;
				display: flex;
				align-items: center;
				justify-content: center;
				background: #f5f7fa;
			}

			.forgot-card {
				width: 350px; /* nhỏ hơn bản cũ */
				padding: 25px 30px;
				background: #fff;
				border-radius: 14px;
				box-shadow: 0 4px 15px rgba(0,0,0,0.1);
				text-align: center;
			}

			.title {
				font-size: 20px; /* nhỏ lại */
				font-weight: 600;
			}

			.subtitle {
				font-size: 13px;
				color: #666;
				margin-bottom: 15px;
			}

			/* thu nhỏ ô input */
			.input-small {
				width: 100%;
				height: 38px;  /* nhỏ lại so với 45-50px */
				padding: 6px 12px;
				border-radius: 8px;
				border: 1px solid #ccc;
				font-size: 14px;
			}

			.form-group {
				text-align: left;
				margin-bottom: 12px;
			}

			label {
				font-size: 13px;
				font-weight: 500;
			}

			/* nút nhỏ gọn */
			.btn-small {
				width: 100%;
				height: 38px; /* nhỏ */
				background: linear-gradient(90deg, #a1c4fd, #fbc2eb);
				border: none;
				border-radius: 8px;
				font-size: 14px;
				cursor: pointer;
				transition: .2s;
			}

			.btn-small:hover {
				opacity: .85;
			}

			.back-login {
				display: inline-block;
				margin-top: 12px;
				font-size: 13px;
				color: #666;
				text-decoration: none;
			}

			.wrapper {
				width: 330px;              
				background: rgba(255, 255, 255, 0.60);
				padding: 30px 25px;        
				border-radius: 20px;     
				box-shadow: 0 6px 25px rgba(0, 0, 0, 0.05);
				text-align: center;
			}

			.wrapper h2 {
				font-size: 18px;           
				font-weight: 600;
				margin-bottom: 20px;
			}

			.wrapper input {
				width: 100%;
				padding: 10px;            
				margin: 10px 0;
				border: none;
				border-radius: 10px;
				font-size: 13px;          
				background: #ffffff;
				box-shadow: 0 0 0 1px #dcdcdc;
			}

			.wrapper button {
				width: 100%;
				padding: 10px;             
				background: #001aab;
				color: white;
				font-size: 14px;         
				font-weight: 600;
				border-radius: 10px;
				border: none;
				cursor: pointer;
				margin-top: 15px;
			}

			.login-link {
				margin-top: 15px;
				font-size: 12px;          
				color: #666;
			}

			.login-link a {
				color: #2d59ff;
				text-decoration: none;
			}

			.login-link a:hover {
				text-decoration: underline;
			}

			.error {
				color: red;
				margin-bottom: 15px;
			}
		</style>
</head>

<body>

<div class="wrapper">
    <h2>ĐĂNG KÝ TÀI KHOẢN</h2>

    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Tên đăng nhập" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mật khẩu" required>
        <button type="submit">Đăng ký</button>
    </form>

    <p class="login-link">
        Bạn đã có tài khoản? <a href="login.php">Đăng nhập tại đây</a>
    </p>
</div>

</body>
</html>
