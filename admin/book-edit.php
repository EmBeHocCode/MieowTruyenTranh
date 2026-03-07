<?php
require_once '../in/config.php';
require_once 'admin_layout.php';

$db = new Database();
$conn = $db->connect();

$isEdit = isset($_GET['id']) && is_numeric($_GET['id']);
$bookId = $isEdit ? intval($_GET['id']) : 0;
$book = null;

if ($isEdit) {
    $stmt = $conn->prepare("SELECT * FROM sach WHERE MaSach = ?");
    $stmt->execute([$bookId]);
    $book = $stmt->fetch();
    
    if (!$book) {
        setFlashMessage('error', 'Không tìm thấy sách!');
        redirect('admin/books.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenSach = trim($_POST['TenSach'] ?? '');
    $tacGia = trim($_POST['TacGia'] ?? '');
    $moTa = trim($_POST['MoTa'] ?? '');
    $gioiThieu = trim($_POST['GioiThieu'] ?? '');
    $anhBia = trim($_POST['AnhBia'] ?? '');
    $giaBan = floatval($_POST['GiaBan'] ?? 0);
    $soLuong = intval($_POST['SoLuong'] ?? 0);
    $maCD = intval($_POST['MaCD'] ?? 0);
    $maNXB = !empty($_POST['MaNXB']) && intval($_POST['MaNXB']) > 0 ? intval($_POST['MaNXB']) : null;
    $isMoi = isset($_POST['IsMoi']) ? 1 : 0;
    $isHot = isset($_POST['IsHot']) ? 1 : 0;
    $isGiamGia = isset($_POST['IsGiamGia']) ? 1 : 0;
    $phanTramGiam = intval($_POST['PhanTramGiam'] ?? 0);
    $isNoiBat = isset($_POST['IsNoiBat']) ? 1 : 0;
    
    $errors = [];
    if (empty($tenSach)) $errors[] = 'Tên sách không được để trống';
    if ($giaBan <= 0) $errors[] = 'Giá bán phải lớn hơn 0';
    if ($maCD <= 0) $errors[] = 'Vui lòng chọn danh mục';
    
    if (empty($errors)) {
        try {
            if ($isEdit) {
                $sql = "UPDATE sach SET 
                        TenSach = ?, TacGia = ?, MoTa = ?, GioiThieu = ?, AnhBia = ?,
                        GiaBan = ?, SoLuong = ?, MaCD = ?, MaNXB = ?,
                        IsMoi = ?, IsHot = ?, IsGiamGia = ?, PhanTramGiam = ?, IsNoiBat = ?,
                        NgayCapNhat = NOW()
                        WHERE MaSach = ?";
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    $tenSach, $tacGia, $moTa, $gioiThieu, $anhBia,
                    $giaBan, $soLuong, $maCD, $maNXB,
                    $isMoi, $isHot, $isGiamGia, $phanTramGiam, $isNoiBat,
                    $bookId
                ]);
                setFlashMessage('success', 'Cập nhật sách thành công!');
            } else {
                $sql = "INSERT INTO sach (
                        TenSach, TacGia, MoTa, GioiThieu, AnhBia,
                        GiaBan, SoLuong, MaCD, MaNXB,
                        IsMoi, IsHot, IsGiamGia, PhanTramGiam, IsNoiBat,
                        NgayCapNhat
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    $tenSach, $tacGia, $moTa, $gioiThieu, $anhBia,
                    $giaBan, $soLuong, $maCD, $maNXB,
                    $isMoi, $isHot, $isGiamGia, $phanTramGiam, $isNoiBat
                ]);
                setFlashMessage('success', 'Thêm sách mới thành công!');
            }
            redirect('admin/books.php');
        } catch (Exception $e) {
            $errors[] = 'Lỗi: ' . $e->getMessage();
        }
    }
}

// Lấy danh sách danh mục
$categories = $conn->query("SELECT * FROM chude ORDER BY TenChuDe")->fetchAll();

// Lấy danh sách nhà xuất bản (nếu có)
$publishers = [];
try {
    $publishers = $conn->query("SELECT * FROM nhaxuatban ORDER BY TenNXB")->fetchAll();
} catch (Exception $e) {
    // Bảng chưa có
}

startAdminLayout();
?>

<div class="page-header">
    <h2>
        <i class="fas fa-<?php echo $isEdit ? 'edit' : 'plus'; ?>"></i>
        <?php echo $isEdit ? 'Chỉnh Sửa Sách' : 'Thêm Sách Mới'; ?>
    </h2>
    <a href="books.php" class="btn-secondary">
        <i class="fas fa-arrow-left"></i> Quay lại
    </a>
</div>

<?php if (isset($errors) && count($errors) > 0): ?>
    <div class="alert alert-danger">
        <strong><i class="fas fa-exclamation-triangle"></i> Lỗi:</strong>
        <ul style="margin: 10px 0 0 0; padding-left: 20px;">
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" class="admin-form">
    <div class="form-grid">
        <!-- Cột trái -->
        <div class="form-column">
            <div class="form-section">
                <h3><i class="fas fa-book"></i> Thông tin cơ bản</h3>
                
                <div class="form-group">
                    <label for="TenSach">Tên sách <span class="required">*</span></label>
                    <input type="text" 
                           id="TenSach" 
                           name="TenSach" 
                           class="form-control" 
                           value="<?php echo htmlspecialchars($book['TenSach'] ?? ''); ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="TacGia">Tác giả</label>
                    <input type="text" 
                           id="TacGia" 
                           name="TacGia" 
                           class="form-control" 
                           value="<?php echo htmlspecialchars($book['TacGia'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="MoTa">Mô tả ngắn</label>
                    <textarea id="MoTa" 
                              name="MoTa" 
                              class="form-control" 
                              rows="4"><?php echo htmlspecialchars($book['MoTa'] ?? ''); ?></textarea>
                    <small class="form-text">Mô tả ngắn gọn về sách (hiển thị trong danh sách)</small>
                </div>
                
                <div class="form-group">
                    <label for="GioiThieu">Giới thiệu chi tiết</label>
                    <textarea id="GioiThieu" 
                              name="GioiThieu" 
                              class="form-control" 
                              rows="8"><?php echo htmlspecialchars($book['GioiThieu'] ?? ''); ?></textarea>
                    <small class="form-text">Nội dung giới thiệu chi tiết (hiển thị trong trang chi tiết)</small>
                </div>
            </div>
            
            <div class="form-section">
                <h3><i class="fas fa-image"></i> Hình ảnh</h3>
                
                <div class="form-group">
                    <label>Chọn folder sách</label>
                    <select id="BookFolder" class="form-control">
                        <option value="">-- Chọn danh mục trước --</option>
                    </select>
                    <small class="form-text">Chọn danh mục ở bên phải, sau đó chọn folder sách tại đây</small>
                </div>
                
                <div class="form-group" id="imageSelectGroup" style="display: none;">
                    <label>Chọn ảnh bìa</label>
                    <select id="ImageFile" class="form-control">
                        <option value="">-- Chọn ảnh --</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="AnhBia">Đường dẫn ảnh bìa <span class="required">*</span></label>
                    <input type="text" 
                           id="AnhBia" 
                           name="AnhBia" 
                           class="form-control" 
                           value="<?php echo htmlspecialchars($book['AnhBia'] ?? ''); ?>"
                           placeholder="Ví dụ: Manga/One Piece - Tập 105/cover.jpg"
                           readonly>
                    <small class="form-text">
                        Đường dẫn tự động được tạo khi bạn chọn danh mục, folder và ảnh
                    </small>
                </div>
                
                <div class="image-preview" id="imagePreview" style="display: <?php echo !empty($book['AnhBia']) ? 'block' : 'none'; ?>;">
                    <img id="previewImage" 
                         src="<?php echo !empty($book['AnhBia']) ? SITE_URL . 'assets/images/books/' . htmlspecialchars($book['AnhBia']) : ''; ?>" 
                         alt="Preview"
                         onerror="this.src='<?php echo SITE_URL; ?>assets/images/books/default.jpg'">
                </div>
            </div>
        </div>
        
        <!-- Cột phải -->
        <div class="form-column">
            <div class="form-section">
                <h3><i class="fas fa-tag"></i> Phân loại</h3>
                
                <div class="form-group">
                    <label for="MaCD">Danh mục <span class="required">*</span></label>
                    <select id="MaCD" name="MaCD" class="form-control" required>
                        <option value="">-- Chọn danh mục --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['MaCD']; ?>" 
                                    <?php echo (isset($book['MaCD']) && $book['MaCD'] == $cat['MaCD']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['TenChuDe']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <?php if (!empty($publishers)): ?>
                    <div class="form-group">
                        <label for="MaNXB">Nhà xuất bản</label>
                        <select id="MaNXB" name="MaNXB" class="form-control">
                            <option value="0">-- Chưa xác định --</option>
                            <?php foreach ($publishers as $pub): ?>
                                <option value="<?php echo $pub['MaNXB']; ?>" 
                                        <?php echo (isset($book['MaNXB']) && $book['MaNXB'] == $pub['MaNXB']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($pub['TenNXB']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="form-section">
                <h3><i class="fas fa-dollar-sign"></i> Giá & Kho</h3>
                
                <div class="form-group">
                    <label for="GiaBan">Giá bán (VNĐ) <span class="required">*</span></label>
                    <input type="number" 
                           id="GiaBan" 
                           name="GiaBan" 
                           class="form-control" 
                           value="<?php echo $book['GiaBan'] ?? 0; ?>" 
                           min="0" 
                           step="1000"
                           required>
                </div>
                
                <div class="form-group">
                    <label for="SoLuong">Số lượng trong kho</label>
                    <input type="number" 
                           id="SoLuong" 
                           name="SoLuong" 
                           class="form-control" 
                           value="<?php echo $book['SoLuong'] ?? 0; ?>" 
                           min="0">
                </div>
                
                <div class="form-group checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" 
                               name="IsGiamGia" 
                               id="IsGiamGia"
                               <?php echo (isset($book['IsGiamGia']) && $book['IsGiamGia']) ? 'checked' : ''; ?>>
                        <span>Đang giảm giá</span>
                    </label>
                </div>
                
                <div class="form-group" id="discountGroup" style="display: <?php echo (isset($book['IsGiamGia']) && $book['IsGiamGia']) ? 'block' : 'none'; ?>;">
                    <label for="PhanTramGiam">Phần trăm giảm (%)</label>
                    <input type="number" 
                           id="PhanTramGiam" 
                           name="PhanTramGiam" 
                           class="form-control" 
                           value="<?php echo $book['PhanTramGiam'] ?? 0; ?>" 
                           min="0" 
                           max="100">
                </div>
            </div>
            
            <div class="form-section">
                <h3><i class="fas fa-star"></i> Trạng thái</h3>
                
                <div class="checkbox-grid">
                    <label class="checkbox-label">
                        <input type="checkbox" 
                               name="IsMoi"
                               <?php echo (isset($book['IsMoi']) && $book['IsMoi']) ? 'checked' : ''; ?>>
                        <span class="badge" style="background: #10b981;">MỚI</span>
                    </label>
                    
                    <label class="checkbox-label">
                        <input type="checkbox" 
                               name="IsHot"
                               <?php echo (isset($book['IsHot']) && $book['IsHot']) ? 'checked' : ''; ?>>
                        <span class="badge" style="background: #ef4444;">HOT</span>
                    </label>
                    
                    <label class="checkbox-label">
                        <input type="checkbox" 
                               name="IsNoiBat"
                               <?php echo (isset($book['IsNoiBat']) && $book['IsNoiBat']) ? 'checked' : ''; ?>>
                        <span class="badge" style="background: #f59e0b;">NỔI BẬT</span>
                    </label>
                </div>
            </div>
            
            <?php if ($isEdit && !empty($book['NgayThem'])): ?>
            <div class="form-section">
                <h3><i class="fas fa-clock"></i> Thông tin thời gian</h3>
                
                <div class="time-info">
                    <div class="time-item">
                        <label><i class="fas fa-calendar-plus"></i> Ngày thêm</label>
                        <div class="time-value"><?php echo date('d/m/Y H:i', strtotime($book['NgayThem'])); ?></div>
                    </div>
                    
                    <?php if (!empty($book['NgayCapNhat'])): ?>
                    <div class="time-item">
                        <label><i class="fas fa-calendar-check"></i> Cập nhật lần cuối</label>
                        <div class="time-value"><?php echo date('d/m/Y H:i', strtotime($book['NgayCapNhat'])); ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn-primary">
            <i class="fas fa-save"></i> <?php echo $isEdit ? 'Cập nhật' : 'Thêm mới'; ?>
        </button>
        <a href="books.php" class="btn-secondary">
            <i class="fas fa-times"></i> Hủy
        </a>
    </div>
</form>

<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.page-header h2 {
    margin: 0;
    color: #fff;
    font-size: 28px;
}

.admin-form {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.8) 0%, rgba(91, 33, 182, 0.4) 100%);
    border-radius: 15px;
    padding: 30px;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-bottom: 30px;
}

.form-column {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.form-section {
    background: rgba(15, 10, 31, 0.5);
    border-radius: 12px;
    padding: 20px;
    border: 1px solid rgba(124, 58, 237, 0.2);
}

.form-section h3 {
    margin: 0 0 20px 0;
    color: #a78bfa;
    font-size: 18px;
    padding-bottom: 10px;
    border-bottom: 2px solid rgba(124, 58, 237, 0.3);
}

.form-section h3 i {
    margin-right: 8px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group:last-child {
    margin-bottom: 0;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #e9d5ff;
    font-weight: 500;
}

.required {
    color: #ef4444;
}

.form-control {
    width: 100%;
    padding: 12px 15px;
    background: rgba(15, 10, 31, 0.7);
    border: 1px solid rgba(124, 58, 237, 0.3);
    border-radius: 8px;
    color: #fff;
    font-size: 15px;
    transition: all 0.3s ease;
}

.form-control:focus {
    outline: none;
    border-color: #7c3aed;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.2);
}

.form-control::placeholder {
    color: rgba(255, 255, 255, 0.4);
}

textarea.form-control {
    resize: vertical;
    font-family: inherit;
}

select.form-control {
    cursor: pointer;
}

.form-text {
    display: block;
    margin-top: 5px;
    font-size: 13px;
    color: rgba(255, 255, 255, 0.6);
}

.form-text code {
    background: rgba(124, 58, 237, 0.2);
    padding: 2px 6px;
    border-radius: 4px;
    color: #c4b5fd;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    color: #e9d5ff;
}

.checkbox-label input[type="checkbox"] {
    width: 20px;
    height: 20px;
    cursor: pointer;
}

.checkbox-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 15px;
}

.badge {
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
    color: white;
}

.image-preview {
    margin-top: 15px;
    text-align: center;
}

.image-preview img {
    max-width: 200px;
    max-height: 300px;
    border-radius: 10px;
    border: 2px solid rgba(124, 58, 237, 0.3);
}

.form-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    padding-top: 20px;
    border-top: 2px solid rgba(124, 58, 237, 0.3);
}

.alert-danger {
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.2), rgba(220, 38, 38, 0.2));
    border: 1px solid rgba(239, 68, 68, 0.4);
    color: #fca5a5;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.alert-danger ul {
    color: #fca5a5;
}

.time-info {
    display: grid;
    gap: 15px;
}

.time-item {
    background: rgba(15, 10, 31, 0.5);
    padding: 15px;
    border-radius: 8px;
    border: 1px solid rgba(124, 58, 237, 0.2);
}

.time-item label {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #a78bfa;
    font-size: 0.875rem;
    margin-bottom: 8px;
}

.time-item .time-value {
    color: #e9d5ff;
    font-size: 1.1rem;
    font-weight: 600;
    padding-left: 24px;
}

@media (max-width: 992px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle discount input
    const isGiamGiaEl = document.getElementById('IsGiamGia');
    if (isGiamGiaEl) {
        isGiamGiaEl.addEventListener('change', function() {
            document.getElementById('discountGroup').style.display = this.checked ? 'block' : 'none';
        });
    }

    // Load folders when category changes
    const maCDEl = document.getElementById('MaCD');
    if (maCDEl) {
        maCDEl.addEventListener('change', function() {
            const categoryId = this.value;
            const folderSelect = document.getElementById('BookFolder');
            const imageSelect = document.getElementById('ImageFile');
            const imageGroup = document.getElementById('imageSelectGroup');
            
            // Reset
            folderSelect.innerHTML = '<option value="">-- Đang tải... --</option>';
            imageSelect.innerHTML = '<option value="">-- Chọn ảnh --</option>';
            imageGroup.style.display = 'none';
            
            if (!categoryId || categoryId == '0') {
                folderSelect.innerHTML = '<option value="">-- Chọn danh mục trước --</option>';
                return;
            }
            
            // Fetch folders
            fetch(`api/get_folders.php?category=${categoryId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.folders.length > 0) {
                        folderSelect.innerHTML = '<option value="">-- Chọn folder sách --</option>';
                        data.folders.forEach(folder => {
                            const option = document.createElement('option');
                            option.value = folder.name;
                            option.textContent = folder.name;
                            folderSelect.appendChild(option);
                        });
                    } else {
                        folderSelect.innerHTML = '<option value="">-- Không có folder nào --</option>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    folderSelect.innerHTML = '<option value="">-- Lỗi tải dữ liệu --</option>';
                });
        });
    }

    // Load images when folder changes
    const bookFolderEl = document.getElementById('BookFolder');
    if (bookFolderEl) {
        bookFolderEl.addEventListener('change', function() {
            const categoryId = document.getElementById('MaCD').value;
            const folderName = this.value;
            const imageSelect = document.getElementById('ImageFile');
            const imageGroup = document.getElementById('imageSelectGroup');
            
            if (!folderName) {
                imageGroup.style.display = 'none';
                return;
            }
            
            imageSelect.innerHTML = '<option value="">-- Đang tải... --</option>';
            imageGroup.style.display = 'block';
            
            // Fetch images
            fetch(`api/get_folders.php?category=${categoryId}&folder=${encodeURIComponent(folderName)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.images.length > 0) {
                        imageSelect.innerHTML = '<option value="">-- Chọn ảnh --</option>';
                        data.images.forEach(image => {
                            const option = document.createElement('option');
                            option.value = image.path;
                            option.textContent = image.name;
                            imageSelect.appendChild(option);
                        });
                    } else {
                        imageSelect.innerHTML = '<option value="">-- Không có ảnh nào --</option>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    imageSelect.innerHTML = '<option value="">-- Lỗi tải dữ liệu --</option>';
                });
        });
    }

    // Update AnhBia input and preview when image selected
    const imageFileEl = document.getElementById('ImageFile');
    if (imageFileEl) {
        imageFileEl.addEventListener('change', function() {
            const imagePath = this.value;
            const anhBiaInput = document.getElementById('AnhBia');
            const previewImage = document.getElementById('previewImage');
            const imagePreview = document.getElementById('imagePreview');
            
            if (imagePath) {
                anhBiaInput.value = imagePath;
                previewImage.src = '<?php echo SITE_URL; ?>assets/images/books/' + imagePath;
                imagePreview.style.display = 'block';
            } else {
                imagePreview.style.display = 'none';
            }
        });
    }

    // Allow manual edit of AnhBia to update preview
    const anhBiaEl = document.getElementById('AnhBia');
    if (anhBiaEl) {
        anhBiaEl.addEventListener('input', function() {
            const imagePath = this.value;
            const previewImage = document.getElementById('previewImage');
            const imagePreview = document.getElementById('imagePreview');
            
            if (imagePath) {
                previewImage.src = '<?php echo SITE_URL; ?>assets/images/books/' + imagePath;
                imagePreview.style.display = 'block';
            } else {
                imagePreview.style.display = 'none';
            }
        });
    }
});
</script>

<?php
renderAdminLayout($isEdit ? 'Chỉnh Sửa Sách' : 'Thêm Sách Mới');
?>
