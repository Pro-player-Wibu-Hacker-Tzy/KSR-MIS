<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Program</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 text-gray-800">
<main class="mx-auto max-w-3xl px-4 py-10">
    <article class="rounded-xl bg-white p-6 shadow">
        <h1 class="mb-4 text-3xl font-bold">{{ $program->nama }}</h1>
        @if ($program->image)
            <img src="{{ asset('storage/' . $program->image) }}" alt="Foto {{ $program->nama }}" class="mb-5 max-h-96 w-full rounded-lg object-cover">
        @endif
        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><dt class="text-sm text-gray-500">Kategori</dt><dd>{{ $program->kategori }}</dd></div>
            <div><dt class="text-sm text-gray-500">Penanggung Jawab</dt><dd>{{ $program->penanggung_jawab }}</dd></div>
            <div><dt class="text-sm text-gray-500">Tanggal Mulai</dt><dd>{{ $program->tanggal_mulai->format('d-m-Y') }}</dd></div>
            <div><dt class="text-sm text-gray-500">Target Selesai</dt><dd>{{ $program->target_selesai->format('d-m-Y') }}</dd></div>
            <div><dt class="text-sm text-gray-500">Status</dt><dd>{{ $program->status }}</dd></div>
            <div><dt class="text-sm text-gray-500">Progress</dt><dd>{{ $program->progress }}%</dd></div>
        </dl>
        <p class="mt-5 border-t pt-4">{{ $program->deskripsi }}</p>
        <a href="{{ route('programs.index') }}" class="mt-6 inline-block text-red-700">Kembali</a>
    </article>
</main>
</body>
</html>
