# Dokumentasi Implementasi TOTP (Two-Factor Authentication)

## Ringkasan

TOTP (Time-based One-Time Password) adalah metode autentikasi dua faktor yang menggunakan waktu sebagai komponen untuk menghasilkan kode OTP. Implementasi ini akan menambahkan lapisan keamanan ekstra pada sistem login admin.

---

## Tujuan

1. Meningkatkan keamanan akun admin dengan 2FA
2. Kompatibel dengan aplikasi authenticator populer (Google Authenticator, Authy, dll)
3. Menyediakan recovery codes sebagai backup
4. Integrasi seamless dengan sistem login yang sudah ada

---

## Stack Teknologi

| Komponen | Teknologi |
|----------|-----------|
| Framework | Laravel |
| Authentication | Laravel Fortify |
| TOTP Library | pragmarx/google2fa-laravel (via Fortify) |
| Frontend | Blade + Bootstrap 5 + JavaScript |
| QR Code | bacon/bacon-qr-code (dependency Fortify) |

---

## Struktur File yang Akan Dibuat/Dimodifikasi

### File Baru

```
resources/
    views/
        pages/
            admin/
                two_factor/
                    index.blade.php

    js/
        views/
            pages/
                admin/
                    two_factor.js

app/
    Http/
        Controllers/
            Admin/
                TwoFactorController.php
```

### File yang Dimodifikasi

```
routes/
    web_admin.php

resources/
    views/
        pages/
            admin/
                profile.blade.php
```

---

## Fitur yang Akan Diimplementasi

### 1. Halaman Pengaturan 2FA
- Menampilkan status 2FA (aktif/nonaktif)
- Tombol untuk mengaktifkan/menonaktifkan 2FA
- Informasi waktu aktivasi jika sudah aktif

### 2. Aktivasi 2FA
- Generate secret key
- Tampilkan QR Code untuk di-scan
- Tampilkan secret key manual (untuk input manual)
- Form input kode konfirmasi
- Validasi kode sebelum aktivasi

### 3. Recovery Codes
- Generate 8 recovery codes
- Tampilkan codes setelah aktivasi
- Opsi regenerate codes
- Download codes sebagai file .txt
- Copy codes ke clipboard

### 4. Deaktivasi 2FA
- Konfirmasi password sebelum deaktivasi
- Hapus secret key dan recovery codes dari database

### 5. Login dengan 2FA
- Redirect ke halaman input kode setelah password valid
- Opsi gunakan recovery code sebagai alternatif
- Rate limiting untuk mencegah brute force

---

## UX Research dan Best Practices

Berdasarkan riset UX dari Smashing Magazine dan berbagai sumber:

### Prinsip Utama

1. Jangan memblokir copy-paste pada input kode
   - User mungkin menggunakan password manager
   - Memudahkan input dari authenticator app

2. Berikan konteks yang jelas
   - Jelaskan apa itu 2FA dan manfaatnya
   - Tampilkan step-by-step yang jelas saat setup

3. Recovery adalah prioritas
   - Pastikan user menyimpan recovery codes
   - Berikan multiple format (copy, download)
   - Warning yang jelas tentang pentingnya menyimpan codes

4. Feedback yang informatif
   - Loading state saat proses
   - Success/error message yang jelas
   - Konfirmasi visual setelah aksi berhasil

5. Minimalkan friction
   - Jangan paksa user setup 2FA (opsional)
   - Proses setup dalam satu halaman (tidak banyak redirect)
   - Gunakan modal untuk konfirmasi, bukan halaman terpisah

### Flow yang Direkomendasikan

Aktivasi:
1. User melihat status 2FA (nonaktif)
2. Klik tombol "Aktifkan"
3. Modal muncul dengan QR code dan secret key
4. User scan QR atau input manual ke authenticator
5. User input kode 6 digit untuk konfirmasi
6. Jika valid, tampilkan recovery codes
7. User harus acknowledge bahwa sudah menyimpan codes
8. 2FA aktif

Login dengan 2FA:
1. User input email dan password
2. Jika credentials valid dan 2FA aktif, redirect ke halaman kode
3. User input kode dari authenticator
4. Atau klik "Gunakan recovery code" jika tidak ada akses ke authenticator
5. Login berhasil

Deaktivasi:
1. User klik "Nonaktifkan 2FA"
2. Modal konfirmasi muncul
3. User input password saat ini
4. 2FA dinonaktifkan

---

## Database Schema

Kolom yang sudah ada di tabel users (dari migration Fortify):

| Kolom | Tipe | Deskripsi |
|-------|------|-----------|
| two_factor_secret | text (encrypted) | Secret key untuk generate TOTP |
| two_factor_recovery_codes | text (encrypted) | JSON array 8 recovery codes |
| two_factor_confirmed_at | timestamp | Waktu konfirmasi 2FA |

---

## Routes

```php
// routes/web_admin.php

$prefix = "two-factor";
Route::prefix($prefix)->controller(TwoFactorController::class)->group(function () use ($name, $prefix) {
    $name = "$name.$prefix"; // admin.two-factor
    Route::get('/', 'index')->name($name);
    Route::post('/enable', 'enable')->name("$name.enable");
    Route::post('/confirm', 'confirm')->name("$name.confirm");
    Route::delete('/disable', 'disable')->name("$name.disable");
    Route::post('/recovery-codes', 'regenerateRecoveryCodes')->name("$name.recovery-codes");
});
```

---

## API Endpoints

### 1. GET /admin/two-factor
Menampilkan halaman pengaturan 2FA

### 2. POST /admin/two-factor/enable
Memulai proses aktivasi 2FA

Request: -

Response:
```json
{
    "success": true,
    "svg": "<svg>...</svg>",
    "secret": "JBSWY3DPEHPK3PXP"
}
```

### 3. POST /admin/two-factor/confirm
Konfirmasi kode untuk mengaktifkan 2FA

Request:
```json
{
    "code": "123456"
}
```

Response (success):
```json
{
    "success": true,
    "recovery_codes": [
        "ABCDE-12345",
        "FGHIJ-67890",
        "..."
    ]
}
```

Response (error):
```json
{
    "success": false,
    "message": "Kode tidak valid"
}
```

### 4. DELETE /admin/two-factor/disable
Menonaktifkan 2FA

Request:
```json
{
    "password": "current_password"
}
```

Response:
```json
{
    "success": true,
    "message": "Two-factor authentication berhasil dinonaktifkan"
}
```

### 5. POST /admin/two-factor/recovery-codes
Regenerate recovery codes

Request: -

Response:
```json
{
    "success": true,
    "recovery_codes": [...]
}
```

---

## Security Considerations

1. Enkripsi Secret Key
   - Secret key dienkripsi sebelum disimpan ke database
   - Menggunakan Laravel encryption (APP_KEY)

2. Rate Limiting
   - Maksimal 5 percobaan per menit untuk verifikasi kode
   - Sudah dikonfigurasi di FortifyServiceProvider

3. Password Confirmation
   - Menonaktifkan 2FA memerlukan konfirmasi password
   - Mencegah unauthorized disable

4. Recovery Codes
   - Setiap code hanya bisa digunakan sekali
   - Dienkripsi di database
   - Di-hash setelah digunakan

5. Session Security
   - Temporary secret disimpan di session saat setup
   - Dihapus setelah konfirmasi atau timeout

---

## Kompatibilitas Authenticator Apps

- Google Authenticator (Android/iOS)
- Microsoft Authenticator (Android/iOS)
- Authy (Android/iOS/Desktop)
- 1Password
- LastPass Authenticator
- FreeOTP
- Aegis (Android)
- Dan aplikasi TOTP lainnya yang mengikuti RFC 6238

---

## UI Design dengan Bootstrap 5

### Halaman Utama 2FA (Status: Nonaktif)

```html
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Two-Factor Authentication</h5>
    </div>
    <div class="card-body">
        <div class="d-flex align-items-center mb-3">
            <div class="flex-shrink-0">
                <span class="avatar avatar-md bg-light-secondary rounded-circle">
                    <i class="fas fa-shield-alt fs-4 text-secondary"></i>
                </span>
            </div>
            <div class="flex-grow-1 ms-3">
                <h6 class="mb-1">Status: Tidak Aktif</h6>
                <p class="text-muted mb-0 small">
                    Autentikasi dua faktor belum diaktifkan pada akun Anda
                </p>
            </div>
        </div>
        
        <div class="alert alert-light border mb-4">
            <h6 class="alert-heading">Apa itu Two-Factor Authentication?</h6>
            <p class="mb-2">
                Two-factor authentication menambahkan lapisan keamanan ekstra pada akun Anda. 
                Selain password, Anda perlu memasukkan kode 6 digit dari aplikasi 
                authenticator setiap kali login.
            </p>
            <hr>
            <p class="mb-0 small">
                <strong>Aplikasi yang didukung:</strong> Google Authenticator, Authy, 
                Microsoft Authenticator, dan aplikasi TOTP lainnya.
            </p>
        </div>
        
        <button type="button" class="btn btn-primary" id="btn-enable-2fa">
            <i class="fas fa-lock me-2"></i>Aktifkan Two-Factor Authentication
        </button>
    </div>
</div>
```

### Modal Setup 2FA (Step 1: QR Code)

```html
<div class="modal fade" id="modal-setup-2fa" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Setup Two-Factor Authentication</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Progress indicator -->
                <div class="d-flex justify-content-center mb-4">
                    <div class="d-flex align-items-center">
                        <span class="badge bg-primary rounded-circle me-2">1</span>
                        <span class="small text-primary fw-medium">Scan QR</span>
                    </div>
                    <div class="border-top flex-grow-1 mx-3 mt-2" style="max-width: 40px;"></div>
                    <div class="d-flex align-items-center">
                        <span class="badge bg-secondary rounded-circle me-2">2</span>
                        <span class="small text-muted">Verifikasi</span>
                    </div>
                    <div class="border-top flex-grow-1 mx-3 mt-2" style="max-width: 40px;"></div>
                    <div class="d-flex align-items-center">
                        <span class="badge bg-secondary rounded-circle me-2">3</span>
                        <span class="small text-muted">Simpan Codes</span>
                    </div>
                </div>
                
                <!-- QR Code -->
                <div class="text-center mb-4">
                    <p class="mb-3">
                        Scan QR code berikut dengan aplikasi authenticator Anda:
                    </p>
                    <div class="bg-white p-3 d-inline-block border rounded" id="qr-code-container">
                        <!-- QR Code SVG akan di-inject disini -->
                    </div>
                </div>
                
                <!-- Manual Entry -->
                <div class="mb-4">
                    <p class="small text-muted mb-2">
                        Tidak bisa scan? Masukkan kode ini secara manual:
                    </p>
                    <div class="input-group">
                        <input type="text" class="form-control font-monospace bg-light" 
                               id="secret-key" readonly value="">
                        <button class="btn btn-outline-secondary" type="button" 
                                id="btn-copy-secret" title="Salin kode">
                            <i class="fas fa-copy"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Verification Input -->
                <div class="mb-3">
                    <label for="verification-code" class="form-label">
                        Masukkan kode 6 digit dari aplikasi authenticator:
                    </label>
                    <input type="text" class="form-control form-control-lg text-center font-monospace" 
                           id="verification-code" maxlength="6" placeholder="000000"
                           autocomplete="one-time-code" inputmode="numeric">
                    <div class="invalid-feedback" id="code-error"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btn-verify-code" disabled>
                    <span class="spinner-border spinner-border-sm d-none me-2" id="verify-spinner"></span>
                    Verifikasi
                </button>
            </div>
        </div>
    </div>
</div>
```

### Modal Recovery Codes (Step 2: Setelah Verifikasi Berhasil)

```html
<div class="modal fade" id="modal-recovery-codes" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle me-2"></i>2FA Berhasil Diaktifkan
                </h5>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Penting!</strong> Simpan kode darurat berikut di tempat yang aman. 
                    Kode ini dapat digunakan untuk login jika Anda kehilangan akses ke 
                    aplikasi authenticator.
                </div>
                
                <p class="small text-muted mb-2">
                    Setiap kode hanya dapat digunakan satu kali:
                </p>
                
                <div class="bg-light rounded p-3 mb-3">
                    <div class="row g-2" id="recovery-codes-list">
                        <!-- Recovery codes akan di-inject disini -->
                        <!-- Contoh: -->
                        <div class="col-6">
                            <code class="d-block text-center py-1">ABCDE-12345</code>
                        </div>
                        <div class="col-6">
                            <code class="d-block text-center py-1">FGHIJ-67890</code>
                        </div>
                        <!-- ... 6 lagi -->
                    </div>
                </div>
                
                <div class="d-flex gap-2 mb-3">
                    <button type="button" class="btn btn-outline-primary btn-sm flex-fill" 
                            id="btn-download-codes">
                        <i class="fas fa-download me-1"></i>Download
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm flex-fill" 
                            id="btn-copy-codes">
                        <i class="fas fa-copy me-1"></i>Salin Semua
                    </button>
                </div>
                
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="confirm-saved">
                    <label class="form-check-label" for="confirm-saved">
                        Saya sudah menyimpan kode darurat ini di tempat yang aman
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="btn-finish-setup" disabled>
                    Selesai
                </button>
            </div>
        </div>
    </div>
</div>
```

### Halaman Utama 2FA (Status: Aktif)

```html
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Two-Factor Authentication</h5>
    </div>
    <div class="card-body">
        <div class="d-flex align-items-center mb-4">
            <div class="flex-shrink-0">
                <span class="avatar avatar-md bg-light-success rounded-circle">
                    <i class="fas fa-shield-alt fs-4 text-success"></i>
                </span>
            </div>
            <div class="flex-grow-1 ms-3">
                <h6 class="mb-1 text-success">
                    <i class="fas fa-check-circle me-1"></i>Status: Aktif
                </h6>
                <p class="text-muted mb-0 small">
                    Diaktifkan pada: 30 Januari 2026, 14:30
                </p>
            </div>
        </div>
        
        <hr>
        
        <!-- Recovery Codes Section -->
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="mb-1">Recovery Codes</h6>
                    <p class="text-muted small mb-0">
                        Kode darurat untuk login tanpa authenticator
                    </p>
                </div>
                <button type="button" class="btn btn-outline-secondary btn-sm" 
                        id="btn-show-recovery-codes">
                    Lihat Kode
                </button>
            </div>
            
            <div class="alert alert-light border small mb-0">
                <i class="fas fa-info-circle me-1"></i>
                Anda memiliki <strong>8</strong> kode darurat yang tersisa. 
                Setiap kode hanya dapat digunakan satu kali.
            </div>
        </div>
        
        <hr>
        
        <!-- Disable Section -->
        <div>
            <h6 class="mb-1 text-danger">Nonaktifkan 2FA</h6>
            <p class="text-muted small mb-3">
                Menonaktifkan two-factor authentication akan mengurangi keamanan akun Anda.
            </p>
            <button type="button" class="btn btn-outline-danger" id="btn-disable-2fa">
                <i class="fas fa-unlock me-2"></i>Nonaktifkan Two-Factor Authentication
            </button>
        </div>
    </div>
</div>
```

### Modal Konfirmasi Nonaktifkan 2FA

```html
<div class="modal fade" id="modal-disable-2fa" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nonaktifkan Two-Factor Authentication</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Perhatian!</strong> Menonaktifkan 2FA akan mengurangi 
                    keamanan akun Anda.
                </div>
                
                <p>Masukkan password Anda untuk mengonfirmasi:</p>
                
                <div class="mb-3">
                    <label for="confirm-password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="confirm-password" 
                           autocomplete="current-password">
                    <div class="invalid-feedback" id="password-error"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="btn-confirm-disable">
                    <span class="spinner-border spinner-border-sm d-none me-2" id="disable-spinner"></span>
                    Nonaktifkan
                </button>
            </div>
        </div>
    </div>
</div>
```

### Modal Lihat Recovery Codes

```html
<div class="modal fade" id="modal-view-recovery-codes" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Recovery Codes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning small">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Jaga kerahasiaan kode ini. Siapapun yang memiliki kode ini dapat 
                    mengakses akun Anda.
                </div>
                
                <div class="bg-light rounded p-3 mb-3">
                    <div class="row g-2" id="view-recovery-codes-list">
                        <!-- Recovery codes -->
                    </div>
                </div>
                
                <div class="d-flex gap-2 mb-3">
                    <button type="button" class="btn btn-outline-primary btn-sm flex-fill" 
                            id="btn-download-codes-view">
                        <i class="fas fa-download me-1"></i>Download
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm flex-fill" 
                            id="btn-copy-codes-view">
                        <i class="fas fa-copy me-1"></i>Salin Semua
                    </button>
                </div>
                
                <hr>
                
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-0 small text-muted">
                            Generate kode baru jika Anda merasa kode lama tidak aman lagi.
                        </p>
                    </div>
                    <button type="button" class="btn btn-warning btn-sm" id="btn-regenerate-codes">
                        <i class="fas fa-sync-alt me-1"></i>Generate Baru
                    </button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
```

---

## Flow Diagram

### Aktivasi 2FA

```
User buka Halaman 2FA
        |
        v
Klik "Aktifkan 2FA"
        |
        v
[Modal Step 1]
Generate Secret Key
Tampilkan QR Code
        |
        v
User scan QR di Authenticator
        |
        v
Input kode 6 digit
        |
        v
Validasi kode --> Tidak Valid --> Tampilkan Error --> Ulangi Input
        |
      Valid
        |
        v
[Modal Step 2]
Simpan ke database
Tampilkan Recovery Codes
        |
        v
User centang "Sudah menyimpan"
        |
        v
Klik "Selesai"
        |
        v
2FA Aktif
```

### Login dengan 2FA

```
User input email + password
        |
        v
Credentials valid? --> Tidak --> Login Failed
        |
      Ya
        |
        v
2FA Enabled? --> Tidak --> Login Sukses
        |
      Ya
        |
        v
Redirect ke halaman TOTP
        |
        v
User pilih: TOTP Code / Recovery Code
        |
        v
Input kode
        |
        v
Validasi --> Tidak Valid --> Error, retry (max 5x/menit)
        |
      Valid
        |
        v
Login Sukses
```

### Deaktivasi 2FA

```
User klik "Nonaktifkan 2FA"
        |
        v
[Modal Konfirmasi]
Input password
        |
        v
Password valid? --> Tidak --> Tampilkan Error
        |
      Ya
        |
        v
Hapus two_factor_secret
Hapus two_factor_recovery_codes
Set two_factor_confirmed_at = null
        |
        v
2FA Nonaktif
```

---

## Checklist Implementasi

- [ ] Buat TwoFactorController
- [ ] Buat route di web_admin.php
- [ ] Buat view halaman 2FA (index.blade.php)
- [ ] Buat JavaScript handler (two_factor.js)
- [ ] Tambah link di halaman profile atau sidebar
- [ ] Testing aktivasi 2FA
- [ ] Testing login dengan TOTP code
- [ ] Testing login dengan recovery code
- [ ] Testing regenerate recovery codes
- [ ] Testing deaktivasi 2FA
- [ ] Testing rate limiting

---

## Catatan Tambahan

### Konfigurasi yang Sudah Ada

1. config/fortify.php - 2FA sudah diaktifkan:
```php
Features::twoFactorAuthentication([
    'confirm' => true,
    'confirmPassword' => true,
]),
```

2. app/Models/User.php - Trait sudah ditambahkan:
```php
use TwoFactorAuthenticatable;
```

3. Migration - Kolom database sudah ada:
   - two_factor_secret
   - two_factor_recovery_codes
   - two_factor_confirmed_at

### Dependencies yang Diperlukan

- Laravel Fortify (sudah terinstall)
- Laravel Jetstream (sudah terinstall)

### Browser Support

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

Input dengan inputmode="numeric" dan autocomplete="one-time-code" akan 
memunculkan keyboard numerik di mobile dan support autofill dari SMS/notification 
di perangkat yang mendukung.

---

## Referensi

- RFC 6238 - TOTP: Time-Based One-Time Password Algorithm
- Laravel Fortify Documentation
- Smashing Magazine - Rethinking Authentication UX
- Bootstrap 5 Documentation

---

Dokumentasi dibuat: 30 Januari 2026
Last Updated: 30 Januari 2026
