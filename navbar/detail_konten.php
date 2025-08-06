<?php
// Ambil parameter dari URL
$sumber = $_GET['sumber'] ?? '';
$id = $_GET['id'] ?? 0;

// Validasi input
if (!$sumber || !$id) {
    die("Parameter tidak lengkap.");
}

// Tentukan koneksi dan query berdasarkan sumber
$conn = mysqli_connect("localhost", "root", "", "registrasi");
$base_folder = "";
$file_base_url = "";
$query = "";

switch ($sumber) {
    case 'pengetahuan':
        $query = "SELECT * FROM tbl_pengetahuan WHERE id = $id";
        $base_folder = "uploads/";
        $file_base_url = "http://localhost/KUMPM.com/uploads/";
        break;
    case 'tugasbelajar':
        $query = "SELECT * FROM tbl_tugasbelajar WHERE id = $id";
        $base_folder = "file_tugasbelajar/files/";
        $file_base_url = "http://localhost/KUMPM.com/file_tugasbelajar/files/";
        break;
    case 'kajian':
        $query = "SELECT * FROM tbl_kajian WHERE id = $id";
        $base_folder = "kajian/uploads/";
        $file_base_url = "http://localhost/KUMPM.com/kajian/uploads/";
        break;
    default:
        die("Sumber tidak dikenali.");
}

// Tambahkan view count
switch ($sumber) {
    case 'pengetahuan':
        mysqli_query($conn, "UPDATE tbl_pengetahuan SET view_count = view_count + 1 WHERE id = $id");
        break;
    case 'tugasbelajar':
        mysqli_query($conn, "UPDATE tbl_tugasbelajar SET view_count = view_count + 1 WHERE id = $id");
        break;
    case 'kajian':
        mysqli_query($conn, "UPDATE tbl_kajian SET view_count = view_count + 1 WHERE id = $id");
        break;
}

// Ambil data dari database
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// Jika data ditemukan
if ($data):
    $judul     = htmlspecialchars($data['judul'] ?? $data['nama_file']);
    $deskripsi = nl2br(htmlspecialchars($data['deskripsi'] ?? ''));
    $file_path = $data['file_path'] ?? '';
    $file_name = basename($file_path);
    $file_link = $file_base_url . rawurlencode($file_name);

    // Metadata tambahan (bisa kosong jika kolom tidak tersedia)
    $kantor    = htmlspecialchars($data['kantor_ombudsman'] ?? '-');
    $unit      = htmlspecialchars($data['unit_kerja'] ?? '-');
    $pemilik   = htmlspecialchars($data['pemilik'] ?? '-');
    $jabatan   = htmlspecialchars($data['jabatan'] ?? '-');
    $jenis     = htmlspecialchars($data['jenis'] ?? '-');
    $tanggal   = htmlspecialchars($data['tanggal_upload'] ?? $data['uploaded_at'] ?? '-');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Dokumen</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 20px;
            background: #f4f4f4;
        }
        .card {
            background: #fff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            max-width: 900px;
            margin: auto;
        }
        .header {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        .header img {
            width: 140px;
            height: 140px;
            object-fit: cover;
            border-radius: 10px;
        }
        .header-content h2 {
            margin: 0;
            font-size: 1.6em;
        }
        .btn {
            background: #FFC107;
            color: #000;
            border: none;
            padding: 10px 20px;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
        }
        .metadata {
            margin-top: 40px;
        }
        .metadata h3 {
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        th, td {
            padding: 12px 16px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #f0f0f0;
            width: 30%;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="header">
        <img src="avatar.jpg" alt="Thumbnail">
        <div class="header-content">
            <h2><?= $judul ?></h2>
            <p><?= $deskripsi ?></p>
            <a class="btn" href="<?= $file_link ?>" target="_blank">Lihat Dokumen</a>
        </div>
    </div>

    <div class="metadata">
        <h3>Metadata Dokumen</h3>
        <table>
            <tr>
                <th>Kantor Ombudsman</th>
                <td><?= $kantor ?></td>
            </tr>
            <tr>
                <th>Unit Kerja</th>
                <td><?= $unit ?></td>
            </tr>
            <tr>
                <th>Pemilik</th>
                <td><?= $pemilik ?></td>
            </tr>
            <tr>
                <th>Jabatan</th>
                <td><?= $jabatan ?></td>
            </tr>
            <?php if (!empty($jenis) && $jenis !== '-'): ?>
            <tr>
                <th>Jenis</th>
                <td><?= $jenis ?></td>
            </tr>
            <?php endif; ?>
            <tr>
                <th>Tanggal Upload</th>
                <td><?= $tanggal ?></td>
            </tr>
        </table>
    </div>

    <div class="mt-3">
        <a href="beranda.php" class="btn btn-secondary">← Kembali ke Beranda</a>
    </div>
</div>

</body>
</html>

<?php else: ?>
    <p style="text-align:center; margin-top: 50px;">Data tidak ditemukan.</p>
<?php endif; ?>
