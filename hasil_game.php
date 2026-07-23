<?php
include 'config.php';
include 'header.php';

// Action: Delete
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $game_id = (int)$_GET['id'];
    mysqli_query($conn, "DELETE FROM hasil_permainan WHERE game_id = $game_id");
    header("Location: hasil_game.php");
    exit;
}

// Action: Create/Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $game_id   = $_POST['game_id'] ?? null;
    $player_id = (int)$_POST['player_id'];
    $nama_game = mysqli_real_escape_string($conn, $_POST['nama_game']);
    $hasil     = mysqli_real_escape_string($conn, $_POST['hasil']);

    if ($game_id) {
        $sql = "UPDATE hasil_permainan SET player_id=$player_id, nama_game='$nama_game', hasil='$hasil' WHERE game_id=$game_id";
    } else {
        $sql = "INSERT INTO hasil_permainan (player_id, nama_game, hasil) VALUES ($player_id, '$nama_game', '$hasil')";
    }
    mysqli_query($conn, $sql);
    header("Location: hasil_game.php");
    exit;
}

$edit_data = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit') {
    $g_id = (int)$_GET['id'];
    $res = mysqli_query($conn, "SELECT * FROM hasil_permainan WHERE game_id = $g_id");
    $edit_data = mysqli_fetch_assoc($res);
}

// Relasi JOIN ke tabel Peserta[cite: 1]
$query = mysqli_query($conn, "SELECT h.*, p.nama_depan, p.nama_belakang FROM hasil_permainan h JOIN peserta p ON h.player_id = p.id ORDER BY h.game_id DESC");
$peserta_opt = mysqli_query($conn, "SELECT id, nama_depan, nama_belakang FROM peserta");
?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Form Create / Edit -->
    <div class="bg-slate-900 p-6 rounded-xl border border-slate-800 shadow-xl h-fit">
        <h2 class="text-lg font-bold mb-4 text-pink-500"><?= $edit_data ? 'Edit' : 'Tambah' ?> Hasil Permainan</h2>
        <form method="POST" class="space-y-4">
            <?php if ($edit_data): ?>
                <input type="hidden" name="game_id" value="<?= $edit_data['game_id'] ?>">
            <?php endif; ?>
            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-1">Peserta</label>
                <select name="player_id" required class="w-full bg-slate-950 border border-slate-800 rounded-lg px-3 py-2 text-sm focus:border-pink-500 focus:outline-none">
                    <?php while ($p = mysqli_fetch_assoc($peserta_opt)): ?>
                        <option value="<?= $p['id'] ?>" <?= ($edit_data && $edit_data['player_id'] == $p['id']) ? 'selected' : '' ?>>
                            #<?= sprintf('%03d', $p['id']) ?> - <?= htmlspecialchars($p['nama_depan'] . ' ' . $p['nama_belakang']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-1">Nama Permainan</label>
                <input type="text" name="nama_game" value="<?= $edit_data['nama_game'] ?? '' ?>" placeholder="Contoh: redlight_greenlight" required class="w-full bg-slate-950 border border-slate-800 rounded-lg px-3 py-2 text-sm focus:border-pink-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-1">Hasil Akhir</label>
                <select name="hasil" class="w-full bg-slate-950 border border-slate-800 rounded-lg px-3 py-2 text-sm focus:border-pink-500 focus:outline-none">
                    <option value="hidup" <?= ($edit_data && $edit_data['hasil'] == 'hidup') ? 'selected' : '' ?>>Hidup</option>
                    <option value="mati" <?= ($edit_data && $edit_data['hasil'] == 'mati') ? 'selected' : '' ?>>Mati</option>
                </select>
            </div>
            <div class="flex justify-between items-center pt-2">
                <?php if ($edit_data): ?>
                    <a href="hasil_game.php" class="text-xs text-slate-400 hover:underline">Batal Edit</a>
                <?php else: ?><div></div><?php endif; ?>
                <button type="submit" class="bg-pink-600 hover:bg-pink-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">Simpan Hasil</button>
            </div>
        </form>
    </div>

    <!-- Tabel Data -->
    <div class="lg:col-span-2 bg-slate-900 border border-slate-800 rounded-xl overflow-hidden shadow-xl">
        <table class="w-full text-left text-sm text-slate-300">
            <thead class="bg-slate-950 text-slate-400 uppercase text-xs border-b border-slate-800">
                <tr>
                    <th class="px-6 py-4">Pemain</th>
                    <th class="px-6 py-4">Permainan</th>
                    <th class="px-6 py-4">Hasil</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                <?php while ($row = mysqli_fetch_assoc($query)): ?>
                <tr class="hover:bg-slate-800/50 transition">
                    <td class="px-6 py-4 font-medium text-white">
                        <span class="text-pink-500 font-mono">#<?= sprintf('%03d', $row['player_id']) ?></span> - <?= htmlspecialchars($row['nama_depan'] . ' ' . $row['nama_belakang']) ?>
                    </td>
                    <td class="px-6 py-4 capitalize text-slate-300"><?= str_replace('_', ' ', htmlspecialchars($row['nama_game'])) ?></td>
                    <td class="px-6 py-4">
                        <?php if ($row['hasil'] == 'hidup'): ?>
                            <span class="bg-emerald-500/10 text-emerald-400 px-2.5 py-1 rounded-full text-xs font-semibold border border-emerald-500/20">Hidup</span>
                        <?php else: ?>
                            <span class="bg-rose-500/10 text-rose-500 px-2.5 py-1 rounded-full text-xs font-semibold border border-rose-500/20">Mati</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-center space-x-2">
                        <a href="hasil_game.php?action=edit&id=<?= $row['game_id'] ?>" class="text-amber-400 hover:text-amber-300"><i class="fas fa-edit"></i></a>
                        <a href="hasil_game.php?action=delete&id=<?= $row['game_id'] ?>" onclick="return confirm('Hapus record ini?')" class="text-rose-500 hover:text-rose-400"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
