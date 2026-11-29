<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Tailwind Test</title>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center">

    <div class="bg-white p-10 rounded-2xl shadow-xl text-center">
        <h1 class="text-3xl font-bold text-blue-600">
            PinjamRuang
        </h1>

        <p class="mt-3 text-slate-500">
            Tailwind CSS berhasil diintegrasikan!!!
        </p>

        <button class="mt-6 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            Test Button
        </button>
    </div>

</body>
</html>
