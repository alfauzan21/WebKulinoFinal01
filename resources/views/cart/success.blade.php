<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success - Kulino House</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@500;700&display=swap"
        rel="stylesheet">
</head>

<body class="bg-[#020617] text-slate-200 antialiased flex h-screen items-center justify-center">
    <div class="text-center">
        <div
            class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-green-500/10 ring-1 ring-green-500/50">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-green-500" viewBox="0 0 20 20"
                fill="currentColor">
                <path fill-rule="evenodd"
                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                    clip-rule="evenodd" />
            </svg>
        </div>
        <h1 class="font-display text-3xl font-bold text-white">Pembayaran Berhasil!</h1>
        <p class="mt-2 text-slate-400">Terima kasih telah berbelanja di Kulino House.</p>
        <p class="mt-1 text-sm text-slate-500">Order ID: #{{ session('order_id') }}</p>

        <a href="{{ route('home') }}"
            class="mt-8 inline-block rounded-xl bg-indigo-600 px-6 py-3 font-semibold text-white transition hover:bg-indigo-500">
            Kembali ke Beranda
        </a>
    </div>
</body>

</html>
