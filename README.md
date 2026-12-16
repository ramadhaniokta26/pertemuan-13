# Lab Sheet Pertemuan 13: Prinsip SOLID dan Clean Code

- **Nama:** Okta Ramadhani
- **NIM:** 24.24.032095
- **Kelas:** B (Online)
- **Program Studi:** Pendidikan Teknologi Informasi
- **Fakultas:** Fakultas Bahasa Ilmu Pengetahuan dan Teknologi
- **Universitas:** Universitas Muhammadiyah Palangkaraya

## Analisis Pelanggaran SOLID / Code Smell & Perbaikan

| No | Masalah / Code Smell pada Kode Awal | Prinsip / Konsep | Perbaikan yang Diterapkan |
| :--- | :--- | :--- | :--- |
| 1 | `Kasir::bayar()` menggunakan percabangan `if / elseif` berdasarkan string jenis diskon (`'pelajar'`, `'member'`) sehingga setiap jenis diskon baru memaksa modifikasi method `bayar()`. | **OCP (Open/Closed Principle)** | Membuat interface `Diskon` dan kelas terpisah (`DiskonPelajar`, `DiskonMember`, `TanpaDiskon`) agar jenis diskon baru dapat ditambah tanpa mengubah `Kasir`. |
| 2 | `Kasir::bayar()` terikat pada logika perhitungan diskon konkret di dalam method pembayaran. | **DIP (Dependency Inversion Principle) & Dependency Injection** | `Kasir::bayar(float $total, Diskon $d)` menerima abstraksi `Diskon` melalui parameter (dependency injection). |
| 3 | Logika kalkulasi diskon tercampur dengan proses pembayaran kasir. | **SRP (Single Responsibility Principle)** | Memisahkan tanggung jawab penghitungan diskon ke masing-masing class implementasi `Diskon`, sementara `Kasir` fokus memproses pembayaran. |
| 4 | Penambahan tipe diskon baru akan memaksa semua pemanggil/penguji logika diskon bergantung pada string `'pelajar'` atau `'member'` yang rawan *typo* (magic string). | **Clean Code (Avoid Magic Strings & Coupling)** | Mengganti pengecekan string dengan objek bertipe `Diskon` yang jelas dan *type-safe*. |
| 5 | Jika aturan potongan diskon berubah (misalnya nilai potongan tetap pada member), mengubahnya langsung di dalam `Kasir` berisiko merusak alur utama. | **Clean Code (Modularity & Maintainability)** | Mengenkapsulasi potongan pada `DiskonMember` sehingga perubahan aturan diskon terisolasi di class terkait. |
