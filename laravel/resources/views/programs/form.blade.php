<!DOCTYPE>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 text-gray-800">
<main class="mx-auto max-w-3xl px-4 py-10">
    <h1 class="mb-6 text-3xl font-bold">{{ $title }}</h1>
    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-100 px-4 py-3 text-red-800">
            <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 gap-4 rounded-xl bg-white p-6 shadow sm:grid-cols-2">
        @csrf
        @if ($method !== 'POST') @method($method) @endif
        <label>Nama Program<input name="nama" value="{{ old('nama', $program->nama ?? '') }}" class="mt-1 w-full rounded border px-3 py-2" required></label>
        <label>Kategori<input name="kategori" value="{{ old('kategori', $program->kategori ?? '') }}" class="mt-1 w-full rounded border px-3 py-2" required></label>
        <label>Penanggung Jawab<input name="penanggung_jawab" value="{{ old('penanggung_jawab', $program->penanggung_jawab ?? '') }}" class="mt-1 w-full rounded border px-3 py-2" required></label>
        <label>Status
            <select name="status" class="mt-1 w-full rounded border px-3 py-2" required>
                @foreach (['Akan Datang', 'Berlangsung', 'Selesai'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $program->status ?? 'Akan Datang') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </label>
        <label>Tanggal Mulai<input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', isset($program) ? $program->tanggal_mulai->format('Y-m-d') : '') }}" class="mt-1 w-full rounded border px-3 py-2" required></label>
        <label>Target Selesai<input type="date" name="target_selesai" value="{{ old('target_selesai', isset($program) ? $program->target_selesai->format('Y-m-d') : '') }}" class="mt-1 w-full rounded border px-3 py-2" required></label>
        <label>Progress (%)<input type="number" name="progress" min="0" max="100" value="{{ old('progress', $program->progress ?? 0) }}" class="mt-1 w-full rounded border px-3 py-2" required></label>
        <label class="sm:col-span-2">Deskripsi<textarea name="deskripsi" rows="4" class="mt-1 w-full rounded border px-3 py-2" required>{{ old('deskripsi', $program->deskripsi ?? '') }}</textarea></label>
        <label class="sm:col-span-2">Foto Program
            <input type="file" name="image" accept="image/*" class="mt-1 block w-full rounded border px-3 py-2" @required($program === null)>
            @if ($program?->image)
                <img src="{{ asset('storage/' . $program->image) }}" alt="Foto {{ $program->nama }}" class="mt-3 h-32 w-48 rounded-lg object-cover">
                <span class="mt-1 block text-sm text-gray-500">Pilih foto baru jika ingin mengganti foto saat ini.</span>
            @else
                <span class="mt-1 block text-sm text-gray-500">Wajib diisi saat menambahkan program. Maksimal 2 MB.</span>
            @endif
        </label>
        <div class="sm:col-span-2">
            <button type="submit" class="rounded-lg bg-red-700 px-4 py-2 font-semibold text-white">Simpan</button>
            <a href="{{ route('programs.index') }}" class="ml-3 text-gray-600">Batal</a>
        </div>
    </form>
</main>
</body>
</html>
