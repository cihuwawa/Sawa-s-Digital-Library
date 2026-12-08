<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Anggota — Sawa&#39;s Digital Library</title>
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

    <!-- Top Navigation Bar (Matches SawaDigitalDiaryPop.html & SawaProfilePop.html) -->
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
          <label for="member-book-search" class="sr-only">Cari buku yang sedang atau telah dipinjam</label>
          <div class="relative flex items-center">
            <svg class="w-5 h-5 absolute left-3.5 pointer-events-none" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <circle cx="10.5" cy="10.5" r="6" fill="#FFFFFF" stroke="#FFD600" stroke-width="3"></circle>
              <line x1="15.5" y1="15.5" x2="20.5" y2="20.5" stroke="#00C46B" stroke-width="3" stroke-linecap="round"></line>
            </svg>
            <input id="member-book-search" type="search" placeholder="Cari judul buku, penulis, atau kategori..." class="w-full pl-10 pr-4 py-2 rounded-full bg-light-surface-container-low text-light-on-surface placeholder:text-light-outline border-2 border-light-outline-variant focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-body text-body-md">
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

          <a id="profile-icon" href="#profil-anggota" aria-current="page" aria-label="Profil Anggota {{ auth()->user()->name }}" aria-controls="profile-logout-dialog" aria-expanded="false" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-pop-yellow text-on-pop-yellow border-2 border-light-primary shrink-0">
            <span class="material-symbols-outlined text-title-lg" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">person</span>
          </a>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main id="profil-anggota" class="flex-1 w-full max-w-6xl mx-auto px-gutter-md md:px-page-margin py-gutter-lg flex flex-col gap-gutter-lg">

      <!-- 1. Hero Banner + Overlapping Member Profile Card -->
      <section aria-label="Profil Anggota Perpustakaan" class="w-full flex flex-col items-center">
        <!-- Wide Rounded Banner -->
        <div class="w-full h-44 md:h-52 rounded-xl border-2 border-light-primary overflow-hidden bg-pop-blue relative">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrCzht0aDYbaXwHvhkS7FD2gtDm0VdSkWdJBNFde9xMciRlXsnrxmsea3uTy6PgXySm2DkfLX1AW1wM-f9KWLw8Ijp9CA6g3sPFr9JaZRjbVDsicG1hq8K9RDVYpoJ5XMdg_eTAK5BdnG5qYsO_LGdjJNi_NX9INmWL9xSb3AjIQSIXetbz38WFye-chwnUtaDE7V9PQEL7h8w4dEOUdXptRRJqAnoh0PJvCQ5_8Inir2BIVSeX30XAOWdph27eAQP8" alt="Ilustrasi perpustakaan mini Sawa&#39;s Digital Library" class="w-full h-full object-cover">
        </div>

        <!-- Overlapping White Profile Card -->
        <div class="w-full max-w-lg -mt-20 relative z-10 rounded-xl bg-light-surface border-2 border-light-primary p-gutter-lg shadow-md flex flex-col items-center text-center gap-gutter-md">
          <!-- Avatar Circle overlapping top of card -->
          <div class="relative -mt-16">
            <div class="w-24 h-24 rounded-full bg-pop-blue border-2 border-light-primary flex items-center justify-center overflow-hidden shadow-sm">
              <svg class="w-14 h-14" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                <circle cx="24" cy="18" r="9" fill="#FFFFFF" stroke="#1E1B2E" stroke-width="2.4"></circle>
                <circle cx="21" cy="17.5" r="1.4" fill="#1E1B2E"></circle>
                <circle cx="27" cy="17.5" r="1.4" fill="#1E1B2E"></circle>
                <path d="M21.5 21C22.8 22.3 25.2 22.3 26.5 21" stroke="#FF4785" stroke-width="1.8" stroke-linecap="round"></path>
                <path d="M10 40C10 32.5 16.3 28 24 28C31.7 28 38 32.5 38 40" fill="#00C46B" stroke="#1E1B2E" stroke-width="2.4" stroke-linecap="round"></path>
              </svg>
            </div>
            <span class="absolute bottom-0 right-0 w-8 h-8 rounded-full bg-pop-yellow text-on-pop-yellow border-2 border-light-primary flex items-center justify-center" aria-hidden="true">
              <span class="material-symbols-outlined text-title-md">star</span>
            </span>
          </div>

          <!-- Role Pill + Name + Handle -->
          <div class="flex flex-col items-center gap-gutter-xs">
            <span class="inline-flex items-center gap-1 px-3 py-0.5 rounded-full bg-pop-green text-on-pop-green border-2 border-light-primary font-label text-label-sm" data-design-text-token="label-sm">
              <span class="material-symbols-outlined text-label-lg" aria-hidden="true">badge</span>
              <span>Anggota Perpustakaan</span>
            </span>
            <h1 class="font-headline text-headline-lg text-light-primary leading-tight" data-design-text-token="headline-lg">
              {{ auth()->user()->name }}
            </h1>
            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
              @rina_putri • Anggota Aktif sejak Jan 2026
            </p>
          </div>

          <!-- Member Metadata Grid -->
          <div class="w-full pt-gutter-md border-t-2 border-light-outline-variant grid grid-cols-1 sm:grid-cols-2 gap-gutter-md text-left">
            <div class="flex items-start gap-gutter-sm">
              <span class="material-symbols-outlined text-title-md text-light-tertiary shrink-0 mt-0.5" aria-hidden="true">mail</span>
              <div class="flex flex-col">
                <span class="font-label text-label-sm text-light-outline" data-design-text-token="label-sm">Email</span>
                <span class="font-label text-label-lg text-light-primary" data-design-text-token="label-lg">rina.putri@email.com</span>
              </div>
            </div>
            <div class="flex items-start gap-gutter-sm">
              <span class="material-symbols-outlined text-title-md text-light-tertiary shrink-0 mt-0.5" aria-hidden="true">alternate_email</span>
              <div class="flex flex-col">
                <span class="font-label text-label-sm text-light-outline" data-design-text-token="label-sm">Username</span>
                <span class="font-label text-label-lg text-light-primary" data-design-text-token="label-lg">rina_putri</span>
              </div>
            </div>
            <div class="flex items-start gap-gutter-sm">
              <span class="material-symbols-outlined text-title-md text-light-tertiary shrink-0 mt-0.5" aria-hidden="true">qr_code_2</span>
              <div class="flex flex-col">
                <span class="font-label text-label-sm text-light-outline" data-design-text-token="label-sm">Nomor Anggota</span>
                <span class="font-mono text-mono-sm text-light-primary" data-design-text-token="mono-sm">ANG-2026-004</span>
              </div>
            </div>
            <div class="flex items-start gap-gutter-sm">
              <span class="material-symbols-outlined text-title-md text-light-tertiary shrink-0 mt-0.5" aria-hidden="true">call</span>
              <div class="flex flex-col">
                <span class="font-label text-label-sm text-light-outline" data-design-text-token="label-sm">Nomor HP</span>
                <span class="font-mono text-mono-sm text-light-primary" data-design-text-token="mono-sm">0812-3456-7890</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 2. Ringkasan Peminjaman Anggota (4 Cards) -->
      <section aria-label="Ringkasan Buku Anggota" class="w-full flex flex-col gap-gutter-sm">
        <div class="flex items-center justify-between flex-wrap gap-gutter-xs">
          <h2 class="font-headline text-headline-md text-light-primary" data-design-text-token="headline-md">
            Ringkasan Koleksi Pinjaman
          </h2>
          <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">
            Total aktivitas membaca &amp; peminjaman kamu
          </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-stretch">
          <article class="h-full rounded-xl bg-light-surface border-2 border-light-primary p-gutter-md flex items-center gap-gutter-md">
            <div class="w-12 h-12 rounded-lg bg-pop-blue text-on-pop-blue border-2 border-light-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">menu_book</span>
            </div>
            <div class="flex flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Total Buku</span>
              <span id="stat-total-buku" class="font-headline text-headline-md text-light-primary tabular-nums" data-design-text-token="headline-md">8 buku</span>
            </div>
          </article>

          <article class="h-full rounded-xl bg-light-surface border-2 border-light-primary p-gutter-md flex items-center gap-gutter-md">
            <div class="w-12 h-12 rounded-lg bg-pop-pink text-on-pop-pink border-2 border-light-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">pending_actions</span>
            </div>
            <div class="flex flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Menunggu Persetujuan</span>
              <span id="stat-menunggu" class="font-headline text-headline-md text-light-primary tabular-nums" data-design-text-token="headline-md">1 buku</span>
            </div>
          </article>

          <article class="h-full rounded-xl bg-light-surface border-2 border-light-primary p-gutter-md flex items-center gap-gutter-md">
            <div class="w-12 h-12 rounded-lg bg-pop-yellow text-on-pop-yellow border-2 border-light-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">auto_stories</span>
            </div>
            <div class="flex flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Sedang Dipinjam</span>
              <span id="stat-sedang-dipinjam" class="font-headline text-headline-md text-light-primary tabular-nums" data-design-text-token="headline-md">2 buku</span>
            </div>
          </article>

          <article class="h-full rounded-xl bg-light-surface border-2 border-light-primary p-gutter-md flex items-center gap-gutter-md">
            <div class="w-12 h-12 rounded-lg bg-pop-green text-on-pop-green border-2 border-light-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">task_alt</span>
            </div>
            <div class="flex flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Telah Dipinjam</span>
              <span id="stat-telah-dipinjam" class="font-headline text-headline-md text-light-primary tabular-nums" data-design-text-token="headline-md">5 buku</span>
            </div>
          </article>
        </div>
      </section>

      <!-- 3. Folder-Style Tabs: Daftar Buku Menunggu Persetujuan, Sedang & Telah Dipinjam -->
      <section aria-label="Daftar Buku Pinjaman Anggota" class="w-full flex flex-col">
        <!-- Folder Tabs Header -->
        <div role="tablist" aria-label="Filter status peminjaman buku" class="flex flex-wrap items-end gap-1.5 pl-gutter-md">
          <button type="button" role="tab" id="tab-semua" aria-selected="true" data-filter="semua" class="tab-btn px-4 py-2 rounded-t-lg border-2 border-b-0 border-light-primary bg-pop-yellow text-on-pop-yellow font-label text-label-lg cursor-pointer transition-colors duration-state-change">
            Semua Buku
          </button>
          <button type="button" role="tab" id="tab-menunggu" aria-selected="false" data-filter="menunggu" class="tab-btn px-4 py-2 rounded-t-lg border-2 border-b-0 border-light-primary bg-light-surface-container text-light-on-surface-variant hover:bg-light-surface-container-high font-label text-label-lg cursor-pointer transition-colors duration-state-change">
            Menunggu Persetujuan
          </button>
          <button type="button" role="tab" id="tab-sedang" aria-selected="false" data-filter="sedang" class="tab-btn px-4 py-2 rounded-t-lg border-2 border-b-0 border-light-primary bg-light-surface-container text-light-on-surface-variant hover:bg-light-surface-container-high font-label text-label-lg cursor-pointer transition-colors duration-state-change">
            Sedang Dipinjam
          </button>
          <button type="button" role="tab" id="tab-selesai" aria-selected="false" data-filter="selesai" class="tab-btn px-4 py-2 rounded-t-lg border-2 border-b-0 border-light-primary bg-light-surface-container text-light-on-surface-variant hover:bg-light-surface-container-high font-label text-label-lg cursor-pointer transition-colors duration-state-change">
            Telah Dipinjam
          </button>
        </div>

        <!-- Main Card Container -->
        <div class="w-full rounded-xl rounded-tl-none bg-light-surface border-2 border-light-primary p-gutter-lg shadow-sm flex flex-col gap-gutter-lg">

          <!-- Header inside Panel -->
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm pb-gutter-md border-b-2 border-light-outline-variant">
            <div class="flex flex-col gap-1">
              <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider" data-design-text-token="label-sm">
                RIWAYAT &amp; PINJAMAN AKTIF
              </span>
              <h2 class="font-headline text-headline-lg text-light-primary leading-none" data-design-text-token="headline-lg">
                Status Peminjaman Buku Kamu
              </h2>
            </div>
            <div class="flex items-center gap-gutter-sm">
              <span id="visible-count-badge" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-light-surface-container text-light-primary border-2 border-light-primary font-label text-label-sm">
                Menampilkan 8 buku
              </span>
              <a href="{{ route('home') }}#rak-buku" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-pop-pink text-on-pop-pink border-2 border-light-primary font-label text-label-lg hover:opacity-90 transition-opacity duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add_circle</span>
                <span>Pinjam Buku Lain</span>
              </a>
            </div>
          </div>

          <!-- Section 0: Menunggu Persetujuan -->
          <div id="section-menunggu" class="flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-gutter-sm">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-pop-pink text-on-pop-pink border-2 border-light-primary">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">pending_actions</span>
                </span>
                <h3 class="font-headline text-headline-md text-light-primary" data-design-text-token="headline-md">
                  Menunggu Persetujuan
                </h3>
              </div>
              <span id="count-menunggu-label" class="font-label text-label-sm text-light-on-surface-variant">1 buku menunggu</span>
            </div>

            <div id="grid-menunggu" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <!-- Populated by JS -->
            </div>
          </div>

          <!-- Section 1: Sedang Dipinjam -->
          <div id="section-sedang" class="flex flex-col gap-gutter-md pt-gutter-md border-t-2 border-light-outline-variant">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-gutter-sm">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-pop-yellow text-on-pop-yellow border-2 border-light-primary">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">auto_stories</span>
                </span>
                <h3 class="font-headline text-headline-md text-light-primary" data-design-text-token="headline-md">
                  Sedang Dipinjam
                </h3>
              </div>
              <span id="count-sedang-label" class="font-label text-label-sm text-light-on-surface-variant">2 buku aktif</span>
            </div>

            <div id="grid-sedang" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <!-- Populated by JS -->
            </div>
          </div>

          <!-- Section 2: Telah Dipinjam (Riwayat Dikembalikan) -->
          <div id="section-selesai" class="flex flex-col gap-gutter-md pt-gutter-md border-t-2 border-light-outline-variant">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-gutter-sm">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-pop-green text-on-pop-green border-2 border-light-primary">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">history</span>
                </span>
                <h3 class="font-headline text-headline-md text-light-primary" data-design-text-token="headline-md">
                  Telah Dipinjam
                </h3>
              </div>
              <span id="count-selesai-label" class="font-label text-label-sm text-light-on-surface-variant">5 buku selesai</span>
            </div>

            <div id="grid-selesai" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <!-- Populated by JS -->
            </div>
          </div>

          <!-- Empty State (shown when search matches nothing) -->
          <div id="empty-state" class="hidden py-10 flex flex-col items-center justify-center text-center gap-gutter-sm rounded-xl bg-light-surface-container-low border-2 border-dashed border-light-outline">
            <span class="material-symbols-outlined text-headline-lg text-light-outline" aria-hidden="true">search_off</span>
            <p class="font-title text-title-md text-light-primary">Tidak ada buku yang cocok dengan pencarianmu.</p>
            <button type="button" id="reset-search-btn" class="px-4 py-1.5 rounded-full bg-pop-yellow text-on-pop-yellow border-2 border-light-primary font-label text-label-sm cursor-pointer">
              Reset Pencarian
            </button>
          </div>

        </div>
      </section>

    </main>

    <!-- Footer -->
    <footer class="w-full border-t-2 border-light-outline-variant bg-light-surface-container-low mt-auto">
      <div class="max-w-6xl mx-auto px-gutter-md md:px-page-margin py-gutter-md flex items-center justify-center">
        <span class="font-label text-label-sm text-light-on-surface-variant">
          Sawa&#39;s Digital Library
        </span>
      </div>
    </footer>

  </div>

  <script data-stitch-original-script="8e819fe900b8d956===../../images/covers/19_dallergurt.jpg|||5174ef4bee909829===../../images/covers/18_laut_bercerita.jpg|||a5eac9bfdaafb389===../../images/covers/04_holy_mother.jpg|||28dc6aa843972f59===../../images/covers/01_absolute_justice.jpg|||d71e9b70ae607b06===../../images/covers/08_weathering_with_you.jpg|||818928e4e8cffdd2===../../images/covers/13_confession.jpg|||e7b26feae02f70dd===../../images/covers/16_my_brilliant_life.jpg|||be3652fa86153fc1===../../images/covers/17_bumi.jpg">
    (function () {
      const booksData = @json($loansData);

      let activeFilter = @json(request('status', 'semua'));
      let searchQuery = '';

      const gridMenunggu = document.getElementById('grid-menunggu');
      const gridSedang = document.getElementById('grid-sedang');
      const gridSelesai = document.getElementById('grid-selesai');
      const sectionMenunggu = document.getElementById('section-menunggu');
      const sectionSedang = document.getElementById('section-sedang');
      const sectionSelesai = document.getElementById('section-selesai');
      const emptyState = document.getElementById('empty-state');
      const visibleCountBadge = document.getElementById('visible-count-badge');
      const countMenungguLabel = document.getElementById('count-menunggu-label');
      const countSedangLabel = document.getElementById('count-sedang-label');
      const countSelesaiLabel = document.getElementById('count-selesai-label');
      const searchInput = document.getElementById('member-book-search');
      const resetSearchBtn = document.getElementById('reset-search-btn');
      const tabButtons = document.querySelectorAll('.tab-btn');

      function createBookCard(book) {
        let statusText = 'Telah Dipinjam';
        let statusIcon = 'check_circle';
        if (book.status === 'menunggu') {
          statusText = 'Menunggu Persetujuan';
          statusIcon = 'hourglass_top';
        } else if (book.status === 'sedang') {
          statusText = 'Sedang Dipinjam';
          statusIcon = 'schedule';
        } else if (book.status === 'ditolak') {
          statusText = 'Ditolak';
          statusIcon = 'cancel';
        }

        return `
          <article class="rounded-xl bg-light-surface-container-low border-2 border-light-primary p-gutter-md flex gap-gutter-md items-start hover:bg-light-surface transition-colors duration-state-change">
            <!-- Pop Sticker Book Cover Miniature -->
            <img src="${book.coverImage}" alt="Sampul ${book.title}" onerror="this.onerror=null;this.src='{{ asset(config('stitch_covers.placeholder')) }}'" class="w-16 h-24 rounded-lg object-cover border-2 border-light-primary shrink-0 shadow-sm bg-light-surface-container" />

            <!-- Book Details -->
            <div class="flex-1 min-w-0 flex flex-col gap-gutter-xs">
              <div class="flex flex-wrap items-start justify-between gap-gutter-xs">
                <div class="flex flex-col">
                  <h4 class="font-title text-title-md text-light-primary leading-snug">${book.title}</h4>
                  <p class="font-body text-body-md text-light-on-surface-variant">${book.author}</p>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full ${book.status === 'ditolak' ? 'bg-pop-coral text-on-pop-coral' : book.accentTag} border-2 border-light-primary font-label text-label-sm shrink-0">
                  <span class="material-symbols-outlined text-label-lg" aria-hidden="true">${statusIcon}</span>
                  <span>${statusText}</span>
                </span>
              </div>

              <div class="flex flex-wrap items-center gap-gutter-xs pt-1">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-surface border border-light-outline text-light-primary font-label text-label-sm">
                  ${book.category}
                </span>
              </div>

              <div class="mt-1 pt-2 border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-xs font-mono text-mono-sm text-light-on-surface-variant">
                <span>${book.status === 'menunggu' || book.status === 'ditolak' ? 'Diajukan' : 'Pinjam'}: ${book.borrowDate}</span>
                <span class="text-light-primary">${book.dueOrReturnLabel}: ${book.dueOrReturnDate}</span>
              </div>
            </div>
          </article>
        `;
      }

      function render() {
        const q = searchQuery.trim().toLowerCase();
        const filtered = booksData.filter(function (b) {
          const matchesQuery = !q ||
            b.title.toLowerCase().includes(q) ||
            b.author.toLowerCase().includes(q) ||
            b.category.toLowerCase().includes(q);
          return matchesQuery;
        });

        const menungguList = filtered.filter(function (b) { return b.status === 'menunggu'; });
        const sedangList = filtered.filter(function (b) { return b.status === 'sedang'; });
        const selesaiList = filtered.filter(function (b) { return b.status === 'selesai' || b.status === 'ditolak'; });

        const showMenunggu = (activeFilter === 'semua' || activeFilter === 'menunggu') && menungguList.length > 0;
        const showSedang = (activeFilter === 'semua' || activeFilter === 'sedang') && sedangList.length > 0;
        const showSelesai = (activeFilter === 'semua' || activeFilter === 'selesai') && selesaiList.length > 0;

        gridMenunggu.innerHTML = menungguList.map(createBookCard).join('');
        gridSedang.innerHTML = sedangList.map(createBookCard).join('');
        gridSelesai.innerHTML = selesaiList.map(createBookCard).join('');

        sectionMenunggu.classList.toggle('hidden', !showMenunggu);
        sectionSedang.classList.toggle('hidden', !showSedang);
        sectionSelesai.classList.toggle('hidden', !showSelesai);

        // Clean top divider on visible sections after the first one
        const visibleSections = [
          { el: sectionMenunggu, show: showMenunggu },
          { el: sectionSedang, show: showSedang },
          { el: sectionSelesai, show: showSelesai }
        ].filter(function (item) { return item.show; });

        visibleSections.forEach(function (item, idx) {
          if (idx === 0) {
            item.el.classList.remove('pt-gutter-md', 'border-t-2', 'border-light-outline-variant');
          } else {
            item.el.classList.add('pt-gutter-md', 'border-t-2', 'border-light-outline-variant');
          }
        });

        let totalShown = 0;
        if (activeFilter === 'semua') totalShown = filtered.length;
        else if (activeFilter === 'menunggu') totalShown = menungguList.length;
        else if (activeFilter === 'sedang') totalShown = sedangList.length;
        else totalShown = selesaiList.length;

        emptyState.classList.toggle('hidden', totalShown > 0);
        visibleCountBadge.textContent = 'Menampilkan ' + totalShown + ' buku';
        countMenungguLabel.textContent = menungguList.length + ' buku menunggu';
        countSedangLabel.textContent = sedangList.length + ' buku aktif';
        countSelesaiLabel.textContent = selesaiList.length + ' buku selesai';
      }

      tabButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
          activeFilter = btn.getAttribute('data-filter');
          tabButtons.forEach(function (b) {
            const isSelected = b === btn;
            b.setAttribute('aria-selected', isSelected ? 'true' : 'false');
            if (isSelected) {
              b.classList.remove('bg-light-surface-container', 'text-light-on-surface-variant', 'hover:bg-light-surface-container-high');
              b.classList.add('bg-pop-yellow', 'text-on-pop-yellow');
            } else {
              b.classList.remove('bg-pop-yellow', 'text-on-pop-yellow');
              b.classList.add('bg-light-surface-container', 'text-light-on-surface-variant', 'hover:bg-light-surface-container-high');
            }
          });
          render();
        });
      });

      searchInput.addEventListener('input', function (e) {
        searchQuery = e.target.value;
        render();
      });

      resetSearchBtn.addEventListener('click', function () {
        searchQuery = '';
        searchInput.value = '';
        render();
      });

      render();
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
