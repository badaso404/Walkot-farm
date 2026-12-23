# Dokumentasi API Master Data

Dokumen ini menjelaskan endpoint API Master Data yang terdaftar pada implementasi saat ini.

## Basis URL dan format

- Route API dimuat di prefix `/api`.
- Endpoint Master Data menggunakan Laravel JSON response.
- Tidak ada autentikasi yang diterapkan pada route dropdown Master Data. Route `/api/user` terpisah dan memakai middleware `auth:sanctum`.
- Endpoint Master Data menggunakan route wildcard dan memvalidasi resource pada controller/handler.

## Ringkasan endpoint

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/master-data/{resource}` | Mengambil daftar dropdown data aktif untuk satu resource |
| GET | `/api/user` | Mengambil data pengguna terautentikasi melalui Sanctum |

## GET `/api/master-data/{resource}`

### Fungsi

Mengembalikan record aktif (`is_active = true`) dari resource yang dipilih, diurutkan berdasarkan `name`, dengan kolom respons `id` dan `name`.

### Parameter path

| Parameter | Wajib | Nilai yang didukung | Fungsi |
|---|---|---|---|
| `resource` | Ya | `kecamatans`, `kelurahans`, `jenis-tanaman`, `satuans` | Menentukan tabel/model data Master Data |

### Parameter query

| Parameter | Wajib | Berlaku untuk | Fungsi |
|---|---|---|---|
| `kecamatan_id` | Tidak | `kelurahans` | Membatasi Kelurahan berdasarkan `kecamatan_id` |

Parameter query lain diterima oleh request framework tetapi tidak digunakan.

### Mapping resource

| Resource | Tabel/model |
|---|---|
| `kecamatans` | `master_kecamatans` / `MasterKecamatan` |
| `kelurahans` | `master_kelurahans` / `MasterKelurahan` |
| `jenis-tanaman` | `master_jenis_tanaman` / `MasterJenisTanaman` |
| `satuans` | `master_satuans` / `MasterSatuan` |

### Response sukses

Shape respons:

```json
{
  "data": [
    {
      "id": 1,
      "name": "Nama"
    }
  ]
}
```

Urutan ditentukan ascending berdasarkan `name`. Hanya data aktif yang dikembalikan.

### Contoh

#### Kecamatan

Permintaan:

```text
GET /api/master-data/kecamatans
```

Contoh respons:

```json
{
  "data": [
    {
      "id": 31,
      "name": "Cengkareng"
    },
    {
      "id": 20,
      "name": "Grogol Petamburan"
    }
  ]
}
```

Respons aktual dapat memuat seluruh Kecamatan aktif dan urutan aslinya ditentukan database; nilai contoh di atas hanya ilustrasi format dan urutan nama.

#### Kelurahan

Permintaan:

```text
GET /api/master-data/kelurahans?kecamatan_id=31
```

Contoh respons:

```json
{
  "data": [
    {
      "id": 22,
      "name": "Cengkareng Barat"
    },
    {
      "id": 23,
      "name": "Cengkareng Timur"
    }
  ]
}
```

Tanpa `kecamatan_id`, seluruh Kelurahan aktif dikembalikan:

```text
GET /api/master-data/kelurahans
```

#### Jenis Tanaman

Permintaan:

```text
GET /api/master-data/jenis-tanaman
```

Contoh respons:

```json
{
  "data": [
    {
      "id": 1,
      "name": "Aglaonema"
    },
    {
      "id": 2,
      "name": "Bayam"
    }
  ]
}
```

#### Satuan

Permintaan:

```text
GET /api/master-data/satuans
```

Contoh respons:

```json
{
  "data": [
    {
      "id": 1,
      "name": "Batang"
    },
    {
      "id": 2,
      "name": "Buah"
    }
  ]
}
```

### Respons resource tidak didukung

Resource yang tidak ada pada mapping controller menghasilkan HTTP 404 dengan JSON konsisten:

```json
{
  "error": "Master Data resource tidak ditemukan."
}
```

Response 404 ditangani untuk prefix `/api/master-data/*`.

## GET `/api/user`

### Fungsi

Mengambil instance pengguna request dari middleware `auth:sanctum`.

### Autentikasi

- Diterapkan middleware `auth:sanctum`.
- Permintaan yang tidak terautentikasi tidak dijamin memiliki response JSON spesifik; perilaku mengikut middleware/autentikasi Laravel.

### Response sukses

Respons berupa representasi objek pengguna Laravel yang tersedia pada `request->user()`. Bentuk final bergantung pada model dan atribut pengguna, sehingga dokumen tidak mengarang field tetap.

## Catatan implementasi

- Dropdown hanya memfilter `is_active = true`.
- Kelurahan dapat difilter dengan `kecamatan_id`.
- Nilai `kecamatan_id` tidak divalidasi/diterjemahkan menjadi 404 atau 422 oleh endpoint ini; query hanya diterapkan jika parameter terisi.
- Endpoint dropdown tidak menerima/menggunakan pagination.
- Tidak ada endpoint API CRUD Master Data pada `routes/api.php` saat ini.
- PHP/Laravel harus dijalankan pada konfigurasi yang tidak mencetak notice/deprecation ke body respons; entry HTTP proyek menyembunyikan deprecation PHP 8.4 agar tidak mencemari JSON.
