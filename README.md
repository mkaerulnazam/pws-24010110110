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