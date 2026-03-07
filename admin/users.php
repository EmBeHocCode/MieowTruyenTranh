<?php
require_once '../in/config.php';
require_once 'admin_layout.php';

$db = new Database();
$conn = $db->connect();

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        setFlashMessage('success', 'Xóa người dùng thành công!');
        redirect('admin/users.php');
    } catch (Exception $e) {
        setFlashMessage('error', 'Không thể xóa người dùng: ' . $e->getMessage());
    }
}

if (isset($_GET['ban']) && is_numeric($_GET['ban'])) {
    $id = intval($_GET['ban']);
    $action = isset($_GET['action']) ? $_GET['action'] : 'ban';
    $banValue = $action === 'ban' ? 1 : 0;
    try {
        $stmt = $conn->prepare("UPDATE users SET ban = ? WHERE id = ?");
        $stmt->execute([$banValue, $id]);
        setFlashMessage(
            'success',
            $action === 'ban'
                ? 'Khóa tài khoản thành công!'
                : 'Mở khóa tài khoản thành công!'
        );
        redirect('admin/users.php');
    } catch (Exception $e) {
        setFlashMessage('error', 'Không thể thực hiện: ' . $e->getMessage());
    }
}

$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$role = isset($_GET['role']) ? $_GET['role'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

$where = [];
$params = [];

if (!empty($search)) {
    $where[] = "(username LIKE ? OR email LIKE ? OR full_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($role)) {
    $where[] = "role = ?";
    $params[] = $role;
}

if (!empty($status)) {
    if ($status === 'banned') {
        $where[] = "ban = 1";
    } else {
        $where[] = "status = ?";
        $params[] = $status;
    }
}

$whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$countQuery = "SELECT COUNT(*) as total FROM users $whereClause";
$countStmt = $conn->prepare($countQuery);
$countStmt->execute($params);
$totalUsers = $countStmt->fetch()['total'];
$totalPages = ceil($totalUsers / $limit);

$query = "SELECT * FROM users 
          $whereClause
          ORDER BY created_at DESC 
          LIMIT $limit OFFSET $offset";
$stmt = $conn->prepare($query);
$stmt->execute($params);
$users = $stmt->fetchAll();

startAdminLayout();
?>

<div class="filter-bar">
    <form method="GET" class="filter-form">
        <input type="text" name="search" placeholder="Tìm theo tên, email, username..." value="<?php echo htmlspecialchars($search); ?>">
        
        <select name="role">
            <option value="">Tất cả vai trò</option>
            <option value="admin" <?php echo $role === 'admin' ? 'selected' : ''; ?>>Admin</option>
            <option value="staff" <?php echo $role === "staff" ? "selected" : ""; ?>>Nhân viên</option>
            <option value="customer" <?php echo $role === 'customer' ? 'selected' : ''; ?>>Khách hàng</option>
        </select>
        
        <select name="status">
            <option value="">Tất cả trạng thái</option>
            <option value="active" <?php echo $status === 'active' ? 'selected' : ''; ?>>Hoạt động</option>
            <option value="inactive" <?php echo $status === 'inactive' ? 'selected' : ''; ?>>Không hoạt động</option>
            <option value="banned" <?php echo $status === 'banned' ? 'selected' : ''; ?>>Đã khóa</option>
        </select>
        
        <button type="submit" class="btn-filter"><i class="fas fa-search"></i> Lọc</button>
        <a href="users.php" class="btn-reset"><i class="fas fa-redo"></i> Reset</a>
    </form>
</div>

<div class="action-bar">
    <h2><i class="fas fa-users"></i> Quản lý người dùng</h2>
    <div class="actions">
        <span class="total-count">Tổng: <strong><?php echo number_format($totalUsers); ?></strong> người dùng</span>
    </div>
</div>

<?php if (!empty($users)): ?>
<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th width="60">ID</th>
                <th width="80">Avatar</th>
                <th width="150">Username</th>
                <th>Email</th>
                <th width="180">Họ tên</th>
                <th width="120">Vai trò</th>
                <th width="100">Trạng thái</th>
                <th width="150">Ngày tạo</th>
                <th width="150">Đăng nhập cuối</th>
                <th width="200">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td>
                    <?php if (!empty($user['avatar'])): ?>
                        <img src="<?php echo SITE_URL; ?>assets/images/avatars/<?php echo htmlspecialchars($user['avatar']); ?>" 
                             alt="Avatar" 
                             style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #7c3aed;"
                             onerror="this.src='<?php echo SITE_URL; ?>assets/images/avatars/default-avatar.png'">
                    <?php else: ?>
                        <img src="<?php echo SITE_URL; ?>assets/images/avatars/default-avatar.png" 
                             alt="Avatar" 
                             style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #7c3aed;">
                    <?php endif; ?>
                </td>
                <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo htmlspecialchars($user['full_name'] ?? '-'); ?></td>
                <td>
                    <?php if ($user['role'] === 'admin'): ?>
                        <span class="badge badge-purple"><i class="fas fa-crown"></i> Admin</span>
                    <?php elseif ($user['role'] === 'staff'): ?>
                        <span class="badge badge-info"><i class="fas fa-headset"></i> Nhân viên</span>
                    <?php else: ?>
                        <span class="badge badge-blue"><i class="fas fa-user"></i> Khách hàng</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($user['ban'] == 1): ?>
                        <span class="badge badge-red"><i class="fas fa-ban"></i> Đã khóa</span>
                    <?php else:
                        // Kiem tra dang nhap trong vong 30 phut = dang online
                        $isOnline = false;
                        if ($user['last_login']) {
                            $lastLoginTime = strtotime($user['last_login']);
                            $currentTime = time();
                            $timeDiff = $currentTime - $lastLoginTime;
                            $isOnline = ($timeDiff <= 1800); // 30 phut = 1800 giay
                        }
                        
                        if ($isOnline):
                    ?>
                        <span class="badge badge-green"><i class="fas fa-circle"></i> Đang hoạt động</span>
                    <?php else: ?>
                        <span class="badge badge-gray"><i class="fas fa-circle"></i> Ngoại tuyến</span>
                    <?php endif; ?>
                    <?php endif; ?>
                </td>
                <td><?php echo date('d/m/Y H:i', strtotime($user['created_at'])); ?></td>
                <td><?php echo $user['last_login'] ? date('d/m/Y H:i', strtotime($user['last_login'])) : '-'; ?></td>
                <td>
                    <div class="action-buttons">
                        <a href="user-edit.php?id=<?php echo $user['id']; ?>" class="btn-action btn-edit" title="Chỉnh sửa">
                            <i class="fas fa-edit"></i>
                        </a>
                        <?php if ($user['ban'] == 0): ?>
                            <a href="?ban=<?php echo $user['id']; ?>&action=ban" 
                               class="btn-action btn-warning" 
                               title="Khóa tài khoản"
                               onclick="return confirm('Bạn có chắc muốn khóa tài khoản này?')">
                                <i class="fas fa-ban"></i>
                            </a>
                        <?php else: ?>
                            <a href="?ban=<?php echo $user['id']; ?>&action=unban" 
                               class="btn-action btn-success" 
                               title="Mở khóa tài khoản">
                                <i class="fas fa-unlock"></i>
                            </a>
                        <?php endif; ?>
                        <a href="?delete=<?php echo $user['id']; ?>" 
                           class="btn-action btn-delete" 
                           title="Xóa"
                           onclick="return confirm('Bạn có chắc muốn xóa người dùng này?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if ($totalPages > 1): ?>
<div class="pagination">
    <?php if ($page > 1): ?>
        <a href="?page=<?php echo ($page - 1); ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?><?php echo $role ? '&role=' . $role : ''; ?><?php echo $status ? '&status=' . $status : ''; ?>" class="page-link">
            <i class="fas fa-chevron-left"></i> Trước
        </a>
    <?php endif; ?>
    
    <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
        <a href="?page=<?php echo $i; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?><?php echo $role ? '&role=' . $role : ''; ?><?php echo $status ? '&status=' . $status : ''; ?>" 
           class="page-link <?php echo $i === $page ? 'active' : ''; ?>">
            <?php echo $i; ?>
        </a>
    <?php endfor; ?>
    
    <?php if ($page < $totalPages): ?>
        <a href="?page=<?php echo ($page + 1); ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?><?php echo $role ? '&role=' . $role : ''; ?><?php echo $status ? '&status=' . $status : ''; ?>" class="page-link">
            Sau <i class="fas fa-chevron-right"></i>
        </a>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php else: ?>
<div class="no-data">
    <i class="fas fa-users-slash"></i>
    <p>Không tìm thấy người dùng nào</p>
</div>
<?php endif; ?>

<?php renderAdminLayout('Quản lý người dùng'); ?>
