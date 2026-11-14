import React, { useState } from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import PageLoadingOverlay from '@/Components/PageLoadingOverlay';

export default function Login() {
    const [showPassword, setShowPassword] = useState(false);

    const { data, setData, post, processing, errors, reset } = useForm({
        email: '',
        password: '',
        remember: false,
    });

    const submit = (e) => {
        e.preventDefault();
        post('/login', {
            onFinish: () => reset('password'),
        });
    };

    return (
        <div className="min-h-screen w-full relative flex flex-col lg:flex-row bg-[#f8fafc] font-sans antialiased selection:bg-[#0077b6] selection:text-white overflow-hidden">
            <Head title="Login Portal - SIBAS" />
            <PageLoadingOverlay />

            {/* ============================================================== */}
            {/* SISI KIRI (LIGHT / BRAND ARTWORK & BRANDING)                   */}
            {/* ============================================================== */}
            <div className="flex-1 flex flex-col justify-between p-6 sm:p-10 lg:p-14 relative z-10 min-h-[340px] lg:min-h-screen bg-[#f8fafc]">
                
                {/* 1. Header Logo & Instansi (Pojok Kiri Atas) */}
                <div className="flex items-center gap-3.5">
                    <div className="w-11 h-11 rounded-2xl bg-[#0077b6] text-white flex items-center justify-center font-black text-lg shadow-md shadow-sky-600/25">
                        <i className="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <h1 className="font-black text-base sm:text-lg tracking-tight text-slate-900 leading-tight">
                            SIBAS PRESENSI
                        </h1>
                        <p className="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                            Seni Budaya & Absensi Ekstrakurikuler
                        </p>
                    </div>
                </div>

                {/* 2. Visual Artwork / Ilustrasi Pusat: Siswa & Presensi Digital */}
                <div className="my-auto py-8 flex flex-col items-center justify-center relative">
                    {/* Background Soft Organic Blob Aura */}
                    <div className="absolute w-72 sm:w-96 h-72 sm:h-96 bg-gradient-to-tr from-sky-200/50 via-teal-100/40 to-blue-100/30 rounded-[45%_55%_65%_35%/50%_45%_55%_50%] blur-xl pointer-events-none animate-pulse"></div>

                    {/* Ilustrasi Vektor Siswa Melakukan Absensi Presensi Digital */}
                    <div className="relative z-10 w-full max-w-md flex flex-col items-center text-center">
                        <svg
                            className="w-72 h-64 sm:w-88 sm:h-76 drop-shadow-sm"
                            viewBox="0 0 420 340"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            {/* ── Floor / Base Podium ── */}
                            <ellipse cx="210" cy="290" rx="160" ry="24" fill="#e2e8f0" />
                            <ellipse cx="210" cy="285" rx="145" ry="18" fill="#e0f2fe" />
                            <ellipse cx="210" cy="282" rx="110" ry="12" fill="#bae6fd" fillOpacity="0.4" />

                            {/* ── Center: Terminal Kios Presensi Digital ── */}
                            {/* Stand / Pole */}
                            <rect x="204" y="160" width="12" height="122" rx="6" fill="#cbd5e1" />
                            <ellipse cx="210" cy="282" rx="28" ry="7" fill="#94a3b8" />
                            
                            {/* Kiosk Screen Frame */}
                            <rect x="180" y="95" width="60" height="92" rx="12" fill="#004e7c" stroke="#0077b6" strokeWidth="3" />
                            {/* Screen Glass */}
                            <rect x="185" y="102" width="50" height="78" rx="8" fill="#f8fafc" />
                            
                            {/* Screen Content: Checkmark Success Badge */}
                            <circle cx="210" cy="128" r="16" fill="#10b981" />
                            <path d="M202 128 L207 133 L218 122" stroke="white" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round" />
                            
                            {/* Screen Lines / Info */}
                            <rect x="192" y="152" width="36" height="4" rx="2" fill="#0077b6" />
                            <rect x="195" y="160" width="30" height="3" rx="1.5" fill="#94a3b8" />
                            <rect x="198" y="166" width="24" height="3" rx="1.5" fill="#cbd5e1" />

                            {/* NFC / RFID Tap Signal Waves on Machine */}
                            <path d="M210 84 C 196 84, 186 90, 182 96" stroke="#0077b6" strokeWidth="2.5" strokeLinecap="round" fill="none" opacity="0.7" />
                            <path d="M210 77 C 190 77, 178 86, 172 94" stroke="#38bdf8" strokeWidth="2" strokeLinecap="round" fill="none" opacity="0.5" />

                            {/* ── SISWA LAKI-LAKI (Kiri: Melakukan Tap Kartu Presensi) ── */}
                            <g id="siswa-cowok">
                                {/* Kaki & Sepatu */}
                                <rect x="110" y="240" width="12" height="46" rx="6" fill="#1e293b" />
                                <rect x="128" y="240" width="12" height="46" rx="6" fill="#334155" />
                                <ellipse cx="113" cy="286" rx="9" ry="5" fill="#0f172a" />
                                <ellipse cx="137" cy="286" rx="9" ry="5" fill="#0f172a" />

                                {/* Celana Sekolah (Abu-abu SMA/SMK) */}
                                <path d="M106 205 L144 205 L142 245 L126 245 L124 220 L122 245 L106 245 Z" fill="#475569" />

                                {/* Kemeja Seragam Putih & Dasi Biru */}
                                <path d="M102 145 C 102 145, 125 140, 146 145 L144 208 L104 208 Z" fill="#f8fafc" stroke="#cbd5e1" strokeWidth="1.5" />
                                {/* Dasi Sekolah */}
                                <polygon points="122,148 126,148 127,180 124,186 121,180" fill="#0077b6" />
                                <polygon points="120,145 128,145 126,151 122,151" fill="#005f93" />

                                {/* Tas Ransel Sekolah di Punggung */}
                                <rect x="92" y="146" width="14" height="42" rx="7" fill="#0077b6" />
                                <path d="M102 148 C 96 156, 96 178, 103 186" stroke="#005f93" strokeWidth="3" fill="none" />

                                {/* Tangan Kanan Mengulurkan Kartu Siswa ke Scanner */}
                                <path d="M136 152 C 148 152, 165 138, 184 136" stroke="#fbcfe8" strokeWidth="9" strokeLinecap="round" />
                                {/* Kartu Siswa Digital (NFC Card) */}
                                <rect x="175" y="127" width="20" height="14" rx="2.5" fill="#0284c7" stroke="#38bdf8" strokeWidth="1" transform="rotate(-10 175 127)" />
                                <rect x="178" y="132" width="14" height="2" fill="white" transform="rotate(-10 178 132)" />
                                <circle cx="180" cy="130" r="1.5" fill="#facc15" />

                                {/* Leher & Kepala Siswa */}
                                <rect x="119" y="132" width="10" height="15" rx="3" fill="#fbcfe8" />
                                <circle cx="124" cy="118" r="18" fill="#fbcfe8" />
                                
                                {/* Wajah Senyum & Mata */}
                                <circle cx="129" cy="116" r="2" fill="#1e293b" />
                                <path d="M127 122 C 129 125, 133 125, 135 122" stroke="#1e293b" strokeWidth="1.5" strokeLinecap="round" fill="none" />

                                {/* Rambut Rapi Siswa */}
                                <path d="M108 116 C 108 100, 122 96, 136 100 C 142 102, 144 110, 142 114 C 137 106, 128 106, 122 108 C 117 110, 112 112, 108 116 Z" fill="#1e293b" />
                            </g>

                            {/* ── SISWI PEREMPUAN (Kanan: Membawa Buku/Jurnal Presensi & Ponsel) ── */}
                            <g id="siswi-cewek">
                                {/* Kaki & Sepatu */}
                                <rect x="282" y="244" width="11" height="42" rx="5.5" fill="#1e293b" />
                                <rect x="298" y="244" width="11" height="42" rx="5.5" fill="#334155" />
                                <ellipse cx="285" cy="286" rx="8.5" ry="5" fill="#0f172a" />
                                <ellipse cx="306" cy="286" rx="8.5" ry="5" fill="#0f172a" />

                                {/* Rok Lipit Sekolah (Abu-abu / Navy) */}
                                <path d="M276 206 L316 206 L324 245 L268 245 Z" fill="#475569" />
                                <line x1="284" y1="206" x2="280" y2="245" stroke="#334155" strokeWidth="1" />
                                <line x1="296" y1="206" x2="296" y2="245" stroke="#334155" strokeWidth="1" />
                                <line x1="308" y1="206" x2="312" y2="245" stroke="#334155" strokeWidth="1" />

                                {/* Kemeja Putih Seragam */}
                                <path d="M275 146 C 275 146, 296 141, 317 146 L315 208 L277 208 Z" fill="#f8fafc" stroke="#cbd5e1" strokeWidth="1.5" />
                                
                                {/* Rompi / Dasi Seragam */}
                                <polygon points="293,148 299,148 297,178 296,183 294,178" fill="#0284c7" />

                                {/* Buku Jurnal Presensi Eskul di Tangan Kiri */}
                                <rect x="264" y="162" width="16" height="24" rx="3" fill="#0077b6" transform="rotate(15 264 162)" />
                                <rect x="267" y="165" width="12" height="18" rx="2" fill="#38bdf8" transform="rotate(15 267 165)" />
                                
                                {/* Tangan Siswi Membawa Buku & Ponsel */}
                                <path d="M280 154 C 272 160, 268 174, 274 182" stroke="#fbcfe8" strokeWidth="7" strokeLinecap="round" fill="none" />
                                <path d="M312 154 C 322 162, 322 176, 318 186" stroke="#fbcfe8" strokeWidth="7" strokeLinecap="round" fill="none" />
                                {/* Smartphone di Tangan Kanan */}
                                <rect x="316" y="174" width="10" height="18" rx="2" fill="#0f172a" />
                                <rect x="317.5" y="176" width="7" height="13" rx="1" fill="#10b981" />

                                {/* Leher & Kepala Siswi */}
                                <rect x="291" y="133" width="10" height="14" rx="3" fill="#fbcfe8" />
                                <circle cx="296" cy="119" r="17" fill="#fbcfe8" />

                                {/* Wajah Senyum & Mata */}
                                <circle cx="291" cy="117" r="2" fill="#1e293b" />
                                <path d="M287 123 C 289 126, 293 126, 295 123" stroke="#1e293b" strokeWidth="1.5" strokeLinecap="round" fill="none" />

                                {/* Rambut Siswi Rapi / Ponytail */}
                                <path d="M280 117 C 280 101, 294 97, 308 101 C 314 104, 316 112, 313 118 C 308 108, 298 108, 292 110 C 286 112, 283 114, 280 117 Z" fill="#1e293b" />
                                {/* Kuncir Belakang */}
                                <ellipse cx="316" cy="114" rx="6" ry="11" fill="#1e293b" transform="rotate(20 316 114)" />
                                <circle cx="313" cy="110" r="3.5" fill="#0077b6" />
                            </g>

                            {/* ── Decorative Floating Elements (Aura Edukasi & Presensi) ── */}
                            {/* Floating Checkmark Pill Kiri Atas */}
                            <g transform="translate(85, 90)">
                                <rect width="48" height="24" rx="12" fill="#ffffff" filter="drop-shadow(0 4px 6px rgba(0,0,0,0.06))" />
                                <circle cx="12" cy="12" r="7" fill="#10b981" />
                                <path d="M9 12 L11 14 L15 10" stroke="white" strokeWidth="1.5" strokeLinecap="round" />
                                <rect x="23" y="9" width="18" height="3" rx="1.5" fill="#0077b6" />
                                <rect x="23" y="14" width="12" height="2.5" rx="1" fill="#94a3b8" />
                            </g>

                            {/* Floating Time / Attendance Badge Kanan Atas */}
                            <g transform="translate(290, 80)">
                                <circle cx="15" cy="15" r="15" fill="#ffffff" filter="drop-shadow(0 4px 6px rgba(0,0,0,0.06))" />
                                <circle cx="15" cy="15" r="11" fill="#e0f2fe" />
                                <path d="M15 9 L15 15 L19 15" stroke="#0077b6" strokeWidth="2" strokeLinecap="round" />
                            </g>

                            {/* Sparkles / Bintang Keaktifan */}
                            <path d="M175 60 L177 65 L182 65 L178 68 L179 73 L175 70 L171 73 L172 68 L168 65 L173 65 Z" fill="#f59e0b" />
                            <path d="M255 65 L256.5 69 L260.5 69 L257.5 71.5 L258.5 75.5 L255 73 L251.5 75.5 L252.5 71.5 L249.5 69 L253.5 69 Z" fill="#38bdf8" />
                            
                            <circle cx="95" cy="135" r="4" fill="#0077b6" fillOpacity="0.15" />
                            <circle cx="335" cy="130" r="5" fill="#0077b6" fillOpacity="0.15" />
                            <circle cx="210" cy="55" r="3" fill="#10b981" fillOpacity="0.4" />
                        </svg>

                        <h2 className="text-xl sm:text-2xl font-black text-slate-800 tracking-tight mt-3">
                            Presensi Digital Siswa
                        </h2>
                        <p className="text-xs sm:text-sm text-slate-500 font-medium max-w-sm mt-1.5 leading-relaxed">
                            Pencatatan absensi ekstrakurikuler & seni budaya terintegrasi, transparan, dan akurat secara real-time.
                        </p>
                    </div>
                </div>

                {/* 3. Footer Kiri (Copyright) */}
                <div className="pt-4 border-t border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between text-[11px] text-slate-400 gap-2">
                    <p>© {new Date().getFullYear()} SIBAS Aneka Absen • Sistem Presensi Terpadu</p>
                    <Link href="/" className="text-sky-600 hover:text-sky-700 font-bold transition-colors inline-flex items-center gap-1">
                        <span>Lihat Portal Publik</span>
                        <i className="bi bi-arrow-right"></i>
                    </Link>
                </div>
            </div>

            {/* ============================================================== */}
            {/* SISI KANAN (DEEP BRAND BLUE WITH ORGANIC CURVE & DIRECT FORM)  */}
            {/* ============================================================== */}
            <div className="w-full lg:w-[48%] xl:w-[44%] relative bg-[#004e7c] text-white flex flex-col justify-between p-8 sm:p-12 lg:p-16 z-20 min-h-[580px] lg:min-h-screen">
                
                {/* Organic Curve SVG Overlay (Menyambungkan sisi kiri & kanan tanpa patahan) */}
                <svg
                    className="hidden lg:block absolute inset-y-0 -left-[68px] h-full w-[70px] text-[#004e7c] pointer-events-none preserve-3d"
                    viewBox="0 0 100 800"
                    fill="currentColor"
                    preserveAspectRatio="none"
                >
                    <path d="M100 0 C 15 220, 0 380, 80 560 C 110 630, 100 740, 100 800 Z" />
                </svg>

                {/* Background Subtle Radial Glow */}
                <div className="absolute top-1/4 right-0 w-80 h-80 bg-sky-400/10 rounded-full blur-3xl pointer-events-none"></div>
                <div className="absolute bottom-10 left-10 w-60 h-60 bg-[#0077b6]/30 rounded-full blur-2xl pointer-events-none"></div>

                {/* 1. Header Bagian Form */}
                <div className="relative z-10 flex items-center justify-between">
                    <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-sky-200 text-xs font-semibold backdrop-blur-xs border border-white/10">
                        <span className="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Gateway Autentikasi</span>
                    </div>

                    <Link
                        href="/"
                        className="text-xs text-sky-200 hover:text-white transition-colors font-medium flex items-center gap-1.5"
                    >
                        <i className="bi bi-house-door"></i>
                        <span className="hidden sm:inline">Beranda</span>
                    </Link>
                </div>

                {/* 2. Login Form Langsung di Atas Kanvas (TANPA CARD TAMBAHAN!) */}
                <div className="relative z-10 my-auto py-8 space-y-7 max-w-md w-full mx-auto">
                    
                    {/* Title & Greeting */}
                    <div className="space-y-2">
                        <h2 className="text-3xl sm:text-4xl font-black tracking-tight text-white">
                            Login
                        </h2>
                        <p className="text-xs sm:text-sm text-sky-200/90 font-normal leading-relaxed">
                            Masuk untuk mengelola presensi, jadwal, dan jurnal kegiatan.
                        </p>
                    </div>

                    {/* Error Alert (jika validasi/kredensial gagal) */}
                    {errors.email && (
                        <div className="p-4 bg-rose-500/20 border border-rose-400/40 rounded-2xl text-xs font-bold text-rose-100 flex items-start gap-3 backdrop-blur-md animate-in fade-in">
                            <i className="bi bi-exclamation-octagon-fill text-rose-300 text-base shrink-0 mt-0.5"></i>
                            <div className="leading-relaxed">{errors.email}</div>
                        </div>
                    )}

                    {/* Form Elements */}
                    <form onSubmit={submit} className="space-y-5">
                        
                        {/* Input 1: Username / Email */}
                        <div className="space-y-1.5">
                            <label
                                htmlFor="email"
                                className="block text-xs font-bold uppercase tracking-wider text-sky-100/90"
                            >
                                Username / Email Resmi
                            </label>
                            <div className="relative flex items-center">
                                <span className="absolute left-4.5 text-sky-200/60 text-sm pointer-events-none">
                                    <i className="bi bi-person"></i>
                                </span>
                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    value={data.email}
                                    onChange={(e) => setData('email', e.target.value)}
                                    required
                                    autoComplete="email"
                                    placeholder="Ketik email resmi atau NIP / NISN"
                                    className="w-full bg-black/25 hover:bg-black/30 focus:bg-black/40 text-white placeholder:text-sky-200/40 text-sm font-medium rounded-full py-3.5 pl-11 pr-5 border border-white/15 focus:border-sky-300 focus:outline-none focus:ring-2 focus:ring-sky-400/30 transition-all shadow-inner"
                                />
                            </div>
                        </div>

                        {/* Input 2: Password Keamanan */}
                        <div className="space-y-1.5">
                            <div className="flex items-center justify-between">
                                <label
                                    htmlFor="password"
                                    className="block text-xs font-bold uppercase tracking-wider text-sky-100/90"
                                >
                                    Password
                                </label>
                                <span className="text-[11px] text-sky-200/70 hover:text-sky-100 cursor-pointer transition-colors">
                                    Lupa Password?
                                </span>
                            </div>
                            <div className="relative flex items-center">
                                <span className="absolute left-4.5 text-sky-200/60 text-sm pointer-events-none">
                                    <i className="bi bi-lock"></i>
                                </span>
                                <input
                                    type={showPassword ? 'text' : 'password'}
                                    name="password"
                                    id="password"
                                    value={data.password}
                                    onChange={(e) => setData('password', e.target.value)}
                                    required
                                    autoComplete="current-password"
                                    placeholder="Ketik password keamanan"
                                    className="w-full bg-black/25 hover:bg-black/30 focus:bg-black/40 text-white placeholder:text-sky-200/40 text-sm font-medium rounded-full py-3.5 pl-11 pr-12 border border-white/15 focus:border-sky-300 focus:outline-none focus:ring-2 focus:ring-sky-400/30 transition-all shadow-inner"
                                />
                                <button
                                    type="button"
                                    onClick={() => setShowPassword(!showPassword)}
                                    className="absolute right-4 text-sky-200/60 hover:text-white transition-colors p-1"
                                    tabIndex={-1}
                                >
                                    <i className={`bi ${showPassword ? 'bi-eye-slash' : 'bi-eye'} text-sm`}></i>
                                </button>
                            </div>
                            {errors.password && (
                                <p className="text-[11px] text-rose-300 font-semibold pl-2">{errors.password}</p>
                            )}
                        </div>

                        {/* Checkbox Ingat Saya */}
                        <div className="flex items-center justify-between pt-1">
                            <label className="flex items-center gap-2.5 cursor-pointer select-none text-xs text-sky-100/90 font-medium">
                                <input
                                    type="checkbox"
                                    name="remember"
                                    checked={data.remember}
                                    onChange={(e) => setData('remember', e.target.checked)}
                                    className="w-4 h-4 rounded border-white/20 bg-black/25 text-[#0077b6] focus:ring-sky-400/50 cursor-pointer"
                                />
                                <span>Ingat kredensial login</span>
                            </label>
                        </div>

                        {/* Submit Button Pill (Full Rounded Clean Solid Accent) */}
                        <div className="pt-3">
                            <button
                                type="submit"
                                disabled={processing}
                                className="w-full py-3.5 px-6 rounded-full bg-gradient-to-r from-[#00b4d8] to-[#0077b6] hover:from-[#0096c7] hover:to-[#005f93] text-white font-black text-xs sm:text-sm tracking-wider uppercase shadow-xl shadow-sky-950/40 hover:shadow-2xl transition-all transform active:scale-98 disabled:opacity-50 disabled:pointer-events-none flex items-center justify-center gap-2"
                            >
                                {processing ? (
                                    <>
                                        <div className="w-4 h-4 rounded-full border-2 border-white border-t-transparent animate-spin"></div>
                                        <span>Memverifikasi...</span>
                                    </>
                                ) : (
                                    <>
                                        <span>Masuk ke Dashboard</span>
                                        <i className="bi bi-arrow-right text-base"></i>
                                    </>
                                )}
                            </button>
                        </div>
                    </form>

                    {/* Pemberitahuan Pembuatan Akun Terpusat */}
                    <div className="text-center pt-2">
                        <p className="text-xs text-sky-200/80 leading-relaxed">
                            Belum memiliki akun petugas? <br className="hidden sm:inline" />
                            <span className="text-white font-semibold underline decoration-sky-300 underline-offset-2">
                                Hubungi Administrator Kesiswaan
                            </span>
                        </p>
                    </div>
                </div>

                {/* 3. Footer Kanan (Terms & Pusat Bantuan) */}
                <div className="relative z-10 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between text-[11px] text-sky-200/70 gap-2">
                    <span className="hover:text-white transition-colors cursor-pointer">
                        Syarat & Ketentuan Layanan
                    </span>
                    <span className="text-right">
                        Butuh Bantuan? <span className="text-white font-semibold">admin@sekolah.sch.id</span>
                    </span>
                </div>
            </div>
        </div>
    );
}
