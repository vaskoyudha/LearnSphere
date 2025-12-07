-- =============================================
-- Migration: Add telepon column to admin, pengajar, and peserta tables
-- Date: 2025-12-01
-- =============================================

-- Add telepon column to admin table
ALTER TABLE admin 
ADD COLUMN telepon VARCHAR(20) AFTER email;

-- Add telepon column to pengajar table
ALTER TABLE pengajar 
ADD COLUMN telepon VARCHAR(20) AFTER email;

-- Add telepon column to peserta table
ALTER TABLE peserta 
ADD COLUMN telepon VARCHAR(20) AFTER email;
