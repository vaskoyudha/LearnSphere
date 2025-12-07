<?php
/**
 * Peserta Quiz Controller
 */

class PesertaQuizController extends Controller {
    private $quizModel;
    private $pendaftaranModel;
    
    public function __construct() {
        if (!Auth::isPeserta()) {
            redirect(base_url('/login'));
            exit;
        }
        
        $this->quizModel = new Quiz();
        $this->pendaftaranModel = new Pendaftaran();
    }
    
    /**
     * Start quiz
     */
    public function start($id) {
        $quiz = $this->quizModel->getWithQuestions($id);
        
        if (!$quiz) {
            Session::flash('error', 'Kuis tidak ditemukan');
            redirect(base_url('/peserta/courses'));
            exit;
        }
        
        // Check if user is enrolled
        $enrolled = $this->checkEnrollment($quiz['id_kursus']);
        if (!$enrolled) {
            Session::flash('error', 'Anda belum terdaftar di kursus ini');
            redirect(base_url('/courses'));
            exit;
        }
        
        // Check attempt limit
        $attempts = $this->quizModel->getUserAttempts(Auth::id(), $id);
        if (count($attempts) >= $quiz['max_attempt']) {
            Session::flash('error', 'Anda telah mencapai batas maksimal percobaan');
            redirect(base_url('/peserta/courses'));
            exit;
        }
        
        // Shuffle questions if needed
        if ($quiz['is_random']) {
            shuffle($quiz['pertanyaan']);
        }
        
        $this->view('peserta/quiz/start', [
            'quiz' => $quiz,
            'attemptNumber' => count($attempts) + 1
        ]);
    }
    
    /**
     * Submit quiz
     */
    public function submit($id) {
        $this->validateCsrf();
        
        $quiz = $this->quizModel->getWithQuestions($id);
        $answers = $this->input('answers');
        
        // Calculate score
        $totalPoints = 0;
        $earnedPoints = 0;
        $correctCount = 0;
        $totalQuestions = count($quiz['pertanyaan']);
        
        foreach ($quiz['pertanyaan'] as $question) {
            $totalPoints += $question['poin'];
            $userAnswer = $answers[$question['id_pertanyaan']] ?? null;
            
            if ($this->checkAnswer($question, $userAnswer)) {
                $earnedPoints += $question['poin'];
                $correctCount++;
            }
        }
        
        $score = $totalPoints > 0 ? ($earnedPoints / $totalPoints) * 100 : 0;
        $passed = $score >= $quiz['passing_score'];
        
        // Save result
        $db = Database::getInstance()->getConnection();
        $sql = "INSERT INTO hasil_kuis (id_peserta, id_kuis, skor, jumlah_benar, jumlah_salah, is_passed, tanggal_mengerjakan, waktu_pengerjaan)
                VALUES (?, ?, ?, ?, ?, ?, NOW(), ?)";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([
            Auth::id(),
            $id,
            $score,
            $correctCount,
            $totalQuestions - $correctCount,
            $passed ? 1 : 0,
            $this->input('time_spent', 0)
        ]);
        
        $resultId = $db->lastInsertId();
        
        // Save detailed answers
        foreach ($quiz['pertanyaan'] as $question) {
            $userAnswer = $answers[$question['id_pertanyaan']] ?? null;
            $isCorrect = $this->checkAnswer($question, $userAnswer);
            
            $sql = "INSERT INTO jawaban_peserta (id_hasil_kuis, id_pertanyaan, jawaban_peserta, is_correct)
                    VALUES (?, ?, ?, ?)";
            
            $stmt = $db->prepare($sql);
            $stmt->execute([
                $resultId,
                $question['id_pertanyaan'],
                $userAnswer,
                $isCorrect ? 1 : 0
            ]);
        }
        
        // Award points if passed
        if ($passed) {
            $this->awardPoints($quiz);
        }
        
        Session::flash('success', $passed ? 'Selamat! Anda lulus!' : 'Anda belum mencapai passing score');
        redirect(base_url('/peserta/quiz/result/' . $resultId));
    }
    
    /**
     * Check if answer is correct
     */
    private function checkAnswer($question, $userAnswer) {
        if ($userAnswer === null) {
            return false;
        }
        
        switch ($question['tipe_pertanyaan']) {
            case 'pilihan_ganda':
                // Find correct option
                foreach ($question['opsi'] as $option) {
                    if ($option['is_correct'] == 1) {
                        return $option['id_opsi'] == $userAnswer;
                    }
                }
                return false;
                
            case 'benar_salah':
                return strtolower($question['jawaban_benar']) === strtolower($userAnswer);
                
            case 'essay':
                // Essay needs manual grading
                return false;
                
            default:
                return false;
        }
    }
    
    /**
     * Award points to user
     */
    private function awardPoints($quiz) {
        $db = Database::getInstance()->getConnection();
        
        // Update total points
        $sql = "UPDATE peserta SET total_poin = total_poin + ? WHERE id_peserta = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$quiz['poin_kuis'] ?? 10, Auth::id()]);
        
        // Update level if needed
        Auth::updateLevel();
    }
    
    /**
     * View quiz result
     */
    public function result($resultId) {
        $sql = "SELECT hk.*, k.judul_kuis, k.passing_score, k.id_modul
                FROM hasil_kuis hk
                JOIN kuis k ON hk.id_kuis = k.id_kuis
                WHERE hk.id_hasil_kuis = ? AND hk.id_peserta = ?";
        
        $stmt = $this->quizModel->query($sql, [$resultId, Auth::id()]);
        $result = $stmt->fetch();
        
        if (!$result) {
            Session::flash('error', 'Hasil tidak ditemukan');
            redirect(base_url('/peserta/courses'));
            exit;
        }
        
        // Get detailed answers
        $sql = "SELECT jp.*, p.pertanyaan, p.tipe_pertanyaan, p.poin
                FROM jawaban_peserta jp
                JOIN pertanyaan_kuis p ON jp.id_pertanyaan = p.id_pertanyaan
                WHERE jp.id_hasil_kuis = ?
                ORDER BY p.urutan";
        
        $stmt = $this->quizModel->query($sql, [$resultId]);
        $answers = $stmt->fetchAll();
        
        $this->view('peserta/quiz/result', [
            'result' => $result,
            'answers' => $answers
        ]);
    }
    
    /**
     * Check enrollment
     */
    private function checkEnrollment($courseId) {
        $sql = "SELECT COUNT(*) FROM pendaftaran 
                WHERE id_peserta = ? AND id_kursus = ? AND status_verifikasi = 'verified'";
        
        $stmt = $this->pendaftaranModel->query($sql, [Auth::id(), $courseId]);
        return $stmt->fetchColumn() > 0;
    }
}
