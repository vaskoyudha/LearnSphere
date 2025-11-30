<?php
/**
 * Input Validation Class
 */

class Validator {
    protected $errors = [];
    protected $data = [];
    
    /**
     * Validate data against rules
     */
    public function validate($data, $rules) {
        $this->data = $data;
        $this->errors = [];
        
        foreach ($rules as $field => $ruleSet) {
            $ruleArray = explode('|', $ruleSet);
            
            foreach ($ruleArray as $rule) {
                $this->applyRule($field, $data[$field] ?? null, $rule);
            }
        }
        
        return empty($this->errors);
    }
    
    /**
     * Apply single validation rule
     */
    protected function applyRule($field, $value, $rule) {
        // Required
        if ($rule === 'required' && ($value === null || $value === '')) {
            $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . " wajib diisi";
            return;
        }
        
        // Email
        if ($rule === 'email' && $value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . " harus berupa email yang valid";
            return;
        }
        
        // Min length
        if (strpos($rule, 'min:') === 0 && $value) {
            $min = (int) str_replace('min:', '', $rule);
            if (strlen($value) < $min) {
                $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . " minimal {$min} karakter";
            }
            return;
        }
        
        // Max length
        if (strpos($rule, 'max:') === 0 && $value) {
            $max = (int) str_replace('max:', '', $rule);
            if (strlen($value) > $max) {
                $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . " maksimal {$max} karakter";
            }
            return;
        }
        
        // Unique
        if (strpos($rule, 'unique:') === 0 && $value) {
            [$table, $column, $exceptId] = array_pad(explode(',', str_replace('unique:', '', $rule)), 3, null);
            
            if ($this->recordExists($table, $column ?: $field, $value, $exceptId)) {
                $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . " sudah terdaftar";
            }
            return;
        }
        
        // Numeric
        if ($rule === 'numeric' && $value && !is_numeric($value)) {
            $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . " harus berupa angka";
            return;
        }
        
        // Confirmed (for password confirmation)
        if ($rule === 'confirmed') {
            $confirmField = $field . '_confirmation';
            if (!isset($this->data[$confirmField]) || $value !== $this->data[$confirmField]) {
                $this->errors[$field][] = "Konfirmasi " . str_replace('_', ' ', $field) . " tidak cocok";
            }
            return;
        }
    }
    
    /**
     * Check if record exists in database
     */
    protected function recordExists($table, $field, $value, $exceptId = null) {
        $db = Database::getInstance()->getConnection();
        
        if ($exceptId) {
            $stmt = $db->prepare("SELECT COUNT(*) FROM {$table} WHERE {$field} = ? AND id != ?");
            $stmt->execute([$value, $exceptId]);
        } else {
            $stmt = $db->prepare("SELECT COUNT(*) FROM {$table} WHERE {$field} = ?");
            $stmt->execute([$value]);
        }
        
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Get validation errors
     */
    public function errors() {
        return $this->errors;
    }
    
    /**
     * Get first error for a field
     */
    public function firstError($field) {
        return $this->errors[$field][0] ?? null;
    }
}
