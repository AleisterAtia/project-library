<style>
    /* --- PERBAIKAN: Gunakan selector spesifik agar tidak bocor ke Dashboard --- */
    
    /* 1. Background Image HANYA di Halaman Login */
    .fi-body.fi-page-auth-login {
        background-image: url('https://images.unsplash.com/photo-1521587760476-6c12a4b040da?q=80&w=2070&auto=format&fit=crop') !important;
        background-size: cover !important;
        background-position: center !important;
        background-repeat: no-repeat !important;
        background-attachment: fixed !important;
    }

    /* Overlay Gelap HANYA di Halaman Login */
    .fi-body.fi-page-auth-login::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.4); /* Gelapkan 40% */
        z-index: -1;
    }

    /* 2. Kotak Login (Glassmorphism) */
    .fi-page-auth-login .fi-simple-main {
        background-color: rgba(255, 255, 255, 0.85) !important;
        backdrop-filter: blur(10px) !important;
        border: 1px solid rgba(255, 255, 255, 0.5);
        border-radius: 1.5rem !important;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5) !important;
    }

    /* 3. Perbaikan Warna Teks (Hanya di dalam kotak login) */
    .fi-page-auth-login .fi-simple-main h1, 
    .fi-page-auth-login .fi-simple-main h2, 
    .fi-page-auth-login .fi-simple-main span, 
    .fi-page-auth-login .fi-simple-main label,
    .fi-page-auth-login .fi-simple-main div {
        color: #1f2937 !important; /* Hitam/Abu Gelap */
    }

    .fi-page-auth-login .fi-simple-header-heading {
        color: #111827 !important;
        font-weight: 800 !important;
    }

    /* 4. Input Field */
    .fi-page-auth-login .fi-simple-main input {
        background-color: #ffffff !important;
        border: 1px solid #d1d5db !important;
        color: #000000 !important;
    }
    
    .fi-page-auth-login .fi-simple-main input:focus {
        border-color: #2563eb !important;
        ring-color: #2563eb !important;
    }

    /* 5. Logo (Tetap Putih di Login agar kontras) */
    .fi-page-auth-login .fi-logo {
        color: #ffffff !important;
        text-shadow: 0 2px 4px rgba(0,0,0,0.5);
    }
</style>