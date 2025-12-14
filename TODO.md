# TODO: Add Super Admin and Karyawan Roles

## Database Changes
- [ ] Create migration to update users table role enum to include 'super_admin' and 'karyawan'
- [ ] Create karyawan table migration (id, user_id, barcode, bonus, etc.)
- [ ] Create presensi table migration (id, karyawan_id, tanggal, waktu_masuk, waktu_keluar, status)
- [ ] Create bonus table migration (id, karyawan_id, jumlah_bonus, tanggal, keterangan)

## Models
- [ ] Create Karyawan model
- [ ] Create Presensi model
- [ ] Create Bonus model

## Middleware
- [ ] Create SuperAdminMiddleware
- [ ] Create KaryawanMiddleware

## Livewire Components
- [ ] SuperAdmin/Karyawan/Index (CRUD karyawan)
- [ ] SuperAdmin/Karyawan/Create
- [ ] SuperAdmin/Karyawan/Edit
- [ ] SuperAdmin/Karyawan/PrintBarcode
- [ ] SuperAdmin/Bonus/Index
- [ ] SuperAdmin/Bonus/Create
- [ ] Karyawan/Presensi (barcode scan login)

## Routes and Views
- [ ] Update routes/web.php for new routes
- [ ] Create views for super admin karyawan management
- [ ] Create views for karyawan presensi
- [ ] Update login logic for karyawan barcode scan

## Dependencies
- [ ] Install picqer/php-barcode-generator for barcode generation

## Testing
- [ ] Test super admin CRUD karyawan
- [ ] Test barcode printing
- [ ] Test karyawan presensi via barcode
- [ ] Test bonus management
