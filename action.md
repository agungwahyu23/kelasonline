## pemeriksaan tombol Create, Update, Delete untuk fitur seperti Available Schedule

1. Tujuan:
   - Verifikasi setiap tombol Create, Update, dan Delete bekerja sesuai alur 
   - Contohnya ada di controller Available Schedule function list.

2. Scope pemeriksaan:
   - Halaman view index, halaman create, halaman edit, dan aksi delete.

3. Checklist tombol Create:
   - Pastikan tombol "Tambah Data" muncul di halaman daftar jika user punya permission create.
   - Pastikan tombol punya class/label yang jelas.

4. Checklist tombol Update/Edit:
   - Pastikan link Edit tersedia untuk setiap baris jika user punya permission edit.

5. Checklist tombol Delete:
   - Pastikan tombol Delete tersedia pada setiap baris jika user punya permission delete.
   - Pastikan delete memicu konfirmasi sebelum menghapus.
   - Pastikan delete menggunakan method POST dan men-trigger reload data setelah berhasil.
   - Pastikan muncul pesan sukses setelah penghapusan.

6. Hal-hal yang perlu diperiksa secara umum:
   - Permission-based rendering: tombol hanya muncul jika permission tersedia.
   - Feedback user (pesan keberhasilan/gagal) muncul sesuai aksi.

