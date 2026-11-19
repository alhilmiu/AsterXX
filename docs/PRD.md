# PRODUCT REQUIREMENTS DOCUMENT (PRD)

## ASTERX SOLUTION

**Tagline:** Truly Made for You.\
**Versi dokumen:** 1.0\
**Status:** Draft untuk validasi dan implementasi\
**Platform:** Web Application --- Laravel 13, Blade, Tailwind CSS,
Alpine.js, MySQL

------------------------------------------------------------------------

## 1. Ringkasan Produk

AsterX Solution adalah website company profile sekaligus sistem
manajemen bisnis internal untuk layanan pengembangan website. Produk
memiliki dua area utama:

1.  **Public Website** --- memperkenalkan AsterX Solution, layanan,
    paket harga, portofolio, artikel, serta menjadi kanal masuk calon
    klien.
2.  **Internal Admin System** --- membantu tim mengelola leads, klien,
    quotation, order, proyek, tugas, invoice, pembayaran, pengeluaran,
    konten website, dan administrasi.

Sistem ini tidak menyediakan Client Portal. Klien tidak memiliki akun
untuk masuk dan memantau proyek. Seluruh data operasional dikelola oleh
pengguna internal sesuai hak akses.

## 2. Latar Belakang dan Masalah

Bisnis jasa pembuatan website membutuhkan kanal pemasaran profesional
sekaligus sistem internal yang konsisten. Tanpa sistem terpusat,
informasi calon klien, penawaran, pekerjaan, pembayaran, dan konten
pemasaran berisiko tersebar di banyak tempat.

AsterX Solution dibangun untuk: - Meningkatkan kredibilitas dan
kejelasan layanan. - Menampilkan layanan, paket, portofolio, dan
informasi perusahaan. - Mengumpulkan permintaan konsultasi secara
terstruktur. - Menjaga kesinambungan data dari lead hingga klien, order,
proyek, dan transaksi. - Menyediakan ringkasan operasional dan
keuangan. - Memungkinkan tim mengelola konten publik tanpa mengubah
kode.

## 3. Tujuan Produk

### 3.1 Tujuan bisnis

-   Menghasilkan leads berkualitas melalui website.
-   Memperjelas layanan dan model harga.
-   Menyediakan proses administrasi penjualan dan pengerjaan proyek.
-   Mengurangi pencatatan manual yang terpisah.
-   Menyediakan laporan bisnis berdasarkan data transaksi aktual.

### 3.2 Tujuan pengguna

-   Pengunjung dapat memahami layanan dan menghubungi AsterX.
-   Admin dapat menindaklanjuti leads dan mengelola klien.
-   Tim dapat mengelola quotation, order, proyek, dan tugas.
-   Finance dapat menerbitkan invoice dan mencatat
    pembayaran/pengeluaran.
-   Content Editor dapat memperbarui konten publik tanpa akses ke data
    keuangan.

## 4. Pengguna dan Role

  -----------------------------------------------------------------------
  Role                                Tanggung jawab utama
  ----------------------------------- -----------------------------------
  Super Admin                         Akses penuh, konfigurasi sistem,
                                      pengguna, role, dan seluruh modul

  Admin                               Operasional umum, leads, klien,
                                      quotation, order sesuai permission

  Project Manager                     Mengelola proyek, PIC, tugas,
                                      jadwal, dan pembaruan progres

  Developer                           Melihat proyek/tugas yang
                                      ditugaskan dan memperbarui
                                      pekerjaan sesuai izin

  Finance                             Invoice, pembayaran, pengeluaran,
                                      dan laporan keuangan

  Content Editor                      Mengelola halaman, layanan,
                                      portofolio, blog, FAQ, testimoni,
                                      dan media
  -----------------------------------------------------------------------

Semua pembatasan harus ditegakkan di backend melalui authorization,
bukan hanya menyembunyikan menu.

## 5. Ruang Lingkup

### 5.1 Termasuk dalam versi awal

-   Website publik/company profile.
-   CMS untuk konten publik.
-   Formulir kontak/konsultasi yang membuat Lead.
-   CRM sederhana untuk pengelolaan leads dan aktivitas follow-up.
-   Data klien dan kontak klien.
-   Quotation dan konversi quotation menjadi order.
-   Order dan item order.
-   Project, task, dan project updates.
-   Invoice, item invoice, pembayaran, pengeluaran, dan laporan keuangan
    dasar.
-   Manajemen dokumen.
-   Dashboard, notifikasi, activity logs.
-   Autentikasi admin dan role/permission.
-   SEO teknis dasar dan pengaturan SEO konten.

### 5.2 Tidak termasuk dalam versi awal

-   Client Portal atau login khusus klien.
-   Aplikasi mobile native.
-   Payment gateway otomatis.
-   Akuntansi penuh/general ledger.
-   Integrasi otomatis dengan WhatsApp Business API.
-   Multi-company atau multi-tenant.
-   Otomatisasi pajak kompleks.
-   Payroll dan manajemen SDM lengkap.

Fitur di luar ruang lingkup dapat dipertimbangkan pada fase berikutnya.

## 6. Struktur Public Website

### 6.1 Halaman

1.  Home
2.  Services
3.  Service Detail
4.  Pricing
5.  Portfolio
6.  Portfolio Detail
7.  About Us
8.  Contact
9.  Blog
10. Blog Detail
11. Privacy Policy
12. Terms & Conditions

### 6.2 Homepage sections

1.  Hero: headline, deskripsi singkat, CTA.
2.  Trust indicators: hanya metrik yang benar-benar dapat dibuktikan.
3.  About preview.
4.  Services overview.
5.  Why Choose Us.
6.  Featured portfolio.
7.  Our Process.
8.  Technology stack.
9.  Testimonials.
10. FAQ.
11. CTA.
12. Footer.

Konten yang dapat berubah harus dikelola melalui CMS. Jangan menampilkan
statistik, klien, proyek, penghargaan, atau testimoni fiktif sebagai
fakta.

### 6.3 Service detail

Setiap detail layanan dapat memuat: - Nama dan ringkasan layanan. -
Deskripsi dan manfaat. - Masalah yang diselesaikan. - Fitur/lingkup
pekerjaan. - Target pengguna. - Teknologi terkait. - Estimasi durasi
(jika telah ditetapkan). - FAQ. - CTA konsultasi.

### 6.4 Portfolio detail

Setiap studi kasus dapat memuat: - Nama proyek/klien (sesuai izin
publikasi). - Kategori. - Ringkasan dan latar belakang masalah. - Solusi
yang dibuat. - Fitur utama. - Teknologi. - Galeri screenshot. - Tahun. -
URL proyek jika boleh dipublikasikan.

### 6.5 Contact form

Field yang disarankan: - Nama. - Email. - Nomor WhatsApp. - Nama
perusahaan (opsional). - Layanan yang diminati. - Estimasi anggaran
(opsional). - Deskripsi kebutuhan. - Persetujuan kebijakan privasi.

Validasi dilakukan di server. Submission yang valid membuat record Lead
dan menyimpan sumber lead. Terapkan rate limiting dan perlindungan spam.

## 7. CMS Requirements

Admin yang berwenang dapat: - Mengelola hero/banner. - Mengelola
services dan service packages. - Mengelola portfolio dan galeri. -
Mengelola testimonials dan FAQs. - Mengelola halaman dan page
sections. - Mengelola menu dan menu items. - Mengelola blog, kategori,
dan tag. - Mengelola media. - Mengelola pengaturan website. - Mengatur
metadata SEO.

Konten mendukung status Draft dan Published. Scheduled publishing dapat
ditambahkan jika disepakati. Slug harus unik. Konten yang tidak
dipublikasikan tidak boleh tampil di website publik.

## 8. Admin Dashboard Requirements

### 8.1 Dashboard

Menampilkan ringkasan yang dihitung dari data aktual: - Jumlah leads
baru. - Jumlah order pada periode terpilih. - Proyek berjalan dan
selesai. - Proyek tertunda/terlambat. - Nilai order. - Total invoice. -
Pembayaran diterima. - Piutang/outstanding. - Pengeluaran. - Grafik
order dan penerimaan pembayaran. - Leads terbaru. - Order/proyek
terbaru. - Invoice jatuh tempo. - Aktivitas admin terbaru.

Filter periode: Today, This Week, This Month, This Year, dan Custom
Range.

Definisi metrik harus dibedakan: - **Order value:** nilai order yang
disepakati. - **Invoice total:** nilai invoice yang diterbitkan. -
**Cash received:** pembayaran valid yang benar-benar diterima. -
**Outstanding:** nilai invoice dikurangi pembayaran valid. -
**Expenses:** pengeluaran yang tercatat dan berstatus valid. - **Profit
estimate:** penerimaan atau basis pendapatan yang dipilih dikurangi
pengeluaran; label dan metode perhitungan harus dijelaskan. Jangan
menyamakan order value dengan kas diterima.

### 8.2 Leads / CRM

-   Melihat dan mencari leads.
-   Memfilter berdasarkan status, sumber, layanan, PIC, dan tanggal.
-   Mengubah status lead.
-   Menetapkan admin/PIC.
-   Menambahkan catatan dan aktivitas komunikasi.
-   Menetapkan tanggal follow-up.
-   Mengonversi lead menjadi client.
-   Menyimpan riwayat lead setelah konversi.

Status: New → Contacted → Negotiation → Proposal Sent → Won/Lost.

### 8.3 Clients

-   Profil klien dan perusahaan.
-   Kontak klien.
-   Alamat dan informasi komunikasi.
-   Riwayat quotation, order, proyek, invoice, dan pembayaran.
-   Status aktif/nonaktif bila diperlukan.

### 8.4 Quotations

-   Membuat quotation untuk klien.
-   Menambahkan item layanan/custom.
-   Menyimpan deskripsi, kuantitas, harga satuan, diskon, pajak bila
    berlaku, dan total.
-   Mengatur tanggal berlaku dan catatan/terms.
-   Mengubah status.
-   Menghasilkan PDF/print.
-   Mengonversi quotation yang diterima menjadi maksimal satu order.

Status: Draft, Sent, Accepted, Rejected, Expired, Cancelled.

### 8.5 Orders

-   Nomor order unik.
-   Klien.
-   Sumber quotation (opsional).
-   Tanggal order dan target.
-   Item order dan snapshot nama/deskripsi/harga.
-   Nilai total, diskon, pajak jika berlaku.
-   Status dan catatan.
-   Satu order dapat menghasilkan beberapa project dan invoice.

Status operasional minimal: Pending, Confirmed, In Progress, Completed,
Cancelled.

### 8.6 Projects

-   Kode proyek unik.
-   Order terkait.
-   Nama, deskripsi, PIC/Project Manager.
-   Tanggal mulai, deadline, tanggal selesai.
-   Status dan persentase progres.
-   Task, update progres, dan dokumen.
-   Riwayat perubahan status/progres.

Status: Pending, Planning, Design, Development, Revision, Testing & QA,
Completed, On Hold, Cancelled.

Persentase progres harus memiliki aturan yang konsisten. Jika dihitung
dari task, definisikan bobot/rumus; jika dapat diubah manual, catat
perubahan dan pelakunya.

### 8.7 Tasks

-   Project terkait.
-   Judul dan deskripsi.
-   Assignee.
-   Prioritas.
-   Due date.
-   Status.
-   Progress bila diperlukan.
-   Riwayat perubahan.

### 8.8 Invoices

-   Nomor invoice unik dengan strategi penomoran yang aman.
-   Klien dan order.
-   Tanggal terbit dan jatuh tempo.
-   Item invoice snapshot.
-   Diskon dan pajak jika berlaku.
-   Terms dan catatan.
-   PDF/print.
-   Status pembayaran.

Status: Draft, Sent, Partially Paid, Paid, Overdue, Cancelled.

Invoice yang sudah diterbitkan tidak boleh diubah atau dihapus
diam-diam. Koreksi dilakukan melalui mekanisme revisi/void/cancel dengan
audit trail.

### 8.9 Payments

-   Satu invoice dapat memiliki banyak pembayaran.
-   Mendukung DP, cicilan, dan pelunasan.
-   Mencatat nominal, tanggal, metode, referensi, bukti pembayaran,
    pencatat, dan status.
-   Hanya pembayaran valid/terverifikasi yang dihitung sebagai
    penerimaan.
-   Pembayaran gagal/batal tidak dihitung sebagai pendapatan.
-   Koreksi dilakukan melalui reversal/refund/status yang sesuai, bukan
    penghapusan tanpa jejak.
-   Pencatatan pembayaran dan pembaruan status invoice harus menggunakan
    database transaction.

### 8.10 Expenses

-   Kategori pengeluaran.
-   Nominal, tanggal, deskripsi.
-   Opsional terkait order/project.
-   Bukti pengeluaran.
-   Status dan pencatat.
-   Laporan pengeluaran berdasarkan periode/kategori/proyek.

### 8.11 Documents

Dokumen dapat dikaitkan dengan klien, quotation, order, project,
invoice, atau entitas lain yang diizinkan. Validasi tipe, ukuran, dan
akses file. File privat tidak boleh dapat diakses publik hanya dengan
menebak URL.

### 8.12 Activity Logs & Notifications

-   Catat tindakan penting: create, update, status change, conversion,
    payment, invoice issue/cancel, permission change.
-   Simpan aktor, waktu, subjek, dan perubahan relevan.
-   Hindari menyimpan password, token, atau data rahasia di log.
-   Notifikasi internal untuk aktivitas yang membutuhkan perhatian.

## 9. Business Workflows

### 9.1 Lead to Order

1.  Pengunjung mengirim contact form.
2.  Sistem membuat Lead berstatus New.
3.  Admin meninjau dan menghubungi calon klien.
4.  Aktivitas dan follow-up dicatat.
5.  Lead dapat dikonversi menjadi Client dengan mempertahankan riwayat
    lead.
6.  Admin membuat Quotation.
7.  Quotation diterima dan dikonversi menjadi Order.
8.  Order dapat menghasilkan satu atau lebih Projects.

### 9.2 Order to Project

1.  Order dikonfirmasi.
2.  Project dibuat dan dihubungkan ke Order.
3.  Project Manager ditetapkan.
4.  Tasks dibuat dan ditugaskan.
5.  Tim memperbarui status dan progres.
6.  Project diselesaikan dan tanggal selesai dicatat.

### 9.3 Invoice to Payment

1.  Finance membuat invoice dari order atau kebutuhan penagihan.
2.  Invoice diterbitkan.
3.  Klien membayar DP/cicilan/pelunasan di luar sistem.
4.  Finance mencatat dan memverifikasi pembayaran.
5.  Sistem menghitung ulang total dibayar dan outstanding.
6.  Status invoice diperbarui.
7.  Activity log dibuat.

## 10. Aturan Bisnis dan Integritas Data

-   Gunakan `DECIMAL(15,2)` untuk nilai uang.
-   Jangan gunakan FLOAT/DOUBLE untuk uang.
-   Simpan snapshot nama, deskripsi, harga, diskon, dan pajak pada item
    transaksi.
-   Perubahan harga CMS tidak mengubah transaksi historis.
-   Quotation hanya dapat dikonversi menjadi maksimal satu Order.
-   Order dapat memiliki banyak Project dan Invoice.
-   Invoice dapat memiliki banyak Payment.
-   Outstanding dihitung dari total invoice dikurangi pembayaran valid.
-   Dashboard menggunakan agregasi transaksi aktual.
-   Pembayaran gagal/batal tidak dihitung sebagai penerimaan.
-   Transaksi finansial tidak dihapus secara permanen dalam operasi
    normal.
-   Proses kritis menggunakan database transaction.
-   Semua nomor transaksi harus unik.
-   Gunakan timezone aplikasi yang konsisten dan simpan timestamp secara
    konsisten.

## 11. Non-Functional Requirements

### 11.1 Performance

Target pengujian: - Lighthouse Performance ≥ 90. - SEO ≥ 95. -
Accessibility ≥ 90. - Best Practices ≥ 95. - Core Web Vitals target: LCP
≤ 2.5s, INP ≤ 200ms, CLS ≤ 0.1.

Target bukan klaim; harus diukur pada halaman representatif dan
lingkungan pengujian yang dicatat.

### 11.2 Security

-   CSRF protection.
-   Output escaping dan mitigasi XSS.
-   Eloquent/parameterized query.
-   Server-side validation.
-   Password hashing Laravel.
-   Authentication dan authorization.
-   Rate limiting untuk login/form publik.
-   Validasi upload MIME, ekstensi, ukuran, dan nama file.
-   Penyimpanan file privat sesuai kebutuhan.
-   HTTPS pada production.
-   Session/cookie security.
-   Backup database dan file.
-   Activity logs untuk tindakan sensitif.

### 11.3 Accessibility

Target WCAG 2.2 AA sejauh memungkinkan: - Kontras warna memadai. -
Navigasi keyboard. - Label form. - Alt text gambar. - Struktur heading
semantik. - Focus state terlihat. - Error form jelas.

### 11.4 Maintainability

-   Kode modular dan mengikuti konvensi Laravel.
-   Validasi menggunakan Form Requests.
-   Authorization menggunakan Policies/Gates.
-   Business logic kompleks dipisah ke service/action class bila
    bermanfaat.
-   Automated tests untuk alur penting.
-   Dokumentasi setup dan deployment.

## 12. SEO Requirements

-   Meta title dan description dinamis.
-   Slug SEO-friendly dan unik.
-   Canonical URL.
-   Open Graph/Twitter metadata.
-   XML sitemap.
-   robots.txt.
-   Schema.org Organization, Service, Article, Breadcrumb.
-   Breadcrumb navigasi.
-   Alt text gambar.
-   Internal linking.
-   Pagination canonical yang sesuai.
-   Draft/private content tidak masuk sitemap.
-   Integrasi Search Console dan Analytics dilakukan setelah akun/ID
    resmi tersedia.

## 13. Visual Direction

Arah visual: - Premium, modern, corporate digital agency. - Midnight
Navy / Deep Blue sebagai warna utama. - Electric Blue sebagai aksen. -
White dan Light Gray untuk ruang konten. - Tipografi sans-serif
modern. - Layout rapi dengan whitespace. - Animasi halus dan
fungsional. - Responsif untuk desktop, tablet, dan mobile.

Referensi inspirasi: https://samudrasatriabarokah.com/\
Referensi hanya untuk mempelajari struktur/informasi; jangan menyalin
identitas, teks, aset, atau desain secara langsung.

## 14. Acceptance Criteria

Produk dianggap siap untuk rilis awal bila: 1. Pengunjung dapat membuka
semua halaman publik utama. 2. Form contact tervalidasi dan menghasilkan
Lead. 3. Admin dapat login dengan aman. 4. Permission diuji pada route
dan aksi backend. 5. Lead dapat ditindaklanjuti dan dikonversi menjadi
Client. 6. Quotation dapat dibuat dan dikonversi menjadi maksimal satu
Order. 7. Order dapat memiliki item dan beberapa Project. 8. Project
dapat memiliki task dan update. 9. Invoice dapat diterbitkan dan dicetak
sebagai PDF. 10. Invoice dapat menerima beberapa pembayaran. 11.
Outstanding dan status invoice dihitung dengan benar. 12. Pengeluaran
tercatat dan masuk laporan sesuai status. 13. CMS mengendalikan konten
publik. 14. SEO metadata dan sitemap bekerja. 15. Tidak ada tombol/aksi
utama yang hanya berupa mockup. 16. Automated tests untuk workflow
kritis lulus. 17. Backup dan panduan deployment tersedia.

## 15. Milestones Implementasi

1.  Analisis PRD, ERD, workspace, dan risiko.
2.  Project foundation: Laravel, environment, frontend build, auth.
3.  Database: migrations, models, relationships, seeders.
4.  Admin foundation: layout, users, roles, permissions, logs.
5.  Business management: leads, clients, quotations, orders, projects,
    tasks.
6.  Finance: invoices, payments, expenses, reports.
7.  CMS: services, packages, portfolio, blog, pages, media, SEO.
8.  Public website.
9.  Integration, testing, security, performance review.
10. Deployment preparation and documentation.

Setiap milestone harus diuji dan direview sebelum berlanjut.

## 16. Open Decisions --- Harus Dikonfirmasi Sebelum Implementasi Final

1.  Identitas legal perusahaan yang akan ditampilkan pada website dan
    invoice.
2.  Alamat, email, nomor WhatsApp, domain final, dan akun sosial resmi.
3.  Apakah pajak digunakan? Jika ya, jenis dan tarifnya serta apakah
    harga termasuk atau belum termasuk pajak.
4.  Mata uang default (diasumsikan IDR/Rupiah).
5.  Format nomor quotation, order, invoice, dan kode proyek.
6.  Apakah invoice dapat dibuat tanpa order?
7.  Apakah satu invoice boleh mencakup item dari beberapa project?
8.  Aturan pembatalan, refund, revisi invoice, dan pengakuan pembayaran.
9.  Apakah ada lebih dari satu admin yang dapat mengelola
    konten/keuangan?
10. Kebijakan retensi dan backup dokumen.

Keputusan yang belum disetujui harus dibuat configurable atau ditandai
sebagai pending; jangan mengarang nilai perusahaan.

------------------------------------------------------------------------

**Akhir PRD --- AsterX Solution**
