-- Migration: Add new fields to profiles table
-- Run this if you already have the database set up

USE safephoneagent;

-- Add new columns if they don't exist
ALTER TABLE profiles 
ADD COLUMN IF NOT EXISTS date_of_birth DATE NULL AFTER phone,
ADD COLUMN IF NOT EXISTS address TEXT NULL AFTER lga,
ADD COLUMN IF NOT EXISTS bank_name VARCHAR(100) NULL AFTER id_document_url,
ADD COLUMN IF NOT EXISTS account_number VARCHAR(20) NULL AFTER bank_name,
ADD COLUMN IF NOT EXISTS account_name VARCHAR(255) NULL AFTER account_number;
