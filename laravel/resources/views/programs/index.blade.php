<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Program Prioritas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 text-gray-800">
<main class="mx-auto max-w-6xl px-4 py-10">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-3xl font-bold">Program Prioritas</h1>
        <a href="{{ route('programs.create') }}" class="rounded-lg bg-red-700 px-4 py-2 font-semibold text-white">Tambah Program</a>
    </div>

    @if (session('success'))
        <p class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-green-800">{{ session('success') }}</p>
    @endif

    <div class="overflow-x-auto rounded-xl bg-white shadow">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3">Foto</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Penanggung Jawab</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Progress</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($programs as $program)
                    <tr>
                        <td class="px-4 py-3">
                            @if ($program->image)
                                <img src="{{ asset('storage/' . $program->image) }}" alt="Foto {{ $program->nama }}" class="h-14 w-20 rounded object-cover">
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-semibold">{{ $program->nama }}</td>
                        <td class="px-4 py-3">{{ $program->kategori }}</td>
                        <td class="px-4 py-3">{{ $program->penanggung_jawab }}</td>
                        <td class="px-4 py-3">{{ $program->status }}</td>
                        <td class="px-4 py-3">{{ $program->progress }}%</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('programs.show', $program) }}" class="mr-2 text-blue-700">Lihat</a>
                            <a href="{{ route('programs.edit', $program) }}" class="mr-2 text-yellow-700">Edit</a>
                            <form action="{{ route('programs.destroy', $program) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-700" onclick="return confirm('Hapus program ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">Belum ada program.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $programs->links() }}</div>
</main>
</body>
</html>
