/**
 * MUSIC MANAGER - JavaScript
 * Handle playlist creation, music upload, drag-drop
 */

// Get SITE_URL from PHP
const SITE_URL = window.location.origin + '/';

class MusicManager {
    constructor() {
        this.playlists = [];
        this.init();
    }
    
    init() {
        // Load existing playlists
        this.loadPlaylists();
        
        // Bind form events
        this.bindCreatePlaylistForm();
        this.bindUploadMusicForm();
        this.bindDragAndDrop();
        this.bindPlaylistNameInput();
    }
    
    // ========== PLAYLIST LOADING ==========
    
    async loadPlaylists() {
        try {
            const response = await fetch(SITE_URL + 'api/get_music_files.php');
            const data = await response.json();
            
            if (data.success && data.playlists) {
                this.playlists = data.playlists;
                this.updatePlaylistSelector();
                this.renderPlaylistsList();
            } else {
                this.renderEmptyState();
            }
        } catch (error) {
            console.error('Error loading playlists:', error);
            this.showNotification('error', 'Lỗi', 'Không thể tải danh sách playlist');
            this.renderEmptyState();
        }
    }
    
    updatePlaylistSelector() {
        const selector = document.getElementById('targetPlaylist');
        if (!selector) return;
        
        if (this.playlists.length === 0) {
            selector.innerHTML = '<option value="">Chưa có playlist nào</option>';
            selector.disabled = true;
            return;
        }
        
        selector.disabled = false;
        selector.innerHTML = '<option value="">-- Chọn playlist --</option>';
        
        this.playlists.forEach(playlist => {
            const option = document.createElement('option');
            option.value = playlist.folder;
            option.textContent = `${playlist.name} (${playlist.songs.length} bài)`;
            selector.appendChild(option);
        });
    }
    
    renderPlaylistsList() {
        const container = document.getElementById('playlistsContainer');
        if (!container) return;
        
        if (this.playlists.length === 0) {
            this.renderEmptyState();
            return;
        }
        
        let html = '<div class="row">';
        
        this.playlists.forEach(playlist => {
            html += `
                <div class="col-md-6 col-lg-4 mb-4" data-playlist="${this.escapeHtml(playlist.folder)}">
                    <div class="playlist-card">
                        <div class="playlist-header">
                            <h5><i class="fas fa-folder-open"></i> ${this.escapeHtml(playlist.name)}</h5>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-purple">${playlist.songs.length} bài</span>
                                <button class="btn btn-sm btn-danger btn-delete-playlist" data-playlist="${this.escapeHtml(playlist.folder)}" title="Xóa playlist">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="playlist-songs">
                            ${playlist.songs.length === 0 ? '<p class="text-muted text-center py-3">Chưa có bài hát nào</p>' : ''}
                            <ul class="song-list">
                                ${playlist.songs.map(song => `
                                    <li class="song-item" data-file="${this.escapeHtml(song.file)}">
                                        <div class="song-info">
                                            <i class="fas fa-music text-muted me-2"></i>
                                            <span title="${this.escapeHtml(song.title)}">${this.escapeHtml(song.title)}</span>
                                        </div>
                                        <button class="btn-delete-song" data-playlist="${this.escapeHtml(playlist.folder)}" data-file="${this.escapeHtml(song.file)}" title="Xóa bài hát">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </li>
                                `).join('')}
                            </ul>
                        </div>
                    </div>
                </div>
            `;
        });
        
        html += '</div>';
        container.innerHTML = html;
        
        // Bind delete events after rendering
        this.bindDeleteEvents();
    }
    
    renderEmptyState() {
        const container = document.getElementById('playlistsContainer');
        if (!container) return;
        
        container.innerHTML = `
            <div class="text-center text-muted py-5">
                <i class="fas fa-folder-open fa-3x mb-3"></i>
                <p>Chưa có playlist nào. Hãy tạo playlist đầu tiên!</p>
            </div>
        `;
    }
    
    // ========== CREATE PLAYLIST ==========
    
    bindPlaylistNameInput() {
        const input = document.getElementById('playlistName');
        const preview = document.getElementById('slugPreview');
        
        if (!input || !preview) return;
        
        input.addEventListener('input', (e) => {
            const name = e.target.value.trim();
            if (name) {
                const slug = this.generateSlug(name);
                preview.innerHTML = `<small class="text-muted">Slug: <code>${slug}</code></small>`;
            } else {
                preview.innerHTML = '';
            }
        });
    }
    
    bindCreatePlaylistForm() {
        const form = document.getElementById('createPlaylistForm');
        if (!form) return;
        
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const nameInput = document.getElementById('playlistName');
            const name = nameInput.value.trim();
            
            if (!name) {
                this.showNotification('error', 'Lỗi', 'Vui lòng nhập tên playlist');
                return;
            }
            
            // Disable form
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang tạo...';
            
            try {
                const response = await fetch(SITE_URL + 'api/create_playlist.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ name })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.showNotification('success', 'Thành công', data.message);
                    nameInput.value = '';
                    document.getElementById('slugPreview').innerHTML = '';
                    
                    // Reload playlists
                    await this.loadPlaylists();
                } else {
                    this.showNotification('error', 'Lỗi', data.error || 'Không thể tạo playlist');
                }
            } catch (error) {
                console.error('Error creating playlist:', error);
                this.showNotification('error', 'Lỗi', 'Không thể kết nối đến server');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });
    }
    
    // ========== UPLOAD MUSIC ==========
    
    bindUploadMusicForm() {
        const form = document.getElementById('uploadMusicForm');
        if (!form) return;
        
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const playlistSelect = document.getElementById('targetPlaylist');
            const fileInput = document.getElementById('musicFile');
            
            const playlist = playlistSelect.value;
            const files = fileInput.files;
            
            if (!playlist) {
                this.showNotification('error', 'Lỗi', 'Vui lòng chọn playlist');
                return;
            }
            
            if (files.length === 0) {
                this.showNotification('error', 'Lỗi', 'Vui lòng chọn file nhạc');
                return;
            }
            
            await this.uploadFiles(playlist, files);
        });
    }
    
    async uploadFiles(playlist, files) {
        const progressDiv = document.getElementById('uploadProgress');
        const progressBar = document.getElementById('progressBar');
        const statusText = document.getElementById('uploadStatus');
        const submitBtn = document.querySelector('#uploadMusicForm button[type="submit"]');
        
        progressDiv.style.display = 'block';
        submitBtn.disabled = true;
        
        let successCount = 0;
        let errorCount = 0;
        
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            const progress = Math.round(((i + 1) / files.length) * 100);
            
            progressBar.style.width = progress + '%';
            statusText.textContent = `Đang upload ${i + 1}/${files.length}: ${file.name}`;
            
            const formData = new FormData();
            formData.append('playlist', playlist);
            formData.append('file', file);
            
            try {
                const response = await fetch(SITE_URL + 'api/upload_music.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    successCount++;
                } else {
                    errorCount++;
                    console.error(`Upload failed for ${file.name}:`, data.error);
                }
            } catch (error) {
                errorCount++;
                console.error(`Upload error for ${file.name}:`, error);
            }
        }
        
        // Reset form
        document.getElementById('uploadMusicForm').reset();
        progressDiv.style.display = 'none';
        submitBtn.disabled = false;
        
        // Show result
        if (errorCount === 0) {
            this.showNotification('success', 'Thành công', `Đã upload ${successCount} file thành công`);
        } else {
            this.showNotification('warning', 'Hoàn thành', `Thành công: ${successCount}, Lỗi: ${errorCount}`);
        }
        
        // Reload playlists
        await this.loadPlaylists();
    }
    
    // ========== DRAG & DROP ==========
    
    bindDragAndDrop() {
        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('musicFile');
        
        if (!dropZone || !fileInput) return;
        
        // Click to select files
        dropZone.addEventListener('click', () => {
            fileInput.click();
        });
        
        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
            });
        });
        
        // Highlight drop zone when dragging over
        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => {
                dropZone.classList.add('drag-over');
            });
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => {
                dropZone.classList.remove('drag-over');
            });
        });
        
        // Handle dropped files
        dropZone.addEventListener('drop', (e) => {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            fileInput.files = files;
            
            // Show file count
            if (files.length > 0) {
                dropZone.innerHTML = `
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <p class="mb-0">${files.length} file đã chọn</p>
                `;
            }
        });
        
        // Update drop zone when files selected via input
        fileInput.addEventListener('change', () => {
            const files = fileInput.files;
            if (files.length > 0) {
                dropZone.innerHTML = `
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <p class="mb-0">${files.length} file đã chọn</p>
                `;
            }
        });
    }
    
    // ========== DELETE FUNCTIONS ==========
    
    bindDeleteEvents() {
        // Delete song buttons
        document.querySelectorAll('.btn-delete-song').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                const playlist = btn.dataset.playlist;
                const file = btn.dataset.file;
                
                if (!confirm(`Bạn có chắc muốn xóa bài hát "${file}"?`)) {
                    return;
                }
                
                await this.deleteSong(playlist, file);
            });
        });
        
        // Delete playlist buttons
        document.querySelectorAll('.btn-delete-playlist').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                const playlist = btn.dataset.playlist;
                
                if (!confirm(`Bạn có chắc muốn xóa toàn bộ playlist "${playlist}"?\n\nTất cả bài hát trong playlist này sẽ bị xóa!`)) {
                    return;
                }
                
                await this.deletePlaylist(playlist);
            });
        });
    }
    
    async deleteSong(playlist, file) {
        try {
            const response = await fetch(SITE_URL + 'api/delete_music.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ playlist, file })
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.showNotification('success', 'Thành công', data.message);
                // Reload playlists
                await this.loadPlaylists();
            } else {
                this.showNotification('error', 'Lỗi', data.error || 'Không thể xóa bài hát');
            }
        } catch (error) {
            console.error('Error deleting song:', error);
            this.showNotification('error', 'Lỗi', 'Không thể kết nối đến server');
        }
    }
    
    async deletePlaylist(playlist) {
        try {
            const response = await fetch(SITE_URL + 'api/delete_playlist.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ playlist })
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.showNotification('success', 'Thành công', data.message);
                // Reload playlists
                await this.loadPlaylists();
            } else {
                this.showNotification('error', 'Lỗi', data.error || 'Không thể xóa playlist');
            }
        } catch (error) {
            console.error('Error deleting playlist:', error);
            this.showNotification('error', 'Lỗi', 'Không thể kết nối đến server');
        }
    }
    
    // ========== UTILITIES ==========
    
    generateSlug(str) {
        // Convert Vietnamese to non-accented
        str = str.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        
        // Replace đ/Đ
        str = str.replace(/đ/g, 'd').replace(/Đ/g, 'D');
        
        // Convert to lowercase
        str = str.toLowerCase();
        
        // Remove all non-alphanumeric characters
        str = str.replace(/[^a-z0-9]/g, '');
        
        return str;
    }
    
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    showNotification(type, title, message) {
        const toast = document.getElementById('notificationToast');
        const toastIcon = document.getElementById('toastIcon');
        const toastTitle = document.getElementById('toastTitle');
        const toastMessage = document.getElementById('toastMessage');
        
        if (!toast) return;
        
        // Set icon and color based on type
        let iconClass = 'fa-info-circle text-info';
        if (type === 'success') iconClass = 'fa-check-circle text-success';
        else if (type === 'error') iconClass = 'fa-exclamation-circle text-danger';
        else if (type === 'warning') iconClass = 'fa-exclamation-triangle text-warning';
        
        toastIcon.className = 'fas ' + iconClass + ' me-2';
        toastTitle.textContent = title;
        toastMessage.textContent = message;
        
        // Show toast using Bootstrap
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    new MusicManager();
});
