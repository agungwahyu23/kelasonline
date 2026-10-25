# Plan Implementasi Fitur Lupa Password

## Gambaran Umum
Implementasi fitur "Lupa Password" dengan workflow:
1. User submit email → sistem cek di table `users`
2. Email ditemukan → kirim email berisi link reset password (valid 24 jam)
3. User klik link → form input password baru
4. Password updated → redirect ke login dengan alert sukses
5. Email tidak ditemukan → kembali ke form dengan alert error

---

## 1. Database Schema Update

### Tambah Kolom ke Table `users`
File: `db/migration_add_password_reset.sql` (baru)

Tambah 2 kolom ke table `users`:
```sql
ALTER TABLE `users` ADD COLUMN `password_reset_token` VARCHAR(255) NULL;
ALTER TABLE `users` ADD COLUMN `password_reset_expires_at` DATETIME NULL;
```

**Alasan**: Menyimpan token unik untuk reset dan tracking expiry time.

---

## 2. Views

### 2.1 Halaman Form Lupa Password
File: `application/views/forgot_password.php` (baru)

Isi:
- Form dengan input email
- Validasi HTML5 (type="email")
- Button submit
- Alert pesan error/success (gunakan flashdata)
- Link kembali ke login

Template dari `application/views/login.php` sebagai referensi.

---

### 2.2 Email Template Reset Password
File: `application/views/frontend/emails/reset_password.php` (baru)

Isi (mirip `verify_email.php`):
- Greeting dengan nama user
- Pesan: "Anda menerima permintaan reset password"
- Button link: "Reset Password" dengan href ke `auth/reset_password/{token}`
- Tampilkan URL juga untuk copy-paste
- Info: "Link berlaku 24 jam"
- Disclaimer: "Jika Anda tidak merasa meminta reset, abaikan email ini"

---

### 2.3 Halaman Form Reset Password
File: `application/views/reset_password.php` (baru)

Isi:
- Form dengan input:
  - `password` (required, min 6 chars)
  - `retype_password` (required, harus match password)
- Hidden input `token` (dari URL parameter)
- Button submit "Ubah Password"
- Alert error jika token invalid/expired
- Link kembali ke login

---

## 3. Controller Auth - Methods Baru

File: `application/controllers/Auth.php` (edit)

### 3.1 Method: `forgot_password()`
```
public function forgot_password()
{
    // Load view forgot_password
    // No data needed
}
```

**Tujuan**: Tampil form input email.

---

### 3.2 Method: `process_forgot_password()`
```
public function process_forgot_password()
{
    // 1. Set form validation rule
    //    - email: required, valid_email
    
    // 2. If validation fails
    //    - Load forgot_password view
    //    - Return
    
    // 3. Get email dari POST
    
    // 4. Query cek email di table users
    //    - WHERE email = $email
    
    // 5. If email NOT found
    //    - Set flashdata: 'error' => 'Email tidak ditemukan'
    //    - Redirect ke 'forgot_password'
    //    - Return
    
    // 6. Generate reset token
    //    - $token = bin2hex(random_bytes(32))
    
    // 7. Update users SET password_reset_token, password_reset_expires_at
    //    - expires_at = current time + 24 hours
    //    - WHERE email = $email
    //    - Use transaction (begin, commit, rollback)
    
    // 8. Build reset URL
    //    - $reset_url = site_url('auth/reset_password/' . $token)
    
    // 9. Load email template
    //    - View: 'frontend/emails/reset_password'
    //    - Data: ['name' => user.name, 'reset_url' => $reset_url]
    //    - Return as string (parameter: true)
    
    // 10. Send email
    //     - from: $this->config->item('smtp_user'), 'Foreneco'
    //     - to: $email
    //     - subject: 'Reset Password'
    //     - message: $message (dari step 9)
    
    // 11. If email send fails
    //     - Log error: 'Gagal kirim email reset password ke ' . $email
    //     - Set flashdata: 'warning' => 'Gagal mengirim email. Coba lagi nanti.'
    //     - Redirect ke 'forgot_password'
    //     - Return
    
    // 12. If email send success
    //     - Set flashdata: 'success' => 'Link reset password telah dikirim ke email Anda'
    //     - Redirect ke 'login'
}
```

**Error Handling**:
- Email tidak ditemukan: alert di form
- Email gagal kirim: alert warning, bisa retry

**Pattern**: Persis seperti `process_register()` tapi untuk email reset.

---

### 3.3 Method: `reset_password($token)`
```
public function reset_password($token)
{
    // 1. Check token NULL
    //    - If NULL: show_error('Token tidak valid')
    
    // 2. Query users WHERE password_reset_token = $token
    //    AND password_reset_expires_at >= NOW()
    
    // 3. If user NOT found
    //    - show_error('Link reset tidak valid atau sudah kadaluarsa')
    //    - Return
    
    // 4. Load reset_password view dengan data
    //    - ['token' => $token, 'email' => $user->email]
}
```

**Tujuan**: Tampil form input password baru. Validasi token sebelum render form.

---

### 3.4 Method: `process_reset_password()`
```
public function process_reset_password()
{
    // 1. Set form validation rules
    //    - token: required
    //    - password: required, min_length[6]
    //    - retype_password: required, matches[password]
    //       Message: 'Password tidak sama!'
    
    // 2. If validation fails
    //    - Load reset_password view
    //    - Return
    
    // 3. Get token, password dari POST
    
    // 4. Query users WHERE password_reset_token = $token
    //    AND password_reset_expires_at >= NOW()
    
    // 5. If user NOT found
    //    - Set flashdata: 'error' => 'Token tidak valid atau sudah kadaluarsa'
    //    - Redirect ke 'forgot_password'
    //    - Return
    
    // 6. Hash password
    //    - $hashed_password = sha1($password)
    
    // 7. Update users WHERE id = $user->id
    //    - SET password = $hashed_password
    //    - SET password_reset_token = NULL
    //    - SET password_reset_expires_at = NULL
    //    - SET updated_at = current timestamp
    //    - Use transaction
    
    // 8. If update fails
    //    - Log error
    //    - Set flashdata: 'error' => 'Gagal mengubah password. Coba lagi.'
    //    - Redirect ke 'forgot_password'
    //    - Return
    
    // 9. If update success
    //    - Set flashdata: 'success' => 'Password berhasil diubah. Silakan login.'
    //    - Redirect ke 'login'
}
```

**Pattern**: Mirip `process_register()` tapi untuk update password.

---

## 4. Routes Update

File: `application/config/routes.php` (edit jika perlu)

Tambah routes (jika belum auto-route):
```php
$route['forgot_password'] = 'auth/forgot_password';
$route['forgot_password/process'] = 'auth/process_forgot_password';
$route['reset_password/(:any)'] = 'auth/reset_password/$1';
$route['reset_password/process'] = 'auth/process_reset_password';
```

Atau gunakan form action: `action="<?= base_url('auth/process_forgot_password') ?>"` di view.

---

## 5. Dokumentasi Code

### Di setiap method, tambah docblock:
```php
/**
 * [Nama method singkat]
 * 
 * @return void
 * 
 * Logic:
 * - Step 1: ...
 * - Step 2: ...
 */
public function method_name() { }
```

### Inline comments:
- Kelompokkan logic per step dengan comment # STEP 1: ..., # STEP 2: ...
- Jelaskan why, bukan what (jika tidak obvious)

### Contoh:
```php
// Generate reset token (unique untuk identifikasi request lupa password)
$token = bin2hex(random_bytes(32));
```

---

## 6. Testing Checklist (untuk Junior Dev)

**Manual Test**:
- [ ] Form forgot_password muncul saat akses `/forgot_password`
- [ ] Submit email kosong → validation error
- [ ] Submit email invalid format → validation error
- [ ] Submit email tidak ada di DB → alert email tidak ditemukan, redirect ke form
- [ ] Submit email valid → email terkirim, redirect ke login dengan alert sukses
- [ ] Klik link email → form reset_password muncul
- [ ] Submit password kosong → validation error
- [ ] Submit password < 6 chars → validation error
- [ ] Submit password tidak match → validation error
- [ ] Submit password valid → password updated, redirect ke login dengan alert sukses
- [ ] Buka reset_password dengan token invalid → error page
- [ ] Buka reset_password setelah 24 jam → error page (token expired)
- [ ] Login dengan password baru → berhasil

---

## 7. Notes

### Best Practice Diterapkan:
- **DRY**: Reuse email config dan token generation pattern dari register
- **Transaction**: Gunakan untuk data consistency (begin → commit/rollback)
- **Error Handling**: Try-catch + logging untuk email send failure
- **Security**: Validasi token dengan time check, hash password dengan sha1
- **User Feedback**: Flash data untuk pesan error/success/warning

### Tidak Mengubah:
- Folder struktur existing
- Method login/register/logout
- Email configuration
- Database tables (hanya tambah kolom)

### Future Improvement (tidak ada di plan ini):
- Rate limit pada process_forgot_password (prevent abuse)
- Audit log untuk password reset
- 2FA verification saat reset
