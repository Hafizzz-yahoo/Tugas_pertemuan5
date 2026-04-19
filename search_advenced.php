<?php
// Data buku (10+)
$buku_list = [
    [
        "kode"=>"BK001",
        "judul"=>"Pemrograman PHP",
        "kategori"=>"Teknologi",
        "pengarang"=>"Andi",
        "penerbit"=>"Informatika",
        "tahun"=>2020,
        "harga"=>80000,
        "stok"=>5
    ],
    [
        "kode"=>"BK002",
        "judul"=>"Belajar Python",
        "kategori"=>"Teknologi",
        "pengarang"=>"Budi",
        "penerbit"=>"Elex",
        "tahun"=>2021,
        "harga"=>90000,
        "stok"=>0
    ],
    [
        "kode"=>"BK003",
        "judul"=>"Algoritma Dasar",
        "kategori"=>"Teknologi",
        "pengarang"=>"Citra",
        "penerbit"=>"Andi",
        "tahun"=>2019,
        "harga"=>75000,
        "stok"=>3
    ],
    [
        "kode"=>"BK004",
        "judul"=>"Manajemen Bisnis",
        "kategori"=>"Bisnis",
        "pengarang"=>"Dewi",
        "penerbit"=>"Gramedia",
        "tahun"=>2018,
        "harga"=>100000,
        "stok"=>2
    ],
    [
        "kode"=>"BK005",
        "judul"=>"Akuntansi Dasar",
        "kategori"=>"Bisnis",
        "pengarang"=>"Eka",
        "penerbit"=>"Salemba",
        "tahun"=>2022,
        "harga"=>95000,
        "stok"=>0
    ],
    [
        "kode"=>"BK006",
        "judul"=>"Sejarah Indonesia",
        "kategori"=>"Sejarah",
        "pengarang"=>"Fajar",
        "penerbit"=>"Balai",
        "tahun"=>2017,
        "harga"=>70000,
        "stok"=>4
    ],
    [
        "kode"=>"BK007",
        "judul"=>"Fisika Modern",
        "kategori"=>"Sains",
        "pengarang"=>"Gita",
        "penerbit"=>"Erlangga",
        "tahun"=>2023,
        "harga"=>120000,
        "stok"=>1
    ],
    [
        "kode"=>"BK008",
        "judul"=>"Kimia Dasar",
        "kategori"=>"Sains",
        "pengarang"=>"Hadi",
        "penerbit"=>"Erlangga",
        "tahun"=>2020,
        "harga"=>85000,
        "stok"=>6
    ],
    [
        "kode"=>"BK009",
        "judul"=>"Biologi Sel",
        "kategori"=>"Sains",
        "pengarang"=>"Intan",
        "penerbit"=>"Erlangga",
        "tahun"=>2021,
        "harga"=>95000,
        "stok"=>0
    ],
    [
        "kode"=>"BK010",
        "judul"=>"Digital Marketing",
        "kategori"=>"Bisnis",
        "pengarang"=>"Joko",
        "penerbit"=>"Gramedia",
        "tahun"=>2022,
        "harga"=>110000,
        "stok"=>7
    ],
];

// Ambil parameter GET
$keyword = $_GET['keyword'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$min_harga = $_GET['min_harga'] ?? '';
$max_harga = $_GET['max_harga'] ?? '';
$tahun = $_GET['tahun'] ?? '';
$status = $_GET['status'] ?? 'semua';
$sort = $_GET['sort'] ?? 'judul';
$page = $_GET['page'] ?? 1;

// Validasi
$errors = [];
if (!empty($min_harga) && !empty($max_harga) && $min_harga > $max_harga) {
    $errors[] = "Harga minimum tidak boleh lebih besar dari harga maksimum";
}
if (!empty($tahun) && ($tahun < 1900 || $tahun > date("Y"))) {
    $errors[] = "Tahun tidak valid";
}

// Filter
$hasil = array_filter($buku_list, function($buku) use ($keyword,$kategori,$min_harga,$max_harga,$tahun,$status){

    if ($keyword && stripos($buku['judul'].$buku['pengarang'], $keyword) === false) return false;
    if ($kategori && $buku['kategori'] != $kategori) return false;
    if ($min_harga && $buku['harga'] < $min_harga) return false;
    if ($max_harga && $buku['harga'] > $max_harga) return false;
    if ($tahun && $buku['tahun'] != $tahun) return false;

    if ($status == "tersedia" && $buku['stok'] <= 0) return false;
    if ($status == "habis" && $buku['stok'] > 0) return false;

    return true;
});

// Sorting
usort($hasil, function($a,$b) use ($sort){
    return $a[$sort] <=> $b[$sort];
});

// Pagination
$per_page = 10;
$total = count($hasil);
$total_page = ceil($total / $per_page);
$start = ($page - 1) * $per_page;
$hasil = array_slice($hasil, $start, $per_page);

// Highlight keyword
function highlight($text, $keyword) {
    if (!$keyword) return $text;
    return str_ireplace($keyword, "<mark>$keyword</mark>", $text);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pencarian Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow rounded-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Pencarian Buku</h4>
        </div>

        <div class="card-body">

            <!-- ERROR -->
            <?php foreach ($errors as $e): ?>
                <div class="alert alert-danger"><?= $e ?></div>
            <?php endforeach; ?>

            <!-- FORM -->
            <form method="GET" class="row g-3 mb-4">

                <div class="col-md-6">
                    <label class="form-label">Keyword</label>
                    <input type="text" name="keyword" class="form-control" value="<?= $keyword ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="">Semua</option>
                        <?php
                        foreach (array_unique(array_column($buku_list,'kategori')) as $k) {
                            $sel = ($kategori==$k)?"selected":"";
                            echo "<option $sel>$k</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tahun</label>
                    <input type="number" name="tahun" class="form-control" value="<?= $tahun ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Min Harga</label>
                    <input type="number" name="min_harga" class="form-control" value="<?= $min_harga ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Max Harga</label>
                    <input type="number" name="max_harga" class="form-control" value="<?= $max_harga ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Status</label><br>
                    <input type="radio" name="status" value="semua" <?= $status=="semua"?"checked":"" ?>> Semua
                    <input type="radio" name="status" value="tersedia" <?= $status=="tersedia"?"checked":"" ?>> Tersedia
                    <input type="radio" name="status" value="habis" <?= $status=="habis"?"checked":"" ?>> Habis
                </div>

                <div class="col-md-3">
                    <label class="form-label">Sorting</label>
                    <select name="sort" class="form-select">
                        <option value="judul" <?= $sort=="judul"?"selected":"" ?>>Judul</option>
                        <option value="harga" <?= $sort=="harga"?"selected":"" ?>>Harga</option>
                        <option value="tahun" <?= $sort=="tahun"?"selected":"" ?>>Tahun</option>
                    </select>
                </div>

                <div class="col-md-12">
                    <button class="btn btn-primary w-100">Cari</button>
                </div>

            </form>

            <p><strong><?= $total ?></strong> hasil ditemukan</p>

            <!-- TABEL -->
            <table class="table table-bordered table-hover">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Kode</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Pengarang</th>
                        <th>Tahun</th>
                        <th>Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($hasil as $b): ?>
                    <tr class="text-center">
                        <td><?= $b['kode'] ?></td>
                        <td><?= highlight($b['judul'],$keyword) ?></td>
                        <td><?= $b['kategori'] ?></td>
                        <td><?= highlight($b['pengarang'],$keyword) ?></td>
                        <td><?= $b['tahun'] ?></td>
                        <td>Rp <?= number_format($b['harga'],0,',','.') ?></td>
                        <td>
                            <span class="badge bg-<?= $b['stok']>0?'success':'danger' ?>">
                                <?= $b['stok']>0?'Tersedia':'Habis' ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- PAGINATION -->
            <?php for ($i=1;$i<=$total_page;$i++): ?>
                <a class="btn btn-sm btn-secondary" href="?<?= http_build_query(array_merge($_GET,['page'=>$i])) ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>

        </div>
    </div>

</div>

</body>
</html>