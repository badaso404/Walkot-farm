# ERD Master Data

ERD berikut mencerminkan tabel Master Data yang terdaftar pada migrasi dan database aktif. Nama tabel Jenis Tanaman aktif adalah `master_jenis_tanaman` setelah migrasi rename dari `master_jenis_komoditas`.

## Relasi

```mermaid
erDiagram
    MASTER_KECAMATANS ||--o{ MASTER_KELURAHANS : "memiliki"

    MASTER_KECAMATANS {
        INTEGER id PK
        VARCHAR_150 name
        VARCHAR_180 normalized_name UK
        BOOLEAN is_active
        TIMESTAMP created_at
        TIMESTAMP updated_at
    }

    MASTER_KELURAHANS {
        INTEGER id PK
        INTEGER kecamatan_id FK
        VARCHAR_150 name
        VARCHAR_180 normalized_name
        BOOLEAN is_active
        TIMESTAMP created_at
        TIMESTAMP updated_at
    }

    MASTER_JENIS_TANAMAN {
        INTEGER id PK
        VARCHAR_150 name
        VARCHAR_180 normalized_name UK
        BOOLEAN is_active
        TIMESTAMP created_at
        TIMESTAMP updated_at
    }

    MASTER_SATUANS {
        INTEGER id PK
        VARCHAR_150 name
        VARCHAR_180 normalized_name UK
        BOOLEAN is_active
        TIMESTAMP created_at
        TIMESTAMP updated_at
    }
```

## Tabel dan kolom penting

### `master_kecamatans`

| Kolom | Tipe migrasi | Keterangan |
|---|---|---|
| `id` | big integer | Primary key |
| `name` | varchar(150) | Nama Kecamatan |
| `normalized_name` | varchar(180), unique | Nilai normalisasi untuk pembanding duplikasi |
| `is_active` | boolean, default `true` | Status aktif/nonaktif |
| `created_at` | timestamp nullable | Dibuat Laravel |
| `updated_at` | timestamp nullable | Diperbarui Laravel |

### `master_kelurahans`

| Kolom | Tipe migrasi | Keterangan |
|---|---|---|
| `id` | big integer | Primary key |
| `kecamatan_id` | foreignId | Foreign key ke `master_kecamatans.id` |
| `name` | varchar(150) | Nama Kelurahan |
| `normalized_name` | varchar(180) | Nilai normalisasi untuk pembanding duplikasi |
| `is_active` | boolean, default `true` | Status aktif/nonaktif |
| `created_at` | timestamp nullable | Dibuat Laravel |
| `updated_at` | timestamp nullable | Diperbarui Laravel |

Foreign key `kecamatan_id` dikonfigurasi constrained ke `master_kecamatans` dan `restrictOnDelete`. Kombinasi `kecamatan_id` dan `normalized_name` bersifat unique.

Relasi:

- Satu `master_kecamatans` dapat memiliki banyak `master_kelurahans`.
- Setiap `master_kelurahans.kecamatan_id` merujuk ke satu `master_kecamatans.id`.

### `master_jenis_tanaman`

Tabel ini berasal dari tabel `master_jenis_komoditas` yang diganti nama oleh migrasi `2026_12_23_000001_rename_jenis_komoditas_to_jenis_tanaman`. Struktur kolomnya berasal dari migrasi pembuatan `master_jenis_komoditas`:

| Kolom | Tipe migrasi | Keterangan |
|---|---|---|
| `id` | big integer | Primary key |
| `name` | varchar(150) | Nama Jenis Tanaman |
| `normalized_name` | varchar(180), unique | Nilai normalisasi untuk pembanding duplikasi |
| `is_active` | boolean, default `true` | Status aktif/nonaktif |
| `created_at` | timestamp nullable | Dibuat Laravel |
| `updated_at` | timestamp nullable | Diperbarui Laravel |

### `master_satuans`

| Kolom | Tipe migrasi | Keterangan |
|---|---|---|
| `id` | big integer | Primary key |
| `name` | varchar(150) | Nama Satuan |
| `normalized_name` | varchar(180), unique | Nilai normalisasi untuk pembanding duplikasi |
| `is_active` | boolean, default `true` | Status aktif/nonaktif |
| `created_at` | timestamp nullable | Dibuat Laravel |
| `updated_at` | timestamp nullable | Diperbarui Laravel |

## Unique constraint

| Tabel | Constraint |
|---|---|
| `master_kecamatans` | `normalized_name` unique |
| `master_kelurahans` | (`kecamatan_id`, `normalized_name`) unique |
| `master_jenis_tanaman` | `normalized_name` unique |
| `master_satuans` | `normalized_name` unique |

## Catatan historis/legacy

Tabel `master_kategori_produks` telah dihapus karena tidak termasuk scope Master Data aktif dan tidak dirujuk oleh route/controller/API aktif.

Migrasi lama `2026_12_22_000003_create_master_jenis_komoditas_table` tetap tercatat sebagai langkah awal; tabel akhir aktif adalah `master_jenis_tanaman` setelah rename.
