<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Data Dosen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center py-10">

    <div class="w-full max-w-6xl bg-white rounded-2xl shadow-lg p-8">
        <h2 class="text-2xl font-bold text-center text-indigo-600 mb-6">
            Manajemen Data Dosen
        </h2>

        <!-- FORM -->
        <form 
            action="{{ isset($dosenEdit) ? route('dosen.update', $dosenEdit->id) : route('dosen.store') }}" 
            method="POST" 
            class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6"
        >
            @csrf
            
            <div>
                <label class="block text-gray-700 font-medium mb-1">NIDN</label>
                <input type="text" name="nidn" value="{{ $dosenEdit->nidn ?? '' }}" 
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-indigo-300" required>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Nama Dosen</label>
                <input type="text" name="nama_dosen" value="{{ $dosenEdit->nama_dosen ?? '' }}" 
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-indigo-300" required>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Tempat Lahir</label>
                <input type="text" name="tmp_lahir" value="{{ $dosenEdit->tmp_lahir ?? '' }}" 
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-indigo-300" required>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" value="{{ $dosenEdit->tgl_lahir ?? '' }}" 
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-indigo-300" required>
            </div>

            <div class="md:col-span-2 flex items-center justify-between mt-3">
                <button type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg shadow transition-all duration-200">
                    {{ isset($dosenEdit) ? 'Update Data' : 'Tambah Data' }}
                </button>

                @if(isset($dosenEdit))
                    <a href="{{ route('dosen.index') }}" 
                       class="text-gray-600 hover:text-gray-900 underline">
                        Batal Edit
                    </a>
                @endif
            </div>
        </form>

        <!-- TABEL -->
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 rounded-lg shadow-sm">
                <thead class="bg-indigo-600 text-white">
                    <tr>
                        <th class="px-4 py-2 text-left">NIDN</th>
                        <th class="px-4 py-2 text-left">Nama Dosen</th>
                        <th class="px-4 py-2 text-left">Tempat Lahir</th>
                        <th class="px-4 py-2 text-left">Tanggal Lahir</th>
                        <th class="px-4 py-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($dosen as $d)
                    <tr class="hover:bg-indigo-50 transition">
                        <td class="px-4 py-2">{{ $d->nidn }}</td>
                        <td class="px-4 py-2">{{ $d->nama_dosen }}</td>
                        <td class="px-4 py-2">{{ $d->tmp_lahir }}</td>
                        <td class="px-4 py-2">{{ $d->tgl_lahir }}</td>

                        <td class="px-4 py-2 text-center space-x-2">
                            <a href="{{ route('dosen.edit', $d->id) }}" 
                               class="text-indigo-600 hover:text-indigo-800 font-medium">Edit</a>

                            <a href="{{ route('dosen.delete', $d->id) }}" 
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
