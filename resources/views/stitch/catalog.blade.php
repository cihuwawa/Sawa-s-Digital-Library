<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rak Buku — Sawa&#39;s Digital Library</title>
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
          <label for="catalog-search" class="sr-only">Cari judul buku, penulis, atau kategori</label>
          <div class="relative flex items-center">
            <svg class="w-5 h-5 absolute left-3.5 pointer-events-none" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <circle cx="10.5" cy="10.5" r="6" fill="#FFFFFF" stroke="#FFD600" stroke-width="3"></circle>
              <line x1="15.5" y1="15.5" x2="20.5" y2="20.5" stroke="#00C46B" stroke-width="3" stroke-linecap="round"></line>
            </svg>
            <input id="catalog-search" type="search" placeholder="Cari judul buku atau penulis..." class="w-full pl-10 pr-4 py-2 rounded-full bg-light-surface-container-low text-light-on-surface placeholder:text-light-outline border-2 border-light-outline-variant focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-body text-body-md">
          </div>
        </div>

        <!-- Nav Buttons + Profile Icon -->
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
            <a href="#katalog-buku" aria-current="page" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-pop-yellow text-on-pop-yellow border-2 border-light-primary font-label text-label-lg whitespace-nowrap" data-design-text-token="label-lg">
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

          <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('profile') }}" aria-label="Profil {{ auth()->user()->name }}" title="Profil &amp; Kelola Perpustakaan" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-pop-pink text-on-pop-pink border-2 border-light-primary hover:bg-pop-yellow hover:text-on-pop-yellow transition-colors duration-state-change ease-state-change shrink-0">

            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">person</span>
          </a>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main id="katalog-buku" class="flex-1 w-full max-w-6xl mx-auto px-gutter-md md:px-page-margin py-gutter-lg flex flex-col gap-gutter-lg">

      <!-- 1. Catalog Header & Summary Badges -->
      <section aria-label="Header Rak Buku" class="rounded-xl bg-light-surface-container-low border-2 border-light-primary p-gutter-lg flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
          <span class="inline-flex items-center gap-1.5 w-fit px-3 py-0.5 rounded-full bg-pop-yellow text-on-pop-yellow border-2 border-light-primary font-label text-label-sm" data-design-text-token="label-sm">
            <span class="material-symbols-outlined text-label-lg" aria-hidden="true">library_books</span>
            <span>Selamat datang di</span>
          </span>
          <h1 class="font-headline text-headline-lg text-light-primary leading-tight" data-design-text-token="headline-lg">
            Rak Buku
          </h1>
          <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
            Happy to see u here! selamat menjelajahi koleksi buku-bukuku yaa
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-gutter-sm shrink-0">
          <div class="rounded-xl bg-light-surface border-2 border-light-primary px-4 py-2.5 flex items-center gap-gutter-sm">
            <span class="w-9 h-9 rounded-lg bg-pop-blue text-on-pop-blue border-2 border-light-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu_book</span>
            </span>
            <div class="flex flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant">Total Koleksi</span>
              <span id="stat-total" class="font-headline text-title-lg text-light-primary tabular-nums">20 buku</span>
            </div>
          </div>

          <div class="rounded-xl bg-light-surface border-2 border-light-primary px-4 py-2.5 flex items-center gap-gutter-sm">
            <span class="w-9 h-9 rounded-lg bg-pop-green text-on-pop-green border-2 border-light-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">check_circle</span>
            </span>
            <div class="flex flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant">Tersedia</span>
              <span id="stat-available" class="font-headline text-title-lg text-light-primary tabular-nums">12 buku</span>
            </div>
          </div>

          <div class="rounded-xl bg-light-surface border-2 border-light-primary px-4 py-2.5 flex items-center gap-gutter-sm">
            <span class="w-9 h-9 rounded-lg bg-pop-pink text-on-pop-pink border-2 border-light-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">auto_stories</span>
            </span>
            <div class="flex flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant">Dipinjam</span>
              <span id="stat-borrowed" class="font-headline text-title-lg text-light-primary tabular-nums">8 buku</span>
            </div>
          </div>
        </div>
      </section>

      <!-- 2. Interactive Filter & Sort Controls -->
      <section aria-label="Filter dan Urutkan Katalog" class="rounded-xl bg-light-surface border-2 border-light-primary p-gutter-md flex flex-col gap-gutter-md">
        <!-- Category Pills -->
        <div class="flex flex-wrap items-center gap-gutter-xs" role="group" aria-label="Filter kategori buku">
          <span class="font-label text-label-sm text-light-on-surface-variant mr-1">Kategori:</span>
          <button type="button" data-cat="Semua" class="cat-chip px-3.5 py-1.5 rounded-full bg-light-primary text-light-on-primary border-2 border-light-primary font-label text-label-sm cursor-pointer">Semua</button>
          <button type="button" data-cat="Misteri &amp; Thriller" class="cat-chip px-3.5 py-1.5 rounded-full bg-light-surface text-light-primary border-2 border-light-primary hover:bg-pop-yellow hover:text-on-pop-yellow font-label text-label-sm cursor-pointer">Misteri &amp; Thriller</button>
          <button type="button" data-cat="Fiksi &amp; Sastra" class="cat-chip px-3.5 py-1.5 rounded-full bg-light-surface text-light-primary border-2 border-light-primary hover:bg-pop-yellow hover:text-on-pop-yellow font-label text-label-sm cursor-pointer">Fiksi &amp; Sastra</button>
          <button type="button" data-cat="Fiksi &amp; Fantasi" class="cat-chip px-3.5 py-1.5 rounded-full bg-light-surface text-light-primary border-2 border-light-primary hover:bg-pop-yellow hover:text-on-pop-yellow font-label text-label-sm cursor-pointer">Fiksi &amp; Fantasi</button>
        </div>

        <!-- Status, Language & Sort Row -->
        <div class="flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-sm border-t-2 border-light-outline-variant">
          <div class="flex flex-wrap items-center gap-gutter-sm">
            <div class="flex items-center gap-gutter-xs">
              <label for="filter-status" class="font-label text-label-sm text-light-on-surface-variant">Status:</label>
              <select id="filter-status" class="pl-3.5 pr-8 py-1.5 rounded-full bg-light-surface-container-low text-light-primary border-2 border-light-primary focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-label text-label-sm">
                <option value="Semua">Semua Status</option>
                <option value="Tersedia">Tersedia</option>
                <option value="Sedang Dipinjam">Sedang Dipinjam</option>
              </select>
            </div>

            <div class="flex items-center gap-gutter-xs">
              <label for="filter-lang" class="font-label text-label-sm text-light-on-surface-variant">Bahasa:</label>
              <select id="filter-lang" class="pl-3.5 pr-8 py-1.5 rounded-full bg-light-surface-container-low text-light-primary border-2 border-light-primary focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-label text-label-sm">
                <option value="Semua">Semua Bahasa</option>
                <option value="Indonesia">Indonesia</option>
                <option value="Inggris">Inggris</option>
                <option value="Korea">Korea</option>
              </select>
            </div>

            <div class="flex items-center gap-gutter-xs">
              <label for="sort-books" class="font-label text-label-sm text-light-on-surface-variant">Urutkan:</label>
              <select id="sort-books" class="pl-3.5 pr-8 py-1.5 rounded-full bg-light-surface-container-low text-light-primary border-2 border-light-primary focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-label text-label-sm">
                <option value="default">Urutan Rak (1–20)</option>
                <option value="title-asc">Judul (A–Z)</option>
                <option value="year-desc">Tahun Terbaru</option>
              </select>
            </div>
          </div>

          <span id="catalog-count-badge" class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-light-surface-container text-light-primary border-2 border-light-primary font-mono text-mono-sm tabular-nums">
            Menampilkan 20 dari 20 buku
          </span>
        </div>
      </section>

      <!-- 3. Catalog Grid (4 Columns on Desktop) -->
      <section aria-label="Daftar Katalog Buku">
        <div id="catalog-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
          <!-- Populated by JS -->
        </div>

        <!-- Empty State -->
        <div id="empty-state" class="hidden py-12 flex flex-col items-center justify-center text-center gap-gutter-sm rounded-xl bg-light-surface-container-low border-2 border-dashed border-light-outline">
          <span class="material-symbols-outlined text-headline-lg text-light-outline" aria-hidden="true">search_off</span>
          <p class="font-title text-title-md text-light-primary">Tidak ada buku yang cocok dengan filter atau pencarianmu.</p>
          <button type="button" id="reset-filters-btn" class="px-4 py-1.5 rounded-full bg-pop-yellow text-on-pop-yellow border-2 border-light-primary font-label text-label-sm cursor-pointer">
            Reset Semua Filter
          </button>
        </div>
      </section>

    </main>

    <!-- Book Detail & Borrow Modal -->
    <div id="book-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-gutter-md bg-light-on-background/40" role="dialog" aria-modal="true" aria-labelledby="modal-title">
      <div class="w-full max-w-md rounded-xl bg-light-surface border-2 border-light-primary p-gutter-lg shadow-lg flex flex-col gap-gutter-md">
        <div class="flex items-start justify-between gap-gutter-md">
          <div class="flex flex-col gap-1">
            <span id="modal-badges" class="inline-flex flex-wrap items-center gap-1.5"></span>
            <h2 id="modal-title" class="font-headline text-headline-md text-light-primary" data-design-text-token="headline-md">Judul Buku</h2>
            <p id="modal-author" class="font-label text-label-lg text-light-on-surface-variant" data-design-text-token="label-lg">Penulis</p>
          </div>
          <button id="close-modal" type="button" aria-label="Tutup detail buku" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface text-light-primary border-2 border-light-primary hover:bg-pop-pink hover:text-on-pop-pink transition-colors duration-state-change ease-state-change shrink-0">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
          </button>
        </div>

        <div class="grid grid-cols-3 gap-gutter-xs rounded-lg bg-light-surface-container-low border border-light-outline-variant p-gutter-sm text-center">
          <div class="flex flex-col">
            <span class="font-label text-label-sm text-light-on-surface-variant">Kategori</span>
            <span id="modal-category" class="font-label text-label-sm text-light-primary">-</span>
          </div>
          <div class="flex flex-col">
            <span class="font-label text-label-sm text-light-on-surface-variant">Bahasa</span>
            <span id="modal-language" class="font-label text-label-sm text-light-primary">-</span>
          </div>
          <div class="flex flex-col">
            <span class="font-label text-label-sm text-light-on-surface-variant">Tahun</span>
            <span id="modal-year" class="font-mono text-mono-sm text-light-primary">-</span>
          </div>
        </div>

        <p id="modal-note" class="font-body text-body-md text-light-on-surface bg-light-surface-container-low p-gutter-md rounded-md border border-light-outline-variant" data-design-text-token="body-md">
          Catatan bacaan...
        </p>

        <button id="modal-borrow-btn" type="button" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full bg-pop-yellow text-on-pop-yellow border-2 border-light-primary font-label text-label-lg hover:bg-pop-green hover:text-on-pop-green transition-colors duration-state-change ease-state-change cursor-pointer" data-design-text-token="label-lg">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">bookmark_add</span>
          <span id="modal-borrow-label">Pinjam Buku</span>
        </button>
      </div>
    </div>

    <!-- Footer -->
    <footer class="w-full border-t-2 border-light-outline-variant bg-light-surface-container-low mt-auto">
      <div class="max-w-6xl mx-auto px-gutter-md md:px-page-margin py-gutter-md flex items-center justify-center">
        <span class="font-label text-label-sm text-light-on-surface-variant">
          Sawa&#39;s Digital Library
        </span>
      </div>
    </footer>

  </div>

  <script data-stitch-original-script="28dc6aa843972f59===../../images/covers/01_absolute_justice.jpg|||5162566187b3ebf6===../../images/covers/02_cinderella_addiction.jpg|||aa8e4853e2971058===../../images/covers/03_the_dead_returns.jpg|||a5eac9bfdaafb389===../../images/covers/04_holy_mother.jpg|||26bd60035df979be===../../images/covers/05_scheduled_suicide_day.jpg|||88f3ac1be522b069===../../images/covers/06_girls_in_the_dark.jpg|||8a08ff9bc3a82dab===../../images/covers/07_real_face.jpg|||d71e9b70ae607b06===../../images/covers/08_weathering_with_you.jpg|||006d3076293f7625===../../images/covers/09_kimino_nawa.jpg|||5f65f3bf60f86474===../../images/covers/10_be_with_you.jpg|||b6f9210a24325eff===../../images/covers/11_anatomical_shape_of_a_heart.jpg|||573968de43369731===../../images/covers/12_penance.jpg|||818928e4e8cffdd2===../../images/covers/13_confession.jpg|||669bcaf589a4dad2===../../images/covers/14_epiphany.jpg|||d322b139f2b2cd01===../../images/covers/15_second_sister.jpg|||e7b26feae02f70dd===../../images/covers/16_my_brilliant_life.jpg|||be3652fa86153fc1===../../images/covers/17_bumi.jpg|||5174ef4bee909829===../../images/covers/18_laut_bercerita.jpg|||8e819fe900b8d956===../../images/covers/19_dallergurt.jpg|||d8958505e61fc652===../../images/covers/20_frozen_dead_glace.jpg">
    (function () {
      const books = @json($booksData);

      let activeCategory = 'Semua';
      let activeStatus = 'Semua';
      let activeLanguage = 'Semua';
      let sortOrder = 'default';
      let searchQuery = '';
      let selectedBookId = null;

      const gridEl = document.getElementById('catalog-grid');
      const emptyState = document.getElementById('empty-state');
      const countBadge = document.getElementById('catalog-count-badge');
      const searchInput = document.getElementById('catalog-search');
      const filterStatus = document.getElementById('filter-status');
      const filterLang = document.getElementById('filter-lang');
      const sortBooks = document.getElementById('sort-books');
      const resetBtn = document.getElementById('reset-filters-btn');
      const catChips = document.querySelectorAll('.cat-chip');

      const modal = document.getElementById('book-modal');
      const closeModalBtn = document.getElementById('close-modal');
      const modalTitle = document.getElementById('modal-title');
      const modalAuthor = document.getElementById('modal-author');
      const modalBadges = document.getElementById('modal-badges');
      const modalCategory = document.getElementById('modal-category');
      const modalLanguage = document.getElementById('modal-language');
      const modalYear = document.getElementById('modal-year');
      const modalNote = document.getElementById('modal-note');
      const modalBorrowBtn = document.getElementById('modal-borrow-btn');
      const modalBorrowLabel = document.getElementById('modal-borrow-label');

      function updateStats() {
        const availableCount = books.filter(b => b.available > 0).length;
        const borrowedCount = books.filter(b => b.status === 'Sedang Dipinjam').length;
        document.getElementById('stat-total').textContent = books.length + ' buku';
        document.getElementById('stat-available').textContent = availableCount + ' buku';
        document.getElementById('stat-borrowed').textContent = borrowedCount + ' buku';
        const headerBorrowedEl = document.getElementById('header-borrowed-count');
        if (headerBorrowedEl) headerBorrowedEl.textContent = 'Dipinjam: ' + borrowedCount;
      }

      function renderCatalog() {
        const q = searchQuery.trim().toLowerCase();
        let list = books.filter(b => {
          const matchCat = activeCategory === 'Semua' || b.category === activeCategory;
          const matchStatus = activeStatus === 'Semua' || b.status === activeStatus;
          const matchLang = activeLanguage === 'Semua' || b.language === activeLanguage;
          const matchQuery = !q ||
            b.title.toLowerCase().includes(q) ||
            b.author.toLowerCase().includes(q) ||
            b.category.toLowerCase().includes(q) ||
            b.language.toLowerCase().includes(q);
          return matchCat && matchStatus && matchLang && matchQuery;
        });

        if (sortOrder === 'title-asc') {
          list = list.slice().sort((a, b) => a.title.localeCompare(b.title));
        } else if (sortOrder === 'year-desc') {
          list = list.slice().sort((a, b) => b.year - a.year);
        }

        countBadge.textContent = 'Menampilkan ' + list.length + ' dari ' + books.length + ' buku';
        emptyState.classList.toggle('hidden', list.length > 0);
        gridEl.classList.toggle('hidden', list.length === 0);

        gridEl.innerHTML = list.map(book => {
          const isAvailable = book.available > 0;
          const hasBorrowedCopy = book.status === 'Sedang Dipinjam';
          const statusClass = !hasBorrowedCopy
            ? 'bg-pop-green text-on-pop-green'
            : 'bg-pop-pink text-on-pop-pink';
          const statusIcon = hasBorrowedCopy ? 'schedule' : 'check_circle';

          return `
            <article class="rounded-xl bg-light-surface border-2 border-light-primary p-gutter-md flex flex-col justify-between gap-gutter-md hover:-translate-y-0.5 transition-transform duration-state-change shadow-sm">
              <div class="flex flex-col gap-gutter-sm">
                <!-- Cover Thumbnail + Status -->
                <div class="flex items-start justify-between gap-gutter-sm">
                  <img
                    src="${book.coverImage}" onerror="this.onerror=null;this.src='{{ asset(config('stitch_covers.placeholder')) }}'"
                    alt="Sampul ${book.title}"
                   
                    class="w-16 h-24 rounded-lg object-cover border-2 border-light-primary shrink-0 shadow-sm bg-light-surface-container"
                  />

                  <div class="flex flex-col items-end gap-1.5">
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full ${statusClass} border-2 border-light-primary font-label text-label-sm">
                      <span class="material-symbols-outlined text-label-lg" aria-hidden="true">${statusIcon}</span>
                      <span>${book.status}</span>
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-primary border border-light-outline font-mono text-mono-sm">
                      ${book.language}
                    </span>
                  </div>
                </div>

                <!-- Title & Author -->
                <div class="flex flex-col gap-0.5">
                  <p class="font-title text-title-md text-light-primary leading-snug">${book.title}</p>
                  <p class="font-body text-body-md text-light-on-surface-variant">${book.author}</p>
                </div>
              </div>

              <!-- Footer Meta & Pinjam Button -->
              <div class="pt-gutter-sm border-t-2 border-light-outline-variant flex items-center justify-between gap-gutter-xs">
                <span class="font-label text-label-sm text-light-on-surface-variant">${book.category}</span>
                <a
                  href="{{ route('loans.create') }}?book=${book.id}"
                  class="inline-flex items-center gap-1 px-3.5 py-1 rounded-full ${isAvailable ? 'bg-pop-yellow text-on-pop-yellow hover:bg-pop-green hover:text-on-pop-green' : 'bg-light-surface-container text-light-primary hover:bg-pop-yellow hover:text-on-pop-yellow'} border-2 border-light-primary font-label text-label-sm transition-colors duration-state-change shrink-0"
                >
                  <span class="material-symbols-outlined text-label-lg" aria-hidden="true">bookmark_add</span>
                  <span>Pinjam</span>
                </a>
              </div>
            </article>
          `;
        }).join('');

        gridEl.querySelectorAll('[data-open-book]').forEach(btn => {
          btn.addEventListener('click', () => {
            openModal(Number(btn.getAttribute('data-open-book')));
          });
        });
      }

      function openModal(bookId) {
        const book = books.find(b => b.id === bookId);
        if (!book) return;
        selectedBookId = bookId;

        const isAvailable = book.available > 0;
        const hasBorrowedCopy = book.status === 'Sedang Dipinjam';
        modalTitle.textContent = book.title;
        modalAuthor.textContent = book.author;
        modalCategory.textContent = book.category;
        modalLanguage.textContent = book.language;
        modalYear.textContent = book.year;
        modalNote.textContent = book.note;

        modalBadges.innerHTML = `
          <span class="px-2.5 py-0.5 rounded-full ${hasBorrowedCopy ? 'bg-pop-pink text-on-pop-pink' : 'bg-pop-green text-on-pop-green'} border-2 border-light-primary font-label text-label-sm">${book.status}</span>
          <span class="px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-primary border border-light-outline font-mono text-mono-sm">Stok: ${book.stock}</span>
        `;

        modalBorrowLabel.textContent = isAvailable ? 'Ajukan Pinjam Buku' : 'Kembalikan Buku';
        modal.classList.remove('hidden');
      }

      closeModalBtn.addEventListener('click', () => modal.classList.add('hidden'));
      modal.addEventListener('click', (e) => {
        if (e.target === modal) modal.classList.add('hidden');
      });

      modalBorrowBtn.addEventListener('click', () => {
        const book = books.find(b => b.id === selectedBookId);
        if (!book) return;
        if (book.available > 0) {
          window.location.href = `{{ route('loans.create') }}?book=${book.id}`;
        } else {
          window.location.href = `{{ route('profile') }}`;
        }
      });

      catChips.forEach(chip => {
        chip.addEventListener('click', () => {
          activeCategory = chip.getAttribute('data-cat');
          catChips.forEach(c => {
            const active = c === chip;
            c.classList.toggle('bg-light-primary', active);
            c.classList.toggle('text-light-on-primary', active);
            c.classList.toggle('bg-light-surface', !active);
            c.classList.toggle('text-light-primary', !active);
          });
          renderCatalog();
        });
      });

      searchInput.addEventListener('input', (e) => {
        searchQuery = e.target.value;
        renderCatalog();
      });

      filterStatus.addEventListener('change', (e) => {
        activeStatus = e.target.value;
        renderCatalog();
      });

      filterLang.addEventListener('change', (e) => {
        activeLanguage = e.target.value;
        renderCatalog();
      });

      sortBooks.addEventListener('change', (e) => {
        sortOrder = e.target.value;
        renderCatalog();
      });

      resetBtn.addEventListener('click', () => {
        activeCategory = 'Semua';
        activeStatus = 'Semua';
        activeLanguage = 'Semua';
        sortOrder = 'default';
        searchQuery = '';
        searchInput.value = '';
        filterStatus.value = 'Semua';
        filterLang.value = 'Semua';
        sortBooks.value = 'default';
        catChips.forEach((c, idx) => {
          const active = idx === 0;
          c.classList.toggle('bg-light-primary', active);
          c.classList.toggle('text-light-on-primary', active);
          c.classList.toggle('bg-light-surface', !active);
          c.classList.toggle('text-light-primary', !active);
        });
        renderCatalog();
      });

      updateStats();
      renderCatalog();
    })();
  </script>


</body></html>
