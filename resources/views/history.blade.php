<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History Pesanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">

    <div class="max-w-4xl mx-auto bg-white shadow-lg rounded-lg p-8">
        <div class="flex justify-between items-center border-b pb-4 mb-6">
            <h1 class="text-2xl font-bold text-gray-800">History Pesanan Saya</h1>
            <a href="/dashboard" class="text-blue-500 hover:underline">← Kembali ke Dashboard</a>
        </div>

        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
            <p class="text-blue-700 text-sm">
                Login sebagai: <strong>{{ Auth::user()->name }} (ID: {{ Auth::id() }})</strong>
            </p>
        </div>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-800 text-white">
                    <th class="p-3">ID Rental</th>
                    <th class="p-3">Kostum</th>
                    <th class="p-3">Tanggal Pinjam</th>
                    <th class="p-3">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rentals as $rental)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">#{{ $rental->id }}</td>
                        <td class="p-3 font-semibold text-indigo-600">
                            {{ $rental->costume->nama ?? $rental->costume->nama_kostum ?? 'Kostum' }}
                        </td>
                        <td class="p-3">{{ $rental->tanggal_pinjam }}</td>
                        <td class="p-3">
                            <span class="bg-green-100 text-green-800 py-1 px-3 rounded-full text-xs font-bold uppercase">
                                {{ $rental->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-10 text-center text-gray-500 italic">
                            Belum ada data transaksi untuk akun ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>