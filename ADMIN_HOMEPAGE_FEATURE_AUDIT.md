# Admin Homepage Feature Audit

## Status

Audit completed after approval `PLAN-7F3A91`. No Admin feature implementation performed.

## Public Homepage Sections

| Section | Current source | Admin control | Status |
|---|---|---|---|
| Hero | Static markup in `index.php`; background from CSS asset | None | Perlu ditambahkan di Frontend; membutuhkan dukungan Backend for dynamic content |
| Kategori Obat | Static links and labels in `index.php` | Category CRUD exists | Sudah tersedia for category records; homepage presentation still static |
| Obat Populer | Static four cards in `index.php` | `obat.is_featured` exists; Admin medicine CRUD exists | Field pendukung sudah tersedia; homepage does not consume it |
| Edukasi | No homepage education block in current `index.php` | Education CRUD exists | Perlu ditambahkan di Frontend; data management sudah tersedia |
| Disclaimer | Static markup | None | Sudah tersedia as fixed content |

## Admin Features Found

### Dashboard

`admin/dashboard.php` provides:

- Total obat statistic.
- Total kategori statistic.
- Total edukasi statistic.
- Medicine addition chart area.
- Recent activity area.
- Navigation to medicine, category, and education management.

### Kelola Obat

Available:

- List medicines.
- Add medicine form.
- Edit medicine wrapper.
- Delete action.
- Fields for category, name, slug, description, image, active substance, dosage, benefit, usage, side effects, warnings, source, and featured status where form supports it.

### Kelola Kategori

Available:

- List categories.
- Add category form.
- Edit category wrapper.
- Delete action.
- Category name, slug, and description fields.

### Kelola Edukasi

Available:

- List education articles.
- Add/edit education form.
- Delete action.
- Article category, title, slug, short description, content, thumbnail, publication date, reading time, publication status, and featured status.

## Missing Homepage Management

No verified Admin menu or CRUD flow was found for:

- Hero title.
- Hero description.
- Hero background selection.
- Homepage category ordering, display label, icon, or destination.
- Homepage featured medicine selection beyond database field availability.
- Homepage section visibility or ordering.
- Homepage education placement.
- Homepage CTA text and destination.

## Backend Coordination Needed

Recommended backend support:

1. Homepage configuration entity or settings fields.
2. Featured medicine query using `obat.is_featured`.
3. Homepage category presentation configuration if labels/icons/order must be editable.
4. Homepage education query using published and featured article fields.
5. Validation and authorization for homepage settings.
6. Activity logging for homepage configuration changes.

No schema or backend changes were made.

## Recommended Admin Menu

Add only after separate approval:

- Kelola Beranda
  - Hero
  - Kategori Beranda
  - Obat Populer
  - Edukasi Beranda
  - Pengaturan section

## Priority

1. High: connect current homepage Obat Populer cards to `is_featured`.
2. High: add backend-supported homepage configuration.
3. Medium: add Admin Kelola Beranda interface.
4. Medium: connect homepage education to published articles.
5. Low: add ordering and visibility controls.

## Verification Status

- Admin source audit: PASS; files inspected.
- Homepage dynamic management: NOT VERIFIED as available; no verified Admin flow found.
- Backend implementation: NOT PERFORMED by scope.
- Visual Admin/browser verification: NOT VERIFIED.
