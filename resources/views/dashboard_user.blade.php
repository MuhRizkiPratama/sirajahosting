<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('logo.png') }}" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>User Dashboard - SiRajaHosting</title>
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-[#002455] fixed w-full z-20 top-0 start-0 shadow-lg">
        <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
            <a href="{{ route('index') }}" class="flex items-center space-x-3 rtl:space-x-reverse">
                <img src="{{ asset('logo.png') }}" class="h-10" alt="SiRajaHosting Logo" />
                <span class="self-center text-xl text-white font-semibold whitespace-nowrap">SiRajaHosting</span>
            </a>
            <div class="flex items-center gap-4">
                <span class="text-white text-sm">User Dashboard</span>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="text-white bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg text-sm font-medium">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-20 px-4 md:px-8 mt-10">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Dashboard User</h1>
                <p class="text-gray-600">Kelola paket hosting dan layanan Anda</p>
            </div>

            <!-- User Info Card -->
            <div class="bg-white rounded-lg shadow p-6 mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-2">Selamat Datang, {{ auth()->user()->nama_lengkap }}!</h2>
                        <p class="text-gray-600">Email: <span class="font-medium">{{ auth()->user()->email }}</span></p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Member sejak</p>
                        <p class="text-lg font-semibold text-gray-800">{{ auth()->user()->created_at->format('d M Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
</body>
</html>
