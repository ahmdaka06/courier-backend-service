# Courier API Test

Courier API adalah project Laravel sederhana untuk mengelola master data kurir.  
Project ini dibuat untuk technical test dengan fokus pada CRUD API, pagination, sorting, searching, filtering, validasi, upload gambar polymorphic, dan feature test.

## Tech Stack

- Laravel
- MySQL 8
- Docker Compose
- PHPUnit / Laravel Feature Test
- Form Request Validation
- Custom JSON Response
- DTO
- Action Class
- Repository Pattern
- API Resource
- Polymorphic Image Relation

---

## Fitur

- CRUD Courier
- Pagination data courier
- Default sorting berdasarkan nama courier
- Sorting berdasarkan tanggal didaftarkan / `registered_at`
- Search nama courier dengan multi keyword
- Filter level courier dengan format CSV
- Validasi request menggunakan FormRequest
- Custom validation response JSON
- Response menggunakan API Resource
- Upload gambar courier
- Delete gambar courier
- Image menggunakan polymorphic relation
- Feature test untuk endpoint utama

---

## Struktur Utama

```txt
app
├── Actions
│   └── Couriers
│       ├── CreateCourierAction.php
│       ├── DeleteCourierAction.php
│       ├── DeleteCourierImageAction.php
│       ├── ListCouriersAction.php
│       ├── UpdateCourierAction.php
│       └── UploadCourierImageAction.php
├── DTOs
│   └── CourierData.php
├── Http
│   ├── Controllers
│   │   └── API
│   │       └── CourierController.php
│   ├── Requests
│   │   └── API
│   │       └── Courier
│   │           ├── BaseCourierRequest.php
│   │           ├── StoreCourierRequest.php
│   │           ├── UpdateCourierRequest.php
│   │           └── UploadCourierImageRequest.php
│   └── Resources
│       ├── CourierResource.php
│       └── ImageResource.php
├── Models
│   ├── Courier.php
│   └── Image.php
├── Repositories
│   ├── CourierRepository.php
│   └── ImageRepository.php
└── Traits
    └── CanResponse.php
```

---

## Requirement

Pastikan sudah terinstall:

- PHP sesuai versi Laravel yang digunakan
- Composer
- Docker
- Docker Compose

---

## Instalasi

Clone repository:

```bash
git clone https://github.com/username/courier-backend-test.git
cd courier-backend-test
```

Install dependency Laravel:

```bash
composer install
```

Copy file environment:

```bash
cp .env.example .env
```

Generate app key:

```bash
php artisan key:generate
```

Jalankan database MySQL dengan Docker:

```bash
docker compose up -d
```

Sesuaikan konfigurasi database di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=courier_test
DB_USERNAME=courier
DB_PASSWORD=courier
```

Jalankan migration:

```bash
php artisan migrate
```

Buat symbolic link untuk storage upload gambar:

```bash
php artisan storage:link
```

Jalankan server Laravel:

```bash
php artisan serve
```

API akan berjalan di:

```txt
http://localhost:8000
```

phpMyAdmin dapat diakses di:

```txt
http://localhost:8080
```

Login phpMyAdmin:

```txt
Server   : mysql
Username : courier
Password : courier
Database : courier_test
```

---

## Menjalankan Test

Jalankan semua test:

```bash
php artisan test
```

Jalankan test courier saja:

```bash
php artisan test --filter=CourierTest
```

---

## Database Design

### Table `couriers`

| Column | Type | Description |
|---|---|---|
| id | bigint | Primary key |
| code | string | Kode unik courier |
| name | string | Nama courier |
| phone | string nullable | Nomor telepon courier |
| email | string nullable unique | Email courier |
| level | tiny integer | Level courier 1 sampai 5 |
| is_active | boolean | Status aktif courier |
| address | text nullable | Alamat courier |
| registered_at | timestamp nullable | Tanggal courier didaftarkan, otomatis dari sistem |
| created_at | timestamp | Timestamp create |
| updated_at | timestamp | Timestamp update |
| deleted_at | timestamp nullable | Soft delete timestamp |

### Table `images`

| Column | Type | Description |
|---|---|---|
| id | bigint | Primary key |
| imageable_id | bigint | ID model pemilik gambar |
| imageable_type | string | Class model pemilik gambar |
| collection | string | Jenis gambar, default `primary` |
| disk | string | Storage disk, default `public` |
| path | string | Path file gambar |
| original_name | string nullable | Nama asli file |
| mime_type | string nullable | MIME type file |
| size | bigint nullable | Ukuran file |
| created_at | timestamp | Timestamp create |
| updated_at | timestamp | Timestamp update |

Relasi:

```txt
Courier morphOne Image
Image morphTo imageable
```

---

## Base URL

```txt
http://localhost:8000/api
```

---

## Standard Response

### Success Response

```json
{
  "success": true,
  "message": "Success message.",
  "data": {},
  "meta": {}
}
```

### Error Response

```json
{
  "success": false,
  "message": "Error message.",
  "errors": {}
}
```

---

# API Documentation

## 1. Get Courier List

```http
GET /api/couriers
```

### Query Parameters

| Parameter | Required | Description |
|---|---:|---|
| search | No | Search nama courier |
| level | No | Filter level, contoh `2,3` |
| sort | No | Sorting field: `name` atau `registered_at` |
| direction | No | `asc` atau `desc` |
| per_page | No | Jumlah data per halaman |

### Example Request

```http
GET /api/couriers?search=budi+agung&level=2,3&sort=registered_at&direction=desc&per_page=10
Accept: application/json
```

### Example Response

```json
{
  "success": true,
  "message": "Courier list retrieved successfully.",
  "data": [
    {
      "id": 1,
      "code": "JNE-001",
      "name": "Budiono Hadi Agung",
      "phone": "08123456789",
      "email": "budi@example.com",
      "level": 2,
      "is_active": true,
      "address": "Jakarta",
      "registered_at": "2026-05-21T15:00:00.000000Z",
      "image": {
        "id": 1,
        "collection": "primary",
        "disk": "public",
        "path": "couriers/example.jpg",
        "url": "http://localhost:8000/storage/couriers/example.jpg",
        "original_name": "example.jpg",
        "mime_type": "image/jpeg",
        "size": 12345,
        "created_at": "2026-05-21T15:00:00.000000Z",
        "updated_at": "2026-05-21T15:00:00.000000Z"
      },
      "created_at": "2026-05-21T15:00:00.000000Z",
      "updated_at": "2026-05-21T15:00:00.000000Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "per_page": 10,
    "total": 1,
    "last_page": 1
  }
}
```

---

## 2. Create Courier

```http
POST /api/couriers
```

Request selain upload gambar wajib menggunakan JSON.

### Headers

```http
Accept: application/json
Content-Type: application/json
```

### Request Body

```json
{
  "code": "JNE-001",
  "name": "JNE Express",
  "phone": "08123456789",
  "email": "jne@example.com",
  "level": 3,
  "is_active": true,
  "address": "Jakarta"
}
```

### Validation Rules

| Field | Rule |
|---|---|
| code | required, string, max 50, unique |
| name | required, string, max 150 |
| phone | nullable, string, max 30 |
| email | nullable, email, max 150, unique |
| level | required, integer, min 1, max 5 |
| is_active | nullable, boolean |
| address | nullable, string, max 1000 |

`registered_at` otomatis diisi oleh sistem saat data courier dibuat.

### Example Response

```json
{
  "success": true,
  "message": "Courier created successfully.",
  "data": {
    "id": 1,
    "code": "JNE-001",
    "name": "JNE Express",
    "phone": "08123456789",
    "email": "jne@example.com",
    "level": 3,
    "is_active": true,
    "address": "Jakarta",
    "registered_at": "2026-05-21T15:00:00.000000Z",
    "created_at": "2026-05-21T15:00:00.000000Z",
    "updated_at": "2026-05-21T15:00:00.000000Z"
  },
  "meta": {}
}
```

---

## 3. Get Courier Detail

```http
GET /api/couriers/{courier}
```

### Example Request

```http
GET /api/couriers/1
Accept: application/json
```

### Example Response

```json
{
  "success": true,
  "message": "Courier detail retrieved successfully.",
  "data": {
    "id": 1,
    "code": "JNE-001",
    "name": "JNE Express",
    "phone": "08123456789",
    "email": "jne@example.com",
    "level": 3,
    "is_active": true,
    "address": "Jakarta",
    "registered_at": "2026-05-21T15:00:00.000000Z",
    "image": null,
    "created_at": "2026-05-21T15:00:00.000000Z",
    "updated_at": "2026-05-21T15:00:00.000000Z"
  },
  "meta": {}
}
```

---

## 4. Update Courier

```http
PUT /api/couriers/{courier}
PATCH /api/couriers/{courier}
```

Request update wajib menggunakan JSON.

### Headers

```http
Accept: application/json
Content-Type: application/json
```

### Example Request

```http
PATCH /api/couriers/1
Accept: application/json
Content-Type: application/json
```

### Request Body

```json
{
  "name": "JNE Express Updated",
  "phone": "089999999999",
  "level": 4,
  "is_active": true,
  "address": "Surabaya"
}
```

### Example Response

```json
{
  "success": true,
  "message": "Courier updated successfully.",
  "data": {
    "id": 1,
    "code": "JNE-001",
    "name": "JNE Express Updated",
    "phone": "089999999999",
    "email": "jne@example.com",
    "level": 4,
    "is_active": true,
    "address": "Surabaya",
    "registered_at": "2026-05-21T15:00:00.000000Z",
    "image": null,
    "created_at": "2026-05-21T15:00:00.000000Z",
    "updated_at": "2026-05-21T15:10:00.000000Z"
  },
  "meta": {}
}
```

---

## 5. Delete Courier

```http
DELETE /api/couriers/{courier}
```

### Example Request

```http
DELETE /api/couriers/1
Accept: application/json
```

### Example Response

```json
{
  "success": true,
  "message": "Courier deleted successfully.",
  "data": null,
  "meta": {}
}
```

Courier menggunakan soft delete.

---

## 6. Upload Courier Image

```http
POST /api/couriers/{courier}/image
```

Endpoint upload gambar menggunakan `multipart/form-data`, bukan JSON.

### Headers

```http
Accept: application/json
Content-Type: multipart/form-data
```

### Form Data

| Field | Type | Required | Description |
|---|---|---:|---|
| image | file | Yes | jpg, jpeg, png, webp, max 2MB |

### Example Request

```http
POST /api/couriers/1/image
Accept: application/json
Content-Type: multipart/form-data
```

Form data:

```txt
image: courier.jpg
```

### Example Response

```json
{
  "success": true,
  "message": "Courier image uploaded successfully.",
  "data": {
    "id": 1,
    "code": "JNE-001",
    "name": "JNE Express",
    "phone": "08123456789",
    "email": "jne@example.com",
    "level": 3,
    "is_active": true,
    "address": "Jakarta",
    "registered_at": "2026-05-21T15:00:00.000000Z",
    "image": {
      "id": 1,
      "collection": "primary",
      "disk": "public",
      "path": "couriers/example.jpg",
      "url": "http://localhost:8000/storage/couriers/example.jpg",
      "original_name": "courier.jpg",
      "mime_type": "image/jpeg",
      "size": 12345,
      "created_at": "2026-05-21T15:05:00.000000Z",
      "updated_at": "2026-05-21T15:05:00.000000Z"
    },
    "created_at": "2026-05-21T15:00:00.000000Z",
    "updated_at": "2026-05-21T15:00:00.000000Z"
  },
  "meta": {}
}
```

Jika courier sudah memiliki image, upload baru akan mengganti image lama.

---

## 7. Delete Courier Image

```http
DELETE /api/couriers/{courier}/image
```

### Example Request

```http
DELETE /api/couriers/1/image
Accept: application/json
```

### Success Response

```json
{
  "success": true,
  "message": "Courier image deleted successfully.",
  "data": {
    "id": 1,
    "code": "JNE-001",
    "name": "JNE Express",
    "phone": "08123456789",
    "email": "jne@example.com",
    "level": 3,
    "is_active": true,
    "address": "Jakarta",
    "registered_at": "2026-05-21T15:00:00.000000Z",
    "image": null,
    "created_at": "2026-05-21T15:00:00.000000Z",
    "updated_at": "2026-05-21T15:00:00.000000Z"
  },
  "meta": {}
}
```

### Image Not Found Response

```json
{
  "success": false,
  "message": "Courier image not found.",
  "errors": null
}
```

---

# Error Response Examples

## Validation Error

```json
{
  "success": false,
  "message": "Validation failed.",
  "errors": {
    "name": [
      "Courier name is required."
    ],
    "level": [
      "Courier level must not be greater than 5."
    ]
  }
}
```

## Store / Update Not JSON

```json
{
  "success": false,
  "message": "Request body must be JSON.",
  "errors": {
    "content_type": [
      "The Content-Type header must be application/json."
    ]
  }
}
```

## Not Found

```json
{
  "message": "No query results for model [App\\Models\\Courier] 1"
}
```

---

# Example cURL

## Create Courier

```bash
curl -X POST http://localhost:8000/api/couriers \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "code": "JNE-001",
    "name": "JNE Express",
    "phone": "08123456789",
    "email": "jne@example.com",
    "level": 3,
    "is_active": true,
    "address": "Jakarta"
  }'
```

## Get Courier List

```bash
curl -X GET "http://localhost:8000/api/couriers?search=budi+agung&level=2,3&sort=registered_at&direction=desc" \
  -H "Accept: application/json"
```

## Update Courier

```bash
curl -X PATCH http://localhost:8000/api/couriers/1 \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "JNE Express Updated",
    "level": 4
  }'
```

## Upload Image

```bash
curl -X POST http://localhost:8000/api/couriers/1/image \
  -H "Accept: application/json" \
  -F "image=@/path/to/courier.jpg"
```

## Delete Image

```bash
curl -X DELETE http://localhost:8000/api/couriers/1/image \
  -H "Accept: application/json"
```

## Delete Courier

```bash
curl -X DELETE http://localhost:8000/api/couriers/1 \
  -H "Accept: application/json"
```

---

# Notes

- Request `store` dan `update` wajib menggunakan `Content-Type: application/json`.
- Request upload image menggunakan `multipart/form-data`.
- Courier level hanya boleh bernilai 1 sampai 5.
- Query `search=budi+agung` akan cocok dengan nama seperti `Budiono Hadi Agung`.
- Query `level=2,3` akan mengembalikan courier dengan level 2 atau 3.
- Default sorting adalah berdasarkan `name` ascending.
- Sorting berdasarkan tanggal daftar menggunakan `sort=registered_at`.
- Field `registered_at` otomatis diisi oleh sistem saat courier dibuat.
- Gambar disimpan menggunakan polymorphic table `images`.
- Setiap courier hanya memiliki 1 primary image.
