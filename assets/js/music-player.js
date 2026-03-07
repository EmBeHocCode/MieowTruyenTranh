/**
 * MUSIC PLAYER - MieowShop
 * Floating music player with playlist support
 */

class MusicPlayer {
    constructor() {
        this.audio = new Audio();
        this.currentPlaylist = null;
        this.currentSongIndex = 0;
        this.playlists = [];
        this.isPlaying = false;
        this.volume = 0.5;
        this.playbackRate = 1.0;
        this.stateKey = 'musicPlayerState'; // Key for sessionStorage
        
        this.init();
    }
    
    async init() {
        // Load playlists from API
        await this.loadPlaylists();
        
        // Setup audio element
        this.audio.volume = this.volume;
        this.audio.playbackRate = this.playbackRate;
        
        // Bind events
        this.bindEvents();
        
        // Try to restore previous state first
        const restored = this.restoreState();
        
        if (!restored) {
            // Set default playlist if available and no state to restore
            if (this.playlists.length > 0) {
                this.selectPlaylist(this.playlists[0].folder);
                // Try auto play with user interaction detection
                this.tryAutoPlay();
            }
        }
        
        // Save state periodically (less frequent on mobile for performance)
        const saveInterval = window.innerWidth <= 768 ? 3000 : 1000;
        setInterval(() => this.saveState(), saveInterval);
    }
    
    tryAutoPlay() {
        // Wait for any user interaction before auto-playing
        const startPlayOnInteraction = () => {
            this.play();
            // Remove listeners after first interaction
            document.removeEventListener('click', startPlayOnInteraction);
            document.removeEventListener('keydown', startPlayOnInteraction);
            document.removeEventListener('scroll', startPlayOnInteraction);
        };
        
        // Try to play immediately (might work if user already interacted)
        this.audio.play()
            .then(() => {
                this.isPlaying = true;
                this.updatePlayButton();
            })
            .catch(() => {
                // If autoplay is blocked, wait for user interaction
                console.log('Autoplay blocked, waiting for user interaction...');
                document.addEventListener('click', startPlayOnInteraction, { once: true });
                document.addEventListener('keydown', startPlayOnInteraction, { once: true });
                document.addEventListener('scroll', startPlayOnInteraction, { once: true });
            });
    }
    
    async loadPlaylists() {
        try {
            // Use global SITE_URL from footer.php
            const apiUrl = (typeof SITE_URL !== 'undefined' ? SITE_URL : window.location.origin + '/') + 'api/get_music_files.php';
            const response = await fetch(apiUrl);
            const data = await response.json();
            
            console.log('Playlist API Response:', data); // Debug log
            
            if (data.success && data.playlists.length > 0) {
                this.playlists = data.playlists;
                this.populatePlaylistSelector();
            } else {
                this.showError('Không tìm thấy playlist nào');
                // Update selector to show error
                const selector = document.getElementById('playlistSelector');
                if (selector) {
                    selector.innerHTML = '<option value="">Không có playlist</option>';
                }
            }
        } catch (error) {
            console.error('Error loading playlists:', error);
            this.showError('Lỗi khi tải danh sách nhạc');
            // Update selector to show error
            const selector = document.getElementById('playlistSelector');
            if (selector) {
                selector.innerHTML = '<option value="">Lỗi tải danh sách</option>';
            }
        }
    }
    
    populatePlaylistSelector() {
        const selector = document.getElementById('playlistSelector');
        if (!selector) return;
        
        selector.innerHTML = '';
        
        this.playlists.forEach(playlist => {
            const option = document.createElement('option');
            option.value = playlist.folder;
            option.textContent = `${playlist.name} (${playlist.songs.length} bài)`;
            selector.appendChild(option);
        });
    }
    
    selectPlaylist(folderName) {
        const playlist = this.playlists.find(p => p.folder === folderName);
        if (!playlist || playlist.songs.length === 0) {
            this.showError('Playlist không có bài hát');
            return;
        }
        
        this.currentPlaylist = playlist;
        this.currentSongIndex = 0;
        this.loadCurrentSong();
        this.saveState(); // Save when playlist changes
    }
    
    loadCurrentSong() {
        if (!this.currentPlaylist || !this.currentPlaylist.songs[this.currentSongIndex]) {
            return;
        }
        
        const song = this.currentPlaylist.songs[this.currentSongIndex];
        this.audio.src = song.url;
        this.updateNowPlaying(song.title);
        
        // Auto play if was playing
        if (this.isPlaying) {
            this.play();
        }
    }
    
    updateNowPlaying(title) {
        const songTitleEl = document.querySelector('.song-title');
        if (songTitleEl) {
            songTitleEl.textContent = title;
        }
    }
    
    play() {
        this.audio.play()
            .then(() => {
                this.isPlaying = true;
                this.updatePlayButton();
                this.startVinylSpin();
                this.saveState(); // Save when play state changes
            })
            .catch(err => {
                console.error('Play error:', err);
                this.showError('Lỗi khi phát nhạc');
            });
    }
    
    pause() {
        this.audio.pause();
        this.isPlaying = false;
        this.updatePlayButton();
        this.stopVinylSpin();
        this.saveState(); // Save when play state changes
    }
    
    togglePlay() {
        if (this.isPlaying) {
            this.pause();
        } else {
            this.play();
        }
    }
    
    next() {
        if (!this.currentPlaylist) return;
        
        this.currentSongIndex++;
        if (this.currentSongIndex >= this.currentPlaylist.songs.length) {
            this.currentSongIndex = 0; // Loop to first song
        }
        
        this.loadCurrentSong();
        this.saveState(); // Save when song changes
    }
    
    previous() {
        if (!this.currentPlaylist) return;
        
        this.currentSongIndex--;
        if (this.currentSongIndex < 0) {
            this.currentSongIndex = this.currentPlaylist.songs.length - 1; // Loop to last song
        }
        
        this.loadCurrentSong();
        this.saveState(); // Save when song changes
    }
    
    setVolume(value) {
        this.volume = value;
        this.audio.volume = value;
        this.saveState(); // Save when volume changes
    }
    
    setPlaybackRate(rate) {
        this.playbackRate = rate;
        this.audio.playbackRate = rate;
        this.updateSpeedDisplay();
        this.saveState(); // Save when speed changes
    }
    
    updateSpeedDisplay() {
        const speedValue = document.getElementById('speedValue');
        if (speedValue) {
            speedValue.textContent = this.playbackRate.toFixed(2) + 'x';
        }
    }
    
    seek(time) {
        this.audio.currentTime = time;
    }
    
    updatePlayButton() {
        const playBtn = document.getElementById('playBtn');
        if (!playBtn) return;
        
        const icon = playBtn.querySelector('svg use');
        if (!icon) return;
        
        if (this.isPlaying) {
            icon.setAttribute('href', '#icon-pause');
        } else {
            icon.setAttribute('href', '#icon-play');
        }
    }
    
    startVinylSpin() {
        const vinyl = document.getElementById('vinylDisc');
        if (vinyl) {
            vinyl.classList.add('spinning');
        }
    }
    
    stopVinylSpin() {
        const vinyl = document.getElementById('vinylDisc');
        if (vinyl) {
            vinyl.classList.remove('spinning');
        }
    }
    
    formatTime(seconds) {
        if (isNaN(seconds)) return '0:00';
        
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${secs.toString().padStart(2, '0')}`;
    }
    
    updateTimeDisplay() {
        const currentTime = this.audio.currentTime || 0;
        const duration = this.audio.duration || 0;
        
        const timeDisplay = document.getElementById('timeDisplay');
        if (timeDisplay) {
            timeDisplay.textContent = `${this.formatTime(currentTime)} / ${this.formatTime(duration)}`;
        }
        
        const timeline = document.getElementById('timeline');
        if (timeline && duration > 0) {
            timeline.max = duration;
            timeline.value = currentTime;
        }
    }
    
    showError(message) {
        const errorEl = document.querySelector('.music-player-error');
        if (errorEl) {
            errorEl.textContent = message;
            errorEl.classList.add('active');
            
            setTimeout(() => {
                errorEl.classList.remove('active');
            }, 5000);
        }
    }
    
    saveState() {
        if (!this.currentPlaylist) return;
        
        const state = {
            playlistFolder: this.currentPlaylist.folder,
            songIndex: this.currentSongIndex,
            currentTime: this.audio.currentTime || 0,
            isPlaying: this.isPlaying,
            volume: this.volume,
            playbackRate: this.playbackRate
        };
        
        try {
            // Check if sessionStorage is available
            if (typeof sessionStorage !== 'undefined' && sessionStorage) {
                sessionStorage.setItem(this.stateKey, JSON.stringify(state));
            }
        } catch (e) {
            // Silently fail - tracking prevention or private mode
            // Player will still work, just won't persist state
        }
    }
    
    restoreState() {
        try {
            // Check if sessionStorage is available
            if (typeof sessionStorage === 'undefined' || !sessionStorage) {
                return false;
            }
            
            const savedState = sessionStorage.getItem(this.stateKey);
            if (!savedState) return false;
            
            const state = JSON.parse(savedState);
            
            // Find the playlist
            const playlist = this.playlists.find(p => p.folder === state.playlistFolder);
            if (!playlist) return false;
            
            // Restore playlist and song
            this.currentPlaylist = playlist;
            this.currentSongIndex = state.songIndex || 0;
            this.volume = state.volume || 0.5;
            this.playbackRate = state.playbackRate || 1.0;
            this.audio.volume = this.volume;
            this.audio.playbackRate = this.playbackRate;
            
            // Update UI
            const selector = document.getElementById('playlistSelector');
            if (selector) {
                selector.value = state.playlistFolder;
            }
            
            const volumeSlider = document.getElementById('volumeSlider');
            if (volumeSlider) {
                volumeSlider.value = this.volume;
            }
            
            const speedSlider = document.getElementById('speedSlider');
            if (speedSlider) {
                speedSlider.value = this.playbackRate;
            }
            this.updateSpeedDisplay();
            
            // Load the song
            this.loadCurrentSong();
            
            // Restore playback position
            this.audio.currentTime = state.currentTime || 0;
            
            // Restore playing state if was playing
            if (state.isPlaying) {
                this.tryAutoPlay();
                this.startVinylSpin(); // Start vinyl animation when restoring playing state
            }
            
            console.log('Player state restored:', state);
            return true;
            
        } catch (e) {
            // Silently fail - tracking prevention or private mode
            return false;
        }
    }
    
    bindEvents() {
        // Music icon click - toggle popup
        const musicIcon = document.querySelector('.music-player-icon');
        if (musicIcon) {
            musicIcon.addEventListener('click', () => {
                const popup = document.querySelector('.music-player-popup');
                if (popup) {
                    popup.classList.toggle('active');
                }
            });
        }
        
        // Playlist selector change
        const playlistSelector = document.getElementById('playlistSelector');
        if (playlistSelector) {
            playlistSelector.addEventListener('change', (e) => {
                this.selectPlaylist(e.target.value);
            });
        }
        
        // Control buttons
        const prevBtn = document.getElementById('prevBtn');
        if (prevBtn) {
            prevBtn.addEventListener('click', () => this.previous());
        }
        
        const playBtn = document.getElementById('playBtn');
        if (playBtn) {
            playBtn.addEventListener('click', () => this.togglePlay());
        }
        
        const nextBtn = document.getElementById('nextBtn');
        if (nextBtn) {
            nextBtn.addEventListener('click', () => this.next());
        }
        
        // Timeline slider
        const timeline = document.getElementById('timeline');
        if (timeline) {
            timeline.addEventListener('input', (e) => {
                this.seek(parseFloat(e.target.value));
            });
        }
        
        // Volume slider
        const volumeSlider = document.getElementById('volumeSlider');
        if (volumeSlider) {
            volumeSlider.value = this.volume;
            volumeSlider.addEventListener('input', (e) => {
                this.setVolume(parseFloat(e.target.value));
            });
        }
        
        // Playback speed slider
        const speedSlider = document.getElementById('speedSlider');
        if (speedSlider) {
            speedSlider.value = this.playbackRate;
            speedSlider.addEventListener('input', (e) => {
                this.setPlaybackRate(parseFloat(e.target.value));
            });
        }
        
        // Reset speed button
        const resetSpeedBtn = document.getElementById('resetSpeedBtn');
        if (resetSpeedBtn) {
            resetSpeedBtn.addEventListener('click', () => {
                const speedSlider = document.getElementById('speedSlider');
                if (speedSlider) {
                    speedSlider.value = 1.0;
                }
                this.setPlaybackRate(1.0);
            });
        }
        
        // Audio element events
        this.audio.addEventListener('timeupdate', () => {
            this.updateTimeDisplay();
        });
        
        this.audio.addEventListener('ended', () => {
            this.next(); // Auto play next song
        });
        
        this.audio.addEventListener('loadedmetadata', () => {
            this.updateTimeDisplay();
        });
        
        this.audio.addEventListener('error', (e) => {
            console.error('Audio error:', e);
            this.showError('Lỗi khi tải file nhạc');
            this.isPlaying = false;
            this.updatePlayButton();
        });
        
        // Close popup when clicking outside
        document.addEventListener('click', (e) => {
            const popup = document.querySelector('.music-player-popup');
            const icon = document.querySelector('.music-player-icon');
            
            if (popup && icon && 
                !popup.contains(e.target) && 
                !icon.contains(e.target) && 
                popup.classList.contains('active')) {
                popup.classList.remove('active');
            }
        });
    }
}

// Initialize player when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.musicPlayer = new MusicPlayer();
});
