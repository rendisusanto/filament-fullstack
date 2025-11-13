<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(to right, #e3f2fd, #f9fbfd);
        }
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
        }
    </style>
</head>
<body class="font-sans text-gray-800">

    <header class="bg-blue-500 text-white py-5 shadow-md mb-10">
        <div class="container mx-auto text-center">
            <h1 class="text-3xl font-bold">🛍️ Katalog Barang</h1>
            <p class="text-blue-100">Temukan berbagai barang menarik di sini!</p>
        </div>
    </header>

    <main class="container mx-auto px-6">
        <div class="grid gap-8 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            @foreach($barangs as $barang)
                <div class="card bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-blue-300">
                    <img src="{{ asset('storage/' . $barang->gambar) }}" 
                         alt="{{ $barang->nama_barang }}" 
                         class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h2 class="text-lg font-semibold text-blue-700 mb-1">{{ $barang->nama_barang }}</h2>
                        <p class="text-sm text-gray-500 mb-2">Kode: {{ $barang->kode_barang }}</p>
                        <p class="text-gray-700 text-sm mb-2">{{ $barang->deskripsi }}</p>
                        <div class="flex justify-between items-center mt-3">
                            <span class="text-blue-600 font-bold">Rp {{ number_format($barang->harga_barang, 0, ',', '.') }}</span>
                            <span class="text-gray-500 text-sm">Stok: {{ $barang->stok }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($barangs->isEmpty())
            <p class="text-center text-gray-600 mt-10">Belum ada barang tersedia 😢</p>
        @endif
    </main>

    <footer class="text-center py-6 text-sm text-gray-500 mt-10">
        © {{ date('Y') }} Katalog Barang Rendi — Dibuat dengan 💙 Laravel + Filament
    </footer>

</body>
</html>
