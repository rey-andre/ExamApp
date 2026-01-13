# Project Context: Psychotest Web App with Proctoring

## 1. Project Overview
Saya ingin membuat aplikasi web Psikotes Online. Aplikasi ini memiliki dua peran utama: Admin (mengelola soal) dan User (peserta tes). Fitur kuncinya adalah "Proctoring System" yang mewajibkan peserta menyalakan kamera. Sistem akan mendeteksi wajah secara real-time. Jika wajah tidak terdeteksi atau terdeteksi lebih dari satu orang, sistem akan mencatat pelanggaran dan bisa mendiskualifikasi peserta.

## 2. Tech Stack
- **Backend Framework:** Laravel 12 (Latest).
- **Frontend:** Vue.js 3 (Composition API, `<script setup>`).
- **Glue:** Inertia.js (Monolith structure).
- **Styling:** Tailwind CSS.
- **Database:** MySQL / MariaDB.
- **AI Library:** `face-api.js` (Client-side face detection).
- **Icons:** Lucide-vue or Heroicons.

## 3. Database Schema Structure
Tolong buatkan migration Laravel untuk tabel-tabel berikut:

1. **users** (Standard Laravel)
   - `id`, `name`, `email`, `password`, `role` (enum: 'admin', 'user').
2. **exams** (Paket Soal)
   - `title` (string), `description` (text), `duration_minutes` (int), `is_active` (boolean).
3. **questions** (Bank Soal)
   - `exam_id` (FK), `type` (enum: 'multiple_choice', 'essay'), `question_text` (text), `question_image` (nullable), `options` (JSON - menyimpan opsi A,B,C,D), `correct_answer` (string).
4. **exam_sessions** (Sesi Pengerjaan User)
   - `user_id` (FK), `exam_id` (FK), `start_time` (datetime), `end_time` (datetime), `status` (enum: 'ongoing', 'completed', 'disqualified'), `score` (nullable).
5. **exam_answers** (Jawaban User)
   - `exam_session_id` (FK), `question_id` (FK), `answer` (text).
6. **proctoring_logs** (Log Kecurangan)
   - `exam_session_id` (FK), `incident_type` (string: 'no_face', 'multiple_faces'), `detected_at` (timestamp), `snapshot_path` (nullable string - jika ingin simpan bukti).

## 4. User Flow & Features

### A. Admin Panel
- Login.
- CRUD Exams (Membuat paket soal).
- CRUD Questions (Menambah soal ke dalam paket, support opsi JSON).
- View Results (Melihat hasil tes user dan log proctoring).

### B. User (Exam Process)
1. **Dashboard:** User melihat daftar ujian yang tersedia.
2. **Pre-Flight Check:** User klik ujian -> Masuk halaman persiapan -> Browser meminta izin Kamera & Mic. Jika ditolak, user tidak bisa lanjut.
3. **Exam Interface (Vue Component):**
   - **Layout:** Kiri soal, Kanan atas video stream kamera user (kecil).
   - **Logic `face-api.js`:**
     - Load model saat mounted.
     - Interval check setiap 1 detik.
     - **Rule 1:** Jika wajah = 0, tampilkan warning overlay "Wajah tidak terdeteksi!".
     - **Rule 2:** Jika peringatan muncul > 5 kali berturut-turut, kirim API request ke backend untuk update status session jadi 'disqualified' dan redirect user keluar.
     - **Rule 3:** Jika wajah > 1, catat log "multiple_faces".
4. **Submission:** Timer habis atau user klik submit -> Hitung nilai -> Tampilkan hasil.

## 5. Development Steps (Task untuk AI)
Tolong bantu saya dengan urutan berikut:
1. Setup Model & Migrations sesuai schema di atas.
2. Setup Route & Controller dasar untuk Admin.
3. Buat halaman Vue untuk "ExamInterface" yang mengintegrasikan `face-api.js`. Tolong berikan kode lengkap cara load model face-api di Vue Component.