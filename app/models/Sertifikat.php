<?php
/**
 * Sertifikat Model
 */

class Sertifikat extends Model {
    public $table = 'sertifikat';
    protected $primaryKey = 'id_sertifikat';
    
    /**
     * Generate unique certificate number
     */
    public function generateCertificateNumber() {
        $prefix = 'CERT';
        $year = date('Y');
        $random = strtoupper(substr(uniqid(), -6));
        return $prefix . '-' . $year . '-' . $random;
    }
    
    /**
     * Get certificate with enrollment and course details
     */
    public function getWithDetails($id) {
        $sql = "SELECT s.*, p.id_peserta, p.id_kursus, p.progress_belajar, p.poin_terkumpul,
                k.nama_kursus, pes.nama as nama_peserta, pes.email,
                peng.nama as nama_pengajar
                FROM sertifikat s
                JOIN pendaftaran p ON s.id_pendaftaran = p.id_pendaftaran
                JOIN kursus k ON p.id_kursus = k.id_kursus
                JOIN peserta pes ON p.id_peserta = pes.id_peserta
                JOIN pengajar peng ON k.id_pengajar = peng.id_pengajar
                WHERE s.id_sertifikat = ?";
        
        $stmt = $this->query($sql, [$id]);
        return $stmt->fetch();
    }
    
    /**
     * Get all certificates with details
     */
    public function getAllWithDetails() {
        $sql = "SELECT s.*, p.id_peserta, p.id_kursus, p.progress_belajar, p.poin_terkumpul,
                k.nama_kursus, pes.nama as nama_peserta, pes.email,
                peng.nama as nama_pengajar
                FROM sertifikat s
                JOIN pendaftaran p ON s.id_pendaftaran = p.id_pendaftaran
                JOIN kursus k ON p.id_kursus = k.id_kursus
                JOIN peserta pes ON p.id_peserta = pes.id_peserta
                JOIN pengajar peng ON k.id_pengajar = peng.id_pengajar
                ORDER BY s.tanggal_dibuat DESC";
        
        $stmt = $this->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Check if enrollment already has a certificate
     */
    public function enrollmentHasCertificate($enrollmentId) {
        $sql = "SELECT COUNT(*) FROM sertifikat WHERE id_pendaftaran = ?";
        $stmt = $this->query($sql, [$enrollmentId]);
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Get certificate by enrollment ID
     */
    public function getByEnrollmentId($enrollmentId) {
        $sql = "SELECT * FROM sertifikat WHERE id_pendaftaran = ? LIMIT 1";
        $stmt = $this->query($sql, [$enrollmentId]);
        return $stmt->fetch();
    }
}

