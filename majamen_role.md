# RBAC (Role Based Access Control) Specification

## Background

Project ini menggunakan CodeIgniter 3.

Saat ini sudah memiliki tabel:

- permissions
- roles
- role_permissions
- user_roles

JANGAN mengubah struktur tabel tersebut kecuali benar-benar diperlukan.
JANGAN menghapus kode yang sudah ada.
JANGAN melakukan refactor besar.
JANGAN mengubah alur bisnis existing.

Semua implementasi harus bersifat backward compatible.

---

# Objective

Bangun sistem Role Based Access Control (RBAC) yang production-ready dengan prinsip least privilege.

Semua akses harus dikontrol menggunakan permission.

Role hanya berfungsi sebagai kumpulan permission.

Tidak boleh ada pengecekan role secara langsung di controller atau view kecuali benar-benar diperlukan.

Contoh yang BENAR:

hasPermission('users.read')

Contoh yang SALAH:

if(role == 'Master')

---

# Existing Roles

Role yang tersedia:

- Master
- Marketing
- HRD
- Curriculum
- Operasional
- Finance

Master memiliki seluruh permission.

Role lainnya hanya memiliki permission sesuai kebutuhan.

---

# Permission Naming Standard

Gunakan format:

action.modul

Contoh:

read.dashboard

read.users

create.users

update.users

delete.users

read.permissions

update.permissions

Gunakan naming yang konsisten untuk seluruh module.

---

# Sidebar Authorization

Sidebar HARUS otomatis menyesuaikan permission.

Contoh:

Jika user tidak memiliki

users.read

maka menu User tidak tampil.

Jika user memiliki

courses.read

maka menu Course tampil.

Tidak boleh hanya hidden menggunakan javascript.

Permission harus dicek di server-side.

Buat helper atau library agar di view cukup seperti:

can('users.read')

atau

permission('users.read')

---

# Controller Authorization

Setiap endpoint wajib memiliki authorization.

Contoh

create user

wajib memiliki

users.create

edit user

users.update

delete user

users.delete

Jika tidak memiliki permission maka tampilkan:

HTTP 403

atau redirect ke halaman forbidden.

Jangan hanya menyembunyikan tombol.

Semua endpoint tetap harus diamankan.

---

# Button Authorization

Semua tombol harus mengikuti permission.

Contoh:

Tambah User

create.users

Edit

update.users

Delete

delete.users

Contoh penggunaan di view:

<?php if(can('create.users')): ?>

<button>Tambah</button>

<?php endif; ?>

---

# Approval Workflow

Beberapa perubahan memerlukan approval.

Contoh:

Role Operasional

boleh melakukan update user.

Tetapi perubahan TIDAK langsung diterapkan.

Flow:

Operasional

↓

mengubah data

↓

data masuk approval

↓

Master menerima approval

↓

Master approve

↓

baru data asli berubah.

Jika reject

data lama tetap dipakai.

---

# Approval Modules

Sistem approval harus reusable.

Jangan hanya berlaku untuk User.

Harus dapat digunakan untuk:

User

Course

Student

Transaction

Setting

Module lain di masa depan.

Gunakan design yang scalable.

---

# Approval Table

Jika diperlukan, AI boleh membuat tabel tambahan.

Contoh:

approval_requests

approval_histories

atau nama lain yang lebih baik.

Namun jangan mengubah tabel existing.

---

# Approval Data

Approval minimal menyimpan:

id

module

record_id

action

old_data

new_data

requested_by

requested_at

approved_by

approved_at

status

reason

Status:

pending

approved

rejected

cancelled

old_data dan new_data disimpan dalam JSON.

---

# Audit Log

Semua aktivitas penting harus memiliki audit log.

Minimal:

Login

Create

Update

Delete

Approve

Reject

Export

---

# Helper

Jika diperlukan buat helper baru.

Misalnya:

can()

hasPermission()

isMaster()

currentUser()

permissionList()

Helper harus reusable.

---

# Library

Jika diperlukan buat library Authorization.

Library bertugas:

mengambil permission user

cache permission

cek permission

cek multiple permission

super admin bypass

---

# Performance

Permission tidak boleh query database setiap request.

Gunakan salah satu:

Session

Cache

Redis

atau mekanisme terbaik.

Permission cukup di-load saat login.

---

# Middleware

Karena CI3 tidak memiliki middleware bawaan, buat mekanisme yang setara.

Misalnya:

MY_Controller

atau hook

agar authorization tidak berulang di semua controller.

---

# Error Handling

Unauthorized:

HTTP 403

Forbidden page.

Jangan redirect ke login jika sudah login.

---

# Security

Semua validasi dilakukan server-side.

Jangan percaya validasi javascript.

Seluruh endpoint harus aman meskipun user memanggil endpoint langsung.

---

# Coding Standard

Ikuti style project existing.

Jangan mengubah struktur folder tanpa alasan.

Gunakan dependency yang sudah ada.

Jangan menambahkan package baru jika tidak diperlukan.

---

# Compatibility

Implementasi harus kompatibel dengan:

CodeIgniter 3

PHP existing project

Existing database

Existing login

Existing session

---

# Migration Strategy

AI wajib mengimplementasikan secara bertahap.

Tahapan:

1. Analisis project
2. Identifikasi login flow
3. Identifikasi sidebar
4. Identifikasi base controller
5. Buat helper authorization
6. Integrasikan helper
7. Integrasikan sidebar
8. Integrasikan controller
9. Integrasikan tombol
10. Tambahkan approval workflow
11. Tambahkan audit log
12. Testing

Jangan mengubah semuanya sekaligus.

---

# Before Modifying Any File

AI WAJIB:

- menjelaskan alasan perubahan
- menjelaskan dampaknya
- menunjukkan file yang akan diubah
- menunggu persetujuan jika perubahan besar

---

# Output Format

Setiap perubahan harus ditampilkan dengan format:

## Analisis

...

## File yang diubah

...

## Alasan

...

## Kode

...

## Dampak

...

## Langkah berikutnya

...

Jangan pernah melakukan perubahan tanpa penjelasan.