<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mobil</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="max-w-6xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-6">Daftar Mobil Tersedia</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($cars as $car)
            <div class="bg-white rounded-lg shadow p-4">
                <h2 class="text-xl font-semibold">{{ $car->brand }} {{ $car->model }}</h2>
                <p class="text-sm text-gray-500">{{ $car->year }}</p>
                <p class="mt-2">{{ $car->description }}</p>
                <p class="mt-3 font-bold text-blue-600">Rp {{ number_format($car->price_per_day, 0, ',', '.') }} / hari</p>

                <form action="{{ route('rentals.store', $car) }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-3">
                    @csrf
                    <div>
                        <label class="block text-sm">Tanggal Mulai</label>
                        <input type="date" name="start_date" class="w-full border rounded p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm">Tanggal Selesai</label>
                        <input type="date" name="end_date" class="w-full border rounded p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm">Bukti Pembayaran</label>
                        <input type="file" name="payment_proof" class="w-full border rounded p-2">
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded">Pesan Sekarang</button>
                </form>
            </div>
        @endforeach
    </div>
</div>
</body>
</html>
