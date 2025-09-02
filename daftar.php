<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran Siswa Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="includes/theme.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">SMKN 1 Bawang</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="daftar.php">Daftar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login / Cek Status</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="faq.php">FAQ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="galeri.php">Galeri</a>
                    </li>
                    <li class="nav-item ms-2 d-flex align-items-center">
                        <a class="nav-link theme-switcher" id="theme-switcher" href="#">
                            <i class="bi bi-moon-fill"></i>
                            <i class="bi bi-sun-fill"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title">Formulir Pendaftaran Siswa Baru</h3>
            </div>
            <div class="card-body">
                <?php
                session_start();
                if (isset($_SESSION['error_message'])) {
                    echo '<div class="alert alert-danger">' . $_SESSION['error_message'] . '</div>';
                    unset($_SESSION['error_message']);
                }
                ?>
                <form action="proses/proses_daftar.php" method="POST" enctype="multipart/form-data">
                    
                    <!-- Data Diri -->
                    <h5 class="text-white">Data Diri</h5>
                    <div class="mb-3">
                        <label for="nisn" class="form-label">NISN</label>
                        <input type="text" class="form-control" id="nisn" name="nisn" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                            <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki_laki" value="Laki-laki" required>
                            <label class="form-check-label" for="laki_laki">Laki-laki</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="Perempuan" required>
                            <label class="form-check-label" for="perempuan">Perempuan</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="agama" class="form-label">Agama</label>
                        <input type="text" class="form-control" id="agama" name="agama" required>
                    </div>

                    <hr class="text-white">

                    <!-- Alamat & Kontak -->
                    <h5 class="text-white">Alamat & Kontak</h5>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat Lengkap</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="no_hp" class="form-label">No. HP</label>
                            <input type="tel" class="form-control" id="no_hp" name="no_hp" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>

                    <hr class="text-white">

                    <!-- Data Akademik -->
                    <h5 class="text-white">Data Akademik</h5>
                    <div class="mb-3">
                        <label for="asal_sekolah" class="form-label">Asal Sekolah</label>
                        <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" required>
                    </div>
                    <div class="mb-3">
                        <label for="nilai_rapor" class="form-label">Nilai Rapor Terakhir (Contoh: 85.5)</label>
                        <input type="number" step="0.1" class="form-control" id="nilai_rapor" name="nilai_rapor" required>
                    </div>

                    <div class="mb-3">
                        <label for="kejurusan" class="form-label">Pilihan Kejurusan</label>
                        <select class="form-select" id="kejurusan" name="kejurusan" required>
                            <option value="">Pilih Kejurusan</option>
                            <option value="Agribisnis perikanan">Agribisnis perikanan</option>
                            <option value="Pengembangan perangkat lunak dan gim">Pengembangan perangkat lunak dan gim</option>
                            <option value="Pemasaran">Pemasaran</option>
                            <option value="Akuntansi">Akuntansi</option>
                            <option value="Busana">Busana</option>
                            <option value="Teknik komputer dan jaringan">Teknik komputer dan jaringan</option>
                            <option value="Teknik elektronika">Teknik elektronika</option>
                            <option value="Manajemen perkantoran">Manajemen perkantoran</option>
                        </select>
                    </div>

                    <hr class="text-white">

                    <!-- Upload Berkas -->
                    <h5 class="text-white">Upload Berkas</h5>
                     <div class="mb-3">
                        <label for="pas_foto" class="form-label">Pas Foto (JPG, PNG, maks 1MB)</label>
                        <input type="file" class="form-control" id="pas_foto" name="pas_foto" accept=".jpg,.jpeg,.png" required>
                    </div>
                    <div class="mb-3">
                        <label for="berkas_ijazah" class="form-label">Scan Ijazah/SKL (JPG, PNG, PDF, maks 2MB)</label>
                        <input type="file" class="form-control" id="berkas_ijazah" name="berkas_ijazah" accept=".jpg,.jpeg,.png,.pdf" required>
                    </div>
                    <div class="mb-3">
                        <label for="berkas_izin" class="form-label">Scan Surat Izin Orang Tua/Wali (JPG, PNG, PDF, maks 2MB)</label>
                        <input type="file" class="form-control" id="berkas_izin" name="berkas_izin" accept=".jpg,.jpeg,.png,.pdf" required>
                    </div>
                    <div class="mb-3">
                        <label for="berkas_kk" class="form-label">Scan Kartu Keluarga (JPG, PNG, PDF, maks 2MB)</label>
                        <input type="file" class="form-control" id="berkas_kk" name="berkas_kk" accept=".jpg,.jpeg,.png,.pdf" required>
                    </div>
                    <div class="mb-3">
                        <label for="berkas_nilai" class="form-label">Scan Rapor/Transkrip Nilai (JPG, PNG, PDF, maks 2MB)</label>
                        <input type="file" class="form-control" id="berkas_nilai" name="berkas_nilai" accept=".jpg,.jpeg,.png,.pdf" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Kirim Pendaftaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            'use strict';

            const forms = document.querySelectorAll('form');
            const submitButton = document.querySelector('button[type="submit"]');

            Array.prototype.slice.call(forms).forEach(function (form) {
                const inputs = form.querySelectorAll('input, select, textarea');

                function validateInputs() {
                    let allValid = true;
                    inputs.forEach(function(input) {
                        if (!validateInput(input)) {
                            allValid = false;
                        }
                    });
                    submitButton.disabled = !allValid;
                }

                inputs.forEach(function (input) {
                    input.addEventListener('input', function () {
                        validateInput(input);
                        validateInputs();
                    });
                     input.addEventListener('change', function () {
                        validateInput(input);
                        validateInputs();
                    });
                });

                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    
                    inputs.forEach(function(input) {
                        validateInput(input);
                    });

                    if (!form.checkValidity()) {
                         submitButton.disabled = true;
                    }
                }, false);

                validateInputs();
            });

            function validateInput(input) {
                // Clear previous validation
                input.classList.remove('is-invalid');
                let feedback = input.parentNode.querySelector('.invalid-feedback');
                if (feedback) {
                    feedback.remove();
                }

                let isValid = true;
                let message = '';

                // Required check
                if (input.required && !input.value.trim()) {
                    isValid = false;
                    message = 'Kolom ini wajib diisi.';
                }

                // Type-specific validation
                if (isValid) {
                    switch (input.id) {
                        case 'nisn':
                            if (!/^\d+$/.test(input.value)) {
                                isValid = false;
                                message = 'NISN harus berupa angka.';
                            }
                            break;
                        case 'email':
                            if (!/^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$/.test(input.value)) {
                                isValid = false;
                                message = 'Format email tidak valid.';
                            }
                            break;
                        case 'no_hp':
                            if (!/^(\+62|0)8[1-9][0-9]{7,11}$/.test(input.value)) {
                                isValid = false;
                                message = 'Format No. HP tidak valid (contoh: 081234567890).';
                            }
                            break;
                        case 'pas_foto':
                            isValid = validateFile(input, 1, ['jpg', 'jpeg', 'png']);
                            if (!isValid) message = 'Pas Foto harus berupa JPG/PNG dan maks 1MB.';
                            break;
                        case 'berkas_ijazah':
                        case 'berkas_izin':
                        case 'berkas_kk':
                        case 'berkas_nilai':
                             isValid = validateFile(input, 2, ['jpg', 'jpeg', 'png', 'pdf']);
                             if (!isValid) message = 'Berkas harus berupa JPG/PNG/PDF dan maks 2MB.';
                            break;
                    }
                }

                if (!isValid) {
                    input.classList.add('is-invalid');
                    const invalidFeedback = document.createElement('div');
                    invalidFeedback.className = 'invalid-feedback';
                    invalidFeedback.innerText = message;
                    input.parentNode.appendChild(invalidFeedback);
                }
                
                return isValid;
            }

            function validateFile(input, maxSizeMB, allowedExtensions) {
                const file = input.files[0];
                if (!file) {
                    return !input.required; // Valid if not required and no file
                }

                // Size check
                const fileSize = file.size / 1024 / 1024; // in MB
                if (fileSize > maxSizeMB) {
                    return false;
                }

                // Extension check
                const fileName = file.name;
                const fileExtension = fileName.split('.').pop().toLowerCase();
                if (!allowedExtensions.includes(fileExtension)) {
                    return false;
                }

                return true;
            }
        })();
    </script>
</body>
</html>
