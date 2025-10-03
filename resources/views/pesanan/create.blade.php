<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-purple-100 via-indigo-100 to-purple-200 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md border border-indigo-100">
        <div class="flex flex-col items-center mb-6">
            <div class="bg-indigo-100 rounded-full p-3 mb-2 animate-bounce">
                <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 11c1.104 0 2-.896 2-2s-.896-2-2-2-2 .896-2 2 .896 2 2 2zm0 0v6m0 0h-4m4 0h4" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-indigo-700 text-center mb-1 drop-shadow">Form Pemesanan Lapangan</h2>
            <p class="text-sm text-gray-500 text-center">Isi data berikut untuk booking lapangan favoritmu!</p>
        </div>

        @if(session('success'))
            <div class="bg-green-500 text-white p-3 mb-4 rounded-lg text-center animate-pulse">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-500 text-white p-3 mb-4 rounded-lg text-center animate-pulse">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 mb-4 rounded-lg border border-red-300">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pesanan.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-indigo-700 mb-2">Nama Pemesan</label>
                <input type="text" name="nama_pemesan"
                    class="w-full border border-indigo-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"
                    value="{{ old('nama_pemesan') }}" required placeholder="Masukkan nama pemesan">
            </div>

            <div>
                <label class="block text-sm font-semibold text-indigo-700 mb-2">Nomor WhatsApp</label>
                <input type="text" name="wa_pemesan"
                    class="w-full border border-indigo-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"
                    value="{{ old('wa_pemesan') }}" required placeholder="08xxxxxxxxxx">
            </div>

            <div>
                <label class="block text-sm font-semibold text-indigo-700 mb-2">Tanggal Pemesanan</label>
                <input type="date" name="tanggal"
                    class="w-full border border-indigo-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"
                    value="{{ old('tanggal') }}" required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-indigo-700 mb-2">Pilih Jadwal Lapangan</label>
                <select name="jadwal_id"
                    class="w-full border border-indigo-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"
                    required>
                    <option value="">Pilih Jadwal</option>
                    @foreach($jadwal as $j)
                        <option value="{{ $j->id }}" {{ old('jadwal_id') == $j->id ? 'selected' : '' }}>
                            Lapangan {{ $j->nomor_lapangan }}: {{ $j->jam_mulai }} - {{ $j->jam_selesai }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex justify-between items-center pt-2">
                <a href="{{ route('pesanan.index') }}" class="text-indigo-500 text-sm hover:underline transition">← Kembali</a>
                <button type="submit"
                    class="px-6 py-2 bg-gradient-to-r from-indigo-500 to-purple-500 text-white font-bold rounded-lg shadow hover:scale-105 hover:bg-indigo-700 transition duration-200">
                    Pesan Lapangan
                </button>
            </div>
        </form>
    </div>
</body>
</html>