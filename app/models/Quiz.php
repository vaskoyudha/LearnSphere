<?php
/**
 * Quiz Model
 */

class Quiz extends Model {
    protected $table = 'kuis';
    protected $primaryKey = 'id_kuis';
    
    /**
     * Get quiz with module info
     */
    public function getWithModule($id) {
        $sql = "SELECT k.*, m.nama_modul, m.id_kursus
                FROM kuis k
                JOIN modul m ON k.id_modul = m.id_modul
                WHERE k.id_kuis = ?";
        
        $stmt = $this->query($sql, [$id]);
        return $stmt->fetch();
    }
    
    /**
     * Get quizzes by module
     */
    public function getByModule($moduleId) {
        return $this->where('id_modul', $moduleId);
    }
    
    /**
     * Get quiz with questions
     */
    public function getWithQuestions($id) {
        $quiz = $this->find($id);
        
        if ($quiz) {
            $sql = "SELECT * FROM pertanyaan_kuis 
                    WHERE id_kuis = ? 
                    ORDER BY urutan";
            
            $stmt = $this->query($sql, [$id]);
            $quiz['pertanyaan'] = $stmt->fetchAll();
            
            // Get options for each question
            foreach ($quiz['pertanyaan'] as &$question) {
                if ($question['tipe_pertanyaan'] === 'pilihan_ganda') {
                    $sql = "SELECT * FROM opsi_jawaban 
                            WHERE id_pertanyaan = ? 
                            ORDER BY urutan";
                    
                    $stmt = $this->query($sql, [$question['id_pertanyaan']]);
                    $question['opsi'] = $stmt->fetchAll();
                }
            }
        }
        
        return $quiz;
    }
    
    /**
     * Get user attempts
     */
    public function getUserAttempts($userId, $quizId) {
        $sql = "SELECT * FROM hasil_kuis 
                WHERE id_peserta = ? AND id_kuis = ? 
                ORDER BY tanggal_mengerjakan DESC";
        
        $stmt = $this->query($sql, [$userId, $quizId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get best score
     */
    public function getBestScore($userId, $quizId) {
        $sql = "SELECT MAX(skor) as best_score 
                FROM hasil_kuis 
                WHERE id_peserta = ? AND id_kuis = ?";
        
        $stmt = $this->query($sql, [$userId, $quizId]);
        $result = $stmt->fetch();
        return $result['best_score'] ?? 0;
    }
}
