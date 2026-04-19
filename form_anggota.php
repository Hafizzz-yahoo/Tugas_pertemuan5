<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Registrasi Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php
// Inisialisasi
$errors = [];
$data = [
    "nama" => "",
    "email" => "",
    "telepon" => "",
    "alamat" => "",
    "jk" => "",
    "tgl_lahir" => "",
    "pekerjaan" => ""
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil data
    foreach ($data as $key => $val) {
        $data[$key] = trim($_POST[$key] ?? "");
    }

    // Validasi Nama
    if (empty($data['nama']) || strlen($data['nama']) < 3) {
        $errors['nama'] = "Nama minimal 3 karakter";
    }

    // Validasi Email
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format email tidak valid";
    }

    // Validasi Telepon 
    if (!preg_match('/^08[0-9]{8,11}$/', $data['telepon'])) {
        $errors['telepon'] = "Format telepon harus 08xxxxxxxxxx (10-13 digit)";
    }

    // Validasi Alamat
    if (strlen($data['alamat']) < 10) {
        $errors['alamat'] = "Alamat minimal 10 karakter";
    }

    // Validasi Jenis Kelamin
    if (empty($data['jk'])) {
        $errors['jk'] = "Pilih jenis kelamin";
    }

    // Validasi Tanggal Lahir (min umur 10)
    if (empty($data['tgl_lahir'])) {
        $errors['tgl_lahir'] = "Tanggal lahir wajib diisi";
    } else {
        $umur = date_diff(date_create($data['tgl_lahir']), date_create('today'))->y;
        if ($umur < 10) {
            $errors['tgl_lahir'] = "Umur minimal 10 tahun";
        }
    }

    // Validasi Pekerjaan
    if (empty($data['pekerjaan'])) {
        $errors['pekerjaan'] = "Pilih pekerjaan";
    }
}
?>

<div class="container mt-5">
    <div class="card shadow rounded-4">
        <div class="card-header bg-primary text-white">
            <h4>Form Registrasi Anggota</h4>
        </div>

        <div class="card-body">

            <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($errors)): ?>
                <div class="alert alert-success">Registrasi berhasil!</div>

                <div class="card p-3">
                    <h5>Data Anggota</h5>
                    <p><b>Nama:</b> <?= $data['nama'] ?></p>
                    <p><b>Email:</b> <?= $data['email'] ?></p>
                    <p><b>Telepon:</b> <?= $data['telepon'] ?></p>
                    <p><b>Alamat:</b> <?= $data['alamat'] ?></p>
                    <p><b>Jenis Kelamin:</b> <?= $data['jk'] ?></p>
                    <p><b>Tanggal Lahir:</b> <?= $data['tgl_lahir'] ?></p>
                    <p><b>Pekerjaan:</b> <?= $data['pekerjaan'] ?></p>
                </div>
            <?php endif; ?>

            <form method="POST" novalidate>

                <!-- Nama -->
                <div class="mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control <?= isset($errors['nama'])?'is-invalid':'' ?>" value="<?= $data['nama'] ?>">
                    <div class="invalid-feedback"><?= $errors['nama'] ?? '' ?></div>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control <?= isset($errors['email'])?'is-invalid':'' ?>" value="<?= $data['email'] ?>">
                    <div class="invalid-feedback"><?= $errors['email'] ?? '' ?></div>
                </div>

                <!-- Telepon -->
                <div class="mb-3">
                    <label>Telepon</label>
                    <input type="text" name="telepon" class="form-control <?= isset($errors['telepon'])?'is-invalid':'' ?>" value="<?= $data['telepon'] ?>">
                    <div class="invalid-feedback"><?= $errors['telepon'] ?? '' ?></div>
                </div>

                <!-- Alamat -->
                <div class="mb-3">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control <?= isset($errors['alamat'])?'is-invalid':'' ?>"><?= $data['alamat'] ?></textarea>
                    <div class="invalid-feedback"><?= $errors['alamat'] ?? '' ?></div>
                </div>

                <!-- Jenis Kelamin -->
                <div class="mb-3">
                    <label>Jenis Kelamin</label><br>
                    <input type="radio" name="jk" value="Laki-laki" <?= $data['jk']=="Laki-laki"?"checked":"" ?>> Laki-laki
                    <input type="radio" name="jk" value="Perempuan" <?= $data['jk']=="Perempuan"?"checked":"" ?>> Perempuan
                    <div class="text-danger"><?= $errors['jk'] ?? '' ?></div>
                </div>

                <!-- Tanggal Lahir -->
                <div class="mb-3">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" class="form-control <?= isset($errors['tgl_lahir'])?'is-invalid':'' ?>" value="<?= $data['tgl_lahir'] ?>">
                    <div class="invalid-feedback"><?= $errors['tgl_lahir'] ?? '' ?></div>
                </div>

                <!-- Pekerjaan -->
                <div class="mb-3">
                    <label>Pekerjaan</label>
                    <select name="pekerjaan" class="form-control <?= isset($errors['pekerjaan'])?'is-invalid':'' ?>">
                        <option value="">-- Pilih --</option>
                        <?php
                        $opsi = ["Pelajar","Mahasiswa","Pegawai","Lainnya"];
                        foreach ($opsi as $o) {
                            $selected = ($data['pekerjaan']==$o) ? "selected" : "";
                            echo "<option $selected>$o</option>";
                        }
                        ?>
                    </select>
                    <div class="invalid-feedback"><?= $errors['pekerjaan'] ?? '' ?></div>
                </div>

                <button class="btn btn-primary">Daftar</button>
            </form>

        </div>
    </div>
</div>

</body>
</html>