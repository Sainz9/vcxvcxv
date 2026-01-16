<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-900 text-white font-sans">

    <div class="flex h-screen">
        <aside class="w-64 bg-gray-800 border-r border-gray-700">
            <div class="p-6 text-xl font-bold text-yellow-500">ADMIN PANEL</div>
            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}" class="block px-6 py-3 bg-gray-700 border-l-4 border-yellow-500 text-white">
                    <i class="fas fa-film mr-2"></i> Кинонууд
                </a>
                <a href="{{ route('home') }}" target="_blank" class="block px-6 py-3 text-gray-400 hover:text-white hover:bg-gray-700">
                    <i class="fas fa-external-link-alt mr-2"></i> Сайт руу очих
                </a>
            </nav>
        </aside>

        <main class="flex-1 p-8 overflow-y-auto">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-2xl font-bold">Кино жагсаалт</h1>
                <a href="{{ route('admin.create') }}" class="bg-yellow-500 hover:bg-yellow-400 text-black font-bold px-4 py-2 rounded shadow-lg transition">
                    <i class="fas fa-plus mr-1"></i> Кино нэмэх
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-500/20 text-green-400 p-4 rounded mb-6 border border-green-500/50">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-gray-800 rounded-lg overflow-hidden border border-gray-700 shadow-xl">
                <table class="w-full text-left">
                    <thead class="bg-gray-700 text-gray-400 uppercase text-xs">
                        <tr>
                            <th class="p-4">ID</th>
                            <th class="p-4">Зураг</th>
                            <th class="p-4">Нэр</th>
                            <th class="p-4">Он / Төрөл</th>
                            <th class="p-4">Үйлдэл</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700 text-sm">
                        @foreach($movies as $movie)
                        <tr class="hover:bg-gray-700/50 transition">
                            <td class="p-4 text-gray-500">#{{ $movie->id }}</td>
                            <td class="p-4">
                                <img src="{{ $movie->poster }}" class="w-10 h-14 object-cover rounded bg-black">
                            </td>
                            <td class="p-4 font-bold">{{ $movie->title }}</td>
                            <td class="p-4 text-gray-400">
                                {{ $movie->year }} <br> 
                                <span class="text-xs border border-gray-600 px-1 rounded">{{ $movie->quality }}</span>
                            </td>
                            <td class="p-4">
                                <form action="{{ route('admin.destroy', $movie->id) }}" method="POST" onsubmit="return confirm('Энэ киног устгах уу?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-400 hover:text-red-300 hover:bg-red-400/10 p-2 rounded transition">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>