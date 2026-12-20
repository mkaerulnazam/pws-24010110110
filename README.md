# Tugas 1 & 2 - Pemrograman Web Service
REST API Wilayah: City dan District

- **Nama:** M. Khaerul Nazam
- **NIM:** 24010110110

## Perhitungan Nomor Provinsi
- Dua digit terakhir NIM: `10`
- Rumus: `(10 mod 38) + 1 = 11`
- Nomor Provinsi: `11`
- Provinsi: **DKI Jakarta** (Kode Kemendagri: `31`)

## Daftar Endpoint

### City
| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| GET | `/api/cities` | Daftar kota/kabupaten (paginasi 10 per halaman, diurutkan berdasarkan `code`) |
| GET | `/api/provinces/{province}/cities` | Daftar kota/kabupaten dalam satu provinsi (paginasi & urutan sama) |
| GET | `/api/cities/{city}` | Detail kota/kabupaten beserta data provinsi (`province`) |
| POST | `/api/cities` | Tambah kota/kabupaten baru |
| PUT / PATCH | `/api/cities/{city}` | Ubah data kota/kabupaten (PUT wajib lengkap, PATCH boleh sebagian) |
| DELETE | `/api/cities/{city}` | Hapus kota/kabupaten (soft delete) |

### District
| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| GET | `/api/districts` | Daftar kecamatan (paginasi 10 per halaman, diurutkan berdasarkan `code`) |
| GET | `/api/cities/{city}/districts` | Daftar kecamatan dalam satu kota/kabupaten (paginasi & urutan sama) |
| GET | `/api/districts/{district}` | Detail kecamatan beserta data kota/kabupaten (`city`) |
| POST | `/api/districts` | Tambah kecamatan baru |
| PUT / PATCH | `/api/districts/{district}` | Ubah data kecamatan (PUT wajib lengkap, PATCH boleh sebagian) |
| DELETE | `/api/districts/{district}` | Hapus kecamatan (soft delete) |

---

## Tugas 3: Mengamankan API Wilayah dengan JWT dan Hak Akses

### Tabel Hak Akses
| Endpoint | Tanpa Token | user | operator | admin |
| :--- | :---: | :---: | :---: | :---: |
| GET semua endpoint provinces, cities, districts | 401 | 200 | 200 | 200 |
| POST, PUT, PATCH, DELETE `/api/provinces` | 401 | 403 | 403 | ✓ |
| POST, PUT, PATCH, DELETE `/api/cities` dan `/api/districts` | 401 | 403 | ✓ | ✓ |
| POST `/api/cities/{id}/restore` dan `/api/districts/{id}/restore` | 401 | 403 | 403 | ✓ |

### Contoh Respons Restore

#### 1. Restore Berhasil (`200 OK`) — Token Admin
`POST /api/cities/7/restore`
```json
{
    "data": {
        "id": 7,
        "province_id": 1,
        "code": "99.98",
        "name": "Kota Uji 2",
        "created_at": "2026-12-19T23:45:42.000000Z",
        "updated_at": "2026-12-19T23:45:42.000000Z",
        "deleted_at": null
    }
}