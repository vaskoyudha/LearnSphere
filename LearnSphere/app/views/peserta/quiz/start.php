<?php ob_start(); ?>

<div class="student-layout">
    <nav class="student-navbar">
        <div class="container">
            <div class="navbar-content">
                <a href="<?= base_url() ?>" class="navbar-brand-small">
                    <div class="logo-icon">🌐</div>
                    <span>LearnSphere</span>
                </a>
                
                <div class="navbar-menu">
                    <a href="<?= base_url('/peserta/dashboard') ?>" class="nav-link">
                        <i class="fas fa-chart-line"></i>
                        Dashboard
                    </a>
                    <a href="<?= base_url('/peserta/courses') ?>" class="nav-link active">
                        <i class="fas fa-book"></i>
                        Kursus Saya
                    </a>
                </div>
            </div>
        </div>
    </nav>
    
    <div class="quiz-page">
        <div class="quiz-container">
            <!-- Quiz Header -->
            <div class="quiz-header-card">
                <div class="quiz-info">
                    <h1 class="quiz-title"><?= e($quiz['judul_kuis']) ?></h1>
                    <p class="quiz-description"><?= e($quiz['deskripsi']) ?></p>
                    
                    <div class="quiz-meta">
                        <div class="meta-item">
                            <i class="fas fa-clock text-primary"></i>
                            <span><?= $quiz['durasi_menit'] ?> menit</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-check-circle text-success"></i>
                            <span>Passing Score: <?= $quiz['passing_score'] ?>%</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-redo text-warning"></i>
                            <span>Percobaan ke-<?= $attemptNumber ?> dari <?= $quiz['max_attempt'] ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="quiz-timer">
                    <div class="timer-label">Sisa Waktu</div>
                    <div class="timer-display" id="timer">
                        <span id="minutes"><?= str_pad($quiz['durasi_menit'], 2, '0', STR_PAD_LEFT) ?></span>:
                        <span id="seconds">00</span>
                    </div>
                </div>
            </div>
            
            <!-- Quiz Form -->
            <form id="quizForm" method="POST" action="<?= base_url('/peserta/quiz/submit/' . $quiz['id_kuis']) ?>">
                <?= CSRF::field() ?>
                <input type="hidden" name="time_spent" id="timeSpent" value="0">
                
                <div class="questions-container">
                    <?php foreach ($quiz['pertanyaan'] as $index => $question): ?>
                    <div class="question-card-quiz">
                        <div class="question-number-badge">
                            Pertanyaan <?= $index + 1 ?> dari <?= count($quiz['pertanyaan']) ?>
                        </div>
                        
                        <h3 class="question-text"><?= e($question['pertanyaan']) ?></h3>
                        
                        <div class="question-meta-row">
                            <span class="question-type">
                                <i class="fas fa-tag"></i>
                                <?php
                                $typeLabels = [
                                    'pilihan_ganda' => 'Pilihan Ganda',
                                    'benar_salah' => 'Benar/Salah',
                                    'essay' => 'Essay'
                                ];
                                echo $typeLabels[$question['tipe_pertanyaan']] ?? 'Unknown';
                                ?>
                            </span>
                            <span class="question-points">
                                <i class="fas fa-star text-warning"></i>
                                <?= $question['poin'] ?> poin
                            </span>
                        </div>
                        
                        <div class="answer-section">
                            <?php if ($question['tipe_pertanyaan'] === 'pilihan_ganda'): ?>
                                <div class="options-grid">
                                    <?php foreach ($question['opsi'] as $option): ?>
                                    <label class="option-label">
                                        <input type="radio" 
                                               name="answers[<?= $question['id_pertanyaan'] ?>]" 
                                               value="<?= $option['id_opsi'] ?>" 
                                               required>
                                        <span class="option-content">
                                            <span class="option-radio"></span>
                                            <span class="option-text"><?= e($option['teks_opsi']) ?></span>
                                        </span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            
                            <?php elseif ($question['tipe_pertanyaan'] === 'benar_salah'): ?>
                                <div class="true-false-options">
                                    <label class="tf-option">
                                        <input type="radio" 
                                               name="answers[<?= $question['id_pertanyaan'] ?>]" 
                                               value="benar" 
                                               required>
                                        <span class="tf-content success">
                                            <i class="fas fa-check-circle"></i>
                                            <span>Benar</span>
                                        </span>
                                    </label>
                                    
                                    <label class="tf-option">
                                        <input type="radio" 
                                               name="answers[<?= $question['id_pertanyaan'] ?>]" 
                                               value="salah" 
                                               required>
                                        <span class="tf-content error">
                                            <i class="fas fa-times-circle"></i>
                                            <span>Salah</span>
                                        </span>
                                    </label>
                                </div>
                            
                            <?php elseif ($question['tipe_pertanyaan'] === 'essay'): ?>
                                <textarea name="answers[<?= $question['id_pertanyaan'] ?>]" 
                                          class="essay-textarea" 
                                          rows="6" 
                                          required
                                          placeholder="Tulis jawaban Anda di sini..."></textarea>
                                <div class="essay-hint">
                                    <i class="fas fa-info-circle"></i>
                                    Jawaban essay akan dinilai oleh instruktur
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Submit Section -->
                <div class="quiz-submit-section">
                    <div class="submit-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <p>Pastikan semua pertanyaan sudah dijawab sebelum submit!</p>
                    </div>
                    <button type="submit" class="btn btn-gradient btn-lg" onclick="return confirmSubmit()">
                        <i class="fas fa-paper-plane"></i>
                        Submit Quiz
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<link rel="stylesheet" href="<?= asset('css/student.css') ?>">
<link rel="stylesheet" href="<?= asset('css/quiz.css') ?>">

<script>
// Timer
let totalSeconds = <?= $quiz['durasi_menit'] * 60 ?>;
let startTime = Date.now();

function updateTimer() {
    if (totalSeconds <= 0) {
        document.getElementById('quizForm').submit();
        return;
    }
    
    totalSeconds--;
    const minutes = Math.floor(totalSeconds / 60);
    const seconds = totalSeconds % 60;
    
    document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
    document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
    
    // Change color when time is running out
    if (totalSeconds < 300) { // 5 minutes
        document.getElementById('timer').style.color = 'var(--color-error)';
    }
    
    // Update time spent
    const timeSpent = Math.floor((Date.now() - startTime) / 1000);
    document.getElementById('timeSpent').value = timeSpent;
}

setInterval(updateTimer, 1000);

function confirmSubmit() {
    return confirm('Apakah Anda yakin ingin submit? Pastikan semua jawaban sudah benar!');
}

// Prevent accidental page close
window.addEventListener('beforeunload', function (e) {
    e.preventDefault();
    e.returnValue = '';
});
</script>

<?php $content = ob_get_clean(); ?>
<?php $title = e($quiz['judul_kuis']); ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
