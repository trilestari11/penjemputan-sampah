Laporan Penjemputan - Query Contoh

1) Laporan Harian (jumlah per hari):

SELECT DATE(p.tanggal_penjemputan) as tanggal, COUNT(*) as total
FROM penjemputan p
WHERE DATE(p.tanggal_penjemputan) = DATE(NOW())
GROUP BY DATE(p.tanggal_penjemputan)
ORDER BY tanggal DESC;

2) Laporan Bulanan (jumlah per bulan):

SELECT YEAR(p.tanggal_penjemputan) as tahun, MONTH(p.tanggal_penjemputan) as bulan, COUNT(*) as total
FROM penjemputan p
WHERE YEAR(p.tanggal_penjemputan) = 2025
GROUP BY YEAR(p.tanggal_penjemputan), MONTH(p.tanggal_penjemputan)
ORDER BY tahun DESC, bulan DESC;

3) Laporan Per Wilayah:

SELECT w.nama_wilayah, COUNT(*) as total
FROM penjemputan p
JOIN wilayah w ON p.wilayah_id = w.id
GROUP BY w.id, w.nama_wilayah
ORDER BY total DESC;

4) Laporan Per Petugas (jumlah tugas dan selesai):

SELECT u.name as petugas, COUNT(pg.id) as total_tugas,
SUM(CASE WHEN p.status = 'selesai' THEN 1 ELSE 0 END) as selesai
FROM penugasan pg
JOIN petugas t ON pg.petugas_id = t.id
JOIN users u ON t.user_id = u.id
JOIN penjemputan p ON pg.penjemputan_id = p.id
GROUP BY u.id, u.name
ORDER BY total_tugas DESC;

Export ke PDF/Excel:
- Untuk PDF gunakan package `barryvdh/laravel-dompdf`.
- Untuk Excel gunakan `maatwebsite/excel`.

Contoh penggunaan: buat query di controller, render view blade untuk format, lalu gunakan DomPDF untuk generate PDF atau Excel export via Maatwebsite.
