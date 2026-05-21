<!DOCTYPE html>
<html lang="id">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>{{ $title ?? 'Payroll App' }}</title>
   <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
  
   @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-green-50 font-sans antialiased">


   <div class="flex min-h-screen">


       {{-- ===== SIDEBAR ===== --}}
       <aside class="w-64 bg-green-800 shadow-xl flex flex-col">
        {{-- Logo --}}
        <div class="h-16 flex items-center justify-center gap-2 border-b border-yellow-300/20">

            <i class="ri-wallet-fill text-2xl text-yellow-300"></i>

            <span class="text-xl font-bold text-yellow-300">
                PAYDAY
            </span>

        </div>

           {{-- Menu --}}
           <nav class="flex-1 px-4 py-6 space-y-1">

               <p class="text-xs font-semibold text-yellow-100 uppercase tracking-wider mb-3">
                   Menu Utama
               </p>

               <a href="{{ route('dashboard') }}"
                  class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition-all duration-300
                         {{ request()->routeIs('dashboard') ? 'bg-yellow-300 text-green-800 shadow-md' : 'text-white hover:bg-green-600 hover:text-yellow-200' }}">
                   Dashboard
               </a>

               <a href="{{ route('karyawan.index') }}"
                  class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition-all duration-300
                         {{ request()->routeIs('karyawan.*') ? 'bg-yellow-300 text-green-800 shadow-md' : 'text-white hover:bg-green-600 hover:text-yellow-200' }}">
                   Data Karyawan
               </a>

               <a href="{{ route('gaji.index') }}"
                  class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition-all duration-300
                         {{ request()->routeIs('gaji.*') ? 'bg-yellow-300 text-green-800 shadow-md' : 'text-white hover:bg-green-600 hover:text-yellow-200' }}">
                   Penggajian
               </a>

           </nav>


           {{-- User Info + Logout --}}
           <div class="border-t border-yellow-300/20 px-4 py-4">

               <div class="flex items-center gap-3 mb-3">

                   <div class="w-9 h-9 rounded-full bg-yellow-300 flex items-center justify-center text-green-800 font-semibold text-sm">
                       {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                   </div>

                   <div class="flex-1 min-w-0">

                       <p class="text-sm font-medium text-white truncate">
                           {{ auth()->user()->name }}
                       </p>

                       <p class="text-xs text-green-100">
                           {{ auth()->user()->role_as == 0 ? 'HRD / Admin' : 'Karyawan' }}
                       </p>

                   </div>

               </div>

               <form method="POST" action="{{ route('logout') }}">
                   @csrf

                   <button type="submit"
                           class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-sm
                                  text-yellow-100 hover:bg-yellow-300 hover:text-green-800
                                  font-medium transition-all duration-300">

                       Logout
                   </button>
               </form>

           </div>


       </aside>
       {{-- ===== END SIDEBAR ===== --}}

       {{-- ===== MAIN CONTENT ===== --}}
       <div class="flex-1 flex flex-col">

           {{-- Topbar --}}
           <header class="h-16 bg-white shadow-sm flex items-center justify-between px-6 border-b border-green-100">

               <h1 class="text-lg font-semibold text-green-700">
                   {{ $title ?? 'Dashboard' }}
               </h1>

               <span class="text-sm text-gray-500">
                   {{ now()->translatedFormat('l, d F Y') }}
               </span>

           </header>

           {{-- Page Content --}}
           <main class="flex-1 p-6 overflow-auto bg-gray-100">
               @yield('content')
           </main>

       </div>
       {{-- ===== END MAIN CONTENT ===== --}}
   </div>


</body>
</html>