<?php
require 'db.php';
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$stmt = $conn->prepare("SELECT * FROM tasks WHERE user_id = :id ORDER BY due_date ASC");
$stmt->execute(['id' => $user_id]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Hàm chuyển trạng thái sang tiếng Việt
function trangThaiViet($status){
    return match($status){
        'pending' => 'Chưa bắt đầu',
        'in progress' => 'Đang tiến hành',
        'completed' => 'Hoàn thành',
        default => $status,
    };
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bảng điều khiển</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
		{
			margin: 0;
			padding: 0;
			box-sizing: border-box;
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
		}

	body {
		background-color: #f0f4f8;
		color: #2c3e50;
		min-height: 100vh;
	}

	.container {
		max-width: 950px;
		margin: 50px auto;
		padding: 30px 25px;
		background-color: #fff;
		border-radius: 15px;
		box-shadow: 0 10px 25px rgba(0,0,0,0.08);
		transition: all 0.3s ease;
	}

	.container:hover {
		transform: translateY(-2px);
	}

	h2 {
		font-size: 30px;
		margin-bottom: 10px;
		color: #34495e;
	}

	h3 {
		font-size: 22px;
		margin: 20px 0 10px 0;
		color: #34495e;
	}


	.btn {
		display: inline-flex;
		align-items: center;
		gap: 8px;
		margin-bottom: 20px;
		padding: 10px 20px;
		background-color: #3498db;
		color: #fff;
		border-radius: 8px;
		text-decoration: none;
		font-weight: 500;
		box-shadow: 0 4px 10px rgba(0,0,0,0.1);
		transition: 0.3s ease;
	}

	.btn:hover {
		background-color: #2980b9;
		transform: translateY(-2px);
	}


	table {
		width: 100%;
		border-collapse: collapse;
		margin-bottom: 30px;
		border-radius: 10px;
		overflow: hidden;
		box-shadow: 0 6px 18px rgba(0,0,0,0.05);
	}

	table th, table td {
		padding: 14px 16px;
		text-align: left;
		border-bottom: 1px solid #e0e0e0;
	}

	table th {
		background-color: #3498db;
		color: #fff;
		font-weight: 600;
		font-size: 16px;
	}

	table tr:nth-child(even) {
		background-color: #f9f9f9;
	}

	table tr:hover {
		background-color: #d6eaf8;
		transition: background-color 0.3s ease;
		cursor: pointer;
	}

	.action-bar {
		display: flex;
		justify-content: center; 
		gap: 20px; 
		margin-top: 20px; 
		flex-wrap: wrap; 
	}


	.action-bar button {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 12px 22px;
    background-color: #5882FA;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
	}

	.action-bar button:hover {
		background-color: #27ae60;
		transform: translateY(-2px);
	}

	/* Nút Xóa */
	.action-bar .delete-btn {
		display: flex;
		align-items: center;
		gap: 6px;
		padding: 12px 22px;
		background-color: #e74c3c;
		color: #fff;
		border-radius: 8px;
		text-decoration: none;
		font-weight: 500;
		box-shadow: 0 4px 12px rgba(0,0,0,0.15);
		transition: all 0.3s ease;
	}

	.action-bar .delete-btn:hover {
		background-color: #c0392b;
		transform: translateY(-2px);
	}

	/* Nút Đăng xuất */
	.action-bar .logout {
		display: flex;
		align-items: center;
		gap: 6px;
		padding: 12px 22px;
		background-color: #95a5a6;
		color: #fff;
		border-radius: 8px;
		text-decoration: none;
		font-weight: 500;
		box-shadow: 0 4px 12px rgba(0,0,0,0.15);
		transition: all 0.3s ease;
	}

	.action-bar .logout:hover {
		background-color: #7f8c8d;
		transform: translateY(-2px);
	}

	@media (max-width: 600px) {
		.action-bar {
			flex-direction: column;
			align-items: center;
			gap: 12px;
		}
	}

        table td:first-child,
        table th:first-child {
            text-align: center;
            width: 56px;
        }


        table tr:hover {
            background-color: #d6eaf8;
            transition: background-color 0.3s ease;
            cursor: default; 
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Xin chào, <?= htmlspecialchars($_SESSION["username"]) ?> 👋</h2>

    <h3>Danh sách công việc</h3>
    <a href="AddTask.php" class="btn">+ Thêm công việc</a>

    <table>
        <tr>
            <th>Chọn</th>
            <th>Tên công việc</th>
            <th>Mô tả</th>
            <th>Ngày hết hạn</th>
            <th>Trạng thái</th>
        </tr>
        <?php foreach ($tasks as $task): ?>
        <tr data-id="<?= $task['id'] ?>">
            <td>
                <input type="checkbox" class="task-checkbox" value="<?= $task['id'] ?>">
            </td>
            <td><?= htmlspecialchars($task["title"]) ?></td>
            <td><?= isset($task["description"]) ? htmlspecialchars($task["description"]) : "—" ?></td>
            <td><?= !empty($task["due_date"]) ? date("d/m/Y", strtotime($task["due_date"])) : "—" ?></td>
            <td><?= trangThaiViet($task["status"]) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="action-bar">
        <!-- Nút Sửa cho công việc được chọn đầu tiên -->
        <button id="edit-selected">
            ✏️ Sửa
        </button>

        <!-- Nút Xóa: xóa các công việc đã chọn -->
        <button id="delete-selected" class="delete-btn">
            🗑️ Xóa công việc đã chọn
        </button>

        <!-- Nút Đăng xuất -->
        <a href="Logout.php" class="logout">
            🔒 Đăng xuất
        </a>
    </div>

</div>

<script>
/* Nút Sửa: chuyển tới EditTask.php?id=<first selected id> */
document.getElementById('edit-selected').addEventListener('click', function() {
    const selected = Array.from(document.querySelectorAll('.task-checkbox:checked'))
                          .map(cb => cb.value);

    if(selected.length === 0){
        Swal.fire('Chưa chọn công việc', 'Vui lòng chọn 1 công việc để sửa.', 'info');
        return;
    }

    // Chỉ lấy phần tử đầu tiên để sửa (theo yêu cầu)
    const firstId = selected[0];
    window.location.href = 'EditTask.php?id=' + encodeURIComponent(firstId);
});

/* Nút Xóa: giống trước, giữ nguyên form POST */
document.getElementById('delete-selected').addEventListener('click', function() {
    const selected = Array.from(document.querySelectorAll('.task-checkbox:checked'))
                          .map(cb => cb.value);

    if(selected.length === 0){
        Swal.fire('Chưa chọn công việc', 'Vui lòng chọn ít nhất 1 công việc để xóa.', 'info');
        return;
    }

    Swal.fire({
        title: 'Xóa công việc?',
        text: `Bạn có chắc muốn xóa ${selected.length} công việc đã chọn không?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74c3c',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Xóa',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if(result.isConfirmed){
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'DeleteTask.php';

            selected.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'task_ids[]';
                input.value = id;
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();
        }
    });
});
</script>

</body>
</html>
