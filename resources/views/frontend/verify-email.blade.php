<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Verifikasi Email | coffith Coffee &amp; Kitchen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Quicksand', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-[#fff8f3] text-[#211b0f] flex items-center justify-center p-6">
    <div class="w-full max-w-lg bg-white rounded-2xl shadow-lg border border-[#e5d8c4] p-8">
        <h1 class="text-2xl font-bold text-[#202a10] mb-2">Verifikasi Email</h1>
        <p class="text-sm text-[#6c5c40] mb-6">
            Kami mengirim tautan verifikasi ke
            <span class="font-semibold">{{ auth()->user()->email }}</span>.
            Buka tautan tersebut untuk memverifikasi akun Anda.
        </p>

        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm px-4 py-3">
                {{ session('success') }}
            </div>
        @endif

        @if (session('info'))
            <div class="mb-4 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-sm px-4 py-3">
                {{ session('info') }}
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" class="mb-4">
            @csrf
            <button type="submit"
                class="w-full rounded-lg bg-[#354024] text-white font-semibold py-3 hover:bg-[#202a10] transition">
                Kirim ulang tautan verifikasi
            </button>
        </form>

        <div class="flex items-center justify-between text-sm">
            <a href="{{ route('frontend.reservation') }}" class="text-[#6c5c40] underline">
                Lanjutkan ke reservasi
            </a>
            <form method="POST" action="{{ route('frontend.logout') }}">
                @csrf
                <button type="submit" class="text-[#6c5c40] underline">Keluar</button>
            </form>
        </div>
    </div>
</body>
</html>
