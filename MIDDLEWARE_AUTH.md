# Middleware Authentication & Authorization

## Middleware yang Tersedia

### 1. CheckAuth Middleware
File: `app/Http/Middleware/CheckAuth.php`

Memastikan user sudah login. Jika belum, redirect ke halaman login.

**Penggunaan:**
```php
Route::middleware(['auth'])->group(function () {
    // Routes yang memerlukan login
});
```

### 2. CheckRole Middleware
File: `app/Http/Middleware/CheckRole.php`

Memastikan user memiliki role yang tepat (admin atau user).

**Penggunaan:**
```php
// Hanya admin yang bisa akses
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', ...)->name('dashboard');
});

// Hanya user yang bisa akses
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/profile', ...)->name('profile');
});
```

## Database Schema

### Users Table
```
- id (Primary Key)
- nama_lengkap (String)
- email (String, Unique)
- password (String, Hashed)
- role (Enum: 'admin', 'user') - Default: 'user'
- email_verified_at (Timestamp, Nullable)
- remember_token
- timestamps
```

## User Roles

### Admin (role = 'admin')
- Akses ke dashboard untuk melihat data transaksi
- Mengelola sistem

### User (role = 'user') 
- User regular yang baru registrasi

## Cara Menggunakan

### Setup Database
```bash
php artisan migrate
```

### Register User (Default role: 'user')
User yang registrasi melalui form akan memiliki role 'user'.

### Membuat Admin (Manual)
Untuk membuat admin, gunakan database client atau command:
```bash
php artisan tinker
```
Kemudian:
```php
$user = User::find(1);
$user->role = 'admin';
$user->save();
```

### Protect Routes
Dashboard hanya bisa diakses oleh admin yang sudah login:
```php
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});
```

## Flow Autentikasi

1. **Register** → User dibuat dengan role 'user' → Redirect ke login
2. **Login** → Validasi email & password → Auth::login() → Redirect ke dashboard (jika admin) atau home (jika user)
3. **Logout** → Logout dan redirect ke home page

## Error Handling

- **Tidak login:** Redirect ke `/login`
- **Role tidak sesuai:** Tampilkan error 403 (Unauthorized)
