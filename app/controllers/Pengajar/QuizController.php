<?php
/**
 * Pengajar Quiz Controller
 */

class PengajarQuizController extends Controller {
    private $quizModel;
    private $modulModel;
    private $kursusModel;
    
    public function __construct() {
        if (!Auth::isPengajar()) {
            redirect(base_url('/login'));
            exit;
        }
        
        $this->quizModel = new Quiz();
        $this->modulModel = new Modul();
        $this->kursusModel = new Kursus();
    }
    
    /**
     * Create quiz form
     */
    public function create() {
        $moduleId = $this->query('module_id');
        
        if (!$moduleId) {
            Session::flash('error', 'Modul tidak ditemukan');
            redirect(base_url('/pengajar/courses'));
            exit;
        }
        
        $module = $this->modulModel->find($moduleId);
        
        // Verify ownership
        $course = $this->kursusModel->find($module['id_kursus']);
        if ($course['id_pengajar'] != Auth::id()) {
            Session::flash('error', 'Unauthorized');
            redirect(base_url('/pengajar/courses'));
            exit;
        }
        
        $this->view('pengajar/quiz/create', [
            'module' => $module,
            'course' => $course
        ]);
    }
    
    /**
     * Store new quiz
     */
    public function store() {
        $this->validateCsrf();
        
        $validation = new Validator();
        $validation->validate($this->input(), [
            'id_modul' => 'required',
            'judul_kuis' => 'required',
            'deskripsi' => 'required',
            'durasi_menit' => 'required',
            'passing_score' => 'required',
            'max_attempt' => 'required'
        ]);
        
        if ($validation->fails()) {
            Session::flash('errors', $validation->errors());
            Session::flash('old', $this->input());
            redirect(base_url('/pengajar/quiz/create?module_id=' . $this->input('id_modul')));
            exit;
        }
        
        // Create quiz
        $quizId = $this->quizModel->create([
            'id_modul' => $this->input('id_modul'),
            'judul_kuis' => $this->input('judul_kuis'),
            'deskripsi' => $this->input('deskripsi'),
            'durasi_menit' => $this->input('durasi_menit'),
            'passing_score' => $this->input('passing_score'),
            'max_attempt' => $this->input('max_attempt'),
            'is_active' => $this->input('is_active', 1)
        ]);
        
        // Create questions
        $questions = json_decode($this->input('questions_data'), true);
        
        if ($questions) {
            foreach ($questions as $index => $question) {
                $questionId = $this->createQuestion($quizId, $question, $index + 1);
                
                // Create options for multiple choice
                if ($question['tipe'] === 'pilihan_ganda' && isset($question['opsi'])) {
                    $this->createOptions($questionId, $question['opsi']);
                }
            }
        }
        
        Session::flash('success', 'Kuis berhasil dibuat!');
        redirect(base_url('/pengajar/courses'));
    }
    
    /**
     * Create question
     */
    private function createQuestion($quizId, $data, $order) {
        $db = Database::getInstance()->getConnection();
        
        $sql = "INSERT INTO pertanyaan_kuis (id_kuis, pertanyaan, tipe_pertanyaan, poin, jawaban_benar, urutan)
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $quizId,
            $data['pertanyaan'],
            $data['tipe'],
            $data['poin'],
            $data['jawaban_benar'] ?? null,
            $order
        ]);
        
        return $db->lastInsertId();
    }
    
    /**
     * Create options for multiple choice
     */
    private function createOptions($questionId, $options) {
        $db = Database::getInstance()->getConnection();
        
        $sql = "INSERT INTO opsi_jawaban (id_pertanyaan, teks_opsi, is_correct, urutan)
                VALUES (?, ?, ?, ?)";
        
        $stmt = $db->prepare($sql);
        
        foreach ($options as $index => $option) {
            $stmt->execute([
                $questionId,
                $option['teks'],
                $option['is_correct'] ? 1 : 0,
                $index + 1
            ]);
        }
    }
    
    /**
     * Edit quiz
     */
    public function edit($id) {
        $quiz = $this->quizModel->getWithQuestions($id);
        
        if (!$quiz) {
            Session::flash('error', 'Quiz tidak ditemukan');
            redirect(base_url('/pengajar/courses'));
            exit;
        }
        
        // Verify ownership
        $module = $this->modulModel->find($quiz['id_modul']);
        $course = $this->kursusModel->find($module['id_kursus']);
        
        if ($course['id_pengajar'] != Auth::id()) {
            Session::flash('error', 'Unauthorized');
            redirect(base_url('/pengajar/courses'));
            exit;
        }
        
        $this->view('pengajar/quiz/edit', [
            'quiz' => $quiz,
            'module' => $module,
            'course' => $course
        ]);
    }
    
    /**
     * View quiz results
     */
    public function results($id) {
        $quiz = $this->quizModel->find($id);
        
        if (!$quiz) {
            Session::flash('error', 'Quiz tidak ditemukan');
            redirect(base_url('/pengajar/courses'));
            exit;
        }
        
        // Get all attempts
        $sql = "SELECT hk.*, p.nama as nama_peserta
                FROM hasil_kuis hk
                JOIN peserta p ON hk.id_peserta = p.id_peserta
                WHERE hk.id_kuis = ?
                ORDER BY hk.tanggal_mengerjakan DESC";
        
        $stmt = $this->quizModel->query($sql, [$id]);
        $attempts = $stmt->fetchAll();
        
        $this->view('pengajar/quiz/results', [
            'quiz' => $quiz,
            'attempts' => $attempts
        ]);
    }
}
