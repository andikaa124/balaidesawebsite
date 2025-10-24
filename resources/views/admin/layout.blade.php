<!DOCTYPE html>
<html lang="id">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin Panel | {{ config('app.name', 'Desa App') }}</title>
   @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

   <div class="flex min-h-screen">
         <aside class="w-64 bg-blue-800 text-white flex flex-col">
       <div class="p-4 text-center text-2xl font-bold border-b border-blue-700">
         🏡 Admin Panel
      </div>

      <nav class="flex-1 p-4 space-y-2">
         <a href="{{ route('dashboard') }}" class="block py-2 px-3 rounded hover:bg-blue-700">🏠 Dashboard</a>
        <a href="{{ route('admin.perangkat.index') }}" class="block py-2 px-3 rounded hover:bg-blue-700">⚙️ Data Perangkat</a>
         
                        <a href="{{ route('admin.penduduk.index') }}" class="block py-2 px-3 rounded hover:bg-blue-700">👨‍👩‍👧‍👦 Data Penduduk</a>
        
         <a href="{{ route('admin.struktur.index') }}" class="block py-2 px-3 rounded hover:bg-blue-700">👥 Struktur Organisasi</a>
       </nav>

       <div class="p-4 border-t border-blue-700">
         <form method="POST" action="{{ route('logout') }}">
             @csrf
           <button type="submit" class="w-full bg-red-600 hover:bg-red-700 py-2 rounded text-white">Keluar</button>
         </form>
        </div>
     </aside>

         <main class="flex-1 p-6">
            <header class="bg-white shadow p-4 rounded mb-6 flex justify-between items-center">
        <h1 class="text-xl font-semibold">Selamat datang, {{ Auth::user()->name ?? 'Admin' }} 👋</h1>
       <span class="text-sm text-gray-500">{{ now()->translatedFormat('d F Y') }}</span>
       </header>

           <div class="bg-white p-6 rounded shadow">
         @yield('content')
       </div>
     </main>
   </div>

</body>
</html>