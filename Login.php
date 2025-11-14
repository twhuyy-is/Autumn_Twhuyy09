<?php
require 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = :u");
    $stmt->execute(['u' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Sai tên đăng nhập hoặc mật khẩu!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
	
	<style>
	body {
	margin: 0;
	padding: 0;
	height: 100vh;
	font-family: "Poppins", sans-serif;
	background: linear-gradient(-45deg, #a8c0ff, #b8e1ff, #a1c4fd, #c2e9fb);
	background-size: 400% 400%;
	animation: gradientMove 12s ease infinite;
	display: flex;
	justify-content: center;
	align-items: center;
	}

	@keyframes gradientMove {
	0% { background-position: 0% 50%; }
	50% { background-position: 100% 50%; }
	100% { background-position: 0% 50%; }
	}

	.login-box {
	background: #fff;
	padding: 50px 60px;
	border-radius: 15px;
	box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
	text-align: center;
	width: 350px;
	}

	.avatar {
	  width: 100px;
	  height: 100px;
	  margin: 0 auto 20px;
	  border-radius: 50%;
	  border: 4px solid #e8e8e8;
	  background-image: url("avatar.jpg"); 
	  background-size: cover;
	  background-position: center;
	  background-repeat: no-repeat;
	}

	h2 {
	  margin-bottom: 25px;
	  color: #333;
	  font-weight: 600;
	}

	.input-group {
	  display: flex;
	  align-items: center;
	  border: 1px solid #ccc;
	  border-radius: 25px;
	  padding: 10px 15px;
	  margin-bottom: 15px;
	  transition: 0.3s;
	}

	.input-group:hover {
	  border-color: #777;
	}

	.input-group i {
	  color: #777;
	  margin-right: 10px;
	}

	.input-group input {
	  border: none;
	  outline: none;
	  flex: 1;
	  font-size: 15px;
	}

	button {
	  width: 100%;
	  border: none;
	  background-color: navy;
	  color: white;
	  padding: 12px;
	  border-radius: 25px;
	  font-size: 16px;
	  cursor: pointer;
	  transition: 0.3s;
	}
	button:hover {
	  background-color: #ff8c00;
	}

	.error {
	  color: red;
	  margin-bottom: 10px;
	}

	/* Thêm CSS nhỏ cho icon mắt */
	.password-group {
	position: relative;
	}
	
	.password-group i#togglePassword {
	position: absolute;
	right: 10px;
	top: 50%;
	transform: translateY(-50%);
	cursor: pointer;
	color: #888;
	}
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-box">
            <div class="avatar">
            </div>
            <h2>ĐĂNG NHẬP</h2>

            <?php if (!empty($error)): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>

            <form method="POST">
                <div class="input-group">
                    <i class="bi bi-person"></i>
                    <input type="text" name="username" placeholder="Tên đăng nhập" required>
                </div>
                <div class="input-group password-group">
                    <i class="bi bi-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Mật khẩu" required>
                    <i class="bi bi-eye" id="togglePassword"></i>
                </div>
                <button type="submit" class="btn">Đăng nhập</button>
            </form>
            <p class="register-link">Bạn chưa có tài khoản? <a href="register.php">Đăng ký tại đây</a></p>
        </div>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    </script>
</body>
</html>
