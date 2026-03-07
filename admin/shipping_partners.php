<?php
require_once '../in/config.php';
require_once 'admin_layout.php';

$db = new Database();
$conn = $db->connect();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $partner_name = trim($_POST['partner_name'] ?? '');
        $partner_code = strtoupper(trim($_POST['partner_code'] ?? ''));
        $base_fee = (float)($_POST['base_fee'] ?? 30000);
        $free_shipping_threshold = (float)($_POST['free_shipping_threshold'] ?? 500000);
        $description = trim($_POST['description'] ?? '');
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        if (!empty($partner_name) && !empty($partner_code)) {
            $stmt = $conn->prepare("INSERT INTO shipping_partners (partner_name, partner_code, base_fee, free_shipping_threshold, description, is_active) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$partner_name, $partner_code, $base_fee, $free_shipping_threshold, $description, $is_active]);
            setFlashMessage('success', 'Thêm đối tác vận chuyển thành công!');
        }
        redirect('admin/shipping_partners.php');
    }
    
    if ($action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $partner_name = trim($_POST['partner_name'] ?? '');
        $partner_code = strtoupper(trim($_POST['partner_code'] ?? ''));
        $base_fee = (float)($_POST['base_fee'] ?? 30000);
        $free_shipping_threshold = (float)($_POST['free_shipping_threshold'] ?? 500000);
        $description = trim($_POST['description'] ?? '');
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE shipping_partners SET partner_name = ?, partner_code = ?, base_fee = ?, free_shipping_threshold = ?, description = ?, is_active = ? WHERE id = ?");
            $stmt->execute([$partner_name, $partner_code, $base_fee, $free_shipping_threshold, $description, $is_active, $id]);
            setFlashMessage('success', 'Cập nhật đối tác thành công!');
        }
        redirect('admin/shipping_partners.php');
    }
    
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare("DELETE FROM shipping_partners WHERE id = ?");
            $stmt->execute([$id]);
            setFlashMessage('success', 'Xóa đối tác thành công!');
        }
        redirect('admin/shipping_partners.php');
    }
    
    if ($action === 'toggle_status') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE shipping_partners SET is_active = NOT is_active WHERE id = ?");
            $stmt->execute([$id]);
            setFlashMessage('success', 'Cập nhật trạng thái thành công!');
        }
        redirect('admin/shipping_partners.php');
    }
}

// Get all shipping partners
$partners = $conn->query("SELECT * FROM shipping_partners ORDER BY display_order ASC, id DESC")->fetchAll();

startAdminLayout();
?>

<div class="page-header">
    <h1><i class="fas fa-truck"></i> Quản lý Đối tác Vận chuyển</h1>
    <button class="btn-primary" onclick="openAddModal()">
        <i class="fas fa-plus"></i> Thêm đối tác
    </button>
</div>

<?php 
$flashMsg = getFlashMessage();
if ($flashMsg): 
?>
    <div class="alert alert-<?php echo $flashMsg['type'] === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show">
        <?php echo $flashMsg['message']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="partners-grid">
    <?php foreach ($partners as $partner): ?>
    <div class="partner-card">
        <div class="partner-header">
            <h3><?php echo htmlspecialchars($partner['partner_name']); ?></h3>
            <span class="partner-code"><?php echo htmlspecialchars($partner['partner_code']); ?></span>
        </div>
        <div class="partner-body">
            <div class="partner-info">
                <div class="info-item">
                    <i class="fas fa-money-bill-wave"></i>
                    <div>
                        <span>Phí ship cố định</span>
                        <strong><?php echo number_format($partner['base_fee']); ?>₫</strong>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-gift"></i>
                    <div>
                        <span>Freeship từ</span>
                        <strong><?php echo number_format($partner['free_shipping_threshold']); ?>₫</strong>
                    </div>
                </div>
            </div>
            <?php if (!empty($partner['description'])): ?>
            <p class="partner-description"><?php echo htmlspecialchars($partner['description']); ?></p>
            <?php endif; ?>
        </div>
        <div class="partner-footer">
            <button class="toggle-btn <?php echo $partner['is_active'] ? 'active' : ''; ?>" onclick="toggleStatus(<?php echo $partner['id']; ?>)">
                <i class="fas fa-<?php echo $partner['is_active'] ? 'check-circle' : 'times-circle'; ?>"></i>
                <?php echo $partner['is_active'] ? 'Đang dùng' : 'Tắt'; ?>
            </button>
            <button class="btn-edit" onclick="editPartner(<?php echo htmlspecialchars(json_encode($partner)); ?>)">
                <i class="fas fa-edit"></i>
            </button>
            <button class="btn-delete" onclick="deletePartner(<?php echo $partner['id']; ?>)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>
    <?php endforeach; ?>
    
    <?php if (empty($partners)): ?>
    <div style="grid-column: 1 / -1; text-align: center; padding: 60px; color: #94a3b8;">
        <i class="fas fa-truck" style="font-size: 64px; margin-bottom: 20px; opacity: 0.5;"></i>
        <h3>Chưa có đối tác vận chuyển</h3>
        <p>Nhấn "Thêm đối tác" để tạo mới</p>
    </div>
    <?php endif; ?>
</div>

<!-- Add Modal -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-plus"></i> Thêm đối tác vận chuyển</h2>
            <span class="close" onclick="closeAddModal()">&times;</span>
        </div>
        <form method="POST" id="addForm">
            <input type="hidden" name="action" value="add">
            
            <div class="form-row">
                <div class="form-group">
                    <label>Tên đối tác <span class="required">*</span></label>
                    <input type="text" name="partner_name" placeholder="VD: GHN - Giao Hàng Nhanh" required>
                </div>
                
                <div class="form-group">
                    <label>Mã đối tác <span class="required">*</span></label>
                    <input type="text" name="partner_code" placeholder="VD: GHN" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Phí ship cố định (VNĐ)</label>
                    <input type="number" name="base_fee" value="30000" min="0" step="1000">
                </div>
                
                <div class="form-group">
                    <label>Freeship từ (VNĐ)</label>
                    <input type="number" name="free_shipping_threshold" value="500000" min="0" step="1000">
                </div>
            </div>
            
            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" rows="3" placeholder="Mô tả về đối tác vận chuyển..."></textarea>
            </div>
            
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="is_active" checked>
                    <span>Kích hoạt</span>
                </label>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeAddModal()">Hủy</button>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-plus"></i> Thêm
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-edit"></i> Sửa đối tác vận chuyển</h2>
            <span class="close" onclick="closeEditModal()">&times;</span>
        </div>
        <form method="POST" id="editForm">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="editId">
            
            <div class="form-row">
                <div class="form-group">
                    <label>Tên đối tác <span class="required">*</span></label>
                    <input type="text" name="partner_name" id="editPartnerName" required>
                </div>
                
                <div class="form-group">
                    <label>Mã đối tác <span class="required">*</span></label>
                    <input type="text" name="partner_code" id="editPartnerCode" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Phí ship cố định (VNĐ)</label>
                    <input type="number" name="base_fee" id="editBaseFee" min="0" step="1000">
                </div>
                
                <div class="form-group">
                    <label>Freeship từ (VNĐ)</label>
                    <input type="number" name="free_shipping_threshold" id="editFreeThreshold" min="0" step="1000">
                </div>
            </div>
            
            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" id="editDescription" rows="3"></textarea>
            </div>
            
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="is_active" id="editIsActive">
                    <span>Kích hoạt</span>
                </label>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeEditModal()">Hủy</button>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Lưu
                </button>
            </div>
        </form>
    </div>
</div>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #0f0a1f 0%, #1a1a2e 100%);
    color: #e2e8f0;
}

.admin-layout {
    display: flex;
    min-height: 100vh;
}

.admin-sidebar {
    width: 260px;
    background: rgba(30, 27, 75, 0.95);
    border-right: 1px solid rgba(124, 58, 237, 0.3);
    position: fixed;
    height: 100vh;
    overflow-y: auto;
}

.sidebar-header {
    padding: 25px 20px;
    border-bottom: 1px solid rgba(124, 58, 237, 0.3);
}

.sidebar-header h2 {
    color: #fbbf24;
    font-size: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.sidebar-nav {
    padding: 20px 0;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 20px;
    color: #94a3b8;
    text-decoration: none;
    transition: all 0.3s;
    border-left: 3px solid transparent;
}

.nav-item:hover {
    background: rgba(124, 58, 237, 0.2);
    color: #a78bfa;
    border-left-color: #7c3aed;
}

.nav-item.active {
    background: rgba(124, 58, 237, 0.3);
    color: #fbbf24;
    border-left-color: #fbbf24;
}

.nav-item i {
    width: 20px;
    text-align: center;
}

.nav-divider {
    height: 1px;
    background: rgba(124, 58, 237, 0.3);
    margin: 15px 20px;
}

.admin-main {
    margin-left: 260px;
    flex: 1;
    padding: 30px;
}

.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid rgba(124, 58, 237, 0.3);
}

.admin-header h1 {
    color: #fbbf24;
    font-size: 28px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.partners-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.partner-card {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.8), rgba(91, 33, 182, 0.4));
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 15px;
    overflow: hidden;
    transition: all 0.3s;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.partner-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(124, 58, 237, 0.4);
    border-color: rgba(124, 58, 237, 0.6);
}

.partner-header {
    background: rgba(124, 58, 237, 0.2);
    padding: 20px;
    border-bottom: 1px solid rgba(124, 58, 237, 0.3);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.partner-header h3 {
    color: #fbbf24;
    font-size: 18px;
}

.partner-code {
    background: rgba(251, 191, 36, 0.2);
    color: #fbbf24;
    padding: 4px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
}

.partner-body {
    padding: 20px;
}

.partner-info {
    display: grid;
    gap: 15px;
    margin-bottom: 15px;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 12px;
}

.info-item i {
    font-size: 24px;
    color: #7c3aed;
}

.info-item span {
    display: block;
    font-size: 12px;
    color: #94a3b8;
}

.info-item strong {
    display: block;
    font-size: 16px;
    color: #fbbf24;
}

.partner-description {
    color: #94a3b8;
    font-size: 14px;
    line-height: 1.6;
    border-top: 1px solid rgba(124, 58, 237, 0.2);
    padding-top: 15px;
}

.partner-footer {
    padding: 15px 20px;
    border-top: 1px solid rgba(124, 58, 237, 0.2);
    display: flex;
    gap: 10px;
}

.toggle-btn {
    flex: 1;
    padding: 8px 16px;
    border: 1px solid rgba(100, 100, 100, 0.5);
    background: rgba(100, 100, 100, 0.3);
    color: #94a3b8;
    border-radius: 6px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: all 0.3s;
}

.toggle-btn.active {
    background: rgba(34, 197, 94, 0.3);
    border-color: rgba(34, 197, 94, 0.5);
    color: #86efac;
}

.btn-edit, .btn-delete {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
}

.btn-edit {
    background: rgba(59, 130, 246, 0.3);
    color: #93c5fd;
}

.btn-edit:hover {
    background: rgba(59, 130, 246, 0.5);
}

.btn-delete {
    background: rgba(239, 68, 68, 0.3);
    color: #fca5a5;
}

.btn-delete:hover {
    background: rgba(239, 68, 68, 0.5);
}

.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    backdrop-filter: blur(5px);
}

.modal-content {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.98), rgba(26, 26, 46, 0.98));
    margin: 3% auto;
    padding: 0;
    border: 2px solid rgba(124, 58, 237, 0.5);
    border-radius: 15px;
    width: 90%;
    max-width: 700px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 20px 60px rgba(124, 58, 237, 0.4);
}

.modal-header {
    padding: 25px 30px;
    border-bottom: 2px solid rgba(124, 58, 237, 0.3);
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: rgba(124, 58, 237, 0.1);
}

.modal-header h2 {
    color: #fbbf24;
    font-size: 24px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.close {
    color: #94a3b8;
    font-size: 32px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
}

.close:hover {
    color: #fbbf24;
    transform: rotate(90deg);
}

form {
    padding: 30px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #e2e8f0;
    font-weight: 500;
}

.required {
    color: #ef4444;
}

.form-group input[type="text"],
.form-group input[type="number"],
.form-group textarea {
    width: 100%;
    padding: 12px;
    background: rgba(0, 0, 0, 0.3);
    border: 1px solid rgba(124, 58, 237, 0.4);
    border-radius: 8px;
    color: #e2e8f0;
    transition: all 0.3s;
}

.form-group textarea {
    resize: vertical;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #7c3aed;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.2);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
}

.checkbox-label input[type="checkbox"] {
    width: 20px;
    height: 20px;
    cursor: pointer;
}

.modal-footer {
    padding: 20px 30px 30px;
    display: flex;
    justify-content: flex-end;
    gap: 12px;
}
</style>

<script>
function openAddModal() {
    document.getElementById('addModal').style.display = 'block';
}

function closeAddModal() {
    document.getElementById('addModal').style.display = 'none';
}

function editPartner(partner) {
    document.getElementById('editId').value = partner.id;
    document.getElementById('editPartnerName').value = partner.partner_name;
    document.getElementById('editPartnerCode').value = partner.partner_code;
    document.getElementById('editBaseFee').value = partner.base_fee;
    document.getElementById('editFreeThreshold').value = partner.free_shipping_threshold;
    document.getElementById('editDescription').value = partner.description || '';
    document.getElementById('editIsActive').checked = partner.is_active == 1;
    
    document.getElementById('editModal').style.display = 'block';
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

function deletePartner(id) {
    if (confirm('Bạn có chắc muốn xóa đối tác vận chuyển này?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="${id}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

function toggleStatus(id) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.innerHTML = `
        <input type="hidden" name="action" value="toggle_status">
        <input type="hidden" name="id" value="${id}">
    `;
    document.body.appendChild(form);
    form.submit();
}

window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
}
</script>

<?php
renderAdminLayout('Quản lý Đối tác Vận chuyển');
?>