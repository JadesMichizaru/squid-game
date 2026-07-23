<?php
include 'config.php';
include 'header.php';

// Proses Delete Peserta
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = (int)$_GET['id'];
    mysqli_query($conn, "DELETE FROM peserta WHERE id = $id");
    header("Location: index.php");
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM peserta ORDER BY id ASC");
?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Daftar Peserta</h1>
        <p class="text-slate-400 text-sm">Kelola data pemain Squid Game</p>
    </div>
    <a href="peserta_form.php" class="bg-pink-600 hover:bg-pink-700 text-white font-semibold px-4 py-2 rounded-lg text-sm shadow-lg shadow-pink-600/20 transition flex items-center gap-2">
        <i class="fas fa-plus"></i> Tambah Peserta
    </a>
</div>

<div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden shadow-xl">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-300">
            <thead class="bg-slate-950 text-slate-400 uppercase text-xs border-b border-slate-800">
                <tr>
                    <th class="px-6 py-4">ID</th>
                    <th class="px-6 py-4">Nama Lengkap</th>
                    <th class="px-6 py-4">Umur</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Sifat</th>
                    <th class="px-6 py-4">Hutang</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                <?php while ($row = mysqli_fetch_assoc($query)): ?>
                <tr class="hover:bg-slate-800/50 transition">
                    <td class="px-6 py-4 font-bold text-pink-500">#<?= sprintf('%03d', $row['id']) ?></td>
                    <td class="px-6 py-4 font-medium text-white"><?= htmlspecialchars($row['nama_depan'] . ' ' . $row['nama_belakang']) ?></td>
                    <td class="px-6 py-4"><?= htmlspecialchars($row['umur']) ?> th</td>
                    <td class="px-6 py-4">
                        <?php if ($row['status'] == 1): ?>
                            <span class="bg-emerald-500/10 text-emerald-400 px-2.5 py-1 rounded-full text-xs font-semibold border border-emerald-500/20">Aktif</span>
                        <?php else: ?>
                            <span class="bg-rose-500/10 text-rose-400 px-2.5 py-1 rounded-full text-xs font-semibold border border-rose-500/20">Eliminasi</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-slate-400"><?= htmlspecialchars($row['sifat']) ?></td>
                    <td class="px-6 py-4 font-mono text-emerald-400">Rp <?= number_format($row['hutang'], 0, ',', '.') ?></td>
                    <td class="px-6 py-4 text-center space-x-2">
                        <a href="peserta_form.php?id=<?= $row['id'] ?>" class="text-amber-400 hover:text-amber-300 p-1"><i class="fas fa-edit"></i></a>
                        <a href="index.php?action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Hapus peserta ini?')" class="text-rose-500 hover:text-rose-400 p-1"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
