-- ============================================================
-- Online Course Enrollment System - Supabase SQL Schema
-- Run this script in the Supabase SQL Editor
-- ============================================================

CREATE TABLE IF NOT EXISTS public.enrollments (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    enrollment_id TEXT NOT NULL UNIQUE,
    full_name TEXT NOT NULL,
    date_of_birth DATE NOT NULL,
    gender TEXT NOT NULL CHECK (gender IN ('Male', 'Female', 'Other')),
    email TEXT NOT NULL,
    mobile TEXT NOT NULL,
    address TEXT NOT NULL,
    city TEXT NOT NULL,
    state TEXT NOT NULL,
    pincode TEXT NOT NULL,
    qualification TEXT NOT NULL CHECK (
        qualification IN ('10th', '12th', 'Diploma', 'Undergraduate', 'Postgraduate')
    ),
    institution TEXT NOT NULL,
    passing_year INTEGER NOT NULL,
    percentage TEXT NOT NULL,
    course_category TEXT NOT NULL,
    course_name TEXT NOT NULL,
    course_duration TEXT NOT NULL,
    course_fee NUMERIC(10, 2) NOT NULL,
    enrollment_date TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

-- Helpful index for looking up enrollments by email or enrollment_id
CREATE INDEX IF NOT EXISTS idx_enrollments_email ON public.enrollments (email);
CREATE INDEX IF NOT EXISTS idx_enrollments_date ON public.enrollments (enrollment_date DESC);

-- Enable Row Level Security (RLS)
ALTER TABLE public.enrollments ENABLE ROW LEVEL SECURITY;

-- Grant table and sequence privileges
GRANT USAGE ON SCHEMA public TO anon, service_role;
GRANT ALL ON public.enrollments TO service_role;
GRANT INSERT ON public.enrollments TO anon;
GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO anon, service_role;

-- ============================================================
-- Students Table (for Login, Registration & Personal Dashboard)
-- ============================================================
CREATE TABLE IF NOT EXISTS public.students (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    full_name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_students_email ON public.students (email);

ALTER TABLE public.students ENABLE ROW LEVEL SECURITY;

CREATE POLICY "Service role can manage students"
ON public.students
FOR ALL
TO service_role
USING (true)
WITH CHECK (true);

GRANT ALL ON public.students TO service_role;
GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO service_role;

-- Policy: Allow server-side service_role full access (service_role bypasses RLS by default,
-- and this explicit policy documents intent).
-- Never expose the service_role key in client-side JavaScript.
CREATE POLICY "Service role can manage enrollments"
ON public.enrollments
FOR ALL
TO service_role
USING (true)
WITH CHECK (true);

-- Optional: If you use the anon key from PHP instead of service_role,
-- allow INSERT only for anon (do NOT allow anon SELECT so student PII stays private).
CREATE POLICY "Allow server-side enrollment inserts"
ON public.enrollments
FOR INSERT
TO anon
WITH CHECK (true);
