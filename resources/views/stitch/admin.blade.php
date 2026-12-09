<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Admin — Sawa&#39;s Digital Library</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script><script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'pop-pink': '#FF4785',
        'on-pop-pink': '#282828',
        'pop-yellow': '#FFD600',
        'on-pop-yellow': '#1E1B2E',
        'pop-blue': '#0099FF',
        'on-pop-blue': '#2E2E2E',
        'pop-green': '#00C46B',
        'on-pop-green': '#3F3F3F',
        'pop-coral': '#FF5757',
        'on-pop-coral': '#2B2B2B',
        'pop-purple': '#8B5CF6',
        'on-pop-purple': '#0F0F0F',
        'light-primary': '#1E1B2E',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#35304D',
        'light-on-primary-container': '#FFFFFF',
        'light-secondary': '#D91B60',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#FFE0EC',
        'light-on-secondary-container': '#7A0933',
        'light-tertiary': '#006BB3',
        'light-on-tertiary': '#FFFFFF',
        'light-tertiary-container': '#DFF2FF',
        'light-on-tertiary-container': '#003D66',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6',
        'light-on-error-container': '#93000A',
        'light-background': '#FFFFFF',
        'light-on-background': '#1E1B2E',
        'light-surface': '#FFFFFF',
        'light-surface-dim': '#F2F4F8',
        'light-surface-bright': '#FFFFFF',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F7F8FC',
        'light-surface-container': '#EFF1F7',
        'light-surface-container-high': '#E5E8F0',
        'light-surface-container-highest': '#DCE0EA',
        'light-on-surface': '#1E1B2E',
        'light-surface-variant': '#FFF3C4',
        'light-on-surface-variant': '#4A465C',
        'light-outline': '#78738C',
        'light-outline-variant': '#D5D9E6',
        'dark-primary': '#FFFFFF',
        'dark-on-primary': '#1E1B2E',
        'dark-surface': '#1E1B2E',
        'dark-on-surface': '#FFFFFF',
      },
      borderRadius: {
        'sm': '6px',
        'DEFAULT': '12px',
        'md': '16px',
        'lg': '20px',
        'xl': '24px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '48px',
        'page-margin': '32px',
      },
      fontFamily: {
        'display': ['"Boogaloo"', 'sans-serif'],
        'headline': ['"Boogaloo"', 'sans-serif'],
        'title': ['"Capriola"', 'sans-serif'],
        'body': ['"Capriola"', 'sans-serif'],
        'label': ['"Capriola"', 'sans-serif'],
        'mono': ['"Sometype Mono"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['64px', { lineHeight: '72px', letterSpacing: '0.5px', fontWeight: '400' }],
        'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '0.25px', fontWeight: '400' }],
        'headline-lg': ['36px', { lineHeight: '44px', letterSpacing: '0px', fontWeight: '400' }],
        'headline-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '0px', fontWeight: '400' }],
        'headline-md': ['28px', { lineHeight: '34px', letterSpacing: '0px', fontWeight: '400' }],
        'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '400' }],
        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0.1px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0.1px', fontWeight: '400' }],
        'label-lg': ['13px', { lineHeight: '18px', letterSpacing: '0.25px', fontWeight: '400' }],
        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.3px', fontWeight: '400' }],
        'mono-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '400' }],
      },
      transitionDuration: {
        'state-change': '120ms',
        'book-hover': '200ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'book-hover': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'book-hover': 'cubic-bezier(0.2, 0, 0, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  
  <link href="https://fonts.googleapis.com/css2?family=Boogaloo&amp;family=Capriola&amp;family=Sometype+Mono&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
  </style>
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
</head>
<body class="bg-light-background text-light-on-background font-body antialiased selection:bg-pop-yellow selection:text-on-pop-yellow">
  <div class="min-h-[1024px] flex flex-col bg-light-surface" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Vibrant Pop-Sticker Rainbow Strip -->
    <div class="w-full h-3 grid grid-cols-6 shrink-0" aria-hidden="true">
      <div class="bg-pop-pink"></div>
      <div class="bg-pop-yellow"></div>
      <div class="bg-pop-blue"></div>
      <div class="bg-pop-green"></div>
      <div class="bg-pop-coral"></div>
      <div class="bg-pop-purple"></div>
    </div>

    <!-- Top Navigation Bar (Matches SawaDigitalDiaryPop.html) -->
    <header class="w-full bg-light-surface border-b-2 border-light-outline-variant">
      <div class="max-w-6xl mx-auto px-gutter-md md:px-page-margin py-gutter-sm flex flex-wrap items-center justify-between gap-gutter-md">
        <!-- Brand -->
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm">
          <div class="w-11 h-11 rounded-full bg-pop-yellow border-2 border-light-primary flex items-center justify-center shrink-0" aria-hidden="true">
            <svg class="w-7 h-7" viewBox="0 0 28 28" fill="none">
              <rect x="4" y="6" width="10" height="16" rx="2" fill="#FFFFFF" stroke="#1E1B2E" stroke-width="2"></rect>
              <rect x="14" y="6" width="10" height="16" rx="2" fill="#FF4785" stroke="#1E1B2E" stroke-width="2"></rect>
              <circle cx="8.5" cy="13" r="1.3" fill="#1E1B2E"></circle>
              <circle cx="19" cy="13" r="1.3" fill="#1E1B2E"></circle>
              <path d="M7.5 16C8.3 17 9.5 17 10.2 16" stroke="#FF4785" stroke-width="1.6" stroke-linecap="round"></path>
            </svg>
          </div>
          <div class="flex flex-col">
            <span class="font-headline text-headline-md text-light-primary leading-none" data-design-text-token="headline-md">
              Sawa&#39;s Digital Library
            </span>
            <span class="font-label text-label-sm text-light-secondary mt-0.5" data-design-text-token="label-sm">
              Perpustakaan Mini
            </span>
          </div>
        </a>

        <!-- Search Bar di Atas -->
        <div class="flex-1 min-w-[220px] max-w-md">
          <label for="global-search" class="sr-only">Cari buku, anggota, atau transaksi</label>
          <div class="relative flex items-center">
            <svg class="w-5 h-5 absolute left-3.5 pointer-events-none" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <circle cx="10.5" cy="10.5" r="6" fill="#FFFFFF" stroke="#FFD600" stroke-width="3"></circle>
              <line x1="15.5" y1="15.5" x2="20.5" y2="20.5" stroke="#00C46B" stroke-width="3" stroke-linecap="round"></line>
            </svg>
            <input id="global-search" type="search" placeholder="Cari transaksi, kategori, buku, atau anggota..." class="w-full pl-10 pr-4 py-2 rounded-full bg-light-surface-container-low text-light-on-surface placeholder:text-light-outline border-2 border-light-outline-variant focus:border-pop-blue focus:outline-none focus:ring-2 focus:ring-pop-yellow font-body text-body-md">
          </div>
        </div>

        <!-- Nav Buttons + Dipinjam Pill + Active Profile Icon -->
        <div class="flex flex-wrap items-center gap-gutter-sm">
          <nav aria-label="Navigasi utama" class="flex items-center gap-gutter-xs">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-light-primary hover:bg-light-surface-container font-label text-label-lg whitespace-nowrap transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">
              <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <rect x="4" y="4" width="16" height="16" rx="4" fill="#FF4785" stroke="#1E1B2E" stroke-width="1.8"></rect>
                <circle cx="9.5" cy="11" r="1.2" fill="#FFFFFF"></circle>
                <circle cx="14.5" cy="11" r="1.2" fill="#FFFFFF"></circle>
                <path d="M9.5 14.5C10.5 15.8 13.5 15.8 14.5 14.5" stroke="#FFFFFF" stroke-width="1.5" stroke-linecap="round"></path>
              </svg>
              <span>Beranda</span>
            </a>
            <a href="{{ route('books') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-light-primary hover:bg-light-surface-container font-label text-label-lg whitespace-nowrap transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">
              <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="12" cy="7" r="3" fill="#0099FF"></circle>
                <circle cx="17" cy="11" r="3" fill="#0099FF"></circle>
                <circle cx="15" cy="16.5" r="3" fill="#0099FF"></circle>
                <circle cx="9" cy="16.5" r="3" fill="#0099FF"></circle>
                <circle cx="7" cy="11" r="3" fill="#0099FF"></circle>
                <circle cx="12" cy="12" r="3.5" fill="#FFD600"></circle>
              </svg>
              <span>Rak Buku</span>
            </a>
          </nav>

          <a id="profile-icon" href="#profil-admin" aria-current="page" aria-label="Profil Admin Sawa" aria-controls="profile-logout-dialog" aria-expanded="false" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-pop-yellow text-on-pop-yellow border-2 border-light-primary shrink-0">
            <span class="material-symbols-outlined text-title-lg" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">person</span>
          </a>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main id="profil-admin" class="flex-1 w-full max-w-6xl mx-auto px-gutter-md md:px-page-margin py-gutter-lg flex flex-col gap-gutter-lg">

      <!-- 1. Hero Banner + Overlapping Profile Card (Matching Reference Layout) -->
      <section aria-label="Profil Admin Perpustakaan" class="w-full flex flex-col items-center">
        <!-- Wide Rounded Banner -->
        <div class="w-full h-44 md:h-52 rounded-xl border-2 border-light-primary overflow-hidden bg-pop-blue relative">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrCzht0aDYbaXwHvhkS7FD2gtDm0VdSkWdJBNFde9xMciRlXsnrxmsea3uTy6PgXySm2DkfLX1AW1wM-f9KWLw8Ijp9CA6g3sPFr9JaZRjbVDsicG1hq8K9RDVYpoJ5XMdg_eTAK5BdnG5qYsO_LGdjJNi_NX9INmWL9xSb3AjIQSIXetbz38WFye-chwnUtaDE7V9PQEL7h8w4dEOUdXptRRJqAnoh0PJvCQ5_8Inir2BIVSeX30XAOWdph27eAQP8" alt="Ilustrasi perpustakaan mini Sawa&#39;s Digital Library" class="w-full h-full object-cover">
        </div>

        <!-- Overlapping White Profile Card -->
        <div class="w-full max-w-lg -mt-20 relative z-10 rounded-xl bg-light-surface border-2 border-light-primary p-gutter-lg shadow-md flex flex-col items-center text-center gap-gutter-md">
          <!-- Avatar Circle overlapping top of card -->
          <div class="relative -mt-16">
            <div class="w-24 h-24 rounded-full bg-pop-pink border-2 border-light-primary flex items-center justify-center overflow-hidden shadow-sm">
              <svg class="w-14 h-14" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                <circle cx="24" cy="18" r="9" fill="#FFFFFF" stroke="#1E1B2E" stroke-width="2.4"></circle>
                <circle cx="21" cy="17.5" r="1.4" fill="#1E1B2E"></circle>
                <circle cx="27" cy="17.5" r="1.4" fill="#1E1B2E"></circle>
                <path d="M21.5 21C22.8 22.3 25.2 22.3 26.5 21" stroke="#FF4785" stroke-width="1.8" stroke-linecap="round"></path>
                <path d="M10 40C10 32.5 16.3 28 24 28C31.7 28 38 32.5 38 40" fill="#FFD600" stroke="#1E1B2E" stroke-width="2.4" stroke-linecap="round"></path>
              </svg>
            </div>
            <span class="absolute bottom-0 right-0 w-8 h-8 rounded-full bg-pop-yellow text-on-pop-yellow border-2 border-light-primary flex items-center justify-center" aria-hidden="true">
              <span class="material-symbols-outlined text-title-md">photo_camera</span>
            </span>
          </div>

          <!-- Role Pill + Name + Handle -->
          <div class="flex flex-col items-center gap-gutter-xs">
            <span class="inline-flex items-center gap-1 px-3 py-0.5 rounded-full bg-pop-yellow text-on-pop-yellow border-2 border-light-primary font-label text-label-sm" data-design-text-token="label-sm">
              <span class="material-symbols-outlined text-label-lg" aria-hidden="true">verified_user</span>
              <span>Admin Perpustakaan</span>
            </span>
            <h1 class="font-headline text-headline-lg text-light-primary leading-tight" data-design-text-token="headline-lg">
              {{ Auth::user()->name }}
            </h1>
            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
              @sawa_admin • Pengelola Sawa&#39;s Digital Library
            </p>
          </div>

          <!-- Profile Metadata Grid (Email & Username) -->
          <div class="w-full pt-gutter-md border-t-2 border-light-outline-variant grid grid-cols-1 sm:grid-cols-2 gap-gutter-md text-left">
            <div class="flex items-start gap-gutter-sm">
              <span class="material-symbols-outlined text-title-md text-light-tertiary shrink-0 mt-0.5" aria-hidden="true">mail</span>
              <div class="flex flex-col">
                <span class="font-label text-label-sm text-light-outline" data-design-text-token="label-sm">Email</span>
                <span class="font-label text-label-lg text-light-primary" data-design-text-token="label-lg">sawa@perpustakaan.id</span>
              </div>
            </div>
            <div class="flex items-start gap-gutter-sm">
              <span class="material-symbols-outlined text-title-md text-light-tertiary shrink-0 mt-0.5" aria-hidden="true">alternate_email</span>
              <div class="flex flex-col">
                <span class="font-label text-label-sm text-light-outline" data-design-text-token="label-sm">Username</span>
                <span class="font-label text-label-lg text-light-primary" data-design-text-token="label-lg">sawa_admin</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 2. Dashboard Statistik (4 Cards) -->
      <section aria-label="Dashboard Statistik" class="w-full flex flex-col gap-gutter-sm">
        <div class="flex items-center justify-between">
          <h2 class="font-headline text-headline-md text-light-primary" data-design-text-token="headline-md">
            Dashboard Statistik
          </h2>
          <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">
            Ringkasan koleksi &amp; aktivitas peminjaman
          </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-stretch">
          <article class="h-full rounded-xl bg-light-surface border-2 border-light-primary p-gutter-md flex items-center gap-gutter-md">
            <div class="w-12 h-12 rounded-lg bg-pop-blue text-on-pop-blue border-2 border-light-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">menu_book</span>
            </div>
            <div class="flex flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Total Buku</span>
              <span id="stat-total-buku" class="font-headline text-headline-md text-light-primary tabular-nums" data-design-text-token="headline-md">{{ $stats['books'] }} buku</span>
            </div>
          </article>

          <article class="h-full rounded-xl bg-light-surface border-2 border-light-primary p-gutter-md flex items-center gap-gutter-md">
            <div class="w-12 h-12 rounded-lg bg-pop-yellow text-on-pop-yellow border-2 border-light-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">group</span>
            </div>
            <div class="flex flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Total Anggota</span>
              <span id="stat-total-anggota" class="font-headline text-headline-md text-light-primary tabular-nums" data-design-text-token="headline-md">{{ $stats['members'] }} orang</span>
            </div>
          </article>

          <article class="h-full rounded-xl bg-light-surface border-2 border-light-primary p-gutter-md flex items-center gap-gutter-md">
            <div class="w-12 h-12 rounded-lg bg-pop-green text-on-pop-green border-2 border-light-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">auto_stories</span>
            </div>
            <div class="flex flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Sedang Dipinjam</span>
              <span id="stat-sedang-dipinjam" class="font-headline text-headline-md text-light-primary tabular-nums" data-design-text-token="headline-md">{{ $stats['borrowed'] }} buku</span>
            </div>
          </article>

          <article class="h-full rounded-xl bg-light-surface border-2 border-light-primary p-gutter-md flex items-center gap-gutter-md">
            <div class="w-12 h-12 rounded-lg bg-pop-pink text-on-pop-pink border-2 border-light-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">pending_actions</span>
            </div>
            <div class="flex flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Permintaan Peminjaman</span>
              <span id="stat-permintaan" class="font-headline text-headline-md text-light-primary tabular-nums" data-design-text-token="headline-md">{{ $stats['pending'] }} menunggu</span>
            </div>
          </article>
        </div>
      </section>

      <!-- 3. Folder-Style Tabs & Management Panels (Matching Reference) -->
      <section aria-label="Kelola Perpustakaan" class="w-full flex flex-col">
        <!-- Tab Strip -->
        <div class="flex flex-wrap items-end gap-gutter-xs px-gutter-sm" role="tablist" aria-label="Menu pengelolaan admin">
          <button type="button" role="tab" id="tab-btn-transaksi" aria-selected="true" aria-controls="panel-transaksi" data-tab="transaksi" class="admin-tab px-5 py-2.5 rounded-t-lg border-2 border-b-0 border-light-primary bg-pop-yellow text-on-pop-yellow font-label text-label-lg whitespace-nowrap" data-design-text-token="label-lg">
            Transaksi Peminjaman
          </button>
          <button type="button" role="tab" id="tab-btn-kategori" aria-selected="false" aria-controls="panel-kategori" data-tab="kategori" class="admin-tab px-5 py-2.5 rounded-t-lg border-2 border-b-0 border-light-primary bg-light-surface-container text-light-primary hover:bg-light-surface-container-high font-label text-label-lg whitespace-nowrap" data-design-text-token="label-lg">
            Kelola Kategori
          </button>
          <button type="button" role="tab" id="tab-btn-buku" aria-selected="false" aria-controls="panel-buku" data-tab="buku" class="admin-tab px-5 py-2.5 rounded-t-lg border-2 border-b-0 border-light-primary bg-light-surface-container text-light-primary hover:bg-light-surface-container-high font-label text-label-lg whitespace-nowrap" data-design-text-token="label-lg">
            Kelola Buku
          </button>
          <button type="button" role="tab" id="tab-btn-anggota" aria-selected="false" aria-controls="panel-anggota" data-tab="anggota" class="admin-tab px-5 py-2.5 rounded-t-lg border-2 border-b-0 border-light-primary bg-light-surface-container text-light-primary hover:bg-light-surface-container-high font-label text-label-lg whitespace-nowrap" data-design-text-token="label-lg">
            Kelola Anggota
          </button>
        </div>

        <!-- Main Tabbed Content Container -->
        <div class="w-full rounded-xl rounded-tl-none bg-light-surface border-2 border-light-primary p-gutter-lg shadow-sm">

          <!-- PANEL 1: Transaksi Peminjaman & Pengembalian Buku -->
          <div id="panel-transaksi" role="tabpanel" aria-labelledby="tab-btn-transaksi" class="flex flex-col gap-gutter-lg">
            <div class="flex flex-col items-center text-center gap-gutter-xs">
              <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider" data-design-text-token="label-sm">
                AKTIVITAS TEMAN &amp; ANGGOTA
              </span>
              <h3 class="font-headline text-headline-md text-light-primary" data-design-text-token="headline-md">
                Transaksi Peminjaman &amp; Pengembalian Buku
              </h3>
            </div>

            <!-- Add Transaction Form -->
            <form id="form-transaksi" class="rounded-lg bg-light-surface-container-low border-2 border-light-primary p-gutter-md grid grid-cols-1 md:grid-cols-12 gap-gutter-sm items-end">
              <div class="md:col-span-5 flex flex-col gap-gutter-xs">
                <label for="tx-anggota" class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">Nama Peminjam</label>
                <input id="tx-anggota" type="text" required placeholder="Contoh: Rina Putri" class="w-full px-3.5 py-2 rounded-full bg-light-surface text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-body text-body-md">
              </div>
              <div class="md:col-span-5 flex flex-col gap-gutter-xs">
                <label for="tx-buku" class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">Judul Buku</label>
                <input id="tx-buku" type="text" required placeholder="Contoh: Laskar Pelangi" class="w-full px-3.5 py-2 rounded-full bg-light-surface text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-body text-body-md">
              </div>
              <div class="md:col-span-2 flex justify-end md:justify-stretch">
                <button type="submit" aria-label="Cari transaksi" class="w-full inline-flex items-center justify-center px-4 py-2 rounded-full bg-pop-yellow text-on-pop-yellow border-2 border-light-primary font-label text-label-lg hover:bg-pop-blue hover:text-on-pop-blue transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">search</span>
                </button>
              </div>
            </form>

            <!-- Status Filter Pills -->
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
              <div class="flex flex-wrap items-center gap-gutter-xs" role="group" aria-label="Filter status transaksi">
                <button type="button" data-tx-filter="Semua" class="tx-filter-btn px-3.5 py-1 rounded-full bg-light-primary text-light-on-primary border-2 border-light-primary font-label text-label-sm" data-design-text-token="label-sm">Semua</button>
                <button type="button" data-tx-filter="Menunggu Persetujuan" class="tx-filter-btn px-3.5 py-1 rounded-full bg-light-surface text-light-primary border-2 border-light-primary font-label text-label-sm" data-design-text-token="label-sm">Menunggu Persetujuan</button>
                <button type="button" data-tx-filter="Disetujui" class="tx-filter-btn px-3.5 py-1 rounded-full bg-light-surface text-light-primary border-2 border-light-primary font-label text-label-sm" data-design-text-token="label-sm">Disetujui</button>
                <button type="button" data-tx-filter="Sedang Dipinjam" class="tx-filter-btn px-3.5 py-1 rounded-full bg-light-surface text-light-primary border-2 border-light-primary font-label text-label-sm" data-design-text-token="label-sm">Sedang Dipinjam</button>
                <button type="button" data-tx-filter="Dikembalikan" class="tx-filter-btn px-3.5 py-1 rounded-full bg-light-surface text-light-primary border-2 border-light-primary font-label text-label-sm" data-design-text-token="label-sm">Dikembalikan</button>
                <button type="button" data-tx-filter="Ditolak" class="tx-filter-btn px-3.5 py-1 rounded-full bg-light-surface text-light-primary border-2 border-light-primary font-label text-label-sm" data-design-text-token="label-sm">Ditolak</button>
              </div>
              <span id="tx-count-label" class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">6 transaksi</span>
            </div>

            <!-- Transaction List -->
            <div id="tx-list" class="divide-y-2 divide-light-outline-variant border-t-2 border-b-2 border-light-outline-variant"></div>
          </div>

          <!-- PANEL 2: CRUD Kategori Buku (Matches Reference Layout) -->
          <div id="panel-kategori" role="tabpanel" aria-labelledby="tab-btn-kategori" class="hidden flex flex-col gap-gutter-lg">
            <div class="flex flex-col items-center text-center gap-gutter-xs">
              <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider" data-design-text-token="label-sm">
                DAFTAR KATEGORI RESMI
              </span>
              <h3 class="font-headline text-headline-md text-light-primary" data-design-text-token="headline-md">
                KATEGORI KOLEKSI SAWA&#39;S DIGITAL LIBRARY
              </h3>
            </div>

            <!-- Add/Edit Category Box -->
            <form id="form-kategori" class="rounded-lg bg-light-surface-container-low border-2 border-light-primary p-gutter-md flex flex-col sm:flex-row items-stretch sm:items-end gap-gutter-sm">
              @csrf
              <div class="flex-1 flex flex-col gap-gutter-xs">
                <label for="cat-name-input" class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">Nama Kategori</label>
                <input id="cat-name-input" type="text" required placeholder="Contoh: Fiksi Ilmiah &amp; Fantasi" class="w-full px-4 py-2 rounded-full bg-light-surface text-light-on-surface placeholder:text-light-outline border-2 border-light-primary focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-body text-body-md">
              </div>
              <div class="flex items-center gap-gutter-xs">
                <button id="cat-submit-btn" type="submit" class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-full bg-pop-yellow text-on-pop-yellow border-2 border-light-primary font-label text-label-lg hover:bg-pop-green hover:text-on-pop-green transition-colors duration-state-change ease-state-change whitespace-nowrap" data-design-text-token="label-lg">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                  <span id="cat-submit-label">Tambah Kategori</span>
                </button>
                <button id="cat-cancel-btn" type="button" class="hidden px-4 py-2.5 rounded-full bg-light-surface text-light-primary border-2 border-light-primary font-label text-label-lg" data-design-text-token="label-lg">
                  Batal
                </button>
              </div>
            </form>

            <div class="flex justify-end">
              <span id="cat-count-label" class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">6 kategori aktif</span>
            </div>

            <div id="cat-list" class="divide-y-2 divide-light-outline-variant border-t-2 border-b-2 border-light-outline-variant"></div>
          </div>

          <!-- PANEL 3: CRUD Buku -->
          <div id="panel-buku" role="tabpanel" aria-labelledby="tab-btn-buku" class="hidden flex flex-col gap-gutter-lg">
            <div class="flex flex-col items-center text-center gap-gutter-xs">
              <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider" data-design-text-token="label-sm">
                MANAJEMEN KOLEKSI
              </span>
              <h3 class="font-headline text-headline-md text-light-primary" data-design-text-token="headline-md">
                Kelola Buku Perpustakaan
              </h3>
            </div>

            <!-- CRUD Buku Form (Judul, Penulis, Kategori, Tahun Terbit, Deskripsi, Stok) -->
             <form id="form-buku" method="POST" enctype="multipart/form-data" class="rounded-lg bg-light-surface-container-low border-2 border-light-primary p-gutter-md grid grid-cols-1 md:grid-cols-12 gap-gutter-sm">
                @csrf

                <!-- Judul Buku -->
                <div class="md:col-span-4 flex flex-col gap-gutter-xs">
                    <label for="book-title-input" class="font-label text-label-sm text-light-primary">
                        Judul Buku
                    </label>
                    <input
                        id="book-title-input"
                        type="text"
                        required
                        placeholder="Contoh: Bumi Manusia"
                        class="w-full px-3.5 py-2 rounded-md bg-light-surface text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none font-body text-body-md">
                </div>

                <!-- Nama Penulis -->
                <div class="md:col-span-4 flex flex-col gap-gutter-xs">
                    <label for="book-author-input" class="font-label text-label-sm text-light-primary">
                        Nama Penulis
                    </label>
                    <input
                        id="book-author-input"
                        type="text"
                        required
                        placeholder="Contoh: Pramoedya Ananta Toer"
                        class="w-full px-3.5 py-2 rounded-md bg-light-surface text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none font-body text-body-md">
                </div>

                <!-- Bahasa Buku -->
                <div class="md:col-span-4 flex flex-col gap-gutter-xs">
                    <label for="book-language-input" class="font-label text-label-sm text-light-primary">
                        Bahasa Buku
                    </label>
                    <input
                        id="book-language-input"
                        type="text"
                        required
                        placeholder="Contoh: Indonesia"
                        class="w-full px-3.5 py-2 rounded-md bg-light-surface text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none font-body text-body-md">
                </div>

                <div class="md:col-span-4 flex flex-col gap-gutter-xs">
                    <label for="book-cover-upload" class="font-label text-label-sm text-light-primary">Sampul Buku</label>
                    <input id="book-cover-upload" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="w-full px-3.5 py-2 rounded-md bg-light-surface text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none font-body text-body-md">
                </div>

                <!-- Kategori Buku -->
                <div class="md:col-span-4 flex flex-col gap-gutter-xs">
                    <label for="book-cat-input" class="font-label text-label-sm text-light-primary">
                        Kategori Buku
                    </label>
                    <select
                        id="book-cat-input"
                        class="w-full px-3.5 py-2 rounded-md bg-light-surface text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none font-body text-body-md">
                    </select>
                </div>

                <!-- Tahun Terbit -->
                <div class="md:col-span-4 flex flex-col gap-gutter-xs">
                    <label for="book-year-input" class="font-label text-label-sm text-light-primary">
                        Tahun Terbit
                    </label>
                    <input
                        id="book-year-input"
                        type="number"
                        min="1"
                        max="2100"
                        required
                        placeholder="2020"
                        class="w-full px-3.5 py-2 rounded-md bg-light-surface text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none font-body text-body-md tabular-nums">
                </div>

                <!-- Jumlah Stok -->
                <div class="md:col-span-4 flex flex-col gap-gutter-xs">
                    <label for="book-stock-input" class="font-label text-label-sm text-light-primary">
                        Jumlah Stok Buku
                    </label>
                    <input
                        id="book-stock-input"
                        type="number"
                        min="0"
                        max="999"
                        required
                        placeholder="5"
                        class="w-full px-3.5 py-2 rounded-md bg-light-surface text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none font-body text-body-md tabular-nums">
                </div>

                <!-- Deskripsi Buku -->
                <div class="md:col-span-9 flex flex-col gap-gutter-xs">
                    <label for="book-desc-input" class="font-label text-label-sm text-light-primary">
                        Deskripsi Buku
                    </label>
                    <input
                        id="book-desc-input"
                        type="text"
                        placeholder="Ringkasan singkat isi buku..."
                        class="w-full px-3.5 py-2 rounded-md bg-light-surface text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none font-body text-body-md">
                </div>

                <!-- Tombol -->
                <div class="md:col-span-3 flex items-end gap-gutter-xs">
                    <button
                        id="book-submit-btn"
                        type="submit"
                        class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-full bg-pop-yellow text-on-pop-yellow border-2 border-light-primary font-label text-label-lg hover:bg-pop-green hover:text-on-pop-green transition-colors duration-state-change ease-state-change">

                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                        <span id="book-submit-label">Tambah Buku</span>
                    </button>

                    <button
                        id="book-cancel-btn"
                        type="button"
                        class="hidden px-3 py-2 rounded-full bg-light-surface text-light-primary border-2 border-light-primary font-label text-label-sm">
                        Batal
                    </button>
                </div>
            </form>
            <div class="flex justify-end">
              <span id="book-count-label" class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">5 buku tercatat</span>
            </div>

            <div id="book-list" class="divide-y-2 divide-light-outline-variant border-t-2 border-b-2 border-light-outline-variant"></div>
          </div>

          <!-- PANEL 4: CRUD Anggota -->
          <div id="panel-anggota" role="tabpanel" aria-labelledby="tab-btn-anggota" class="hidden flex flex-col gap-gutter-lg">
            <div class="flex flex-col items-center text-center gap-gutter-xs">
              <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider" data-design-text-token="label-sm">
                DIREKTORI TEMAN &amp; ANGGOTA
              </span>
              <h3 class="font-headline text-headline-md text-light-primary" data-design-text-token="headline-md">
                Kelola Anggota Perpustakaan
              </h3>
            </div>

            <!-- CRUD Anggota Form (Nama lengkap, Nomor identitas anggota, Email, Nomor HP, Password akun) -->
            <form id="form-anggota" class="rounded-lg bg-light-surface-container-low border-2 border-light-primary p-gutter-md grid grid-cols-1 md:grid-cols-12 gap-gutter-sm">
            @csrf  
            <div class="md:col-span-4 flex flex-col gap-gutter-xs">
                <label for="member-name-input" class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">Nama Lengkap</label>
                <input id="member-name-input" type="text" required placeholder="Contoh: Rina Putri" class="w-full px-3.5 py-2 rounded-md bg-light-surface text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-body text-body-md">
              </div>
              <div class="md:col-span-4 flex flex-col gap-gutter-xs">
                <label for="member-id-input" class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">Nomor Identitas Anggota</label>
                <input id="member-id-input" type="text" required placeholder="Contoh: ANG-021" class="w-full px-3.5 py-2 rounded-md bg-light-surface text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-body text-body-md">
              </div>
              <div class="md:col-span-4 flex flex-col gap-gutter-xs">
                <label for="member-email-input" class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">Email</label>
                <input id="member-email-input" type="email" required placeholder="rina@email.com" class="w-full px-3.5 py-2 rounded-md bg-light-surface text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-body text-body-md">
              </div>
              <div class="md:col-span-4 flex flex-col gap-gutter-xs">
                <label for="member-phone-input" class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">Nomor HP</label>
                <input id="member-phone-input" type="tel" required placeholder="0812-3456-7890" class="w-full px-3.5 py-2 rounded-md bg-light-surface text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-body text-body-md">
              </div>
              <div class="md:col-span-5 flex flex-col gap-gutter-xs">
                <label for="member-pass-input" class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">Password Akun</label>
                <input id="member-pass-input" type="password" required placeholder="Minimal 6 karakter" class="w-full px-3.5 py-2 rounded-md bg-light-surface text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-body text-body-md">
              </div>
              <div class="md:col-span-3 flex items-end gap-gutter-xs">
                <button id="member-submit-btn" type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-full bg-pop-yellow text-on-pop-yellow border-2 border-light-primary font-label text-label-lg hover:bg-pop-green hover:text-on-pop-green transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">person_add</span>
                  <span id="member-submit-label">Tambah Anggota</span>
                </button>
                <button id="member-cancel-btn" type="button" class="hidden px-3 py-2 rounded-full bg-light-surface text-light-primary border-2 border-light-primary font-label text-label-sm" data-design-text-token="label-sm">
                  Batal
                </button>
              </div>
            </form>

            <div class="flex justify-end">
              <span id="member-count-label" class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">4 anggota ditampilkan</span>
            </div>

            <div id="member-list" class="divide-y-2 divide-light-outline-variant border-t-2 border-b-2 border-light-outline-variant"></div>
          </div>

        </div>
      </section>

    </main>
  </div>

  <script>
    (function () {
      // --- Initial Data ---
      let categories = @json($categoriesData);

      let books = @json($booksData);

      let members = @json($membersData);

      let transactions = @json($transactionsData);

      let activeTab = "transaksi";
      let activeTxFilter = "Semua";
      let globalQuery = "";
      let txMemberQuery = "";
      let txBookQuery = "";
      let editingCatIndex = null;
      let editingBookIndex = null;
      let editingMemberIndex = null;

      // --- Tab Switching ---
      const tabButtons = document.querySelectorAll(".admin-tab");
      const panels = {
        transaksi: document.getElementById("panel-transaksi"),
        kategori: document.getElementById("panel-kategori"),
        buku: document.getElementById("panel-buku"),
        anggota: document.getElementById("panel-anggota")
      };

      function switchTab(tabName) {
        activeTab = tabName;
        tabButtons.forEach(btn => {
          const isActive = btn.dataset.tab === tabName;
          btn.setAttribute("aria-selected", String(isActive));
          if (isActive) {
            btn.classList.remove("bg-light-surface-container", "text-light-primary");
            btn.classList.add("bg-pop-yellow", "text-on-pop-yellow");
          } else {
            btn.classList.remove("bg-pop-yellow", "text-on-pop-yellow");
            btn.classList.add("bg-light-surface-container", "text-light-primary");
          }
        });
        Object.keys(panels).forEach(key => {
          if (key === tabName) {
            panels[key].classList.remove("hidden");
          } else {
            panels[key].classList.add("hidden");
          }
        });
      }

      tabButtons.forEach(btn => {
        btn.addEventListener("click", () => switchTab(btn.dataset.tab));
      });

      // --- Global Search ---
      document.getElementById("global-search").addEventListener("input", function () {
        globalQuery = this.value.trim().toLowerCase();
        renderTransactions();
        renderCategories();
        renderBooks();
        renderMembers();
      });

      // --- Stats Sync ---
      function updateStats() {
        const pendingCount = transactions.filter(t => t.status === "Menunggu Persetujuan").length;
        const borrowedBase = transactions.filter(t => t.rawStatus === "borrowed").length;
        const totalBooksDisplay = books.length;
        const totalMembersDisplay = members.length;

        document.getElementById("stat-total-buku").textContent = totalBooksDisplay + " buku";
        document.getElementById("stat-total-anggota").textContent = totalMembersDisplay + " orang";
        document.getElementById("stat-sedang-dipinjam").textContent = borrowedBase + " buku";
        document.getElementById("stat-permintaan").textContent = pendingCount + " menunggu";
        const headerBorrowedEl = document.getElementById("header-borrowed-count");
        if (headerBorrowedEl) headerBorrowedEl.textContent = "Dipinjam: " + borrowedBase;
      }

      // --- Panel 1: Transactions ---
      const txListEl = document.getElementById("tx-list");
      const txFilterBtns = document.querySelectorAll(".tx-filter-btn");

      function getStatusBadgeClass(status) {
        switch (status) {
          case "Menunggu Persetujuan": return "bg-pop-yellow text-on-pop-yellow";
          case "Disetujui": return "bg-pop-blue text-on-pop-blue";
          case "Sedang Dipinjam": return "bg-pop-purple text-on-pop-purple";
          case "Dikembalikan": return "bg-pop-green text-on-pop-green";
          case "Ditolak": return "bg-pop-coral text-on-pop-coral";
          default: return "bg-light-surface-container text-light-primary";
        }
      }

      function renderTransactions() {
        const filtered = transactions.filter(t => {
          const matchFilter = activeTxFilter === "Semua" || t.status === activeTxFilter;
          const matchGlobal = !globalQuery || t.member.toLowerCase().includes(globalQuery) || t.book.toLowerCase().includes(globalQuery) || t.status.toLowerCase().includes(globalQuery);
          const matchSearch = matchGlobal && (!txMemberQuery || t.member.toLowerCase().includes(txMemberQuery)) && (!txBookQuery || t.book.toLowerCase().includes(txBookQuery));
          return matchFilter && matchSearch;
        });

        document.getElementById("tx-count-label").textContent = filtered.length + " transaksi";
        txListEl.innerHTML = "";

        filtered.forEach(t => {
          const realIndex = transactions.indexOf(t);
          const row = document.createElement("div");
          row.className = "py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm";
          row.innerHTML =
            '<div class="flex flex-col gap-0.5">' +
              '<div class="flex flex-wrap items-center gap-2">' +
                '<span class="font-label text-label-lg text-light-primary">' + t.book + '</span>' +
                '<span class="px-2.5 py-0.5 rounded-full border border-light-primary font-label text-label-sm ' + getStatusBadgeClass(t.status) + '">' + t.status + '</span>' +
              '</div>' +
              '<span class="font-body text-body-md text-light-on-surface-variant">Peminjam: ' + t.member + ' • ' + t.date + '</span>' +
            '</div>' +
            '<div class="flex flex-wrap items-center gap-gutter-xs">' +
              (t.rawStatus === 'pending' ? '<button type="button" data-tx-idx="' + realIndex + '" data-tx-status="borrowed" class="tx-action px-3.5 py-1.5 rounded-full bg-pop-green text-on-pop-green border-2 border-light-primary font-label text-label-sm">Setujui</button><button type="button" data-tx-idx="' + realIndex + '" data-tx-status="rejected" class="tx-action px-3.5 py-1.5 rounded-full bg-pop-coral text-on-pop-coral border-2 border-light-primary font-label text-label-sm">Tolak</button>' :
               t.rawStatus === 'borrowed' ? '<button type="button" data-tx-idx="' + realIndex + '" data-tx-status="returned" class="tx-action px-3.5 py-1.5 rounded-full bg-pop-yellow text-on-pop-yellow border-2 border-light-primary font-label text-label-sm">Tandai Dikembalikan</button>' : '') +
            '</div>';
          txListEl.appendChild(row);
        });

        txListEl.querySelectorAll(".tx-action").forEach(button => {
          button.addEventListener("click", function () {
            const transaction = transactions[Number(this.dataset.txIdx)];
            if (!transaction) return;
            fetch("{{ url('/admin/peminjaman') }}/" + transaction.id, {
              method: 'POST',
              headers: {'Content-Type':'application/x-www-form-urlencoded','X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'text/html'},
              body: new URLSearchParams({_method:'PUT', status:this.dataset.txStatus})
            }).then(response => {
              if (!response.ok) throw new Error('Permintaan transaksi gagal diproses.');
              location.reload();
            }).catch(error => alert(error.message));
          });
        });
      }

      txFilterBtns.forEach(btn => {
        btn.addEventListener("click", function () {
          activeTxFilter = this.dataset.txFilter;
          txFilterBtns.forEach(b => {
            const active = b.dataset.txFilter === activeTxFilter;
            b.classList.toggle("bg-light-primary", active);
            b.classList.toggle("text-light-on-primary", active);
            b.classList.toggle("bg-light-surface", !active);
            b.classList.toggle("text-light-primary", !active);
          });
          renderTransactions();
        });
      });

      document.getElementById("form-transaksi").addEventListener("submit", function (e) {
        e.preventDefault();
        txMemberQuery = document.getElementById("tx-anggota").value.trim().toLowerCase();
        txBookQuery = document.getElementById("tx-buku").value.trim().toLowerCase();
        renderTransactions();
      });

      // --- Panel 2: CRUD Kategori ---
      const catListEl = document.getElementById("cat-list");
      const catInput = document.getElementById("cat-name-input");
      const catSubmitLabel = document.getElementById("cat-submit-label");
      const catCancelBtn = document.getElementById("cat-cancel-btn");
      const bookCatSelect = document.getElementById("book-cat-input");

      function syncCategoryDropdown() {
        bookCatSelect.innerHTML = categories.map(c => '<option value="' + c + '">' + c + '</option>').join('');
      }

      function renderCategories() {
        const filtered = categories.filter(c => !globalQuery || c.toLowerCase().includes(globalQuery));
        document.getElementById("cat-count-label").textContent = filtered.length + " kategori aktif";
        catListEl.innerHTML = "";

        filtered.forEach(cat => {
          const idx = categories.indexOf(cat);
          const row = document.createElement("div");
          row.className = "py-3.5 flex items-center justify-between gap-gutter-md";
          row.innerHTML =
            '<span class="font-label text-label-lg text-light-primary uppercase tracking-wide">' + cat + '</span>' +
            '<div class="flex items-center gap-gutter-xs shrink-0">' +
              '<button type="button" data-cat-edit="' + idx + '" aria-label="Ubah kategori ' + cat + '" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-surface-container text-light-primary border-2 border-light-primary hover:bg-pop-blue hover:text-on-pop-blue transition-colors">' +
                '<span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>' +
              '</button>' +
              '<button type="button" data-cat-del="' + idx + '" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-light-error-container text-light-on-error-container border-2 border-light-primary font-label text-label-sm hover:bg-pop-coral hover:text-on-pop-coral transition-colors">' +
                '<span class="material-symbols-outlined text-label-lg" aria-hidden="true">delete</span>' +
                '<span>Hapus</span>' +
              '</button>' +
            '</div>';
          catListEl.appendChild(row);
        });

        catListEl.querySelectorAll("[data-cat-edit]").forEach(btn => {
          btn.addEventListener("click", function () {
            editingCatIndex = Number(this.dataset.catEdit);
            catInput.value = categories[editingCatIndex];
            catSubmitLabel.textContent = "Simpan Kategori";
            catCancelBtn.classList.remove("hidden");
            catInput.focus();
          });
        });

        catListEl.querySelectorAll("[data-cat-del]").forEach(btn => {
          btn.addEventListener("click", function () {
            const idx = Number(this.dataset.catDel);
            fetch(`{{ url('/admin/kategori') }}/${@json($categories->pluck('id'))[idx]}`, {method:'POST',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Content-Type':'application/x-www-form-urlencoded'},body:new URLSearchParams({_method:'DELETE'})}).then(r=>{if(!r.ok)throw new Error('Kategori tidak dapat dihapus.');location.reload();}).catch(e=>alert(e.message));
          });
        });
      }

      catCancelBtn.addEventListener("click", function () {
        editingCatIndex = null;
        catInput.value = "";
        catSubmitLabel.textContent = "Tambah Kategori";
        catCancelBtn.classList.add("hidden");
      });

      document.getElementById("form-kategori").addEventListener("submit", function () {
        const method = editingCatIndex === null ? 'POST' : 'PUT';
        this.method = 'POST';
        this.action = editingCatIndex === null ? "{{ route('admin.categories.store') }}" : `{{ url('/admin/kategori') }}/${@json($categories->pluck('id'))[editingCatIndex]}`;
        this.querySelectorAll('[name="_method"]').forEach(el=>el.remove());
        if (method === 'PUT') { const h=document.createElement('input'); h.type='hidden'; h.name='_method'; h.value='PUT'; this.append(h); }
        catInput.name = 'name';
      });

      // --- Panel 3: CRUD Buku ---
      const bookListEl = document.getElementById("book-list");
      const bookSubmitLabel = document.getElementById("book-submit-label");
      const bookCancelBtn = document.getElementById("book-cancel-btn");

      function renderBooks() {
        const filtered = books.filter(b => !globalQuery || b.title.toLowerCase().includes(globalQuery) || b.author.toLowerCase().includes(globalQuery) || b.category.toLowerCase().includes(globalQuery));
        document.getElementById("book-count-label").textContent = filtered.length + " buku tercatat";
        bookListEl.innerHTML = "";

        filtered.forEach(b => {
          const idx = books.indexOf(b);
          const row = document.createElement("div");
          row.className = "py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md";
          row.innerHTML =
            '<div class="flex items-start gap-gutter-md">' +
              '<div class="w-10 h-14 rounded-sm border-2 border-light-primary bg-' + b.cover + ' shrink-0 flex items-center justify-center overflow-hidden">' +
                '<img src="' + b.coverImage + '" alt="Sampul ' + b.title + '" onerror="this.onerror=null;this.src=\'{{ asset(config('stitch_covers.placeholder')) }}\'" class="w-full h-full object-cover" />' +
              '</div>' +
              '<div class="flex flex-col gap-0.5">' +
                '<div class="flex flex-wrap items-center gap-2">' +
                  '<span class="font-label text-label-lg text-light-primary">' + b.title + '</span>' +
                  '<span class="px-2.5 py-0.5 rounded-full bg-pop-blue text-on-pop-blue border border-light-primary font-label text-label-sm">' + b.category + '</span>' +
                  '<span class="px-2.5 py-0.5 rounded-full bg-pop-yellow text-on-pop-yellow border border-light-primary font-mono text-mono-sm tabular-nums">Stok: ' + b.stock + '</span>' +
                '</div>' +
                '<span class="font-body text-body-md text-light-on-surface-variant">' + b.author + ' • ' + b.year + ' — ' + b.desc + '</span>' +
              '</div>' +
            '</div>' +
            '<div class="flex items-center gap-gutter-xs shrink-0">' +
              '<button type="button" data-book-edit="' + idx + '" aria-label="Ubah buku ' + b.title + '" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-surface-container text-light-primary border-2 border-light-primary hover:bg-pop-blue hover:text-on-pop-blue transition-colors">' +
                '<span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>' +
              '</button>' +
              '<button type="button" data-book-del="' + idx + '" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-light-error-container text-light-on-error-container border-2 border-light-primary font-label text-label-sm hover:bg-pop-coral hover:text-on-pop-coral transition-colors">' +
                '<span class="material-symbols-outlined text-label-lg" aria-hidden="true">delete</span>' +
                '<span>Hapus</span>' +
              '</button>' +
            '</div>';
          bookListEl.appendChild(row);
        });

        bookListEl.querySelectorAll("[data-book-edit]").forEach(btn => {
          btn.addEventListener("click", function () {
            editingBookIndex = Number(this.dataset.bookEdit);
            const b = books[editingBookIndex];
            document.getElementById("book-title-input").value = b.title;
            document.getElementById("book-author-input").value = b.author;
            document.getElementById("book-language-input").value = b.language;
            document.getElementById("book-cat-input").value = b.category;
            document.getElementById("book-year-input").value = b.year;
            document.getElementById("book-stock-input").value = b.stock;
            document.getElementById("book-desc-input").value = b.desc;
            bookSubmitLabel.textContent = "Simpan Buku";
            bookCancelBtn.classList.remove("hidden");
          });
        });

        bookListEl.querySelectorAll("[data-book-del]").forEach(btn => {
          btn.addEventListener("click", function () {
            const book = books[Number(this.dataset.bookDel)];
            fetch(`{{ url('/admin/buku') }}/${book.id}`, {method:'POST',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Content-Type':'application/x-www-form-urlencoded'},body:new URLSearchParams({_method:'DELETE'})}).then(r=>{if(!r.ok)throw new Error('Buku dengan riwayat peminjaman tidak dapat dihapus.');location.reload();}).catch(e=>alert(e.message));
          });
        });
      }

      bookCancelBtn.addEventListener("click", function () {
        editingBookIndex = null;
        document.getElementById("form-buku").reset();
        bookSubmitLabel.textContent = "Tambah Buku";
        bookCancelBtn.classList.add("hidden");
      });

      document.getElementById("form-buku").addEventListener("submit", function () {
        const editing = editingBookIndex !== null;
        this.method = 'POST';
        this.action = editing ? `{{ url('/admin/buku') }}/${books[editingBookIndex].id}` : "{{ route('admin.books.store') }}";
        this.querySelectorAll('[name="_method"]').forEach(el=>el.remove());
        if (editing) { const h=document.createElement('input'); h.type='hidden'; h.name='_method'; h.value='PUT'; this.append(h); }
        document.getElementById('book-title-input').name='title'; document.getElementById('book-author-input').name='author';
        document.getElementById('book-language-input').name='language';
        document.getElementById('book-cover-upload').name='cover_image';
        document.getElementById('book-cat-input').name='category_id'; document.getElementById('book-year-input').name='published_year';
        document.getElementById('book-stock-input').name='stock'; document.getElementById('book-desc-input').name='description';
        document.getElementById('book-cat-input').value = @json($categories->pluck('id','name'))[document.getElementById('book-cat-input').value] || '';
      });

      // --- Panel 4: CRUD Anggota ---
      const memberListEl = document.getElementById("member-list");
      const memberSubmitLabel = document.getElementById("member-submit-label");
      const memberCancelBtn = document.getElementById("member-cancel-btn");

      function renderMembers() {
        const filtered = members.filter(m => !globalQuery || m.name.toLowerCase().includes(globalQuery) || m.memberId.toLowerCase().includes(globalQuery) || m.email.toLowerCase().includes(globalQuery));
        document.getElementById("member-count-label").textContent = filtered.length + " anggota ditampilkan";
        memberListEl.innerHTML = "";

        filtered.forEach(m => {
          const idx = members.indexOf(m);
          const row = document.createElement("div");
          row.className = "py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md";
          row.innerHTML =
            '<div class="flex items-center gap-gutter-md">' +
              '<div class="w-10 h-10 rounded-full bg-pop-pink text-on-pop-pink border-2 border-light-primary flex items-center justify-center shrink-0 font-headline text-title-lg">' +
                m.name.charAt(0).toUpperCase() +
              '</div>' +
              '<div class="flex flex-col gap-0.5">' +
                '<div class="flex flex-wrap items-center gap-2">' +
                  '<span class="font-label text-label-lg text-light-primary">' + m.name + '</span>' +
                  '<span class="px-2.5 py-0.5 rounded-full bg-pop-yellow text-on-pop-yellow border border-light-primary font-mono text-mono-sm tabular-nums">' + m.memberId + '</span>' +
                '</div>' +
                '<span class="font-body text-body-md text-light-on-surface-variant">' + m.email + ' • ' + m.phone + '</span>' +
              '</div>' +
            '</div>' +
            '<div class="flex items-center gap-gutter-xs shrink-0">' +
              '<button type="button" data-member-edit="' + idx + '" aria-label="Ubah anggota ' + m.name + '" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-surface-container text-light-primary border-2 border-light-primary hover:bg-pop-blue hover:text-on-pop-blue transition-colors">' +
                '<span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>' +
              '</button>' +
              '<button type="button" data-member-del="' + idx + '" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-light-error-container text-light-on-error-container border-2 border-light-primary font-label text-label-sm hover:bg-pop-coral hover:text-on-pop-coral transition-colors">' +
                '<span class="material-symbols-outlined text-label-lg" aria-hidden="true">delete</span>' +
                '<span>Hapus</span>' +
              '</button>' +
            '</div>';
          memberListEl.appendChild(row);
        });

        memberListEl.querySelectorAll("[data-member-edit]").forEach(btn => {
          btn.addEventListener("click", function () {
            editingMemberIndex = Number(this.dataset.memberEdit);
            const m = members[editingMemberIndex];
            document.getElementById("member-name-input").value = m.name;
            document.getElementById("member-id-input").value = m.memberId;
            document.getElementById("member-email-input").value = m.email;
            document.getElementById("member-phone-input").value = m.phone;
            document.getElementById("member-pass-input").value = '';
            document.getElementById("member-pass-input").required = false;
            memberSubmitLabel.textContent = "Simpan Anggota";
            memberCancelBtn.classList.remove("hidden");
          });
        });

        memberListEl.querySelectorAll("[data-member-del]").forEach(btn => {
          btn.addEventListener("click", function () {
            const member = members[Number(this.dataset.memberDel)];
            fetch(`{{ url('/admin/anggota') }}/${member.id}`, {method:'POST',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Content-Type':'application/x-www-form-urlencoded'},body:new URLSearchParams({_method:'DELETE'})}).then(r=>{if(!r.ok)throw new Error('Anggota dengan riwayat peminjaman tidak dapat dihapus.');location.reload();}).catch(e=>alert(e.message));
          });
        });
      }

      memberCancelBtn.addEventListener("click", function () {
        editingMemberIndex = null;
        document.getElementById("form-anggota").reset(); document.getElementById('member-pass-input').required=true;
        memberSubmitLabel.textContent = "Tambah Anggota";
        memberCancelBtn.classList.add("hidden");
      });

      document.getElementById("form-anggota").addEventListener("submit", function () {
        const editing = editingMemberIndex !== null;
        this.method = 'POST';
        this.action = editing ? `{{ url('/admin/anggota') }}/${members[editingMemberIndex].id}` : "{{ route('admin.members.store') }}";
        this.querySelectorAll('[name="_method"]').forEach(el=>el.remove());
        if (editing) { const h=document.createElement('input'); h.type='hidden'; h.name='_method'; h.value='PUT'; this.append(h); }
        document.getElementById('member-name-input').name='name'; document.getElementById('member-id-input').name='member_code'; document.getElementById('member-email-input').name='email';
        document.getElementById('member-phone-input').name='phone'; document.getElementById('member-pass-input').name='password'; if(editing && !document.getElementById('member-pass-input').value) document.getElementById('member-pass-input').disabled=true;
      });

      // --- Initial Render ---
      syncCategoryDropdown();
      updateStats();
      renderTransactions();
      renderCategories();
      renderBooks();
      renderMembers();
    })();
  </script>


  <div id="profile-logout-dialog" class="hidden fixed inset-0 z-50 items-center justify-center bg-black/40 p-4" aria-hidden="true">
    <div role="dialog" aria-modal="true" aria-labelledby="profile-logout-title" class="w-full max-w-sm rounded-xl border-2 border-light-primary bg-light-surface p-6 text-light-on-surface shadow-xl">
      <h2 id="profile-logout-title" class="font-headline text-title-lg font-bold text-light-primary">Keluar dari Akun</h2>
      <p class="mt-2 font-body text-body-md text-light-on-surface-variant">Apakah Anda yakin ingin keluar dari akun?</p>
      <div class="mt-6 flex justify-end gap-3">
        <button type="button" data-close-profile-dialog class="rounded-full border-2 border-light-primary px-4 py-2 font-label text-label-md text-light-primary hover:bg-light-surface-container">Batal</button>
        <form method="post" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="rounded-full border-2 border-light-primary bg-pop-coral px-4 py-2 font-label text-label-md text-on-pop-coral hover:opacity-90">Logout / Keluar dari Akun</button>
        </form>
      </div>
    </div>
  </div>
  <script>
    (() => {
      const profileIcon = document.getElementById('profile-icon');
      const dialog = document.getElementById('profile-logout-dialog');
      const closeButton = dialog.querySelector('[data-close-profile-dialog]');
      const setOpen = (open) => {
        dialog.classList.toggle('hidden', !open);
        dialog.classList.toggle('flex', open);
        dialog.setAttribute('aria-hidden', String(!open));
        profileIcon.setAttribute('aria-expanded', String(open));
        if (open) closeButton.focus(); else profileIcon.focus();
      };
      profileIcon.addEventListener('click', (event) => {
        event.preventDefault();
        setOpen(dialog.classList.contains('hidden'));
      });
      closeButton.addEventListener('click', () => setOpen(false));
      dialog.addEventListener('click', (event) => { if (event.target === dialog) setOpen(false); });
      document.addEventListener('keydown', (event) => { if (event.key === 'Escape' && !dialog.classList.contains('hidden')) setOpen(false); });
    })();
  </script>
</body></html>
