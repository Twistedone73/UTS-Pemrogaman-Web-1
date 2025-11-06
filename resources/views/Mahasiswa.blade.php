<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Data Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center py-10">

    <div class="w-full max-w-5xl bg-white rounded-2xl shadow-lg p-8">
        <h2 class="text-2xl font-bold text-center text-blue-600 mb-6">
            Manajemen Data Mahasiswa
        </h2>

        <!-- FORM -->
        <form 
            action="{{ isset($mhs) ? route('mahasiswa.update', $mhs->id) : route('mahasiswa.store') }}" 
            method="POST" 
            class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6"
        >
            @csrf
            <div>
                <label class="block text-gray-700 font-medium mb-1">NIM</label>
                <input type="text" name="nim" value="{{ $mhs->nim ?? '' }}" 
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300" required>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Nama Mahasiswa</label>
                <input type="text" name="nama_mhs" value="{{ $mhs->nama_mhs ?? '' }}" 
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300" required>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Tempat Lahir</label>
                <input type="text" name="tmp_lahir" value="{{ $mhs->tmp_lahir ?? '' }}" 
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" value="{{ $mhs->tgl_lahir ?? '' }}" 
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300">
            </div>

            <div class="md:col-span-2">
                <label class="block text-gray-700 font-medium mb-1">Alamat</label>
                <input type="text" name="alamat" value="{{ $mhs->alamat ?? '' }}" 
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300">
            </div>

            <div class="md:col-span-2 flex items-center justify-between mt-3">
                <button type="submit" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow transition-all duration-200">
                    {{ isset($mhs) ? 'Update Data' : 'Tambah Data' }}
                </button>

                @if(isset($mhs))
                    <a href="{{ route('mahasiswa.index') }}" 
                       class="text-gray-600 hover:text-gray-900 underline">
                        Batal Edit
                    </a>
                @endif
            </div>
        </form>

        <!-- TABEL -->
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 rounded-lg shadow-sm">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="px-4 py-2 text-left">NIM</th>
                        <th class="px-4 py-2 text-left">Nama</th>
                        <th class="px-4 py-2 text-left">Tempat Lahir</th>
                        <th class="px-4 py-2 text-left">Tanggal Lahir</th>
                        <th class="px-4 py-2 text-left">Alamat</th>
                        <th class="px-4 py-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($mahasiswa as $m)
                    <tr class="hover:bg-blue-50 transition">
                        <td class="px-4 py-2">{{ $m->nim }}</td>
                        <td class="px-4 py-2">{{ $m->nama_mhs }}</td>
                        <td class="px-4 py-2">{{ $m->tmp_lahir }}</td>
                        <td class="px-4 py-2">{{ $m->tgl_lahir }}</td>
                        <td class="px-4 py-2">{{ $m->alamat }}</td>
                        <td class="px-4 py-2 text-center space-x-2">
                            <a href="{{ route('mahasiswa.edit', $m->id) }}" 
                               class="text-blue-600 hover:text-blue-800 font-medium">Edit</a>
                            <a href="{{ route('mahasiswa.delete', $m->id) }}" 
                               onclick="return confirm('Yakin ingin menghapus data ini?')" 
                               class="text-red-600 hover:text-red-800 font-medium">Hapus</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
