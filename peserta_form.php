<?php
include 'config.php';
include 'header.php';

$id = $_GET['id'] ?? null;
$data = ['nama_depan' => '', 'nama_belakang' => '', 'umur' => '', 'status' => '1', 'sifat' => '', 'hutang' => ''];

if ($id) {
    $res = mysqli_query($conn, "SELECT * FROM peserta WHERE id = $id");
    $data = mysqli_fetch_assoc($res);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_depan    = mysqli_real_escape_string($conn, $_POST['nama_depan']);
    $nama_belakang = mysqli_real_escape_string($conn, $_POST['nama_belakang']);
    $umur          = mysqli_real_escape_string($conn, $_POST['umur']);
    $status        = (int)$_POST['status'];
    $sifat         = mysqli_real_escape_string($conn, $_POST['sifat']);
    $hutang        = (int)$_POST['hutang'];

    if ($id) {
        $sql = "UPDATE peserta SET nama_depan='$nama_depan', nama_belakang='$nama_belakang', umur='$umur', status=$status, sifat='$sifat', hutang=$hutang WHERE id=$id";
    } else {
        $sql = "INSERT INTO peserta (nama_depan, nama_belakang, umur, status, sifat, hutang) VALUES ('$nama_depan', '$nama_belakang', '$umur', $status, '$sifat', $hutang)";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit;
    }
}
?>

<div class="max-w-xl mx-auto bg-slate-900 p-6 rounded-xl border border-slate-800 shadow-xl">
    <h2 class="text-xl font-bold mb-6 text-pink-500"><?= $id ? 'Edit' : 'Tambah' ?> Data Peserta</h2>
    <form method="POST" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-1">Nama Depan</label>
                <input type="text" name="nama_depan" value="<?= htmlspecialchars($data['nama_depan']) ?>" required class="w-full bg-slate-950 border border-slate-800 rounded-lg px-3 py-2 text-sm focus:border-pink-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-1">Nama Belakang</label>
                <input type="text" name="nama_belakang" value="<?= htmlspecialchars($data['nama_belakang']) ?>" required class="w-full bg-slate-950 border border-slate-800 rounded-lg px-3 py-2 text-sm focus:border-pink-500 focus:outline-none">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-1">Umur</label>
                <input type="number" name="umur" value="<?= htmlspecialchars($data['umur']) ?>" required class="w-full bg-slate-950 border border-slate-800 rounded-lg px-3 py-2 text-sm focus:border-pink-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-1">Status Game</label>
                <select name="status" class="w-full bg-slate-950 border border-slate-800 rounded-lg px-3 py-2 text-sm focus:border-pink-500 focus:outline-none">
                    <option value="1" <?= $data['status'] == 1 ? 'selected' : '' ?>>Aktif (Hidup)</option>
                    <option value="0" <?= $data['status'] == 0 ? 'selected' : '' ?>>Taelim/Eliminasi</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-400 mb-1">Sifat / Catatan</label>
            <input type="text" name="sifat" value="<?= htmlspecialchars($data['sifat']) ?>" class="w-full bg-slate-950 border border-slate-800 rounded-lg px-3 py-2 text-sm focus:border-pink-500 focus:outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-400 mb-1">Jumlah Hutang (IDR)</label>
            <input type="number" name="hutang" value="<?= htmlspecialchars($data['hutang']) ?>" required class="w-full bg-slate-950 border border-slate-800 rounded-lg px-3 py-2 text-sm focus:border-pink-500 focus:outline-none">
        </div>
        <div class="flex justify-between items-center pt-4">
            <a href="index.php" class="text-slate-400 hover:text-white text-sm">Batal</a>
            <button type="submit" class="bg-pink-600 hover:bg-pink-700 text-white px-5 py-2 rounded-lg text-sm font-semibold transition">Simpan</button>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
