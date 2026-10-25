# Plan Implementasi Fitur Arsip Chat Chatbot

## Gambaran Umum
Implementasi fitur untuk mengarsipkan sesi percakapan chatbot. Sesi yang diarsipkan dapat dikirim via email dan diunduh dalam format TXT/JSON.

---

## 1. Perubahan Database

### Tambah Table `chatbot_archives` (baru)
**Alasan**: Menyimpan riwayat percakapan yang diarsipkan user.

```sql
CREATE TABLE `chatbot_archives` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `chat_content` text NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;
```

---

## 2. Controller & Model

### 2.1 Model: `Chatbot_model` (edit)
Tambah method untuk menyimpan data arsip:
- `saveArchive($user_id, $content)`

### 2.2 Controller: `Chatbot` (edit)
Tambah method baru:
- `archive()`: Menangkap chat dari session/UI, simpan ke `chatbot_archives`, return status sukses.
- `download_archive($id)`: Ambil data dari `chatbot_archives`, format ke TXT/JSON, set header untuk download.
- `email_archive($id)`: Ambil data dari `chatbot_archives`, kirim via email user menggunakan library `email` CodeIgniter.

---

## 3. Views

### 3.1 Backend View
- Tambah menu/tombol "Arsip Chat" pada list percakapan (atau di area admin chatbot).
- List data arsip (DataTable).
- Tombol aksi: "Download" dan "Kirim Email".

---

## 4. Workflow Implementasi

1. **Database**: Buat table `chatbot_archives`.
2. **Model**: Tambahkan fungsi database untuk CRUD arsip.
3. **Controller**:
    - Implementasi `archive()` untuk menyimpan session chat yang sedang aktif.
    - Implementasi `download_archive()` untuk generate file.
    - Implementasi `email_archive()` untuk kirim email.
4. **UI**: Tambah button "Arsip" pada widget chatbot (sisi frontend) dan daftar riwayat arsip di panel admin.

---

## 5. Dokumentasi Code
- Tambah docblock pada setiap method baru.
- Gunakan *transaction* jika diperlukan (misal: saat save arsip).
- Pastikan input/data dari user di-*sanitize*.

---

## 6. Testing Checklist
- [ ] User bisa menyimpan chat yang sedang aktif ke arsip.
- [ ] List arsip muncul di dashboard admin.
- [ ] Tombol download menghasilkan file dengan isi yang benar.
- [ ] Tombol kirim email berhasil mengirim isi chat ke email user.
- [ ] Handle error jika user belum login atau data tidak ditemukan.
