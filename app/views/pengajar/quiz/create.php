<?php ob_start(); ?>

<div class="instructor-layout">
    <?php include APP_PATH . '/views/pengajar/partials/navbar.php'; ?>
    
    <div class="instructor-content">
        <div class="container">
            <div class="page-header">
                <div>
                    <nav class="breadcrumb-nav">
                        <a href="<?= base_url('/pengajar/dashboard') ?>">Dashboard</a>
                        <i class="fas fa-chevron-right"></i>
                        <a href="<?= base_url('/pengajar/courses') ?>">Kursus</a>
                        <i class="fas fa-chevron-right"></i>
                        <span><?= e($course['nama_kursus']) ?></span>
                        <i class="fas fa-chevron-right"></i>
                        <span>Buat Kuis</span>
                    </nav>
                    <h1 class="page-title">Buat Kuis Baru</h1>
                    <p class="text-muted">Modul: <?= e($module['nama_modul']) ?></p>
                </div>
            </div>
            
            <form id="quizForm" method="POST" action="<?= base_url('/pengajar/quiz/store') ?>">
                <?= CSRF::field() ?>
                <input type="hidden" name="id_modul" value="<?= $module['id_modul'] ?>">
                <input type="hidden" name="questions_data" id="questionsData">
                
                <div class="quiz-form-grid">
                    <!-- Quiz Info Card -->
                    <div class="form-card">
                        <h3><i class="fas fa-info-circle text-primary"></i> Informasi Kuis</h3>
                        
                        <div class="form-group">
                            <label>Judul Kuis *</label>
                            <input type="text" name="judul_kuis" class="form-control" required 
                                   placeholder="Contoh: Quiz Pemahaman Dasar React">
                        </div>
                        
                        <div class="form-group">
                            <label>Deskripsi *</label>
                            <textarea name="deskripsi" class="form-control" rows="3" required
                                      placeholder="Deskripsi singkat tentang kuis ini..."></textarea>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Durasi (menit) *</label>
                                <input type="number" name="durasi_menit" class="form-control" required 
                                       min="1" value="30">
                            </div>
                            
                            <div class="form-group">
                                <label>Passing Score (%) *</label>
                                <input type="number" name="passing_score" class="form-control" required 
                                       min="0" max="100" value="70">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Maksimal Percobaan *</label>
                                <input type="number" name="max_attempt" class="form-control" required 
                                       min="1" value="3">
                            </div>
                            
                            <div class="form-group">
                                <label>Status</label>
                                <select name="is_active" class="form-control">
                                    <option value="1">Aktif</option>
                                    <option value="0">Draft</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Questions Builder -->
                    <div class="form-card questions-builder">
                        <div class="card-header-flex">
                            <h3><i class="fas fa-question-circle text-success"></i> Pertanyaan</h3>
                            <button type="button" class="btn btn-primary btn-sm" onclick="addQuestion()">
                                <i class="fas fa-plus"></i>
                                Tambah Pertanyaan
                            </button>
                        </div>
                        
                        <div id="questionsList" class="questions-list">
                            <div class="empty-questions">
                                <i class="fas fa-clipboard-question"></i>
                                <p>Belum ada pertanyaan. Klik "Tambah Pertanyaan" untuk memulai.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-actions">
                    <a href="<?= base_url('/pengajar/courses') ?>" class="btn btn-outline">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>
                    <button type="submit" class="btn btn-gradient btn-lg">
                        <i class="fas fa-save"></i>
                        Simpan Kuis
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<link rel="stylesheet" href="<?= asset('css/instructor.css') ?>">
<link rel="stylesheet" href="<?= asset('css/quiz-builder.css') ?>">

<script>
let questions = [];
let questionCounter = 0;

function addQuestion() {
    questionCounter++;
    const questionId = `q${questionCounter}`;
    
    const question = {
        id: questionId,
        pertanyaan: '',
        tipe: 'pilihan_ganda',
        poin: 10,
        jawaban_benar: '',
        opsi: []
    };
    
    questions.push(question);
    renderQuestions();
}

function removeQuestion(id) {
    if (confirm('Hapus pertanyaan ini?')) {
        questions = questions.filter(q => q.id !== id);
        renderQuestions();
    }
}

function addOption(questionId) {
    const question = questions.find(q => q.id === questionId);
    if (question) {
        question.opsi.push({
            teks: '',
            is_correct: false
        });
        renderQuestions();
    }
}

function removeOption(questionId, index) {
    const question = questions.find(q => q.id === questionId);
    if (question) {
        question.opsi.splice(index, 1);
        renderQuestions();
    }
}

function updateQuestionType(questionId, type) {
    const question = questions.find(q => q.id === questionId);
    if (question) {
        question.tipe = type;
        if (type === 'pilihan_ganda' && question.opsi.length === 0) {
            question.opsi = [
                { teks: '', is_correct: false },
                { teks: '', is_correct: false }
            ];
        }
        renderQuestions();
    }
}

function setCorrectOption(questionId, optionIndex) {
    const question = questions.find(q => q.id === questionId);
    if (question) {
        question.opsi.forEach((opt, i) => {
            opt.is_correct = i === optionIndex;
        });
        renderQuestions();
    }
}

function renderQuestions() {
    const container = document.getElementById('questionsList');
    
    if (questions.length === 0) {
        container.innerHTML = `
            <div class="empty-questions">
                <i class="fas fa-clipboard-question"></i>
                <p>Belum ada pertanyaan. Klik "Tambah Pertanyaan" untuk memulai.</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = questions.map((q, index) => `
        <div class="question-card" data-id="${q.id}">
            <div class="question-header">
                <span class="question-number">Pertanyaan #${index + 1}</span>
                <button type="button" class="btn btn-sm btn-error" onclick="removeQuestion('${q.id}')">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            
            <div class="question-body">
                <div class="form-group">
                    <label>Pertanyaan</label>
                    <textarea class="form-control" rows="2" required
                              onchange="questions.find(q => q.id === '${q.id}').pertanyaan = this.value"
                              placeholder="Tulis pertanyaan...">${q.pertanyaan}</textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Tipe Pertanyaan</label>
                        <select class="form-control" onchange="updateQuestionType('${q.id}', this.value)">
                            <option value="pilihan_ganda" ${q.tipe === 'pilihan_ganda' ? 'selected' : ''}>Pilihan Ganda</option>
                            <option value="benar_salah" ${q.tipe === 'benar_salah' ? 'selected' : ''}>Benar/Salah</option>
                            <option value="essay" ${q.tipe === 'essay' ? 'selected' : ''}>Essay</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Poin</label>
                        <input type="number" class="form-control" min="1" value="${q.poin}"
                               onchange="questions.find(q => q.id === '${q.id}').poin = parseInt(this.value)">
                    </div>
                </div>
                
                ${q.tipe === 'pilihan_ganda' ? `
                    <div class="options-section">
                        <div class="section-label">
                            <span>Opsi Jawaban</span>
                            <button type="button" class="btn btn-sm btn-outline" onclick="addOption('${q.id}')">
                                <i class="fas fa-plus"></i> Tambah Opsi
                            </button>
                        </div>
                        ${q.opsi.map((opt, i) => `
                            <div class="option-item">
                                <input type="radio" name="correct_${q.id}" ${opt.is_correct ? 'checked' : ''}
                                       onchange="setCorrectOption('${q.id}', ${i})" title="Tandai sebagai jawaban benar">
                                <input type="text" class="form-control" placeholder="Opsi ${i + 1}" value="${opt.teks}"
                                       onchange="questions.find(q => q.id === '${q.id}').opsi[${i}].teks = this.value">
                                <button type="button" class="btn btn-sm btn-error" onclick="removeOption('${q.id}', ${i})">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        `).join('')}
                    </div>
                ` : ''}
                
                ${q.tipe === 'benar_salah' ? `
                    <div class="form-group">
                        <label>Jawaban Benar</label>
                        <select class="form-control" onchange="questions.find(q => q.id === '${q.id}').jawaban_benar = this.value">
                            <option value="benar" ${q.jawaban_benar === 'benar' ? 'selected' : ''}>Benar</option>
                            <option value="salah" ${q.jawaban_benar === 'salah' ? 'selected' : ''}>Salah</option>
                        </select>
                    </div>
                ` : ''}
                
                ${q.tipe === 'essay' ? `
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        Pertanyaan essay memerlukan penilaian manual oleh instruktur.
                    </div>
                ` : ''}
            </div>
        </div>
    `).join('');
}

// Form submission
document.getElementById('quizForm').addEventListener('submit', function(e) {
    document.getElementById('questionsData').value = JSON.stringify(questions);
    
    if (questions.length === 0) {
        e.preventDefault();
        alert('Tambahkan minimal 1 pertanyaan!');
        return false;
    }
});
</script>

<?php $content = ob_get_clean(); ?>
<?php $title = 'Buat Kuis'; ?>
<?php include APP_PATH . '/views/layouts/app.php'; ?>
