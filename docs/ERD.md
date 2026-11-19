# ASTERX SOLUTION — ENTITY RELATIONSHIP DOCUMENT (ERD)

**Versi:** 1.1  
**Status:** Revisi berdasarkan keputusan bisnis; menunggu review sebelum migrations  
**Database:** MySQL  
**Relasi:** Laravel Eloquent; Spatie Laravel Permission schema harus mengikuti package yang terpasang.

## 1. Keputusan yang dikunci untuk baseline

- Lead memiliki satu layanan utama opsional (`leads.service_interest_id`); tidak ada `lead_services`.
- Client dapat dibuat manual atau dari Lead; `clients.converted_from_lead_id` nullable + UNIQUE.
- Project wajib memiliki satu Order; satu Order dapat menghasilkan banyak Project.
- Invoice wajib memiliki Client dan `order_id` nullable. Jika terkait Order, satu Invoice hanya terkait satu Order. Invoice tidak memiliki relasi langsung ke banyak Project.
- Satu Payment hanya dialokasikan ke satu Invoice; satu Invoice menerima banyak Payment.
- Tax configurable dan disabled secara default; rate/amount disimpan sebagai snapshot.
- Diskon tersedia pada item dan level dokumen.
- Progress Project hybrid: task-weighted automatic + PM override dengan alasan dan audit history.
- Tambahan `portfolio_images` dan `number_sequences`.
- Numbering: LED/QUO/ORD/PRJ/INV/EXP + YYYYMM + running sequence.
- No client portal. No multi-company. No payment gateway.

## 2. ERD — Core CRM, Sales & Delivery

```mermaid
erDiagram
    USERS ||--o{ LEADS : assigned_to
    USERS ||--o{ LEAD_ACTIVITIES : performs
    LEADS ||--o{ LEAD_ACTIVITIES : has
    LEADS o|--o| CLIENTS : converts_to
    SERVICES o|--o{ LEADS : primary_interest

    CLIENTS ||--o{ CLIENT_CONTACTS : has
    CLIENTS ||--o{ QUOTATIONS : receives
    CLIENTS ||--o{ ORDERS : places
    CLIENTS ||--o{ INVOICES : billed

    USERS ||--o{ QUOTATIONS : creates
    USERS ||--o{ ORDERS : creates
    QUOTATIONS ||--|{ QUOTATION_ITEMS : contains
    QUOTATIONS o|--o| ORDERS : converts_to
    ORDERS ||--|{ ORDER_ITEMS : contains

    ORDERS ||--|{ PROJECTS : generates
    USERS o|--o{ PROJECTS : manages
    PROJECTS ||--o{ PROJECT_TASKS : contains
    USERS o|--o{ PROJECT_TASKS : assigned_to
    PROJECTS ||--o{ PROJECT_UPDATES : tracks
    USERS o|--o{ PROJECT_UPDATES : writes
```

## 3. ERD — Finance

```mermaid
erDiagram
    CLIENTS ||--o{ INVOICES : receives
    ORDERS o|--o{ INVOICES : billed_by
    INVOICES ||--|{ INVOICE_ITEMS : contains
    INVOICES ||--o{ PAYMENTS : receives
    USERS o|--o{ PAYMENTS : records
    USERS o|--o{ PAYMENTS : verifies

    EXPENSE_CATEGORIES ||--o{ EXPENSES : categorizes
    ORDERS o|--o{ EXPENSES : incurs
    PROJECTS o|--o{ EXPENSES : incurs
    USERS o|--o{ EXPENSES : records
```

**Finance rules:** invoice tanpa Order diperbolehkan; invoice yang punya Order harus memakai Client yang sama dengan Order. Payment satu invoice saja. Outstanding dihitung dari total invoice dikurangi pembayaran valid/verified bersih; reversal/refund harus diproses dengan jejak audit. Invoice dan payment tidak boleh dihapus diam-diam.

## 4. ERD — CMS & Portfolio Gallery

```mermaid
erDiagram
    SERVICES ||--o{ SERVICE_PACKAGES : offers
    BLOG_CATEGORIES o|--o{ POSTS : categorizes
    POSTS ||--o{ POST_TAGS : tagged
    BLOG_TAGS ||--o{ POST_TAGS : used_by
    PAGES ||--o{ PAGE_SECTIONS : contains
    MENUS ||--o{ MENU_ITEMS : contains
    PORTFOLIOS ||--o{ PORTFOLIO_IMAGES : gallery
    MEDIA ||--o{ PORTFOLIO_IMAGES : image
```

Media, documents, and activity logs use polymorphic relationships with explicit morph map and composite morph indexes. `page_sections.content` may use JSON for flexible content. Slugs unique within the chosen scope; draft content excluded from public pages and sitemap.

## 5. ERD — Identity, Audit & Numbering

```mermaid
erDiagram
    USERS ||--o{ MODEL_HAS_ROLES : assigned
    ROLES ||--o{ MODEL_HAS_ROLES : includes
    USERS ||--o{ MODEL_HAS_PERMISSIONS : granted
    PERMISSIONS ||--o{ MODEL_HAS_PERMISSIONS : assigned
    ROLES ||--o{ ROLE_HAS_PERMISSIONS : contains
    PERMISSIONS ||--o{ ROLE_HAS_PERMISSIONS : included

    USERS o|--o{ ACTIVITY_LOGS : performs
    USERS ||--o{ NOTIFICATIONS : receives
    USERS o|--o{ DOCUMENTS : uploads
```

Spatie tables and Laravel notifications must match installed package/framework migrations exactly. `number_sequences` unique key is `(document_type, period_key)`; row lock and DB transaction required.

## 6. Table inventory (43 application/domain tables)

| Domain | Tables |
|---|---|
| Identity & Authorization (6) | users, roles, permissions, model_has_roles, model_has_permissions, role_has_permissions |
| CRM (4) | leads, lead_activities, clients, client_contacts |
| Catalog & CMS (17) | services, service_packages, banners, portfolios, portfolio_images, testimonials, faqs, pages, page_sections, media, menus, menu_items, site_settings, blog_categories, blog_tags, posts, post_tags |
| Sales (4) | quotations, quotation_items, orders, order_items |
| Delivery (3) | projects, project_tasks, project_updates |
| Finance (5) | invoices, invoice_items, payments, expense_categories, expenses |
| System (3) | documents, activity_logs, notifications |
| Numbering (1) | number_sequences |
| **Total** | **43** |

Framework-owned tables such as migrations, sessions, cache, jobs, failed_jobs and password_reset_tokens are additional. They are not counted above.

## 7. Foreign keys, constraints and delete policy

- `orders.quotation_id`: nullable UNIQUE FK; one quotation converts to max one order.
- `clients.converted_from_lead_id`: nullable UNIQUE FK; one lead converts to max one client.
- `projects.order_id`: NOT NULL FK.
- `invoices.order_id`: nullable FK.
- `payments.invoice_id`: NOT NULL FK.
- `portfolio_images.portfolio_id` and `media_id`: NOT NULL FKs.
- `post_tags(post_id, blog_tag_id)`: composite unique/primary key.
- All monetary fields use DECIMAL(15,2).
- All non-polymorphic FKs require explicit `onDelete` behavior; restrict historical/financial rows. No cascade deletion for financial records.
- Polymorphic columns cannot use ordinary FK; enforce ownership and existence in application layer.
- Use soft delete only for archivable masters/content; no soft delete on financial transactions.
- Statuses use PHP backed enums/string columns, not MySQL ENUM.

## 8. Document numbering

| Entity | Format |
|---|---|
| Lead | `LED-YYYYMM-XXXX` |
| Quotation | `QUO-YYYYMM-XXXX` |
| Order | `ORD-YYYYMM-XXXX` |
| Project | `PRJ-YYYYMM-XXXX` |
| Invoice | `INV-YYYYMM-XXXX` |
| Expense | `EXP-YYYYMM-XXXX` |

Never generate with `COUNT(*) + 1`. Use `number_sequences` row lock inside a DB transaction and unique document-number constraint.

## 9. Referensi detail

Rincian setiap kolom, tipe, nullability, default, index, constraint, dan invariant bisnis ada di `DATABASE_DICTIONARY.md`.

**Status:** ERD 1.1 + Dictionary v1.0 menjadi bahan review. Belum ada izin untuk membuat migrations, menjalankan migration, atau mengubah database sebelum pemilik proyek menyetujui dokumen final.
