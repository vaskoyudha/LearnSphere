/**
 * Video Player Tracking & Controls
 */

(function () {
    'use strict';

    const videoPlayer = document.getElementById('videoPlayer');
    if (!videoPlayer) return;

    let watchedTime = 0;
    let totalDuration = 0;
    let isPlaying = false;
    let trackingInterval = null;

    // Get video type
    const isYouTube = videoPlayer.tagName === 'IFRAME';

    if (!isYouTube) {
        // HTML5 Video Player
        initHTML5Player();
    } else {
        // YouTube Player (basic tracking via iframe)
        initYouTubePlayer();
    }

    /**
     * Initialize HTML5 Video Player
     */
    function initHTML5Player() {
        videoPlayer.addEventListener('loadedmetadata', function () {
            totalDuration = Math.floor(videoPlayer.duration);
            console.log('Video duration:', totalDuration, 'seconds');
        });

        videoPlayer.addEventListener('play', function () {
            isPlaying = true;
            startTracking();
        });

        videoPlayer.addEventListener('pause', function () {
            isPlaying = false;
            stopTracking();
        });

        videoPlayer.addEventListener('ended', function () {
            isPlaying = false;
            stopTracking();
            onVideoComplete();
        });

        // Track time watched
        videoPlayer.addEventListener('timeupdate', function () {
            if (isPlaying) {
                watchedTime = Math.floor(videoPlayer.currentTime);
            }
        });
    }

    /**
     * Initialize YouTube Player (basic)
     */
    function initYouTubePlayer() {
        // For YouTube, we'll use simple time tracking
        // For advanced tracking, you'd need YouTube API
        console.log('YouTube player detected');

        // Simulate tracking
        startTracking();
    }

    /**
     * Start tracking watching time
     */
    function startTracking() {
        if (trackingInterval) return;

        trackingInterval = setInterval(function () {
            if (isPlaying) {
                watchedTime++;
                updateProgress();
            }
        }, 1000);
    }

    /**
     * Stop tracking
     */
    function stopTracking() {
        if (trackingInterval) {
            clearInterval(trackingInterval);
            trackingInterval = null;
        }
    }

    /**
     * Update progress display
     */
    function updateProgress() {
        // Update time spent input
        const timeSpentInput = document.getElementById('timeSpent');
        if (timeSpentInput) {
            timeSpentInput.value = watchedTime;
        }

        // Calculate watch percentage
        if (totalDuration > 0) {
            const watchPercentage = (watchedTime / totalDuration) * 100;

            // Auto-enable complete button after 80% watched
            if (watchPercentage >= 80) {
                enableCompleteButton();
            }
        }
    }

    /**
     * Enable complete button
     */
    function enableCompleteButton() {
        const completeBtn = document.getElementById('completeBtn');
        if (completeBtn) {
            completeBtn.disabled = false;
            completeBtn.classList.add('pulse-animation');
        }
    }

    /**
     * Handle video completion
     */
    function onVideoComplete() {
        console.log('Video completed!');
        enableCompleteButton();

        // Show completion notification
        showNotification('Video selesai! Anda dapat menandai modul sebagai selesai.', 'success');
    }

    /**
     * Show notification
     */
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `video-notification ${type}`;
        notification.innerHTML = `
            <i class="fas fa-check-circle"></i>
            <span>${message}</span>
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.classList.add('show');
        }, 100);

        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 5000);
    }

    // Save progress before leaving page
    window.addEventListener('beforeunload', function () {
        stopTracking();
    });

})();

// Add notification styles
const style = document.createElement('style');
style.textContent = `
.video-notification {
    position: fixed;
    top: 100px;
    right: 20px;
    background: white;
    padding: 1rem 1.5rem;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    display: flex;
    align-items: center;
    gap: 12px;
    transform: translateX(400px);
    transition: transform 0.3s ease;
    z-index: 9999;
}

.video-notification.show {
    transform: translateX(0);
}

.video-notification.success {
    border-left: 4px solid #10b981;
}

.video-notification.success i {
    color: #10b981;
    font-size: 1.5rem;
}

.pulse-animation {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% {
        box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.7);
    }
    50% {
        box-shadow: 0 0 0 10px rgba(102, 126, 234, 0);
    }
}
`;
document.head.appendChild(style);
