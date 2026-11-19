# ASTERX SOLUTION — DATABASE DICTIONARY

**Dokumen:** Database Dictionary v1.0  
**Status:** Draft terstruktur untuk review pemilik proyek; belum menjadi izin menjalankan migrations  
**Database:** MySQL / InnoDB / utf8mb4  
**Aplikasi:** Laravel 13  
**Mata uang:** IDR (asumsi default aplikasi; format tampilan Rupiah)  
**Timezone aplikasi:** `Asia/Jakarta`  
**Primary key standar:** `BIGINT UNSIGNED` auto increment, kecuali tabel yang mengikuti schema package/framework  
**Aturan uang:** `DECIMAL(15,2)`; jangan gunakan `FLOAT` atau `DOUBLE`

> Dokumen ini menerjemahkan baseline PRD v1.0 dan ERD v1.0 menjadi rancangan kolom. Tipe panjang, nullability, index, FK, dan kebijakan delete di bawah adalah usulan implementasi yang perlu direview. Identitas legal, alamat, kontak resmi, kebijakan pajak aktual, retensi dokumen, dan kebijakan refund/credit note tetap configurable atau pending. Jangan mengarang nilai perusahaan.

## 1. Keputusan bisnis yang menjadi dasar rancangan

| Area | Keputusan |
|---|---|
| Lead service | Satu `service_interest_id` utama nullable; kebutuhan lain dijelaskan di `message`. Tidak membuat `lead_services`. |
| Client | Bisa dibuat manual atau dikonversi dari Lead. `converted_from_lead_id` nullable + unique. |
| Project | Wajib terkait satu Order pada versi awal. Satu Order dapat memiliki banyak Project. |
| Invoice | `order_id` nullable; invoice tanpa Order diizinkan. Jika terhubung Order, hanya satu Order per Invoice. Tidak ada relasi langsung Invoice ke banyak Project. |
| Payment | Satu Payment hanya untuk satu Invoice. Satu Invoice dapat menerima banyak Payment. |
| Tax | Fitur tax configurable, default disabled. Tarif tidak di-hardcode. Rate dan amount disimpan sebagai snapshot transaksi. |
| Discount | Mendukung diskon baris item dan diskon tingkat dokumen. |
| Document numbering | `LED-YYYYMM-XXXX`, `QUO-YYYYMM-XXXX`, `ORD-YYYYMM-XXXX`, `PRJ-YYYYMM-XXXX`, `INV-YYYYMM-XXXX`, `EXP-YYYYMM-XXXX`. |
| Project progress | Hybrid: hitung otomatis dari task dengan bobot setara; PM dapat override dengan alasan. Setiap perubahan tercatat di `project_updates` dan `activity_logs`. |
| Portfolio gallery | Gunakan tabel `portfolio_images` untuk urutan dan caption. |
| Sequence | Gunakan tabel `number_sequences` dengan transaksi dan row lock; jangan `COUNT(*) + 1`. |
| Payment proof / private docs | File privat melalui Laravel Storage; akses melalui authorization, bukan URL publik yang dapat ditebak. |
| Approval | Tidak menambahkan workflow approval multi-level pada versi awal. Perubahan status/issue tetap harus melalui aksi terotorisasi dan audit log. |
| Project team | Belum perlu `project_members`; Project Manager dan assignee task cukup untuk versi awal. |
| Payment number | Tidak menambah nomor PAY khusus di versi awal; gunakan PK internal dan `external_reference` opsional. |

## 2. Konvensi umum

### 2.1 Timestamp dan soft delete
- Tabel operasional yang perlu audit waktu memakai `created_at` dan `updated_at`.
- `deleted_at` hanya untuk master/content yang aman diarsipkan (mis. services, portfolios, posts, pages, clients sesuai aturan).
- Jangan hard-delete transaksi, pembayaran, pengeluaran, atau histori.
- FK historis menggunakan `RESTRICT`/`NO ACTION` untuk entitas transaksi. Hindari cascade delete pada data bisnis.
- Jika client telah memiliki transaksi, nonaktifkan/arsipkan; jangan hapus permanen.
- Untuk entitas CMS yang direferensikan transaksi, soft delete tidak mengubah snapshot transaksi.

### 2.2 Tipe standar
- PK/FK: `BIGINT UNSIGNED`.
- Nominal: `DECIMAL(15,2)`.
- Persentase/rate: `DECIMAL(7,4)` (contoh 11.0000); jangan simpan tarif sebagai integer yang ambigu.
- Kuantitas: `DECIMAL(12,3)` agar mendukung unit non-integer.
- Status/type: `VARCHAR(40)`/`VARCHAR(60)` dan PHP backed enums; jangan MySQL ENUM.
- JSON: hanya untuk konten fleksibel atau metadata; jangan gunakan JSON untuk relasi inti yang perlu FK.
- Tanggal bisnis: `DATE`; waktu kejadian: `DATETIME`/Laravel timestamps.
- Boolean: `BOOLEAN`/`TINYINT(1)`.

### 2.3 Snapshot dan perhitungan
- Item quotation/order/invoice menyimpan snapshot nama, deskripsi, unit, kuantitas, harga, diskon, pajak, dan line total.
- Rumus baris: `line_subtotal = quantity * unit_price`; diskon baris mengurangi subtotal; tax dihitung sesuai konfigurasi tax transaksi.
- Diskon dokumen diterapkan setelah agregasi baris dan sebelum pajak dokumen bila konfigurasi bisnis menyatakan demikian. Tetapkan satu urutan kalkulasi di Finance service dan tes.
- Total transaksi disimpan sebagai snapshot final untuk menjaga dokumen historis; hasil harus dapat direkonsiliasi dari item + diskon + pajak.
- Outstanding invoice dihitung: `invoice.total - SUM(payments.amount WHERE status='verified')`, dengan aturan reversal/refund yang mengurangi pembayaran valid. Jangan simpan outstanding sebagai kolom bebas edit.
- `invoice.status` diperbarui dalam DB transaction saat issue/payment verification/reversal; overdue dapat dihitung dari due date + outstanding atau disinkronkan melalui job idempotent.

## 3. Identity & Authorization

### 3.1 `users`
| Column | Type | Null | Key / Default | Keterangan |
|---|---|---:|---|---|
| id | BIGINT UNSIGNED | No | PK | |
| name | VARCHAR(150) | No | | Nama pengguna internal |
| email | VARCHAR(190) | No | UNIQUE | Lowercase/normalized |
| email_verified_at | TIMESTAMP | Yes | NULL | |
| password | VARCHAR(255) | No | | Hash Laravel |
| is_active | BOOLEAN | No | DEFAULT true | Nonaktif memblokir login |
| last_login_at | TIMESTAMP | Yes | NULL | |
| remember_token | VARCHAR(100) | Yes | NULL | Laravel |
| created_at, updated_at | TIMESTAMP | Yes | | Laravel |
| deleted_at | TIMESTAMP | Yes | NULL | Opsional; jangan hapus user yang masih menjadi referensi audit |

**Index:** UNIQUE(email), INDEX(is_active).  
**Relasi:** user has many leads (assigned), activities, quotations/orders (created), projects (manager), tasks (assigned), payments/expenses (recorded), documents (uploaded), logs.

### 3.2 Spatie Laravel Permission tables
Implementasi wajib mengikuti migration resmi versi package yang benar-benar terpasang; jangan membuat schema buatan sendiri. Baseline nama:
- `roles`: id, name, guard_name, timestamps; UNIQUE(name, guard_name).
- `permissions`: id, name, guard_name, timestamps; UNIQUE(name, guard_name).
- `model_has_roles`: role_id, model_type, model_id; composite PK/index mengikuti package.
- `model_has_permissions`: permission_id, model_type, model_id; composite PK/index mengikuti package.
- `role_has_permissions`: permission_id, role_id; composite PK mengikuti package.
Gunakan morph key type yang sesuai dengan PK model (`model_id` BIGINT UNSIGNED). Jalankan `php artisan vendor:publish`/migration package hanya setelah versi package diverifikasi. Jangan mengubah nama kolom, unique keys, atau foreign keys standar package.

## 4. CRM

### 4.1 `leads`
| Column | Type | Null | Key / Default | Keterangan |
|---|---|---:|---|---|
| id | BIGINT UNSIGNED | No | PK | |
| lead_number | VARCHAR(32) | No | UNIQUE | LED-YYYYMM-XXXX |
| name | VARCHAR(150) | No | | |
| email | VARCHAR(190) | Yes | NULL | Kontak bisa hanya WhatsApp |
| phone | VARCHAR(40) | No | | Normalisasi nomor pada aplikasi |
| company_name | VARCHAR(190) | Yes | NULL | |
| service_interest_id | BIGINT UNSIGNED | Yes | FK services.id, NULL | Satu layanan utama |
| budget_min | DECIMAL(15,2) | Yes | NULL | |
| budget_max | DECIMAL(15,2) | Yes | NULL | Validasi max >= min |
| budget_label | VARCHAR(100) | Yes | NULL | Opsional; gunakan salah satu pendekatan budget, jangan duplikasi semantik |
| message | TEXT | No | | Kebutuhan calon klien |
| source | VARCHAR(60) | No | DEFAULT 'website' | website/referral/social/manual/other |
| status | VARCHAR(40) | No | DEFAULT 'new' | New, Contacted, Negotiation, Proposal Sent, Won, Lost |
| assigned_to | BIGINT UNSIGNED | Yes | FK users.id, NULL | PIC |
| follow_up_at | DATETIME | Yes | NULL | |
| converted_at | DATETIME | Yes | NULL | |
| created_at, updated_at | TIMESTAMP | Yes | | |

**Index:** UNIQUE(lead_number), INDEX(status, created_at), INDEX(assigned_to, status), INDEX(follow_up_at), INDEX(service_interest_id).  
**Delete:** Lead historis tidak dihapus setelah konversi; service/user FK gunakan SET NULL atau RESTRICT sesuai keputusan final, jangan cascade.

### 4.2 `lead_activities`
| Column | Type | Null | Key / Default | Keterangan |
|---|---|---:|---|---|
| id | BIGINT UNSIGNED | No | PK | |
| lead_id | BIGINT UNSIGNED | No | FK leads.id | |
| user_id | BIGINT UNSIGNED | Yes | FK users.id, NULL | NULL untuk system |
| activity_type | VARCHAR(40) | No | | call, email, whatsapp, meeting, note, status_change |
| subject | VARCHAR(190) | Yes | NULL | |
| description | TEXT | No | | |
| follow_up_at | DATETIME | Yes | NULL | |
| created_at, updated_at | TIMESTAMP | Yes | | |

**Index:** INDEX(lead_id, created_at), INDEX(user_id).  
**Delete:** RESTRICT lead deletion; retain activity history.

### 4.3 `clients`
| Column | Type | Null | Key / Default | Keterangan |
|---|---|---:|---|---|
| id | BIGINT UNSIGNED | No | PK | |
| client_code | VARCHAR(32) | No | UNIQUE | Format kode client ditetapkan service numbering; belum ditentukan user |
| converted_from_lead_id | BIGINT UNSIGNED | Yes | UNIQUE FK leads.id | NULL bila dibuat manual |
| client_type | VARCHAR(30) | No | | individual / company |
| name | VARCHAR(190) | No | | Nama individu atau nama perusahaan |
| email | VARCHAR(190) | Yes | NULL | |
| phone | VARCHAR(40) | Yes | NULL | |
| address | TEXT | Yes | NULL | |
| notes | TEXT | Yes | NULL | |
| is_active | BOOLEAN | No | DEFAULT true | |
| created_at, updated_at | TIMESTAMP | Yes | | |
| deleted_at | TIMESTAMP | Yes | NULL | Arsip saja; FK transaksi tetap melindungi histori |

**Index:** UNIQUE(client_code), UNIQUE(converted_from_lead_id), INDEX(name), INDEX(is_active).  
**Rule:** Satu Lead maksimal menghasilkan satu Client. Client manual diperbolehkan.

### 4.4 `client_contacts`
| Column | Type | Null | Key / Default | Keterangan |
|---|---|---:|---|---|
| id | BIGINT UNSIGNED | No | PK | |
| client_id | BIGINT UNSIGNED | No | FK clients.id | |
| name | VARCHAR(150) | No | | |
| position | VARCHAR(120) | Yes | NULL | |
| email | VARCHAR(190) | Yes | NULL | |
| phone | VARCHAR(40) | Yes | NULL | |
| is_primary | BOOLEAN | No | DEFAULT false | Maksimal satu primary per client perlu dijaga via aplikasi/constraint yang sesuai |
| notes | TEXT | Yes | NULL | |
| created_at, updated_at | TIMESTAMP | Yes | | |

**Index:** INDEX(client_id), INDEX(client_id, is_primary).

## 5. Catalog & CMS

### 5.1 `services`
| Column | Type | Null | Key / Default | Keterangan |
|---|---|---:|---|---|
| id | BIGINT UNSIGNED | No | PK | |
| name | VARCHAR(160) | No | | |
| slug | VARCHAR(180) | No | UNIQUE | |
| short_description | VARCHAR(300) | Yes | NULL | |
| description | LONGTEXT | Yes | NULL | |
| features | JSON | Yes | NULL | Daftar fitur |
| image_media_id | BIGINT UNSIGNED | Yes | FK media.id (nullable; circular dependency ditangani migration terpisah) | |
| status | VARCHAR(30) | No | DEFAULT 'draft' | draft/published |
| sort_order | INT UNSIGNED | No | DEFAULT 0 | |
| seo_title | VARCHAR(190) | Yes | NULL | |
| seo_description | VARCHAR(320) | Yes | NULL | |
| created_at, updated_at | TIMESTAMP | Yes | | |
| deleted_at | TIMESTAMP | Yes | NULL | |

### 5.2 `service_packages`
| Column | Type | Null | Key / Default | Keterangan |
|---|---|---:|---|---|
| id | BIGINT UNSIGNED | No | PK | |
| service_id | BIGINT UNSIGNED | No | FK services.id | |
| name | VARCHAR(160) | No | | |
| slug | VARCHAR(180) | No | | Unik dalam service: UNIQUE(service_id, slug) |
| description | TEXT | Yes | NULL | |
| price | DECIMAL(15,2) | Yes | NULL | NULL untuk custom quotation |
| pricing_type | VARCHAR(30) | No | DEFAULT 'fixed' | fixed/from/custom |
| features | JSON | Yes | NULL | |
| is_active | BOOLEAN | No | DEFAULT true | |
| sort_order | INT UNSIGNED | No | DEFAULT 0 | |
| created_at, updated_at | TIMESTAMP | Yes | | |

### 5.3 `banners`
Kolom: `id` BIGINT UNSIGNED PK; `title` VARCHAR(190) NOT NULL; `subtitle` TEXT NULL; `image_media_id` BIGINT UNSIGNED NULL FK media; `cta_label` VARCHAR(80) NULL; `cta_url` VARCHAR(500) NULL; `status` VARCHAR(30) DEFAULT draft; `sort_order` INT UNSIGNED DEFAULT 0; `starts_at` DATETIME NULL; `ends_at` DATETIME NULL; timestamps. Index `(status, sort_order)` and schedule fields.

### 5.4 `portfolios`
Kolom: `id` PK; `title` VARCHAR(190) NOT NULL; `slug` VARCHAR(200) UNIQUE NOT NULL; `client_label` VARCHAR(190) NULL (hanya jika boleh dipublikasikan); `category` VARCHAR(100) NULL; `summary` TEXT NULL; `challenge` LONGTEXT NULL; `solution` LONGTEXT NULL; `features` JSON NULL; `technologies` JSON NULL; `project_url` VARCHAR(500) NULL; `project_year` YEAR NULL; `cover_media_id` BIGINT UNSIGNED NULL FK media; `status` VARCHAR(30) DEFAULT draft; `published_at` DATETIME NULL; `seo_title` VARCHAR(190) NULL; `seo_description` VARCHAR(320) NULL; timestamps; `deleted_at` nullable. Index `(status,published_at)`.

### 5.5 `portfolio_images` (tambahan disetujui)
Kolom: `id` PK; `portfolio_id` BIGINT UNSIGNED NOT NULL FK portfolios.id; `media_id` BIGINT UNSIGNED NOT NULL FK media.id; `caption` VARCHAR(300) NULL; `alt_text` VARCHAR(300) NULL; `sort_order` INT UNSIGNED DEFAULT 0; timestamps. Index `(portfolio_id,sort_order)`. Unique `(portfolio_id,media_id)` bila satu media tidak boleh muncul dua kali dalam satu galeri.

### 5.6 `testimonials`
Kolom: `id` PK; `client_display_name` VARCHAR(150) NOT NULL; `role` VARCHAR(120) NULL; `company` VARCHAR(160) NULL; `quote` TEXT NOT NULL; `rating` TINYINT UNSIGNED NULL (validasi 1–5); `image_media_id` BIGINT UNSIGNED NULL FK media; `status` VARCHAR(30) DEFAULT draft; `sort_order` INT UNSIGNED DEFAULT 0; `published_at` DATETIME NULL; timestamps; `deleted_at` nullable.

### 5.7 `faqs`
Kolom: `id` PK; `question` VARCHAR(300) NOT NULL; `answer` LONGTEXT NOT NULL; `category` VARCHAR(100) NULL; `status` VARCHAR(30) DEFAULT draft; `sort_order` INT UNSIGNED DEFAULT 0; timestamps; `deleted_at` nullable. Index `(status,sort_order)`.

### 5.8 `pages`
Kolom: `id` PK; `title` VARCHAR(190) NOT NULL; `slug` VARCHAR(200) UNIQUE NOT NULL; `status` VARCHAR(30) DEFAULT draft; `published_at` DATETIME NULL; `seo_title` VARCHAR(190) NULL; `seo_description` VARCHAR(320) NULL; `canonical_url` VARCHAR(500) NULL; timestamps; `deleted_at` nullable.

### 5.9 `page_sections`
Kolom: `id` PK; `page_id` BIGINT UNSIGNED NOT NULL FK pages.id; `section_type` VARCHAR(80) NOT NULL; `title` VARCHAR(190) NULL; `content` JSON NULL; `sort_order` INT UNSIGNED DEFAULT 0; `is_enabled` BOOLEAN DEFAULT true; timestamps. Index `(page_id,sort_order)`.

### 5.10 `media`
Kolom: `id` PK; `disk` VARCHAR(40) NOT NULL; `path` VARCHAR(500) NOT NULL; `original_name` VARCHAR(255) NOT NULL; `file_name` VARCHAR(255) NOT NULL; `mime_type` VARCHAR(150) NOT NULL; `extension` VARCHAR(20) NULL; `size` BIGINT UNSIGNED NOT NULL; `alt_text` VARCHAR(300) NULL; `uploaded_by` BIGINT UNSIGNED NULL FK users.id; `collection` VARCHAR(80) NULL; `model_type` VARCHAR(120) NULL; `model_id` BIGINT UNSIGNED NULL; timestamps. Index `(model_type,model_id)`, `(uploaded_by)`. Polymorphic morph map wajib. Untuk file private, `disk` private dan akses melalui controller authorization.

### 5.11 `menus`
Kolom: `id` PK; `name` VARCHAR(120) NOT NULL; `location` VARCHAR(80) NOT NULL; `status` VARCHAR(30) DEFAULT active; timestamps. Unique `(location,name)` atau unique location jika satu menu per lokasi diputuskan.

### 5.12 `menu_items`
Kolom: `id` PK; `menu_id` BIGINT UNSIGNED NOT NULL FK menus.id; `parent_id` BIGINT UNSIGNED NULL self-FK; `label` VARCHAR(120) NOT NULL; `item_type` VARCHAR(30) NOT NULL (url/page); `url` VARCHAR(500) NULL; `page_id` BIGINT UNSIGNED NULL FK pages.id; `target` VARCHAR(20) DEFAULT '_self'; `sort_order` INT UNSIGNED DEFAULT 0; `is_active` BOOLEAN DEFAULT true; timestamps. Index `(menu_id,parent_id,sort_order)`.

### 5.13 `site_settings`
Kolom: `id` PK; `key` VARCHAR(150) UNIQUE NOT NULL; `value` LONGTEXT NULL; `type` VARCHAR(40) DEFAULT 'text'; `group` VARCHAR(80) NULL; `is_public` BOOLEAN DEFAULT false; timestamps. Jangan menyimpan password/API secret sebagai setting plain text; gunakan environment/secret store.

### 5.14 `blog_categories`
Kolom: `id` PK; `name` VARCHAR(150) NOT NULL; `slug` VARCHAR(180) UNIQUE NOT NULL; `description` TEXT NULL; `status` VARCHAR(30) DEFAULT active; timestamps; `deleted_at` nullable.

### 5.15 `blog_tags`
Kolom: `id` PK; `name` VARCHAR(120) NOT NULL; `slug` VARCHAR(150) UNIQUE NOT NULL; timestamps.

### 5.16 `posts`
Kolom: `id` PK; `category_id` BIGINT UNSIGNED NULL FK blog_categories.id; `author_id` BIGINT UNSIGNED NULL FK users.id; `featured_media_id` BIGINT UNSIGNED NULL FK media.id; `title` VARCHAR(220) NOT NULL; `slug` VARCHAR(240) UNIQUE NOT NULL; `excerpt` TEXT NULL; `body` LONGTEXT NOT NULL; `status` VARCHAR(30) DEFAULT draft; `published_at` DATETIME NULL; `seo_title` VARCHAR(190) NULL; `seo_description` VARCHAR(320) NULL; `canonical_url` VARCHAR(500) NULL; timestamps; `deleted_at` nullable. Index `(status,published_at)`.

### 5.17 `post_tags`
Kolom: `post_id` BIGINT UNSIGNED NOT NULL FK posts.id; `blog_tag_id` BIGINT UNSIGNED NOT NULL FK blog_tags.id; composite PK/UNIQUE `(post_id,blog_tag_id)`; timestamps optional (omit if pure pivot). Cascade delete boleh dipertimbangkan hanya pada pivot ini karena bukan histori transaksi.

## 6. Sales

### 6.1 `quotations`
Kolom: `id` PK; `quotation_number` VARCHAR(32) UNIQUE NOT NULL; `client_id` BIGINT UNSIGNED NOT NULL FK clients.id; `created_by` BIGINT UNSIGNED NULL FK users.id; `status` VARCHAR(30) DEFAULT draft; `issue_date` DATE NULL; `valid_until` DATE NULL; `subtotal` DECIMAL(15,2) DEFAULT 0; `discount_type` VARCHAR(20) NULL (fixed/percent); `discount_value` DECIMAL(15,2) DEFAULT 0; `discount_amount` DECIMAL(15,2) DEFAULT 0; `tax_enabled` BOOLEAN DEFAULT false; `tax_rate` DECIMAL(7,4) DEFAULT 0; `tax_amount` DECIMAL(15,2) DEFAULT 0; `total` DECIMAL(15,2) DEFAULT 0; `currency` CHAR(3) DEFAULT 'IDR'; `notes` TEXT NULL; `terms` TEXT NULL; `accepted_at` DATETIME NULL; `rejected_at` DATETIME NULL; `sent_at` DATETIME NULL; timestamps. Index `(client_id,created_at)`, `(status,issue_date)`, `(valid_until)`.

### 6.2 `quotation_items`
Kolom: `id` PK; `quotation_id` BIGINT UNSIGNED NOT NULL FK quotations.id; `service_id` BIGINT UNSIGNED NULL FK services.id; `service_package_id` BIGINT UNSIGNED NULL FK service_packages.id; `item_name_snapshot` VARCHAR(190) NOT NULL; `description_snapshot` TEXT NULL; `quantity` DECIMAL(12,3) NOT NULL DEFAULT 1; `unit` VARCHAR(40) DEFAULT 'unit'; `unit_price` DECIMAL(15,2) NOT NULL; `discount_type` VARCHAR(20) NULL; `discount_value` DECIMAL(15,2) DEFAULT 0; `discount_amount` DECIMAL(15,2) DEFAULT 0; `tax_rate` DECIMAL(7,4) DEFAULT 0; `tax_amount` DECIMAL(15,2) DEFAULT 0; `line_subtotal` DECIMAL(15,2) DEFAULT 0; `line_total` DECIMAL(15,2) DEFAULT 0; `sort_order` INT UNSIGNED DEFAULT 0; timestamps. Index `(quotation_id,sort_order)`. At least one of service_id/service_package_id may be null; item custom diperbolehkan.

### 6.3 `orders`
Kolom: `id` PK; `order_number` VARCHAR(32) UNIQUE NOT NULL; `quotation_id` BIGINT UNSIGNED NULL UNIQUE FK quotations.id; `client_id` BIGINT UNSIGNED NOT NULL FK clients.id; `created_by` BIGINT UNSIGNED NULL FK users.id; `status` VARCHAR(30) DEFAULT pending; `order_date` DATE NOT NULL; `target_date` DATE NULL; `subtotal` DECIMAL(15,2) DEFAULT 0; `discount_type` VARCHAR(20) NULL; `discount_value` DECIMAL(15,2) DEFAULT 0; `discount_amount` DECIMAL(15,2) DEFAULT 0; `tax_enabled` BOOLEAN DEFAULT false; `tax_rate` DECIMAL(7,4) DEFAULT 0; `tax_amount` DECIMAL(15,2) DEFAULT 0; `total` DECIMAL(15,2) DEFAULT 0; `currency` CHAR(3) DEFAULT 'IDR'; `notes` TEXT NULL; `confirmed_at` DATETIME NULL; `completed_at` DATETIME NULL; `cancelled_at` DATETIME NULL; timestamps. Index `(client_id,order_date)`, `(status,order_date)`. Unique nullable quotation_id enforces max one order per quotation.

### 6.4 `order_items`
Kolom: `id` PK; `order_id` BIGINT UNSIGNED NOT NULL FK orders.id; `service_id` BIGINT UNSIGNED NULL FK services.id; `service_package_id` BIGINT UNSIGNED NULL FK service_packages.id; `item_name_snapshot` VARCHAR(190) NOT NULL; `description_snapshot` TEXT NULL; `quantity` DECIMAL(12,3) NOT NULL DEFAULT 1; `unit` VARCHAR(40) DEFAULT 'unit'; `unit_price` DECIMAL(15,2) NOT NULL; `discount_type` VARCHAR(20) NULL; `discount_value` DECIMAL(15,2) DEFAULT 0; `discount_amount` DECIMAL(15,2) DEFAULT 0; `tax_rate` DECIMAL(7,4) DEFAULT 0; `tax_amount` DECIMAL(15,2) DEFAULT 0; `line_subtotal` DECIMAL(15,2) DEFAULT 0; `line_total` DECIMAL(15,2) DEFAULT 0; `sort_order` INT UNSIGNED DEFAULT 0; timestamps. Index `(order_id,sort_order)`.

## 7. Delivery

### 7.1 `projects`
Kolom: `id` PK; `project_code` VARCHAR(32) UNIQUE NOT NULL; `order_id` BIGINT UNSIGNED NOT NULL FK orders.id; `name` VARCHAR(190) NOT NULL; `description` LONGTEXT NULL; `project_manager_id` BIGINT UNSIGNED NULL FK users.id; `status` VARCHAR(40) DEFAULT pending; `progress` DECIMAL(5,2) DEFAULT 0; `progress_mode` VARCHAR(20) DEFAULT 'automatic' (automatic/manual_override); `progress_override_reason` TEXT NULL; `start_date` DATE NULL; `deadline` DATE NULL; `completed_at` DATETIME NULL; timestamps. Index `(order_id)`, `(project_manager_id,status)`, `(status,deadline)`. Check progress 0–100 at app level and DB CHECK if supported by deployed MySQL version.

### 7.2 `project_tasks`
Kolom: `id` PK; `project_id` BIGINT UNSIGNED NOT NULL FK projects.id; `title` VARCHAR(190) NOT NULL; `description` TEXT NULL; `assigned_to` BIGINT UNSIGNED NULL FK users.id; `priority` VARCHAR(20) DEFAULT 'medium'; `status` VARCHAR(30) DEFAULT 'todo'; `progress` DECIMAL(5,2) DEFAULT 0; `weight` DECIMAL(8,3) DEFAULT 1; `start_date` DATE NULL; `due_date` DATE NULL; `completed_at` DATETIME NULL; `sort_order` INT UNSIGNED DEFAULT 0; timestamps. Index `(project_id,status)`, `(assigned_to,status)`, `(due_date)`. Default equal weight = 1; weighted average formula remains equal-weight until explicit weights are used.

### 7.3 `project_updates`
Kolom: `id` PK; `project_id` BIGINT UNSIGNED NOT NULL FK projects.id; `user_id` BIGINT UNSIGNED NULL FK users.id; `update_type` VARCHAR(30) DEFAULT 'progress' (progress/status/override/system); `old_status` VARCHAR(40) NULL; `new_status` VARCHAR(40) NULL; `old_progress` DECIMAL(5,2) NULL; `new_progress` DECIMAL(5,2) NULL; `progress` DECIMAL(5,2) NULL (compatibility/current snapshot optional; avoid duplicate if old/new is sufficient); `title` VARCHAR(190) NULL; `description` TEXT NULL; `created_at` TIMESTAMP NOT NULL. Index `(project_id,created_at)`, `(user_id)`. Append-only history; no ordinary update/delete.

## 8. Finance

### 8.1 `invoices`
Kolom: `id` PK; `invoice_number` VARCHAR(32) UNIQUE NOT NULL; `client_id` BIGINT UNSIGNED NOT NULL FK clients.id; `order_id` BIGINT UNSIGNED NULL FK orders.id; `created_by` BIGINT UNSIGNED NULL FK users.id; `status` VARCHAR(30) DEFAULT draft; `issue_date` DATE NULL; `due_date` DATE NULL; `subtotal` DECIMAL(15,2) DEFAULT 0; `discount_type` VARCHAR(20) NULL; `discount_value` DECIMAL(15,2) DEFAULT 0; `discount_amount` DECIMAL(15,2) DEFAULT 0; `tax_enabled` BOOLEAN DEFAULT false; `tax_rate` DECIMAL(7,4) DEFAULT 0; `tax_amount` DECIMAL(15,2) DEFAULT 0; `total` DECIMAL(15,2) DEFAULT 0; `currency` CHAR(3) DEFAULT 'IDR'; `notes` TEXT NULL; `terms` TEXT NULL; `issued_at` DATETIME NULL; `cancelled_at` DATETIME NULL; timestamps. Index `(client_id,issue_date)`, `(order_id)`, `(status,due_date)`. If order_id exists, validate order.client_id equals invoice.client_id in application/service layer; FK alone cannot enforce this cross-column business rule.

### 8.2 `invoice_items`
Kolom: `id` PK; `invoice_id` BIGINT UNSIGNED NOT NULL FK invoices.id; `order_item_id` BIGINT UNSIGNED NULL FK order_items.id; `item_name_snapshot` VARCHAR(190) NOT NULL; `description_snapshot` TEXT NULL; `quantity` DECIMAL(12,3) NOT NULL DEFAULT 1; `unit` VARCHAR(40) DEFAULT 'unit'; `unit_price` DECIMAL(15,2) NOT NULL; `discount_type` VARCHAR(20) NULL; `discount_value` DECIMAL(15,2) DEFAULT 0; `discount_amount` DECIMAL(15,2) DEFAULT 0; `tax_rate` DECIMAL(7,4) DEFAULT 0; `tax_amount` DECIMAL(15,2) DEFAULT 0; `line_subtotal` DECIMAL(15,2) DEFAULT 0; `line_total` DECIMAL(15,2) DEFAULT 0; `sort_order` INT UNSIGNED DEFAULT 0; timestamps. Index `(invoice_id,sort_order)`. Invoice tanpa order boleh mempunyai item custom.

### 8.3 `payments`
Kolom: `id` PK; `invoice_id` BIGINT UNSIGNED NOT NULL FK invoices.id; `amount` DECIMAL(15,2) NOT NULL; `payment_date` DATE NOT NULL; `method` VARCHAR(40) NOT NULL; `external_reference` VARCHAR(190) NULL; `proof_media_id` BIGINT UNSIGNED NULL FK media.id; `status` VARCHAR(30) DEFAULT pending (pending/verified/rejected/reversed/refunded); `notes` TEXT NULL; `recorded_by` BIGINT UNSIGNED NULL FK users.id; `verified_by` BIGINT UNSIGNED NULL FK users.id; `verified_at` DATETIME NULL; `reversed_at` DATETIME NULL; `reversal_reason` TEXT NULL; timestamps. Index `(invoice_id,status)`, `(payment_date)`, `(recorded_by)`. Tidak ada soft delete. Hanya verified dihitung; reversal/refund harus tercermin dalam perhitungan valid net payment dan audit log. Payment melebihi outstanding harus ditolak atau diproses sebagai credit/refund melalui aturan eksplisit.

### 8.4 `expense_categories`
Kolom: `id` PK; `name` VARCHAR(150) NOT NULL; `slug` VARCHAR(170) UNIQUE NOT NULL; `description` TEXT NULL; `is_active` BOOLEAN DEFAULT true; timestamps.

### 8.5 `expenses`
Kolom: `id` PK; `expense_number` VARCHAR(32) UNIQUE NOT NULL; `expense_category_id` BIGINT UNSIGNED NOT NULL FK expense_categories.id; `order_id` BIGINT UNSIGNED NULL FK orders.id; `project_id` BIGINT UNSIGNED NULL FK projects.id; `description` TEXT NOT NULL; `amount` DECIMAL(15,2) NOT NULL; `expense_date` DATE NOT NULL; `status` VARCHAR(30) DEFAULT pending (pending/approved/rejected/voided); `proof_media_id` BIGINT UNSIGNED NULL FK media.id; `recorded_by` BIGINT UNSIGNED NULL FK users.id; `approved_by` BIGINT UNSIGNED NULL FK users.id; `approved_at` DATETIME NULL; timestamps. Index `(expense_date,status)`, `(expense_category_id,expense_date)`, `(order_id)`, `(project_id)`. Laporan cash-out menghitung status approved saja; status final harus dikonfirmasi saat implementasi.

## 9. System, Documents & Audit

### 9.1 `documents`
Kolom: `id` PK; `attachable_type` VARCHAR(120) NOT NULL; `attachable_id` BIGINT UNSIGNED NOT NULL; `uploaded_by` BIGINT UNSIGNED NULL FK users.id; `disk` VARCHAR(40) NOT NULL DEFAULT 'private'; `path` VARCHAR(500) NOT NULL; `original_name` VARCHAR(255) NOT NULL; `mime_type` VARCHAR(150) NOT NULL; `size` BIGINT UNSIGNED NOT NULL; `document_type` VARCHAR(60) NULL; `visibility` VARCHAR(30) DEFAULT 'private'; `description` TEXT NULL; timestamps. Index `(attachable_type,attachable_id)`, `(uploaded_by)`. Morph map wajib; private storage dan authorized download controller.

### 9.2 `activity_logs`
Kolom: `id` BIGINT UNSIGNED PK; `user_id` BIGINT UNSIGNED NULL FK users.id; `action` VARCHAR(100) NOT NULL; `subject_type` VARCHAR(120) NULL; `subject_id` BIGINT UNSIGNED NULL; `old_values` JSON NULL; `new_values` JSON NULL; `ip_address` VARCHAR(45) NULL; `user_agent` VARCHAR(500) NULL; `created_at` TIMESTAMP NOT NULL. Index `(user_id,created_at)`, `(subject_type,subject_id)`, `(action,created_at)`. Append-only. Never log passwords, tokens, secrets, or full sensitive payment proof.

### 9.3 `notifications`
Use Laravel database notification schema as documented by the installed Laravel version: `id` UUID/ULID (match framework migration), `type` VARCHAR(255), `notifiable_type` VARCHAR(255), `notifiable_id` matching user key type, `data` TEXT/JSON as framework defines, `read_at` TIMESTAMP NULL, timestamps. Do not manually diverge from Laravel's notification migration.

## 10. Number sequences

### 10.1 `number_sequences` (tambahan)
| Column | Type | Null | Key / Default | Keterangan |
|---|---|---:|---|---|
| id | BIGINT UNSIGNED | No | PK | |
| document_type | VARCHAR(30) | No | | lead/quotation/order/project/invoice/expense |
| period_key | CHAR(6) | No | | YYYYMM |
| last_number | BIGINT UNSIGNED | No | DEFAULT 0 | |
| created_at, updated_at | TIMESTAMP | Yes | | |

**Unique:** `(document_type, period_key)`. Generate next number inside DB transaction: create-or-find sequence row, `SELECT ... FOR UPDATE`, increment, persist, format 4-digit minimum. If sequence exceeds 9999, do not truncate; allow more digits or raise explicit handling. Never use COUNT(*) + 1. Add unique constraint to target business number as final collision guard.

## 11. Table inventory and expected count

### Domain tables
- Identity/Authorization: 6 (`users`, `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`)
- CRM: 4 (`leads`, `lead_activities`, `clients`, `client_contacts`)
- Catalog/CMS: 17 (baseline 16 plus `portfolio_images`)
- Sales: 4
- Delivery: 3
- Finance: 5
- System: 3
- Numbering: 1 (`number_sequences`)
- **Total domain/application tables in this dictionary: 43**

`number_sequences` and `portfolio_images` are additions to the original 41-table ERD baseline. Laravel framework tables (`migrations`, `password_reset_tokens`, `sessions`, `cache`, `jobs`, `failed_jobs`, etc.) are separate. Spatie tables are included in the 6 identity/authorization count.

## 12. Foreign-key and deletion policy matrix

| Relationship | Delete behavior | Reason |
|---|---|---|
| Client → contacts | RESTRICT or controlled child cleanup | Avoid accidental loss of contact history |
| Client → quotations/orders/invoices | RESTRICT | Financial and commercial history |
| Lead → lead activities | RESTRICT | Preserve CRM audit trail |
| Lead → converted client | UNIQUE nullable FK; RESTRICT | Prevent duplicate conversion |
| Quotation → items | Controlled delete only while Draft; otherwise RESTRICT | Preserve issued proposal snapshot |
| Quotation → order | UNIQUE nullable FK on orders; RESTRICT | One quotation to max one order |
| Order → projects/invoices | RESTRICT | Preserve delivery and finance history |
| Project → tasks/updates | RESTRICT for history; controlled archive | Preserve work history |
| Invoice → items/payments | RESTRICT | Financial immutability |
| Payment → invoice | RESTRICT | Never orphan a payment |
| CMS parent → content children | Controlled cleanup/soft delete | Preserve public content relationships |
| User → audit rows | SET NULL where appropriate | Keep audit record even if user account is retired |
| Polymorphic records | No database FK possible | Enforce referential checks in application and use morph map |

Final onDelete rules must be encoded explicitly in each migration; no implicit cascade assumptions.

## 13. Required indexes and constraints

1. UNIQUE all document identifiers: lead_number, quotation_number, order_number, project_code, invoice_number, expense_number.
2. UNIQUE users.email, content slugs, client_code.
3. UNIQUE nullable `orders.quotation_id`.
4. UNIQUE nullable `clients.converted_from_lead_id`.
5. UNIQUE `(document_type,period_key)` on number_sequences.
6. UNIQUE `(post_id,blog_tag_id)` on post_tags.
7. INDEX status/date fields used in dashboards and filtering.
8. INDEX foreign keys and polymorphic pairs.
9. Ensure `DECIMAL(15,2)` for every monetary column.
10. Add DB CHECK constraints only after confirming MySQL version and Laravel support; always also validate in application.

## 14. Business invariants to enforce in application services

- Lead conversion is atomic and idempotent; unique converted_from_lead_id is final guard.
- Quotation conversion is atomic and idempotent; only Accepted quotation may convert; unique orders.quotation_id is final guard.
- Invoice `client_id` must match linked order's `client_id`.
- A payment belongs to exactly one invoice; verify amount does not exceed outstanding unless an explicitly approved credit workflow is added.
- Payment verification and invoice status recalculation occur in one DB transaction with row locks.
- A cancelled invoice cannot receive a new verified payment.
- Issued invoices, verified payments, approved expenses, and activity logs are not silently edited/deleted.
- Tax configuration is read from controlled settings; transaction snapshots retain the exact rate and amount used.
- Discount and tax rounding is centralized in a Finance calculation service and covered by tests.
- Project progress automatic calculation uses weighted average task progress; equal weights by default. Manual override requires PM permission, reason, and audit history.
- Document numbering is generated using locked sequence rows, never COUNT(*) + 1.
- Draft/unpublished content is excluded from public routes and sitemap.
- Private documents/media are never served from public storage without authorization.

## 15. Migration readiness checklist — do not skip

- [ ] Owner approves this dictionary and updated ERD.
- [ ] Confirm actual PHP, Laravel, MySQL, Composer and Node versions on the target machine.
- [ ] Confirm MySQL service and database credentials; do not run destructive commands.
- [ ] Verify installed Spatie package version and compare official migration schema.
- [ ] Confirm exact MySQL version, collation, strict mode and CHECK support.
- [ ] Decide final soft-delete policy per table and exact onDelete action.
- [ ] Resolve tax configuration details (default disabled; real rates remain unset).
- [ ] Resolve document retention and backup policy.
- [ ] Resolve refund/reversal/credit-note accounting policy.
- [ ] Resolve whether invoice status `Overdue` is computed or persisted by scheduled job.
- [ ] Resolve whether expenses require approval and which statuses count in reporting.
- [ ] Review all FK nullability and circular dependencies.
- [ ] Generate migration plan and tests for owner review.
- [ ] Only after explicit approval, create migrations. Do not run `migrate:fresh`, `db:wipe`, or destructive reset against an existing database.

**END — DATABASE DICTIONARY v1.0**
