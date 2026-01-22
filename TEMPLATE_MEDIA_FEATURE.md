# 📝 Dokumentasi: Template Game & Media Upload

## ✅ **MASALAH YANG SUDAH DIPERBAIKI:**

### **Sebelumnya:**
- ❌ Admin membuat template "Kuis Gameshow" dengan fitur video/timer/sound
- ❌ Guru hanya bisa input text pertanyaan + pilihan ganda
- ❌ **TIDAK ADA field untuk upload video/audio/media**

### **Sekarang:**
- ✅ Admin membuat template dengan konfigurasi lengkap
- ✅ Guru bisa **pilih template** yang sudah dibuat admin
- ✅ Guru bisa **upload video, audio, background music**
- ✅ Guru bisa **set timer per soal**
- ✅ Guru bisa **set sound effects** (benar/salah)

---

## 🎯 **FITUR BARU:**

### **1. Di GameResource (Admin/Guru buat Game):**

**Section "Template Game":**
- **Dropdown pilih template** yang sudah dibuat admin
- **Preview template** (nama, deskripsi, jenis)
- **Field konfigurasi JSON** untuk setting custom
- **Auto-fill HTML/CSS/JS** dari template yang dipilih

**Kolom baru di table:**
- **Template** - Menampilkan template yang digunakan (badge biru)

---

### **2. Di QuestionResource (Guru buat Soal):**

**Section "Media & Konfigurasi Template"** (collapsible):

#### **Upload Media:**
1. **Video Pertanyaan** 
   - Format: MP4, AVI, MOV
   - Max: 10MB
   - Untuk: Template Kuis Gameshow

2. **Audio Pertanyaan**
   - Format: MP3, WAV
   - Max: 5MB
   - Untuk: Narasi/suara

3. **Background Music**
   - Format: MP3
   - Max: 5MB
   - Untuk: Musik latar saat soal ditampilkan

#### **Konfigurasi:**
4. **Batas Waktu (Timer)**
   - Input: 5-300 detik
   - Untuk: Countdown per soal

5. **Sound Effects**
   - Key-Value pairs
   - Contoh: 
     - `correct` → `/sounds/correct.mp3`
     - `wrong` → `/sounds/wrong.mp3`
     - `timeout` → `/sounds/timeout.mp3`

---

## 📊 **Database Changes:**

### **Tabel `questions` - Field Baru:**
```sql
- video (string, nullable) - Path video soal
- audio (string, nullable) - Path audio soal
- time_limit (integer, nullable) - Timer dalam detik
- background_music (string, nullable) - Path musik latar
- sound_effects (json, nullable) - Sound effects mapping
```

### **Tabel `games` - Field yang Sudah Ada:**
```sql
- template_id (foreign key) - Link ke game_templates
- config_data (json) - Konfigurasi template
```

---

## 🎮 **Contoh Workflow:**

### **Admin:**
1. Buat template "Kuis Gameshow"
2. Set HTML/CSS/JS dengan placeholder untuk video/timer
3. Set jenis template: `quiz_gameshow`
4. Aktifkan template

### **Guru:**
1. Buat game baru
2. **Pilih template** "Kuis Gameshow" dari dropdown
3. Isi konfigurasi (jika perlu)
4. Buat soal dengan:
   - ✅ Pertanyaan text
   - ✅ Upload video intro (opsional)
   - ✅ Set timer 30 detik
   - ✅ Upload sound effect benar/salah
   - ✅ 4 pilihan ganda
   - ✅ Jawaban benar

### **Siswa:**
1. Mainkan game
2. Lihat video intro (jika ada)
3. Countdown 30 detik muncul
4. Jawab soal
5. Dengar sound effect sesuai jawaban

---

## 📁 **File yang Dimodifikasi:**

1. **Migration:**
   - `2026_01_19_080712_add_media_fields_to_questions_table.php`

2. **Resources:**
   - `app/Filament/Resources/GameResource.php`
   - `app/Filament/Resources/QuestionResource.php`

3. **Models:**
   - `app/Models/Question.php` (fillable updated)
   - `app/Models/Game.php` (relationship sudah ada)

---

## 💡 **Tips Penggunaan:**

### **Untuk Admin:**
- Buat template dengan placeholder yang jelas
- Dokumentasikan konfigurasi yang dibutuhkan
- Test template sebelum publish

### **Untuk Guru:**
- Pilih template yang sesuai dengan materi
- Upload media berkualitas tapi ukuran kecil
- Set timer yang realistis (tidak terlalu cepat/lambat)
- Test game sebelum assign ke siswa

---

## 🚀 **Next Steps (Opsional):**

1. **Validasi dinamis** - Field wajib sesuai template
2. **Preview real-time** - Lihat game sebelum publish
3. **Media library** - Reuse video/audio yang sudah diupload
4. **Template marketplace** - Share template antar admin

---

**Dibuat:** 19 Januari 2026  
**Status:** ✅ SELESAI & TESTED  
**Versi:** 1.0
