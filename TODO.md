# TODO - Fitur Login, Register, Forgot Password

- [x] Tambah controller: RegisterController
- [x] Tambah controller: ForgotPasswordController
- [x] Tambah controller: ResetPasswordController
- [x] Update routes/web.php dengan route register + forgot + reset password
- [x] Tambah view: resources/views/auth/register.blade.php
- [x] Tambah view: resources/views/auth/forgot-password.blade.php
- [x] Tambah view: resources/views/auth/reset-password.blade.php
- [x] Update view login.blade.php: link ke Forgot Password dan Register
- [ ] Verifikasi manual di browser:
  - [ ] register sukses dan diarahkan ke admin/dashboard
  - [ ] forgot password menampilkan status sukses (butuh konfigurasi mail driver jika pakai email beneran)
  - [ ] reset password mengubah password dan bisa login

Catatan:
- `php artisan test` gagal karena environment test menggunakan sqlite in-memory tapi driver sqlite tidak tersedia.

