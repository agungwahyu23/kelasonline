# Plan Implementasi Fitur Kirim Email Langsung dari Widget Chatbot

## Gambaran Umum
Tambahkan tombol "Kirim Email" langsung pada widget chatbot. User bisa kirim percakapan aktif tanpa harus menyimpan ke arsip dulu. Workflow: widget -> kirim email -> selesai.

---

## 1. Perubahan Database

### Table `chatbot_archives` (sudah ada)
**Status**: Sudah ada migration `db/migration_add_chatbot_archives.sql`.

**Field yang relevan**:
- `user_id`: ID user yang menyimpan
- `chat_content`: isi chat dalam format JSON
- `created_at`: timestamp

**Catatan**: Untuk fitur email langsung, data tidak perlu tersimpan ke database. Cukup langsung kirim email.

---

## 2. Controller & Model

### 2.1 Model: `Chatbot_model` (sudah ada method)
**Sudah ada**:
- `saveArchive($user_id, $content)` (line 315)
- `getArchiveById($id)` (line 342)
- `getArchivesByUser($user_id)` (line 356)
- `deleteArchive($id)` (line 371)

**Perubahan**: Tidak perlu tambah/edit model.

---

### 2.2 Controller: `Chatbot` (sudah ada method)
**Sudah ada**:
- `archive()` (line 331): simpan chat ke database, return archive_id
- `email_archive($id)` (line 373): kirim email dari arsip database
- `download_archive($id)` (line 288): download arsip database

**Method Baru yang Ditambahkan**:

#### `email_direct()`
**Alasan**: Kirim email langsung dari widget tanpa simpan ke arsip dulu.

**Request**:
- Method: POST
- Params: `chat_content` (JSON string)

**Logic**:
```php
1. Validasi AJAX request
2. Validasi user login
3. Decode chat_content (JSON)
4. Ambil email user dari session
5. Format chat content ke HTML
6. Kirim via email library
7. Return status sukses/gagal
```

**Response JSON**:
```json
{
  "success": true/false,
  "message": "Pesan email terkirim",
  "data": null
}
```

---

## 3. Views

### 3.1 Frontend Widget: `frontend/partials/widget.php`
**Lokasi**: Tombol di header widget (sebelah tombol archive).

**Perubahan**:
```html
<!-- Tambah tombol email langsung di samping tombol archive -->
<button type="button" id="chatbot-email" class="btn-widget text-white" title="Kirim Email Percakapan">
    <i class="fa fa-envelope"></i>
</button>
```

**Event Handler**:
```javascript
// Ambil semua messages dari chatbotMessages
// Build JSON: { messages: [...] }
// POST ke site_url('chatbot/email_direct')
// Show alert sukses/gagal
// Close widget setelah sukses
```

---

## 4. Workflow Implementasi

1. **Backend**:
   - Tambah method `email_direct()` di `Chatbot` controller
   - Method ini menerima chat_content, langsung kirim email, tidak simpan ke DB

2. **Frontend**:
   - Tambah tombol "Email" di widget header
   - Event handler ambil semua messages, build JSON, POST ke endpoint baru
   - Tampilkan alert sukses/gagal, lalu close widget

3. **Testing**:
   - Test kirim email langsung dari widget
   - Test validasi user login
   - Test handle error (email user tidak ada, email gagal terkirim)
   - Test format HTML email

---

## 5. Dokumentasi Code

### File: `application/controllers/Chatbot.php`

#### Method `email_direct()`
```php
/**
 * Kirim percakapan chatbot langsung via email tanpa simpan ke arsip.
 * 
 * @return void
 * 
 * Request: POST { chat_content: JSON string }
 * Response: JSON { success: bool, message: string }
 * 
 * Logic:
 * - Validasi AJAX + user login
 * - Decode chat_content
 * - Ambil email user dari session
 * - Format HTML email
 * - Kirim via email library
 * - Return JSON status
 */
```

---

## 6. Testing Checklist

- [ ] Tombol email muncul di widget header
- [ ] User bisa klik tombol email tanpa simpan ke arsip
- [ ] Email terkirim dengan isi chat yang benar
- [ ] Widget close otomatis setelah email terkirim
- [ ] Error handle jika user belum login
- [ ] Error handle jika email user tidak ditemukan
- [ ] Error handle jika email gagal terkirim
- [ ] Format HTML email readable dan rapi

---

## 7. Catatan

- **Jangan ubah method `archive()`**: Method ini untuk simpan ke arsip, berbeda use case dengan `email_direct()`.
- **Jangan simpan ke database**: `email_direct()` hanya kirim email, tidak save ke `chatbot_archives`.
- **Format email**: Gunakan format HTML yang sama dengan `email_archive()` (line 410-431).
- **Validation**: User harus login (cek `session->userdata('user_id')`).

---

## 8. Struktur File yang Dimodifikasi

1. `application/controllers/Chatbot.php`
   - Tambah method `email_direct()`

2. `application/views/frontend/partials/widget.php`
   - Tambah tombol `#chatbot-email`
   - Tambah event handler `$('#chatbot-email').on('click', ...)`

---

## 9. Dependencies

**Sudah ada di project**:
- Library `email` CodeIgniter
- Session library
- AJAX jQuery
- Font Awesome icon

**Tidak perlu install依赖 tambahan**.

---

## 10. Edge Cases

| Case | Handling |
|------|----------|
| User belum login | Return 401 JSON error |
| Email user kosong | Return 400 JSON error |
| Tidak ada chat untuk dikirim | Alert "Tidak ada percakapan untuk dikirim" |
| Email gagal terkirim | Log error, return 500 JSON error |
| Invalid JSON chat_content | Return 400 JSON error |

---

## Implementasi Priority

1. Tambah method `email_direct()` di controller
2. Tambah tombol UI di widget
3. Test endpoint manual via Postman/curl
4. Test di browser widget
5. Fix bug jika ada
