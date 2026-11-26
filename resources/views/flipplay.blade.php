<!doctype html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FlipPlay - Platform Streaming Anime & Baca Komik Terlengkap</title>
  <meta name="description"
    content="FlipPlay adalah platform streaming anime simulcast, K-Drama, manga berlisensi, dan novel terlengkap di Asia.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">
  <link href="{{ asset('css/output.css') }}" rel="stylesheet">
  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
    }
  </style>
</head>

<body class="bg-gray-50 text-gray-900 antialiased">
  <header class="bg-primary text-white px-6 py-4 sticky top-0 z-50 shadow-md">
    <nav class="max-w-7xl mx-auto flex flex-wrap justify-between items-center">
      <a href="{{ url('/') }}" class="flex items-center gap-2 group">
        <span class="bg-white text-primary font-black px-2 py-1 rounded text-xl shadow">FLIP</span>
        <span class="font-extrabold text-2xl tracking-wide group-hover:text-yellow-300 transition-colors">PLAY</span>
      </a>

      <button id="menu-toggle" aria-label="Toggle navigation menu" aria-expanded="false"
        class="sm:hidden p-2 rounded-lg bg-white/10 hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white">
        <svg id="menu-icon-open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
        <svg id="menu-icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>

      <ul id="nav-menu"
        class="hidden sm:flex flex-col sm:flex-row w-full sm:w-auto items-center gap-4 sm:gap-6 mt-4 sm:mt-0 font-medium text-sm">
        <li>
          <a href="{{ url('/') }}" class="hover:text-yellow-300 font-semibold transition-colors py-1 block">Home</a>
        </li>
       
         <li>
          <a href="#vibe-grid" class="hover:text-yellow-300 transition-colors py-1 block">The Vibe Grid</a>
        </li>
        <li>
          <a href="#about" class="hover:text-yellow-300 transition-colors py-1 block">Keunggulan</a>
        </li>
        <li>
          <a href="#katalog" class="hover:text-yellow-300 transition-colors py-1 block">Katalog Lokal</a>
        </li>
        
        <li>
          <a href="#login-section" class="hover:text-yellow-300 transition-colors py-1 block">Masuk</a>
        </li>
      </ul>
    </nav>
  </header>

  <section class="relative min-h-screen overflow-hidden">
    <img src="{{ asset('assets/images/onepiece.jpg') }}" class="absolute inset-0 w-full h-full object-cover" alt="">
    <div class="absolute inset-0 bg-black/5"></div>
    <div class="relative z-10 px-6 sm:px-8 py-24 sm:py-50">
      <h1 class="text-4xl sm:text-6xl font-bold mb-6">
        FLIP PLAY
      </h1>

      <p class="mb-6 max-w-3xl text-sm sm:text-base leading-relaxed">
        Akses ribuan judul anime simulcast resmi Jepang, serial drama Asia terbaik, manga terjemahan berlisensi, hingga
        webtoon berwarna resolusi tinggi. Pengalaman menonton lancar dan membaca nyaman dalam satu ekosistem terpadu.
      </p>

      <button onclick="document.getElementById('vibe-grid').scrollIntoView({ behavior: 'smooth' })"
        class="bg-primary hover:bg-blue-600 text-white font-extrabold border-2 border-black px-6 py-3 rounded-xl shadow-lg transition-all cursor-pointer flex items-center gap-2">
        <span>Mulai Nonton</span>
      </button>

      <div class="flex flex-col sm:flex-row gap-4 py-4">

        <div
          class="flex items-center gap-3 bg-white/75 border border-black rounded-xl px-4 py-3 sm:px-4 sm:py-4 w-full sm:w-auto">
          <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-primary">
            <span class="text-black">▣</span>
          </div>

          <div>
            <p class="text-black font-bold text-lg leading-none">
              10K+
            </p>
            <p class="text-black text-xs mt-1">
              Judul Resmi
            </p>
          </div>
        </div>

        <div
          class="flex items-center gap-3 bg-white/75 border border-black rounded-xl px-4 py-3 sm:px-4 sm:py-4 w-full sm:w-auto">
          <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-primary">
            <span class="text-black">♧</span>
          </div>

          <div>
            <p class="text-black font-bold text-lg leading-none">
              50K+
            </p>
            <p class="text-black text-xs mt-1">
              Pengguna Aktif
            </p>
          </div>
        </div>

        <div
          class="flex items-center gap-3 bg-white/75 border border-black rounded-xl px-4 py-3 sm:px-4 sm:py-4 w-full sm:w-auto">
          <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-primary">
            <span class="text-black">★</span>
          </div>

          <div>
            <p class="text-black font-bold text-lg leading-none">
              4.9 / 5
            </p>
            <p class="text-black text-xs mt-1">
              Rating Pengguna
            </p>
          </div>
        </div>

      </div>
  </section>
  <section id="about" class="px-6 py-10">
    <h2 class="text-2xl font-bold text-center mb-4">
      Mengapa FLIP PLAY
    </h2>

    <p class="text-black text-center leading-relaxed">
      Satu platform tanpa kompromi, dirancang spesial untuk marathon santai atau maraton intens setiap hari tanpa
      gangguan. </p>
  </section>

  <section class="bg-white px-8 py-10">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-white border border-black rounded-xl p-4">
        <div class="w-8 h-8 flex items-center justify-center rounded-lg bg-primary border border-black mb-2">
          <span class="text-black">▣</span>
        </div>
        <h3 class="text-black font-bold text-sm mb-3">
          Streaming 4K
        </h3>
        <p class="text-black text-[12px] leading-relaxed">
          Tonton jernih 4K HDR dengan bitrate tinggi, audio Dolby Atmos
          yang menggelegar, serta dual subtitle resmi Bahasa Indonesia.
        </p>
        <div class="border-t border-black my-4"></div>
        <p class="text-black text-[9px]">
          ✦ Audio Dolby Atmos Imersif
        </p>
      </div>
      <div class="bg-white border border-black rounded-xl p-4">
        <div class="w-8 h-8 flex items-center justify-center rounded-lg bg-primary border border-black mb-2">
          <span class="text-black">▣</span>
        </div>
        <h3 class="text-black font-bold text-sm mb-3">
          Pembaca Digital Cerdas </h3>
        <p class="text-black text-[12px] leading-relaxed">
          Mode scroll vertikal webtoon tanpa jeda atau flip ala manga fisik. Lengkap dengan filter proteksi mata lelah
          dan bookmark otomatis.
        </p>
        <div class="border-t border-black my-4"></div>
        <p class="text-black text-[9px]">
          ✦ Zero Eye-Strain Eye Comfort
        </p>
      </div>
      <div class="bg-white border border-black rounded-xl p-4">
        <div class="w-8 h-8 flex items-center justify-center rounded-lg bg-primary border border-black mb-2">
          <span class="text-black">▣</span>
        </div>
        <h3 class="text-black font-bold text-sm mb-3">
          Sinkronisasi Multi-Device </h3>
        <p class="text-black text-[12px] leading-relaxed">
          Tonton anime di smart TV atau laptop, lalu lanjutkan baca bab
          manga di ponsel saat perjalanan pulang tanpa kehilangan riwayat.
        </p>
        <div class="border-t border-black my-4"></div>
        <p class="text-black text-[9px]">
          ✦ Cloud Progress Tersimpan
        </p>
      </div>
      <div class="bg-white border border-black rounded-xl p-4">
        <div class="w-8 h-8 flex items-center justify-center rounded-lg bg-primary border border-black mb-2">
          <span class="text-black">▣</span>
        </div>
        <h3 class="text-black font-bold text-sm mb-3">
          Mood Match
        </h3>
        <p class="text-black text-[12px] leading-relaxed">
          Algoritma pintar yang membaca preferensi genre dan mood harianmu untuk menyajikan rekomendasi judul yang 99%
          pas dengan seleramu.
        </p>
        <div class="border-t border-black my-4"></div>
        <p class="text-black text-[9px]">
          ✦ Rekomendasi Akurasi 98.7%
        </p>
      </div>
    </div>
  </section>

  <section id="vibe-grid" class="relative py-16 px-4 sm:px-6 lg:px-8 bg-gray-100 border-t border-b border-gray-200">
    <div class="max-w-7xl mx-auto">

      <div class="text-center max-w-2xl mx-auto mb-8">
        <span
          class="inline-block bg-primary text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-2">
          Public REST API
        </span>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">
          The Vibe Grid
        </h2>
      
      </div>

      <div class="bg-white border border-gray-200 rounded-2xl p-5 sm:p-6 shadow-sm mb-8">

        <div class="mb-5">
          <label for="vibe-search-input" class="block text-xs font-bold uppercase text-gray-700 mb-2">
            Unified Search:
          </label>
          <div class="relative">
            <input type="text" id="vibe-search-input"
              placeholder="Mau nonton apa "
              class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
          </div>
        </div>

        <div
          class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pt-4 border-t border-gray-100">
          <div class="flex flex-wrap items-center gap-2">
            <span class="text-xs font-bold text-gray-600 mr-1">Pilih genre:</span>
            <button type="button" data-aura="all"
              class="aura-btn bg-primary text-white text-xs font-bold px-3.5 py-2 rounded-xl transition-all cursor-pointer shadow-sm">
              Semua
            </button>
            <button type="button" data-aura="High Energy"
              class="aura-btn bg-white hover:bg-gray-100 text-gray-700 text-xs font-bold px-3.5 py-2 rounded-xl border border-gray-200 transition-all cursor-pointer">
               High Energy
            </button>
            <button type="button" data-aura="Melancholy"
              class="aura-btn bg-white hover:bg-gray-100 text-gray-700 text-xs font-bold px-3.5 py-2 rounded-xl border border-gray-200 transition-all cursor-pointer">
               Melancholy
            </button>
            <button type="button" data-aura="Binge Mode"
              class="aura-btn bg-white hover:bg-gray-100 text-gray-700 text-xs font-bold px-3.5 py-2 rounded-xl border border-gray-200 transition-all cursor-pointer">
               Binge Mode
            </button>
          </div>

        </div>

      </div>

      <div class="flex items-center justify-between text-xs text-gray-500 mb-6 px-1">
        <p id="vibe-count-display" class="font-bold text-gray-700">Memuat data...</p>
      </div>

  
      <div id="vibe-loading-state" class="py-16 text-center">
        <div
          class="inline-flex flex-col items-center justify-center p-8 bg-white border border-gray-200 rounded-2xl shadow-sm max-w-sm mx-auto">
          <div class="w-12 h-12 border-4 border-primary/20 border-t-primary rounded-full animate-spin mb-3"></div>
          <p class="text-sm font-bold text-gray-800">Loading </p>
        </div>
      </div>

      <div id="vibe-error-state" class="hidden py-12">
        <div class="bg-red-50 border border-red-300 rounded-2xl p-6 sm:p-8 max-w-md mx-auto text-center shadow-md">
          <div class="text-3xl mb-2">⚠️</div>
          <h3 class="text-lg font-bold text-red-800 mb-1">Pengambilan Data Gagal!</h3>
          <p id="vibe-error-message" class="text-xs text-red-700 mb-4 font-mono bg-red-100/70 p-2 rounded">
            Terjadi kesalahan jaringan saat mengambil data.
          </p>
          <button type="button" id="vibe-btn-retry"
            class="bg-red-600 hover:bg-red-700 text-white font-bold text-xs px-5 py-2.5 rounded-xl transition-all cursor-pointer shadow">
            Coba Lagi
          </button>
        </div>
      </div>

      <div id="vibe-cards-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    

    </div>
  </section>

  <section id="katalog" class="bg-gray-50 px-8 py-10 text-black">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-8">
      <div>
        <span class="inline-block bg-primary text-black text-[14px] font-bold px-3 py-1 rounded-full mb-2">
          KATALOG
        </span>
        <h2 class="text-3xl md:text-4xl font-bold">
          Jelajahi dunia ceritamu
        </h2>

        <P class="text-black text-[12px] leading-relaxed max-w-md mt-2">
          Dari medan tempur shonen epik hingga romansa Seoul yang manis, ribuan cerita menunggumu.
        </P>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="relative h-[270px] rounded-xl overflow-hidden border border-[#292929] group">
        <img src="{{ asset('assets/images/op.png') }}" class="absolute inset-0 w-full h-full object-cover" alt="Anime">
        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-transparent"></div>
        <div class="absolute inset-0 p-4 flex flex-col justify-end">

          <span class="self-start bg-blue-400 text-bl text-[8px] font-bold px-2 py-1 rounded-full mb-2">
            3,200+ Seri
          </span>

          <h3 class="text-white text-xl font-bold mb-1">
            Anime
          </h3>

          <p class="text-gray-300 text-[9px] leading-relaxed mb-4">
            Shonen, Isekai, Romance, Mecha &
            simulcast Jepang update tiap minggu...
          </p>

          <div class="flex items-center justify-between">

            <a href="#" class="text-white text-[9px] font-medium">
              Jelajahi Anime →
            </a>

            <button class="w-7 h-7 rounded-2xl bg-[#222]/90 border border-[#444] flex items-center justify-center">
              <span class="text-white text-[10px]">Play</span>
            </button>

          </div>

        </div>

      </div>


      <div class="relative h-[270px] rounded-xl overflow-hidden border border-[#292929]">

        <img src="{{ asset('assets/images/kdrama.jpg') }}" class="absolute inset-0 w-full h-full object-cover" alt="K-Drama">

        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-transparent"></div>

        <div class="absolute inset-0 p-4 flex flex-col justify-end">

          <span class="self-start bg-blue-400 text-black text-[8px] font-bold px-2 py-1 rounded-full mb-2">
            1,800+ Judul
          </span>

          <h3 class="text-white text-xl font-bold mb-1">
            K-Drama & Asian Series
          </h3>

          <p class="text-gray-300 text-[9px] leading-relaxed mb-4">
            Romance manis, Thriller menegangkan,
            hingga drama fantasi blockbuster dengan...
          </p>

          <div class="flex items-center justify-between">

            <a href="#" class="text-white text-[9px]">
              Tonton Drama →
            </a>

            <button class="w-7 h-7 rounded-full bg-[#222]/90 border border-[#444] flex items-center justify-center">
              <span class="text-white text-[10px]">play</span>
            </button>

          </div>

        </div>

      </div>


      <div class="relative h-[270px] rounded-xl overflow-hidden border border-[#292929]">

        <img src="{{ asset('assets/images/manga.jpg') }}" class="absolute inset-0 w-full h-full object-cover" alt="Manga">

        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-transparent"></div>

        <div class="absolute inset-0 p-4 flex flex-col justify-end">

          <span class="self-start bg-blue-400 text-black text-[8px] font-bold px-2 py-1 rounded-full mb-2">
            4,500+ Komik
          </span>

          <h3 class="text-xl text-white font-bold mb-1">
            Manga & Manhwa
          </h3>

          <p class="text-gray-300 text-[9px] leading-relaxed mb-4">
            Full-color webtoon asli kantor &
            manga legendaris resolusi tinggi.
          </p>

          <div class="flex items-center justify-between">

            <a href="#" class="text-white text-[9px]">
              Baca Komik →
            </a>

            <button class="w-7 h-7 rounded-full bg-[#222]/90 border border-[#444] flex items-center justify-center">
              <span class="text-white text-[10px]">play</span>
            </button>

          </div>

        </div>

      </div>


      <div class="relative h-[270px] rounded-xl overflow-hidden border border-[#292929]">

        <img src="{{ asset('assets/images/no.jpg') }}" class="absolute inset-0 w-full h-full object-cover" alt="Light Novel">

        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-transparent"></div>

        <div class="absolute inset-0 p-4 flex flex-col justify-end">

          <span class="self-start bg-blue-400 text-black text-[8px] font-bold px-2 py-1 rounded-full mb-2">
            1,200+ Volume
          </span>

          <h3 class="text-xl text-white font-bold mb-1">
            Light Novel
          </h3>

          <p class="text-gray-300 text-[9px] leading-relaxed mb-4">
            Terjemahan resmi & rilisan eksklusif
            volume baru penuh ilustrasi menawan.
          </p>

          <div class="flex items-center justify-between">

            <a href="#" class="text-white text-[9px]">
              Buka Novel →
            </a>

            <button class="w-7 h-7 rounded-full bg-[#222]/90 border border-[#444] flex items-center justify-center">
              <span class="text-white text-[10px]">play
              </span>
            </button>

          </div>

        </div>

      </div>

    </div>
    </div>

  </section>


  <section id="login-section" class="px-6 py-16 bg-gray-100">
    <div class="max-w-md mx-auto">
      <div class="text-center mb-6">
        <span
          class="inline-block bg-primary/10 text-primary text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-2">
          Akses Akun
        </span>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900">
          Masuk ke FlipPlay
        </h2>
        <p class="text-xs sm:text-sm text-gray-600 mt-1">
          Lanjutkan maraton anime dan baca komik favoritmu sekarang
        </p>
      </div>

      <div id="form-success-alert"
        class="hidden mb-4 p-4 bg-green-50 border border-green-300 text-green-900 rounded-xl shadow-sm transition-all animate-fadeIn">
      </div>

      <form id="login-form" novalidate class="bg-white p-6 sm:p-8 rounded-2xl shadow-xl border border-gray-200">
        <div class="mb-5">
          <label for="input-nama" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
            Nama / Username <span class="text-red-500">*</span>
          </label>
          <div class="relative">
            <input type="text" id="input-nama" name="nama" placeholder="Contoh: MonkeyDLuffy"
              class="w-full px-4 py-2.5 text-sm rounded-lg border border-gray-300 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all">
          </div>
          <p id="error-nama" class="hidden text-xs text-red-600 font-semibold mt-1.5 flex items-center gap-1"></p>
          <p class="text-[11px] text-gray-400 mt-1">Minimal 3 karakter (huruf, angka, spasi).</p>
        </div>

        <div class="mb-6">
          <label for="input-password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
            Password <span class="text-red-500">*</span>
          </label>
          <div class="relative">
            <input type="password" id="input-password" name="password" placeholder="••••••••"
              class="w-full px-4 py-2.5 text-sm rounded-lg border border-gray-300 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all">
          </div>
          <p id="error-password" class="hidden text-xs text-red-600 font-semibold mt-1.5 flex items-center gap-1"></p>
          <p class="text-[11px] text-gray-400 mt-1">Minimal 6 karakter rahasia.</p>
        </div>

        <button type="submit" id="btn-submit"
          class="w-full bg-primary hover:bg-blue-600 active:scale-[0.99] text-white font-bold py-3 px-4 rounded-xl shadow-lg shadow-blue-500/25 transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer">
          <span>Masuk Sekarang</span>
          <span>→</span>
        </button>

        <div class="mt-4 text-center">
          <p class="text-xs text-gray-500">
            Belum punya akun? <a href="#" class="text-primary font-bold hover:underline">Daftar Akun Baru</a>
          </p>
        </div>
      </form>
    </div>
  </section>

  <footer class="bg-[#0a0a0a] text-white pt-16 pb-6 px-8 border-t border-white/10">
    <div class="max-w-7xl mx-auto">

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">

        <div>
          <h2 class="text-2xl font-bold mb-3">
            <span class="bg-primary text-black px-2 py-0.5 rounded">FLIP</span>
            <span class="text-white ml-1">PLAY</span>
          </h2>
          <p class="text-gray-400 text-sm leading-relaxed mb-5">
            Platform streaming anime, K-Drama, manga, dan light novel terbesar di Asia. Nikmati ribuan judul resmi dalam
            satu ekosistem.
          </p>

        </div>

        <div>
          <h3 class="text-sm font-bold text-white mb-4 tracking-widest uppercase">
            Konten
          </h3>

          <ul class="space-y-2 text-sm text-gray-400">
            <li><span>Anime Simulcast</span></li>
            <li><span>K-Drama & Asian Series</span></li>
            <li><span>Manga & Manhwa</span></li>
            <li><span>Light Novel</span></li>
            <li><span>Webtoon Berwarna</span></li>
            <li><span>Rilis Terbaru</span></li>
          </ul>
        </div>

        <div>

          <h3 class="text-sm font-bold text-white mb-4 tracking-widest uppercase"> Perusahaan
          </h3>

          <ul class="space-y-2 text-sm text-gray-400">
            <li><span>Tentang Kami</span></li>
            <li><span>Karir</span></li>
            <li><span>Blog Resmi</span></li>
            <li><span>Hubungi Kami</span></li>
            <li><span>Program Afiliasi</span></li>
          </ul>
        </div>



      </div>

      <div class="border-t border-white/10 mb-6"></div>

      <div class="flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-gray-500">
        <p> © 2026 <span class="text-gray-300 font-semibold">FlipPlay</span>.
          Seluruh hak cipta dilindungi.
        </p>

        <div class="flex gap-5">
          <span>Kebijakan Privasi</span>
          <span>Syarat & Ketentuan</span>
          <span>Cookie</span>
        </div>
      </div>
    </div>
  </footer>

  <script src="{{ asset('js/main.js') }}"></script>
  <script src="{{ asset('js/vibe-grid.js') }}"></script>
</body>

</html>
