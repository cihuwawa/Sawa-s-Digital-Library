<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Peminjaman Buku — Sawa&#39;s Digital Library</title>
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

    <!-- Top Navigation Bar (Matches SawaDigitalDiaryPop.html & SawaCatalogPop.html) -->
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
          <label for="header-search" class="sr-only">Cari judul buku atau penulis</label>
          <div class="relative flex items-center">
            <svg class="w-5 h-5 absolute left-3.5 pointer-events-none" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <circle cx="10.5" cy="10.5" r="6" fill="#FFFFFF" stroke="#FFD600" stroke-width="3"></circle>
              <line x1="15.5" y1="15.5" x2="20.5" y2="20.5" stroke="#00C46B" stroke-width="3" stroke-linecap="round"></line>
            </svg>
            <input id="header-search" type="search" placeholder="Cari judul buku atau penulis..." class="w-full pl-10 pr-4 py-2 rounded-full bg-light-surface-container-low text-light-on-surface placeholder:text-light-outline border-2 border-light-outline-variant focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-body text-body-md">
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

          <a href="{{ route('profile') }}" aria-label="Profil Anggota Rina Putri" title="Lihat Profil Anggota" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-pop-pink text-on-pop-pink border-2 border-light-primary hover:bg-pop-yellow hover:text-on-pop-yellow transition-colors duration-state-change ease-state-change shrink-0">

            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">person</span>
          </a>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main id="form-peminjaman" class="flex-1 w-full max-w-6xl mx-auto px-gutter-md md:px-page-margin py-gutter-lg flex flex-col gap-gutter-lg">

      <!-- Breadcrumb & Page Header -->
      <div class="flex flex-col gap-gutter-xs">
        <a href="{{ route('books') }}" class="inline-flex items-center gap-1.5 w-fit font-label text-label-sm text-light-tertiary hover:underline" data-design-text-token="label-sm">
          <span class="material-symbols-outlined text-label-lg" aria-hidden="true">arrow_back</span>
          <span>Kembali ke Rak Buku</span>
        </a>
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-sm">
          <div>
            <h1 class="font-headline text-headline-lg text-light-primary leading-tight" data-design-text-token="headline-lg">
              Formulir Peminjaman Buku
            </h1>
            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
              Lengkapi data peminjaman di bawah ini untuk mengajukan pinjaman buku ke admin perpustakaan.
            </p>
          </div>
          <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-pop-pink text-on-pop-pink border-2 border-light-primary font-label text-label-sm w-fit shrink-0">
            <span class="material-symbols-outlined text-label-lg" aria-hidden="true">pending_actions</span>
            <span>Status Awal: Menunggu Persetujuan</span>
          </span>
        </div>
      </div>

      <!-- Success Banner (shown on form submit) -->
      <div id="borrow-success-banner" class="@if(!session('success') && !$errors->any()) hidden @endif rounded-xl bg-pop-green text-on-pop-green border-2 border-light-primary p-gutter-md flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
        <div class="flex items-center gap-gutter-sm">
          <span class="material-symbols-outlined text-headline-md shrink-0" aria-hidden="true">check_circle</span>
          <div class="flex flex-col">
            <p class="font-title text-title-md text-light-primary">Pengajuan peminjaman berhasil dikirim!</p>
            <p id="borrow-success-text" class="font-body text-body-md text-light-primary">{{ session('success') ?: $errors->first() }}</p>
          </div>
        </div>
        <a href="{{ route('profile') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-light-surface text-light-primary border-2 border-light-primary font-label text-label-sm hover:bg-pop-yellow transition-colors shrink-0">
          <span>Lihat di Profil Saya</span>
          <span class="material-symbols-outlined text-label-lg" aria-hidden="true">arrow_forward</span>
        </a>
      </div>

      <!-- Two-Column Grid: Form (Left) & Book Summary + Rules (Right) -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">

        <!-- Left Column: Borrowing Form -->
        <section aria-label="Formulir Pengajuan Pinjam" class="lg:col-span-7 rounded-xl bg-light-surface border-2 border-light-primary p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
          <div class="pb-gutter-sm border-b-2 border-light-outline-variant flex items-center gap-gutter-sm">
            <span class="w-9 h-9 rounded-lg bg-pop-yellow text-on-pop-yellow border-2 border-light-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">edit_document</span>
            </span>
            <div>
              <h2 class="font-headline text-headline-md text-light-primary leading-none" data-design-text-token="headline-md">
                Detail Pengajuan Pinjaman
              </h2>
              <p class="font-label text-label-sm text-light-on-surface-variant mt-0.5">Isi pilihan buku, identitas anggota, dan durasi pinjam</p>
            </div>
          </div>

          <form id="borrow-form" method="post" action="{{ route('loans.store') }}" class="flex flex-col gap-gutter-md">
            @csrf
            <!-- Book Selector -->
            <div class="flex flex-col gap-gutter-xs">
              <label for="borrow-book-select" class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">
                Pilih Buku yang Ingin Dipinjam
              </label>
              <select id="borrow-book-select" name="book_id" required class="w-full pl-4 pr-10 py-2.5 rounded-full bg-light-surface-container-low text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-body text-body-md">
                <!-- Populated by JS -->
              </select>
            </div>

            <!-- Member Info -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label for="borrow-member-name" class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">
                  Nama Lengkap Anggota
                </label>
                <input id="borrow-member-name" type="text" value="{{ auth()->user()->name }}" readonly class="w-full px-4 py-2.5 rounded-full bg-light-surface-container-low text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-body text-body-md">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="borrow-member-id" class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">
                  Nomor Anggota
                </label>
                <input id="borrow-member-id" type="text" value="{{ auth()->user()->member_code }}" readonly class="w-full px-4 py-2.5 rounded-full bg-light-surface-container-low text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-mono text-mono-sm">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label for="borrow-email" class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">
                  Email Anggota
                </label>
                <input id="borrow-email" type="email" value="{{ auth()->user()->email }}" readonly class="w-full px-4 py-2.5 rounded-full bg-light-surface-container-low text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-body text-body-md">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="borrow-phone" class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">
                  Nomor HP / WhatsApp
                </label>
                <input id="borrow-phone" name="phone" type="tel" value="{{ auth()->user()->phone }}" readonly class="w-full px-4 py-2.5 rounded-full bg-light-surface-container-low text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-mono text-mono-sm">
              </div>
            </div>

            <!-- Dates & Duration -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label for="borrow-date" class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">
                  Tanggal Pinjam
                </label>
                <input id="borrow-date" name="borrow_date" type="date" value="{{ now()->toDateString() }}" required class="w-full px-4 py-2.5 rounded-full bg-light-surface-container-low text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-mono text-mono-sm">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="borrow-duration" class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">
                  Durasi Pinjam
                </label>
                <select id="borrow-duration" name="duration" class="w-full pl-4 pr-8 py-2.5 rounded-full bg-light-surface-container-low text-light-on-surface border-2 border-light-primary focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-body text-body-md">
                  <option value="7">7 Hari</option>
                  <option value="14">14 Hari</option>
                </select>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="borrow-return-date" class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">
                  Batas Kembali
                </label>
                <input id="borrow-return-date" type="text" readonly value="15 Des 2026" class="w-full px-4 py-2.5 rounded-full bg-light-surface-container text-light-primary border-2 border-light-primary font-mono text-mono-sm">
              </div>
            </div>

            <!-- Optional Note -->
            <div class="flex flex-col gap-gutter-xs">
              <label for="borrow-note" class="font-label text-label-sm text-light-primary" data-design-text-token="label-sm">
                Catatan untuk Admin (Opsional)
              </label>
              <textarea id="borrow-note" name="note" rows="2" placeholder="Contoh: Akan diambil sore ini sepulang kuliah..." class="w-full px-4 py-2.5 rounded-lg bg-light-surface-container-low text-light-on-surface placeholder:text-light-outline border-2 border-light-primary focus:border-pop-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-pop-yellow font-body text-body-md"></textarea>
            </div>

            <!-- Submit Row -->
            <div class="pt-gutter-sm flex flex-wrap items-center justify-end gap-gutter-sm">
              <a href="{{ route('books') }}" class="px-5 py-2.5 rounded-full bg-light-surface text-light-primary border-2 border-light-primary font-label text-label-lg hover:bg-light-surface-container transition-colors" data-design-text-token="label-lg">
                Batal
              </a>
              <button id="borrow-submit" type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-full bg-pop-yellow text-on-pop-yellow border-2 border-light-primary font-label text-label-lg hover:bg-pop-green hover:text-on-pop-green transition-colors duration-state-change ease-state-change cursor-pointer" data-design-text-token="label-lg">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
                <span>Ajukan Peminjaman</span>
              </button>
            </div>
          </form>
        </section>

        <!-- Right Column: Selected Book Preview + Borrowing Rules -->
        <aside aria-label="Ringkasan Buku dan Aturan Pinjam" class="lg:col-span-5 flex flex-col gap-gutter-md">

          <!-- Selected Book Preview Card -->
          <div class="rounded-xl bg-light-surface-container-low border-2 border-light-primary p-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between">
              <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider" data-design-text-token="label-sm">
                BUKU YANG DIPILIH
              </span>
              <span id="preview-status-badge" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-pop-green text-on-pop-green border-2 border-light-primary font-label text-label-sm">
                Tersedia
              </span>
            </div>

            <div class="flex items-start gap-gutter-md">
              <img id="preview-cover" src="{{ asset(config('stitch_covers.0')) }}" alt="Sampul Absolute Justice" onerror="this.onerror=null;this.src='{{ asset(config('stitch_covers.placeholder')) }}'" class="w-20 h-28 rounded-lg object-cover border-2 border-light-primary shrink-0 shadow-sm bg-light-surface-container">

              <div class="flex flex-col gap-1 min-w-0">
                <h2 id="preview-title" class="font-title text-title-lg text-light-primary leading-snug">Absolute Justice</h2>
                <p id="preview-author" class="font-body text-body-md text-light-on-surface-variant">Rikako Akiyoshi</p>
                <div class="flex flex-wrap items-center gap-1.5 pt-1">
                  <span id="preview-category" class="px-2.5 py-0.5 rounded-full bg-light-surface border border-light-outline text-light-primary font-label text-label-sm">Misteri &amp; Thriller</span>
                  <span id="preview-language" class="px-2.5 py-0.5 rounded-full bg-light-surface border border-light-outline text-light-primary font-mono text-mono-sm">Indonesia</span>
                  <span id="preview-stock" class="px-2.5 py-0.5 rounded-full bg-pop-yellow text-on-pop-yellow border border-light-primary font-mono text-mono-sm">Stok: 2</span>
                </div>
              </div>
            </div>

            <p id="preview-note" class="font-body text-body-md text-light-on-surface bg-light-surface p-gutter-md rounded-lg border border-light-outline-variant">Thriller psikologis tentang lima sahabat yang terikat rahasia masa lalu kelam.</p>
          </div>

          <!-- Borrowing Rules Card -->
          <div class="rounded-xl bg-light-surface border-2 border-light-primary p-gutter-lg flex flex-col gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm">
              <span class="w-8 h-8 rounded-lg bg-pop-blue text-on-pop-blue border-2 border-light-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">info</span>
              </span>
              <h3 class="font-headline text-headline-md text-light-primary" data-design-text-token="headline-md">
                Ketentuan Peminjaman
              </h3>
            </div>

            <ul class="flex flex-col gap-gutter-xs pt-1 font-body text-body-md text-light-on-surface-variant">
              <li class="flex items-start gap-2">
                <span class="material-symbols-outlined text-title-md text-pop-green shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                <span>Maksimal peminjaman aktif adalah 3 buku per anggota.</span>
              </li>
              <li class="flex items-start gap-2">
                <span class="material-symbols-outlined text-title-md text-pop-blue shrink-0 mt-0.5" aria-hidden="true">schedule</span>
                <span>Durasi peminjaman 7 atau 14 hari sejak disetujui admin.</span>
              </li>
              <li class="flex items-start gap-2">
                <span class="material-symbols-outlined text-title-md text-pop-pink shrink-0 mt-0.5" aria-hidden="true">verified_user</span>
                <span>Status pengajuan dapat dipantau langsung di halaman Profil Anggota.</span>
              </li>
            </ul>
          </div>

        </aside>
      </div>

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

  <script data-stitch-original-script="design-assets">
  (function () {
    const books = @json($booksData);
    const bookSelect = document.getElementById('borrow-book-select');
    const borrowSubmit = document.getElementById('borrow-submit');
    const availableBooks = books.filter(book => book.available > 0);
    const requestedBook = Number(new URLSearchParams(window.location.search).get('book'));
    bookSelect.innerHTML = availableBooks.map(book => '<option value="' + book.id + '">' + book.title + ' — ' + book.author + '</option>').join('');
    if (!availableBooks.length) {
      bookSelect.innerHTML = '<option value="">Tidak ada buku tersedia</option>';
      borrowSubmit.disabled = true;
      bookSelect.disabled = true;
    } else if (availableBooks.some(book => book.id === requestedBook)) {
      bookSelect.value = String(requestedBook);
    }
    const borrowDateInput = document.getElementById('borrow-date');
    const durationSelect = document.getElementById('borrow-duration');
    const returnDateInput = document.getElementById('borrow-return-date');
    const monthNames = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    const previewCover = document.getElementById('preview-cover');
    function updatePreview() {
      const selected = availableBooks.find(b => b.id === Number(bookSelect.value)) || availableBooks[0];
      if (!selected) return;
      if (selected.coverImage) previewCover.src = selected.coverImage;
      previewCover.alt = 'Sampul ' + selected.title;
      document.getElementById('preview-year').textContent = selected.year || '—';
      document.getElementById('preview-title').textContent = selected.title;
      document.getElementById('preview-author').textContent = selected.author;
      document.getElementById('preview-category').textContent = selected.category;
      document.getElementById('preview-language').textContent = selected.language;
      document.getElementById('preview-stock').textContent = 'Stok: ' + selected.available;
      document.getElementById('preview-note').textContent = selected.note;
    }
    function updateReturnDate() {
      if (!borrowDateInput.value) return;
      const base = new Date(borrowDateInput.value + 'T00:00:00');
      base.setDate(base.getDate() + Number(durationSelect.value));
      returnDateInput.value = String(base.getDate()).padStart(2,'0') + ' ' + monthNames[base.getMonth()] + ' ' + base.getFullYear();
    }
    bookSelect.addEventListener('change', updatePreview);
    borrowDateInput.addEventListener('change', updateReturnDate);
    durationSelect.addEventListener('change', updateReturnDate);
    updatePreview(); updateReturnDate();
  })();
  </script>


</body></html>
