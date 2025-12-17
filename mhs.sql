CREATE TABLE `mhs` (
  `id` int(8) NOT NULL,
  `nim` varchar(14) COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(40) COLLATE utf8mb4_general_ci NOT NULL,
  `tempatLahir` varchar(25) COLLATE utf8mb4_general_ci NOT NULL,
  `tanggalLahir` date NOT NULL,
  `jmlSaudara` int(2) NOT NULL,
  `alamat` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `kota` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `jenisKelamin` varchar(2) COLLATE utf8mb4_general_ci NOT NULL,
  `statusKeluarga` varchar(1) COLLATE utf8mb4_general_ci NOT NULL,
  `hobi` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `pass` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Menambahkan PRIMARY KEY pada kolom 'id'
ALTER TABLE `mhs`
  ADD PRIMARY KEY (`id`);

-- Mengatur kolom 'id' sebagai AUTO_INCREMENT
ALTER TABLE `mhs`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT;
COMMIT;