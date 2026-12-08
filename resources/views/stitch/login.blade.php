<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk — Sawa&#39;s Digital Library</title>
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

    <!-- Centered Auth Container -->
    <main class="flex-1 w-full max-w-5xl mx-auto px-gutter-md md:px-page-margin py-gutter-xl flex flex-col items-center justify-center gap-gutter-lg">

      <!-- Auth Card with Cute Sticker Accents -->
      <section aria-label="Masuk ke Sawa&#39;s Digital Library" class="relative w-full max-w-sm">

        <!-- Cute Floating Pop Sticker: Top Left Smiling Star -->
        <div class="hidden sm:block absolute -top-5 -left-5 -rotate-12 pointer-events-none" aria-hidden="true">
          <svg width="44" height="44" viewBox="0 0 64 64" fill="none">
            <path d="M32 6L39.5 21.5L56.5 24L44 36L47 53L32 45L17 53L20 36L7.5 24L24.5 21.5L32 6Z" fill="#FFD600" stroke="#1E1B2E" stroke-width="2.5" stroke-linejoin="round"></path>
            <circle cx="27" cy="30" r="2" fill="#1E1B2E"></circle>
            <circle cx="37" cy="30" r="2" fill="#1E1B2E"></circle>
            <path d="M28 35.5C30 37.5 34 37.5 36 35.5" stroke="#1E1B2E" stroke-width="2" stroke-linecap="round"></path>
          </svg>
        </div>

        <!-- Cute Floating Pop Sticker: Bottom Right Blue Flower -->
        <div class="hidden sm:block absolute -bottom-5 -right-5 rotate-12 pointer-events-none" aria-hidden="true">
          <svg width="46" height="46" viewBox="0 0 64 64" fill="none">
            <circle cx="32" cy="16" r="9" fill="#0099FF" stroke="#1E1B2E" stroke-width="2.5"></circle>
            <circle cx="47" cy="27" r="9" fill="#0099FF" stroke="#1E1B2E" stroke-width="2.5"></circle>
            <circle cx="41" cy="45" r="9" fill="#0099FF" stroke="#1E1B2E" stroke-width="2.5"></circle>
            <circle cx="23" cy="45" r="9" fill="#0099FF" stroke="#1E1B2E" stroke-width="2.5"></circle>
            <circle cx="17" cy="27" r="9" fill="#0099FF" stroke="#1E1B2E" stroke-width="2.5"></circle>
            <circle cx="32" cy="32" r="10" fill="#FF4785" stroke="#1E1B2E" stroke-width="2.5"></circle>
            <circle cx="29" cy="31" r="1.5" fill="#FFFFFF"></circle>
            <circle cx="35" cy="31" r="1.5" fill="#FFFFFF"></circle>
            <path d="M29.5 35C31 36.5 33 36.5 34.5 35" stroke="#FFFFFF" stroke-width="1.6" stroke-linecap="round"></path>
          </svg>
        </div>

        <!-- Main Card -->
        <div class="w-full rounded-xl bg-light-surface border-2 border-light-primary p-gutter-lg shadow-md flex flex-col gap-gutter-md">

          <!-- Brand Header -->
          <div class="flex flex-col items-center text-center gap-gutter-xs">
            <div class="w-11 h-11 rounded-full bg-pop-yellow border-2 border-light-primary flex items-center justify-center shrink-0" aria-hidden="true">
              <svg class="w-6 h-6" viewBox="0 0 28 28" fill="none">
                <rect x="4" y="6" width="10" height="16" rx="2" fill="#FFFFFF" stroke="#1E1B2E" stroke-width="2"></rect>
                <rect x="14" y="6" width="10" height="16" rx="2" fill="#FF4785" stroke="#1E1B2E" stroke-width="2"></rect>
                <circle cx="8.5" cy="13" r="1.3" fill="#1E1B2E"></circle>
                <circle cx="19" cy="13" r="1.3" fill="#1E1B2E"></circle>
                <path d="M7.5 16C8.3 17 9.5 17 10.2 16" stroke="#FF4785" stroke-width="1.6" stroke-linecap="round"></path>
              </svg>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <h1 class="font-headline text-headline-md text-light-primary leading-none" data-design-text-token="headline-md">
                Sawa&#39;s Digital Library
              </h1>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                Masuk untuk melihat rak buku dan catatan bacamu
              </p>
            </div>
          </div>

          <!-- Login Form: Email, Username, Password -->
          <form id="login-form" method="post" action="{{ route('login.submit') }}" class="flex flex-col gap-gutter-sm">
            @csrf

            <!-- Email Input -->
            <div class="flex flex-col gap-gutter-xs">
              <label for="login-email" class="font-label text-label-lg text-light-primary" data-design-text-token="label-lg">
                Email
              </label>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined text-title-md text-light-outline absolute left-3.5 pointer-events-none" aria-hidden="true">mail</span>
                <input id="login-email" name="email" type="email" required value="{{ old('email') }}" autocomplete="email" placeholder="sawa@perpustakaan.id" class="w-full pl-10 pr-4 py-2 rounded-md bg-light-surface-container-low text-light-on-surface placeholder:text-light-outline border-2 border-light-primary focus:border-pop-blue focus:outline-none focus:ring-2 focus:ring-pop-yellow font-body text-body-md">
              </div>
            </div>

            <!-- Username Input -->
            <div class="flex flex-col gap-gutter-xs">
              <label for="login-username" class="font-label text-label-lg text-light-primary" data-design-text-token="label-lg">
                Username
              </label>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined text-title-md text-light-outline absolute left-3.5 pointer-events-none" aria-hidden="true">person</span>
                <input id="login-username" name="username" type="text" required value="{{ old('username') }}" autocomplete="username" placeholder="sawabaca" class="w-full pl-10 pr-4 py-2 rounded-md bg-light-surface-container-low text-light-on-surface placeholder:text-light-outline border-2 border-light-primary focus:border-pop-blue focus:outline-none focus:ring-2 focus:ring-pop-yellow font-body text-body-md">
              </div>
            </div>

            <!-- Password Input with Toggle -->
            <div class="flex flex-col gap-gutter-xs">
              <div class="flex items-center justify-between gap-gutter-sm">
                <label for="login-password" class="font-label text-label-lg text-light-primary" data-design-text-token="label-lg">
                  Password
                </label>
                <a href="#lupa-password" class="font-label text-label-sm text-light-secondary hover:underline" data-design-text-token="label-sm">
                  Lupa password?
                </a>
              </div>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined text-title-md text-light-outline absolute left-3.5 pointer-events-none" aria-hidden="true">lock</span>
                <input id="login-password" name="password" type="password" required autocomplete="current-password" placeholder="••••••••" class="w-full pl-10 pr-12 py-2 rounded-md bg-light-surface-container-low text-light-on-surface placeholder:text-light-outline border-2 border-light-primary focus:border-pop-blue focus:outline-none focus:ring-2 focus:ring-pop-yellow font-body text-body-md">
                <button id="toggle-password" type="button" aria-label="Tampilkan password" aria-pressed="false" class="absolute right-2.5 inline-flex items-center justify-center w-8 h-8 rounded-full text-light-on-surface-variant hover:bg-light-surface-container transition-colors duration-state-change ease-state-change">
                  <span id="toggle-password-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                </button>
              </div>
            </div>

            <!-- Inline Feedback Banner -->
            <div id="login-feedback" class="@if(!$errors->any() && !session('success')) hidden @endif rounded-md border-2 border-light-primary p-gutter-sm font-label text-label-sm {{ $errors->any() ? 'bg-pop-coral' : 'bg-pop-green' }}" role="status" aria-live="polite" data-design-text-token="label-sm">@if($errors->any()){{ $errors->first() }}@elseif(session('success')){{ session('success') }}@endif</div>

            <!-- Submit Button -->
            <button type="submit" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full bg-pop-yellow text-on-pop-yellow border-2 border-light-primary font-label text-label-lg hover:bg-pop-green hover:text-on-pop-green transition-colors duration-state-change ease-state-change mt-1" data-design-text-token="label-lg">
              <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <rect x="4" y="4" width="16" height="16" rx="4" fill="#FF4785" stroke="#1E1B2E" stroke-width="1.8"></rect>
                <circle cx="9.5" cy="11" r="1.2" fill="#FFFFFF"></circle>
                <circle cx="14.5" cy="11" r="1.2" fill="#FFFFFF"></circle>
                <path d="M9.5 14.5C10.5 15.8 13.5 15.8 14.5 14.5" stroke="#FFFFFF" stroke-width="1.5" stroke-linecap="round"></path>
              </svg>
              <span>Masuk ke Perpustakaan</span>
            </button>
          </form>

          <!-- Subtle Footer Link -->
          <div class="pt-gutter-sm border-t-2 border-light-outline-variant flex items-center justify-center gap-gutter-xs text-center">
            <span class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Belum punya akun?</span>
            <a href="#daftar" class="font-label text-label-lg text-light-tertiary hover:underline" data-design-text-token="label-lg">Daftar sekarang</a>
          </div>
        </div>
      </section>

    </main>
  </div>

  <script>
    const passwordInput = document.getElementById("login-password");
    const toggleBtn = document.getElementById("toggle-password");
    const toggleIcon = document.getElementById("toggle-password-icon");
    toggleBtn.addEventListener("click", function () {
      const showing = passwordInput.type === "password";
      passwordInput.type = showing ? "text" : "password";
      toggleIcon.textContent = showing ? "visibility_off" : "visibility";
      toggleBtn.setAttribute("aria-pressed", showing ? "true" : "false");
      toggleBtn.setAttribute("aria-label", showing ? "Sembunyikan password" : "Tampilkan password");
    });
  </script>


</body></html>