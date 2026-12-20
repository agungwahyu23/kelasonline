Saya memiliki projek E-learning menggunakan codeigniter 3 dengan struktur table database seperti ini
1. appointments
2. cart
3. categories
4. detail_transaction
5. classes
6. discount
7. enrollments
8. mentor_availabilities
9. question_answer
10. progress
11. quiz
12. quiz_question
13. role
14. sections
15. setting
16. transactions
17. user
18. user_answer
19. user_quiz
20. videos
21. video_files
semua table tersebut sudah berjalan normal. Sekarang saya mau membuat fitur cms atau content management system agar ketika ingin menambahkan menu navbar, membuat halaman baru, mengubah banner pada halaman depan, mengubah teks pada banner hero, mengubah urutan atau struktur website misal atas sendiri navbar, hero, kategori, dll itu tidak perlu mengubah kodingan secara manual tapi dapat melalui cms itu.
Buatkan alur pengerjaannya mulai dari persiapan, rancangan table database yang perlu ditambahkan. Gunakan pendekatan best practice dengan kode yang tidak terlalu rumit tidak panjang (DRY), jangan mengubah kode ataupun table yang sudah existing

Struktur folder saya sekarang seperti ini (tidak saya masukkan semua, hanya controller, model, views)
application/
├── controllers/
│   ├── Auth.php
│   ├── Categories.php
│   ├── File controller lain
│
├── models/
│   ├── M_auth.php
│   └── M_crud.php
│   └── M_quiz.php
│
├── views/
│   ├── backend/
│   │   ├── partials/
│   │   │   ├── navbar.php
│   │   │   └── footer.php
│   │   │   └── head.php
│   │   │   └── js.php
│   │   │   └── sidebar.php
│   │   │   └── user_sidebar.php
│   │   ├── categories/
│   │   ├── folder fitur lainnya/
│   │
│   └── frontend/
│       └── course/
│       |   ├── partials/
│       |   │   ├── footer.php
│       |   │   ├── head.php
│       |   │   └── js.php
│       |   │   └── navbar.php
│       |   │   └── sidebar.php
│       |   │   └── sidebar_recursive.php
│       |   │   └── user_sidebar.php
│       |   ├── learn.php
│       └── partials/
│       |   ├── footer.php
│       |   ├── head.php
│       |   ├── header_home.php
│       |   ├── header.php
│       |   ├── js.php
│       └── quiz/
│       └── transaction/
│       └── about.php
│       └── course_detail.php
│       └── course.php
│       └── index.php
│   └── login.php
│   └── register.php


- cms about/page
- [x] kebijakan privasi saat register
- [x] icon dashboard ketika minimize
- upload identitas saat janji temu

- manajemen role
- kode negara untuk telepon
- chat bot
- slider

## Table
1. [x] users
2. [] roles
    - id
    - name
    - description
    - is_active
    - created_at
3. [x] permissions
    - id 
    - key (ex: module.action)
    - name (ex: Create User)
    - module
    - description
4. [] user_roles
    - user_id
    - role_id
5. [] role_permissions
    - role_id
    - permission_id

<!-- Next 13 Juli 2026 -->
1. [x] Atur sidebar sesuai role
2. [x] atur tombol sesuai role

<!-- Next Rabu 22 Juli 2026 -->
1. [x] Memastikan user register harus sebagai student
2. [x] Approval perubahan
3. [x] Log history

<!-- Next Senin 10 Agus 2026 -->
1. [x] Lanjutan Approval perubahan
2. [x] Chat bot

<!-- Next Senin jam 17 -->
1. [x] Pilihan di chatbot
2. [x] Upload KTP
3. [] Bug fix

## Selamat siang, berikut hasil audit sementara:

Admin:
1. [x] Notifikasi lonceng blm aktif
2. [x] ⁠blm bisa upload wav file
3. [x] ⁠tdk ada daftar unduhan dokumen yg telah diupload di portal 

User (Student)
1. [x] Notifikasi lonceng blm aktif
2. ⁠[x] audio yg di materi harus di disable
3. [x] ⁠menu Dashboard mati 
4. [x] ⁠di materi, harus ada tombol “sebelumnya”
5. [x] ⁠tampilan kelas terlaris di Dashboard harus dihapus

<!-- Next Senin -->
1. Fitur lupa password redirect email/wa
2. Admin Upload sertifikat yang bisa didownload siswa/kirim email ke siswa
3. Kalau siswa gagal ujian notif remidi ke siswa

revisi: 
1. [1/2] Ketika sign up, harus ada verifikasi ke email/WA user baru
2. ⁠chatbot yg memiliki opsi bicara dgn admin lngsung mestinya bisa terhubung lngsung dgn admin
3. [x] ⁠ketika data chatbot ditambahkan, data baru tdk muncul di chatbot 
4. ⁠adanya fitur file arsipkan percakapan chatbot, bisa diarsipkan lalu dikirim ke email
4. [] upload dokumen xls, pptx, doc
5. [x] ⁠di bagian kontak kami mestinya ada tulisan utk mengetik saran dan masukan 
6. ⁠admin bisa mengirim notifikasi atau pesan ke student via portal 
 
Mohon dibantu utk Senin lusa dalam merevisi hal2 yg dimaksud, tks

<!-- Next 18 Novem -->
1. [v] Ketika sign up, harus ada verifikasi ke email/WA user baru
2. [v] Fitur lupa password redirect email/wa
3. [v] ⁠adanya fitur file arsipkan percakapan chatbot, bisa diarsipkan lalu dikirim ke email
4. [v] Admin Upload sertifikat yang bisa didownload siswa/kirim ke siswa - [V]
5. [v] ⁠admin bisa mengirim notifikasi atau pesan ke student via portal 
6. [v] ⁠chatbot yg memiliki opsi bicara dgn admin lngsung mestinya bisa terhubung lngsung dgn admin


1. [v] download langsung kedownload
2. [v] ketika klik lihat open new tab
3. [v] tambah qr code