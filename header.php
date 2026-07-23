<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Squid Game - Admin Panel</title>
    <!-- CDN Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col font-sans">
    <nav class="bg-pink-950/80 border-b border-pink-600/30 backdrop-blur sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <span class="text-pink-500 font-black text-2xl tracking-widest">◯ △ ☐</span>
                    <span class="font-bold text-xl text-white">SQUID GAME ADMIN</span>
                </div>
                <div class="flex space-x-4">
                    <a href="index.php" class="hover:bg-pink-900/50 px-3 py-2 rounded-md text-sm font-medium transition">Data Peserta</a>
                    <a href="hasil_game.php" class="hover:bg-pink-900/50 px-3 py-2 rounded-md text-sm font-medium transition">Hasil Permainan</a>
                </div>
            </div>
        </div>
    </nav>
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
