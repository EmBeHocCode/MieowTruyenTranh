<?php
/**
 * MUSIC MANAGER - Admin Panel
 * Manage music playlists and upload music files
 */

require_once __DIR__ . '/admin_layout.php';

// Start admin layout
startAdminLayout('Quản lý nhạc');
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="fas fa-music"></i> Quản lý nhạc</h2>
            <p class="text-muted">Tạo playlist mới và upload nhạc vào các playlist</p>
        </div>
    </div>

    <!-- Create Playlist Section -->
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-purple text-white">
                    <i class="fas fa-plus-circle"></i> Tạo Playlist Mới
                </div>
                <div class="card-body">
                    <form id="createPlaylistForm">
                        <div class="mb-3">
                            <label for="playlistName" class="form-label">Tên Playlist <span class="text-danger">*</span></label>
                            <input 
                                type="text" 
                                class="form-control" 
                                id="playlistName" 
                                name="playlistName" 
                                placeholder="Ví dụ: Nhạc Lofi, Nhạc Trẻ, Ballad..." 
                                required
                            >
                            <div class="form-text">
                                Tên playlist sẽ được tự động chuyển thành slug không dấu, viết liền
                            </div>
                            <div id="slugPreview" class="mt-2"></div>
                        </div>
                        <button type="submit" class="btn btn-purple">
                            <i class="fas fa-folder-plus"></i> Tạo Playlist
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-cloud-upload-alt"></i> Upload Nhạc
                </div>
                <div class="card-body">
                    <form id="uploadMusicForm" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="targetPlaylist" class="form-label">Chọn Playlist <span class="text-danger">*</span></label>
                            <select class="form-select" id="targetPlaylist" name="targetPlaylist" required>
                                <option value="">-- Đang tải danh sách playlist --</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="musicFile" class="form-label">Chọn file nhạc <span class="text-danger">*</span></label>
                            <input 
                                type="file" 
                                class="form-control" 
                                id="musicFile" 
                                name="musicFile" 
                                accept=".mp3,.m4a,.ogg,.wav,.flac"
                                multiple
                                required
                            >
                            <div class="form-text">
                                Chấp nhận: MP3, M4A, OGG, WAV, FLAC (tối đa 20MB/file)
                            </div>
                        </div>
                        
                        <!-- Drag & Drop Zone -->
                        <div id="dropZone" class="drop-zone text-center p-4 border-dashed">
                            <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                            <p class="mb-0">Kéo thả file vào đây hoặc click để chọn</p>
                        </div>
                        
                        <button type="submit" class="btn btn-success mt-3">
                            <i class="fas fa-upload"></i> Upload Nhạc
                        </button>
                    </form>
                    
                    <!-- Upload Progress -->
                    <div id="uploadProgress" class="mt-3" style="display: none;">
                        <div class="progress">
                            <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
                        </div>
                        <p id="uploadStatus" class="text-center mt-2 mb-0"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Playlists & Songs Section -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-list"></i> Danh sách Playlist & Nhạc
                </div>
                <div class="card-body">
                    <div id="playlistsContainer">
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-spinner fa-spin fa-2x mb-3"></i>
                            <p>Đang tải danh sách...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="notificationToast" class="toast" role="alert">
        <div class="toast-header">
            <i id="toastIcon" class="fas fa-info-circle me-2"></i>
            <strong id="toastTitle" class="me-auto">Thông báo</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body" id="toastMessage">
            Message here
        </div>
    </div>
</div>

<!-- Load JavaScript -->
<script src="<?php echo SITE_URL; ?>admin/assets/music-manager.js?v=<?php echo ASSET_VERSION; ?>"></script>

<?php
// Render admin layout
renderAdminLayout('Quản lý nhạc');
?>
