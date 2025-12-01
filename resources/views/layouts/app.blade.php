<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BantuKita')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1E40AF',
                        secondary: '#3B82F6',
                        accent: '#60A5FA',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-xl">B</span>
                    </div>
                    <span class="text-2xl font-bold text-primary">BantuKita</span>
                </a>

                <!-- Navigation -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-primary transition">Beranda</a>
                    <a href="{{ route('campaigns.index') }}" class="text-gray-700 hover:text-primary transition">Kampanye</a>
                    <a href="{{ route('blockchain.index') }}" class="text-gray-700 hover:text-primary transition">🔗 Blockchain</a>
                </div>

                <!-- Button -->
                <a href="{{ route('campaigns.index') }}" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-900">
                    Donasi
                </a>
            </div>
        </div>
    </nav>

    <main>@yield('content')</main>

    <footer class="bg-gray-900 text-white mt-20 py-12">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2025 BantuKita. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
