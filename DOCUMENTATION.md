# 📦 Sistem Manajemen Filament 3D Printing

Dokumentasi lengkap untuk sistem manajemen filament 3D printing yang dibangun dengan Laravel 11 dan Filament Admin Panel v3.

## 📋 Daftar Isi

- [Ringkasan Fitur](#ringkasan-fitur)
- [Arsitektur Sistem](#arsitektur-sistem)
- [Setup & Instalasi](#setup--instalasi)
- [Database Schema](#database-schema)
- [Panduan Penggunaan](#panduan-penggunaan)
- [API Reference](#api-reference)
- [Best Practices](#best-practices)

## ✨ Ringkasan Fitur

### Core Features

- ✅ **CRUD Filament** - Manajemen produk filament lengkap dengan foto, harga, stok
- ✅ **Manajemen Kategori** - Organisasi produk berdasarkan kategori dengan foto
- ✅ **Manajemen Merek** - Data merek/brand filament dengan logo dan website link
- ✅ **Manajemen Warna** - Catalog warna dengan color picker hex code
- ✅ **Transaksi** - Track pembelian, penggunaan, dan pengembalian filament
- ✅ **Detail Transaksi** - Item per transaksi dengan harga dan quantity
- ✅ **Activity Logging** - Audit trail lengkap untuk setiap perubahan data
- ✅ **User Management** - Admin dan Staff roles dengan permission berbeda

### Advanced Features

- 📊 **Dashboard Statistik** - Real-time statistics dengan 7 stat cards
- 📈 **Grafik Transaksi** - Line chart untuk tren transaksi 30 hari
- 🎨 **Distribusi Kategori** - Doughnut chart untuk visualisasi produk per kategori
- 📦 **Status Stok** - Bar chart perbandingan stok tersedia vs minimum
- 🔔 **Recent Activity** - Table widget untuk 10 aktivitas terakhir
- 🌐 **Landing Page** - Website modern dengan Tailwind CSS
- 📤 **Export Data** - Unduh data dalam format PDF, Excel, CSV
- 🔍 **Search & Filter** - Pencarian mendalam dan filter data
- 💾 **Image Upload** - Upload dan manajemen foto produk

## 🏗️ Arsitektur Sistem

### Struktur Database

```
users (existing)
├── cars (existing)
├── rentals (existing)
├── customers (existing)
└── [FILAMENT SYSTEM - BARU]
    ├── filament_categories
    ├── filament_brands
    ├── filament_colors
    ├── filaments
    ├── transactions
    ├── transaction_details
    └── activity_logs
```

### Model Relationships

```
FilamentCategory (1) ──► (M) Filament
FilamentBrand (1) ──► (M) Filament
FilamentColor (1) ──► (M) Filament

User (1) ──► (M) Transaction
Transaction (1) ──► (M) TransactionDetail
TransactionDetail (M) ──► (1) Filament

User (1) ──► (M) ActivityLog
```

### Folder Structure

```
projectweb/
├── app/
│   ├── Filament/
│   │   ├── Resources/
│   │   │   ├── FilamentCategories/
│   │   │   ├── FilamentBrands/
│   │   │   ├── FilamentColors/
│   │   │   ├── Filaments/
│   │   │   ├── Transactions/
│   │   │   └── ActivityLogs/
│   │   └── Widgets/
│   │       ├── FilamentStatsWidget.php
│   │       ├── TransactionTrendChart.php
│   │       ├── CategoryDistributionChart.php
│   │       ├── StockStatusChart.php
│   │       └── RecentActivityWidget.php
│   ├── Models/
│   │   ├── Filament.php
│   │   ├── FilamentCategory.php
│   │   ├── FilamentBrand.php
│   │   ├── FilamentColor.php
│   │   ├── Transaction.php
│   │   ├── TransactionDetail.php
│   │   ├── ActivityLog.php
│   │   └── User.php
│   ├── Traits/
│   │   └── LogsActivity.php
│   ├── Http/Middleware/
│   │   └── CheckRole.php
│   └── Providers/
│       └── Filament/AdminPanelProvider.php
├── database/
│   ├── migrations/
│   │   ├── 2026_06_17_020005_create_filament_categories_table.php
│   │   ├── 2026_06_17_020056_create_filament_brands_table.php
│   │   ├── 2026_06_17_020057_create_filament_colors_table.php
│   │   ├── 2026_06_17_020058_create_filaments_table.php
│   │   ├── 2026_06_17_020125_create_transactions_table.php
│   │   ├── 2026_06_17_020126_create_transaction_details_table.php
│   │   └── 2026_06_17_020127_create_activity_logs_table.php
│   └── seeders/
├── resources/
│   └── views/
│       └── landing.blade.php
└── routes/
    └── web.php
```

## 🚀 Setup & Instalasi

### Prerequisites

- PHP 8.1+
- Composer
- MySQL/MariaDB
- Node.js (untuk Tailwind CSS)

### Langkah Instalasi

1. **Clone Repository**

    ```bash
    cd c:\xampp\htdocs\projectweb
    ```

2. **Install Dependencies**

    ```bash
    composer install
    npm install
    ```

3. **Setup Environment**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. **Database Setup**

    ```bash
    php artisan migrate
    ```

5. **Create Storage Link**

    ```bash
    php artisan storage:link
    ```

6. **Compile Assets**

    ```bash
    npm run build
    ```

7. **Run Server**

    ```bash
    php artisan serve --host=localhost --port=8000
    ```

8. **Access Admin Panel**
    - Navigate to: `http://localhost:8000/admin`
    - Login dengan akun yang sudah dibuat

## 💾 Database Schema

### Table: filament_categories

```sql
CREATE TABLE filament_categories (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) UNIQUE NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    image_path VARCHAR(255),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Table: filament_brands

```sql
CREATE TABLE filament_brands (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) UNIQUE NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    logo_path VARCHAR(255),
    website VARCHAR(255),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Table: filament_colors

```sql
CREATE TABLE filament_colors (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) UNIQUE NOT NULL,
    hex_code VARCHAR(7) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Table: filaments

```sql
CREATE TABLE filaments (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    sku VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    category_id BIGINT FOREIGN KEY REFERENCES filament_categories(id),
    brand_id BIGINT FOREIGN KEY REFERENCES filament_brands(id),
    color_id BIGINT FOREIGN KEY REFERENCES filament_colors(id),
    price DECIMAL(12, 2) NOT NULL,
    stock_quantity INT DEFAULT 0,
    minimum_stock INT DEFAULT 10,
    weight VARCHAR(50),
    diameter DECIMAL(4, 2),
    print_temp_min VARCHAR(50),
    print_temp_max VARCHAR(50),
    bed_temp VARCHAR(50),
    image_path VARCHAR(255),
    status ENUM('active', 'inactive', 'discontinued') DEFAULT 'active',
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Table: transactions

```sql
CREATE TABLE transactions (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    transaction_number VARCHAR(50) UNIQUE NOT NULL,
    user_id BIGINT FOREIGN KEY REFERENCES users(id),
    type ENUM('purchase', 'usage', 'return') DEFAULT 'purchase',
    total_amount DECIMAL(12, 2) NOT NULL,
    description TEXT,
    proof_image_path VARCHAR(255),
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Table: transaction_details

```sql
CREATE TABLE transaction_details (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    transaction_id BIGINT FOREIGN KEY REFERENCES transactions(id),
    filament_id BIGINT FOREIGN KEY REFERENCES filaments(id),
    quantity INT NOT NULL,
    price_per_unit DECIMAL(12, 2) NOT NULL,
    subtotal DECIMAL(12, 2) NOT NULL,
    notes TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Table: activity_logs

```sql
CREATE TABLE activity_logs (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT FOREIGN KEY REFERENCES users(id),
    action VARCHAR(50),
    model_type VARCHAR(255),
    model_id BIGINT,
    changes JSON,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent VARCHAR(500),
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    INDEX idx_user_created (user_id, created_at)
);
```

## 📖 Panduan Penggunaan

### Menambah Filament Baru

1. Login ke admin panel (`/admin`)
2. Navigate ke **Filament** menu
3. Klik **+ Buat**
4. Isi form:
    - Nama Filament
    - SKU (unique identifier)
    - Pilih Kategori, Merek, Warna
    - Masukkan harga (dalam Rp)
    - Tentukan stok dan stok minimum
    - Upload foto produk
    - Pilih status (Aktif/Tidak Aktif/Dihentikan)
5. Klik **Simpan**

### Membuat Transaksi

1. Navigate ke **Transaksi** menu
2. Klik **+ Buat**
3. Isi informasi:
    - Pilih pengguna
    - Pilih jenis transaksi (Pembelian/Penggunaan/Pengembalian)
    - Tambahkan item dengan quantity dan harga
    - Upload bukti transaksi (opsional)
    - Set status transaksi
4. Klik **Simpan**

### Melihat Dashboard

1. Login ke admin panel
2. Dashboard otomatis tampil dengan:
    - **Stats Overview** - 7 statistik utama
    - **Transaction Trend Chart** - Grafik tren 30 hari
    - **Category Distribution** - Pie chart kategori
    - **Stock Status** - Bar chart stok
    - **Recent Activity** - Aktivitas terakhir

### Export Data

1. Navigate ke menu yang ingin di-export (misal: Filament)
2. Pilih item yang ingin di-export
3. Klik tombol **Export** di toolbar
4. Pilih format (PDF/Excel)
5. File akan diunduh otomatis

### Menggunakan Landing Page

- Akses di: `http://localhost:8000/`
- Sections:
    - **Hero** - Deskripsi produk utama
    - **About** - Informasi perusahaan
    - **Features** - 6 fitur unggulan
    - **Testimonials** - Review pelanggan
    - **FAQ** - Pertanyaan umum
    - **Contact** - Form kontak & info

## 🔌 API Reference

### Models & Methods

#### Filament Model

```php
// Get all filaments dengan kategori
$filaments = Filament::with('category', 'brand', 'color')->get();

// Check if stock is low
if ($filament->isLowStock()) {
    // Notifikasi stok rendah
}

// Get all transactions for a filament
$transactions = $filament->transactionDetails()->with('transaction')->get();
```

#### Transaction Model

```php
// Generate unique transaction number
$transactionNumber = Transaction::generateTransactionNumber();

// Get all transactions for a user
$userTransactions = $user->transactions()->with('details.filament')->get();

// Get transactions by date range
$transactions = Transaction::whereBetween('created_at', [$startDate, $endDate])->get();
```

#### ActivityLog Model

```php
// Get recent activities
$activities = ActivityLog::with('user')->latest()->paginate(20);

// Get activities for specific model
$activities = ActivityLog::where('model_type', 'Filament')
    ->where('model_id', $filamentId)
    ->get();

// Track user actions
$userActivities = ActivityLog::where('user_id', $userId)->get();
```

## 🎯 Best Practices

### 1. Activity Logging

Sistem otomatis mencatat setiap perubahan data. Models menggunakan `LogsActivity` trait:

```php
class Filament extends Model {
    use LogsActivity;
}
```

Semua create/update/delete otomatis tercatat di ActivityLog table dengan:

- User yang melakukan aksi
- Jenis aksi (created/updated/deleted)
- IP address dan User Agent
- Timestamp

### 2. Image Upload

- Foto disimpan di `storage/app/public/`
- Maksimal 5MB per file
- Format: JPG, PNG
- Auto resize recommended untuk performa

### 3. Data Validation

Form validation otomatis di Filament Resources:

- SKU harus unique
- Harga dan stok harus numeric
- Email harus valid format
- Required fields ditandai dengan \*

### 4. Search & Filter

Gunakan advanced search untuk:

- Search by nama, SKU, kategori
- Filter by status, merek, kategori, stok
- Sort by harga, stok, tanggal
- Pagination 10/25/50/100 items

### 5. Role Management

Sistem mendukung 3 role:

- **Admin** - Akses penuh semua fitur
- **Staff** - Akses terbatas (configurable)
- **Customer** - Akses ke landing page dan rental system

### 6. Performance Tips

- Gunakan pagination untuk data besar
- Index foreign keys untuk query cepat
- Cache statistics yang sering diakses
- Compress images sebelum upload

### 7. Security

- Semua input di-sanitize otomatis
- CSRF protection aktif
- SQL injection prevention dengan ORM
- File upload validation strict
- Activity logging untuk audit trail

## 📊 Dashboard Widgets

### FilamentStatsWidget

Menampilkan 7 statistics cards:

1. Total Users (dengan trend 30 hari)
2. Total Filaments (dengan trend 30 hari)
3. Total Categories
4. Total Transactions (dengan trend 30 hari)
5. Total Stock (unit)
6. Low Stock Items (danger alert)
7. Total Transaction Value (Rp)

### TransactionTrendChart

Line chart dengan dual Y-axis:

- Jumlah transaksi (left axis)
- Total nilai Rp (right axis)
- Last 30 days data
- Real-time query

### CategoryDistributionChart

Doughnut chart:

- Distribusi produk per kategori
- Top 10 categories
- Multiple colors

### StockStatusChart

Bar chart:

- Top 15 filaments by stock
- Stok tersedia vs minimum
- Green (good) vs Red (low)

### RecentActivityWidget

Table widget:

- 10 aktivitas terbaru
- User, action, model, deskripsi
- Action badges dengan color coding
- Sortable

## 🔧 Configuration

### Environment Variables

```env
APP_NAME="Filament Store"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=projectweb
DB_USERNAME=root
DB_PASSWORD=

FILAMENT_THEME=filament
```

### Customize Filament Panel

File: `app/Providers/Filament/AdminPanelProvider.php`

```php
return $panel
    ->default()
    ->id('admin')
    ->path('admin')
    ->login()
    ->colors([
        'primary' => Color::Blue,
    ])
    ->discoverResources(...)
    ->discoverWidgets(...)
    ->widgets([...])
```

## 📝 License

Project ini adalah bagian dari tugas kuliah dan dapat digunakan untuk tujuan pendidikan.

## 🤝 Support

Untuk pertanyaan atau bantuan teknis:

- Email: support@filamentstore.com
- WhatsApp: +62 (21) 1234-5678
- Jam operasional: Senin-Jumat 09:00-18:00 WIB

---

**Developed with ❤️ using Laravel 11 & Filament Admin Panel v3**
**Last Updated: June 17, 2026**
