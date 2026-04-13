# Skema Database Smart Breeding Domba

## Daftar Tabel

### 1. `users`
Menyimpan data pengguna sistem (admin dan petugas).

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | Primary key |
| name | varchar | Nama lengkap |
| email | varchar | Email (unik) |
| password | varchar | Hash bcrypt |
| role | enum | `admin` / `petugas` |
| created_at | timestamp | |
| updated_at | timestamp | |

---

### 2. `domba`
Menyimpan seluruh data individu domba.

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | Primary key |
| nomor_ear_tag | varchar | Unik, hasil scan OCR |
| nama | varchar | Nama opsional |
| jenis_kelamin | enum | `jantan` / `betina` |
| ras | varchar | Contoh: Merino, Garut |
| tanggal_lahir | date | |
| berat_badan | decimal(8,2) | Dalam kg |
| tinggi_badan | decimal(8,2) | Dalam cm (opsional) |
| induk_jantan_id | FK → domba.id | Bisa null (tidak diketahui) |
| induk_betina_id | FK → domba.id | Bisa null (tidak diketahui) |
| catatan_kesehatan | text | |
| status | enum | `aktif` / `dijual` / `mati` |
| foto | varchar | Path file foto |
| deleted_at | timestamp | Soft delete |

---

### 3. `breeding_history`
Menyimpan riwayat rekomendasi dan perkawinan.

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| domba_jantan_id | FK → domba.id | |
| domba_betina_id | FK → domba.id | |
| tanggal_kawin | date | |
| skor_rekomendasi_ai | decimal(5,2) | Skor 0–100 dari AI |
| alasan_rekomendasi | text | Penjelasan dari AI |
| koefisien_inbreeding | decimal(5,4) | Nilai 0.0000–1.0000 |
| status | enum | `direkomendasikan` / `disetujui` / `ditolak` / `selesai` |
| disetujui_oleh | FK → users.id | |
| tanggal_lahir_anak | date | Diisi setelah kelahiran |
| jumlah_anak | integer | |
| catatan | text | |

---

### 4. `scan_log`
Menyimpan log setiap aktivitas scan ear tag dari Raspberry Pi.

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| hasil_ocr | varchar | Teks hasil pembacaan OCR |
| domba_id | FK → domba.id | Null jika tidak teridentifikasi |
| berhasil_identifikasi | boolean | |
| tingkat_akurasi | decimal(5,2) | Persentase akurasi OCR |
| ip_raspberry_pi | varchar | IP perangkat pengirim |
| foto_scan | varchar | Path foto hasil kamera |

---

## Diagram Relasi (ERD Sederhana)

```
users ──────────────────────────────┐
                                    │ disetujui_oleh
domba ──┬── induk_jantan_id ──► domba
        └── induk_betina_id  ──► domba
        │
        ├── (domba_jantan_id) ──► breeding_history ◄── (disetujui_oleh) ── users
        └── (domba_betina_id) ──► breeding_history

domba ──► scan_log (domba_id)
```
