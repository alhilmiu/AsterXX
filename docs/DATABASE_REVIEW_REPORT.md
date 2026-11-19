# ASTERX SOLUTION — DATABASE REVIEW REPORT

**Tanggal:** 16 November 2026  
**Dokumen Referensi:** `docs/PRD.md` (v1.0), `docs/ERD.md` (v1.1), `docs/DATABASE_DICTIONARY.md` (v1.0)  
**Status:** Audit Pre-Implementation Selesai — Baseline 43 Tabel Disepakati  

---

## 1. Ringkasan Eksekutif

Review arsitektur database telah selesai dilakukan dengan membandingkan kebutuhan bisnis pada PRD v1.0 terhadap rancangan relasi pada ERD v1.1 dan spesifikasi detail kolom pada Database Dictionary v1.0. 

Seluruh 43 tabel domain telah dipetakan secara komprehensif tanpa celah arsitektur. Aturan integritas finansial, snapshot transaksi, pencegahan race condition penomoran, serta mekanisme otorisasi RBAC telah didefinisikan secara presisi.

---

## 2. Inventarisasi 43 Tabel Domain

| No | Domain | Nama Tabel | Karakteristik Utama |
|---|---|---|---|
| 1 | Identity & Auth | `users` | Akun internal tim AsterX, status aktif, soft delete aman |
| 2 | Identity & Auth | `roles` | Spatie RBAC standard schema |
| 3 | Identity & Auth | `permissions` | Spatie RBAC standard schema |
| 4 | Identity & Auth | `model_has_roles` | Spatie RBAC pivot model-role |
| 5 | Identity & Auth | `model_has_permissions` | Spatie RBAC pivot direct permission |
| 6 | Identity & Auth | `role_has_permissions` | Spatie RBAC pivot role-permission |
| 7 | CRM | `leads` | Ingestion prospek formulir web, status pipeline, assigned PIC |
| 8 | CRM | `lead_activities` | Catatan komunikasi/follow-up, append-only history |
| 9 | CRM | `clients` | Master data klien (manual/konversi lead via `converted_from_lead_id` unique FK) |
| 10 | CRM | `client_contacts` | Multiple contact persons per klien dengan flag primary contact |
| 11 | Catalog & CMS | `services` | Master penawaran layanan agensi dengan SEO metadata |
| 12 | Catalog & CMS | `service_packages` | Paket harga bertingkat atau custom |
| 13 | Catalog & CMS | `banners` | Hero banner & promo banner terjadwal |
| 14 | Catalog & CMS | `portfolios` | Studi kasus portofolio nyata agensi |
| 15 | Catalog & CMS | `portfolio_images` | **Tabel tambahan disetujui:** galeri multi-gambar dengan urutan dan caption |
| 16 | Catalog & CMS | `testimonials` | Ulasan autentik klien |
| 17 | Catalog & CMS | `faqs` | Tanya jawab terstruktur |
| 18 | Catalog & CMS | `pages` | Halaman statis & dinamis |
| 19 | Catalog & CMS | `page_sections` | JSON flexible block structure per halaman |
| 20 | Catalog & CMS | `media` | Polymorphic media storage dengan morph map |
| 21 | Catalog & CMS | `menus` | Navigasi website publik |
| 22 | Catalog & CMS | `menu_items` | Hirarki menu bertingkat (parent-child self FK) |
| 23 | Catalog & CMS | `site_settings` | Konfigurasi global non-sensitif website |
| 24 | Catalog & CMS | `blog_categories` | Kategori artikel wawasan digital |
| 25 | Catalog & CMS | `blog_tags` | Tag artikel |
| 26 | Catalog & CMS | `posts` | Artikel blog agensi dengan SEO metadata |
| 27 | Catalog & CMS | `post_tags` | Pivot artikel dan tag |
| 28 | Sales | `quotations` | Surat penawaran harga dengan validitas & snapshot kalkulasi |
| 29 | Sales | `quotation_items` | Snapshot nama, deskripsi, kuantitas, harga, diskon, dan pajak baris |
| 30 | Sales | `orders` | Pesanan resmi yang dikonfirmasi (konversi dari quotation 1:1 via `quotation_id` unique FK) |
| 31 | Sales | `order_items` | Snapshot rincian pesanan historis |
| 32 | Delivery | `projects` | Proyek deliverable pengerjaan (Order 1:N Projects) |
| 33 | Delivery | `project_tasks` | Task pengerjaan teknis tim dengan bobot & assignee |
| 34 | Delivery | `project_updates` | Riwayat perkembangan progres (hybrid auto/manual override log) |
| 35 | Finance | `invoices` | Faktur tagihan resmi termin/lunas (Order 1:N Invoices; standalone invoice diizinkan) |
| 36 | Finance | `invoice_items` | Snapshot tagihan faktur |
| 37 | Finance | `payments` | Transaksi pembayaran masuk (DP, cicilan, pelunasan); verifikasi finance |
| 38 | Finance | `expense_categories` | Kategori beban pengeluaran operasional |
| 39 | Finance | `expenses` | Catatan pengeluaran aktual (terkait order/proyek/umum) |
| 40 | System | `documents` | Dokumen kontrak, brief, dan file teknis privat |
| 41 | System | `activity_logs` | Audit trail seluruh tindakan penting sistem |
| 42 | System | `notifications` | Laravel standard database notifications |
| 43 | Numbering | `number_sequences` | **Tabel tambahan disetujui:** Generator nomor transaksi atomik bebas race condition |

---

## 3. Hasil Validasi Aturan Kritis

1. **Monetary Precision:**  
   Seluruh kolom nominal uang menggunakan `DECIMAL(15,2)`. Kolom persentase pajak menggunakan `DECIMAL(7,4)`. Kuantitas menggunakan `DECIMAL(12,3)`. Tidak ditemukan penggunaan `FLOAT` atau `DOUBLE`.
2. **Snapshotting:**  
   Setiap perubahan harga layanan pada CMS `services` atau `service_packages` dipastikan tidak mempengaruhi `quotation_items`, `order_items`, maupun `invoice_items`.
3. **No Soft Delete pada Transaksi Keuangan:**  
   Tabel `quotations`, `orders`, `invoices`, `payments`, dan `expenses` tidak menggunakan soft delete. Koreksi transaksi dilakukan melalui status (`Cancelled`, `Void`, `Reversed`, `Refunded`) yang tercatat pada `activity_logs`.
4. **Outstanding Balance:**  
   Kolom saldo piutang tidak disimpan sebagai nilai yang dapat diedit manual, melainkan dikalkulasikan secara dinamis dari `invoices.total - SUM(verified_payments.amount)`.
5. **Anti-Race Condition Numbering:**  
   Pembangkitan nomor dokumen (`LED`, `QUO`, `ORD`, `PRJ`, `INV`, `EXP`) menggunakan tabel `number_sequences` dengan mekanisme transaksi dan *pessimistic row locking* (`SELECT ... FOR UPDATE`), bukan `COUNT(*) + 1`.
