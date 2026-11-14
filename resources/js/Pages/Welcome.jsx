import React, { useState, useMemo, useEffect, useRef } from 'react';
import { Head, Link } from '@inertiajs/react';
import gsap from 'gsap';

// URL foto asli siswa langsung dari jurnalku.smkwikrama.sch.id
const JURNALKU_STUDENTS = [
    'https://is3.cloudhost.id/disk4pps-wk/jurnalku/photo_profile/student/12510778_1787797087.png', // Siswa 1
    'https://is3.cloudhost.id/disk4pps-wk/jurnalku/photo_profile/student/12410134_1759194952.jpg', // Siswa 2
    'https://is3.cloudhost.id/disk4pps-wk/jurnalku/photo_profile/student/12510779_1758253087.jpg', // Siswa 3
    'https://is3.cloudhost.id/disk4pps-wk/jurnalku/photo_profile/student/12510780_1758507255.jpg', // Siswa 4
    'https://jurnalku.smkwikrama.sch.id/storage/jurnalku/photo_profile/student/12410137_1733709362.jpg', // Siswa 5
    'https://is3.cloudhost.id/disk4pps-wk/jurnalku/photo_profile/student/12510783_1778118177.jpeg', // Siswa 6
    'https://is3.cloudhost.id/disk4pps-wk/jurnalku/photo_profile/student/12410141_1758073597.jpg', // Siswa 7
    'https://is3.cloudhost.id/disk4pps-wk/jurnalku/photo_profile/student/12510793_1759127357.jpg', // Siswa 8
    'https://is3.cloudhost.id/disk4pps-wk/jurnalku/photo_profile/student/12611442_1793927426.jpeg', // Siswa 9
];

export default function Welcome({
    eskulsList = [],
    globalAvg = 0,
    totalStudents = 0,
    totalEskuls = 0,
    meetingsProgress = '5 / 9 Pertemuan Selesai',
    topEskul = 'Pramuka Ambalan',
    weeklyTrend = [],
    upcomingSchedules = [],
    auth = {},
}) {
    const [activeTab, setActiveTab] = useState('jadwal'); // 'jadwal' | 'rekap' | 'ruangan'
    const [selectedCategory, setSelectedCategory] = useState('Semua');
    const [searchQuery, setSearchQuery] = useState('');

    // DataTable Controls
    const [entriesPerPage, setEntriesPerPage] = useState(10);
    const [currentPage, setCurrentPage] = useState(1);
    const [sortColumn, setSortColumn] = useState('name');
    const [sortDirection, setSortDirection] = useState('asc'); // 'asc' | 'desc'

    // Modal States
    const [isNisModalOpen, setIsNisModalOpen] = useState(false);
    const [isRoomModalOpen, setIsRoomModalOpen] = useState(false);
    const [selectedEskulDetail, setSelectedEskulDetail] = useState(null);

    // NIS Checker State
    const [nisInput, setNisInput] = useState('');
    const [nisLoading, setNisLoading] = useState(false);
    const [nisResult, setNisResult] = useState(null);
    const [nisError, setNisError] = useState('');

    const categories = ['Semua', 'Pramuka', 'Seni Budaya', 'Olahraga', 'Sains & IT', 'Bahasa'];
    const containerRef = useRef(null);

    // ── Navbar smart scroll state ──────────────────────────────────────────
    const [scrolled, setScrolled] = useState(false);
    const [activeSection, setActiveSection] = useState('');
    const [hoveredNav, setHoveredNav] = useState(null);
    const navItemRefs = useRef({});
    const navContainerRef = useRef(null);
    const [pillRect, setPillRect] = useState(null); // { left, width } relative to nav

    // Scroll listener → switch between flush-top and floating-pill
    useEffect(() => {
        const onScroll = () => setScrolled(window.scrollY > 60);
        window.addEventListener('scroll', onScroll, { passive: true });
        return () => window.removeEventListener('scroll', onScroll);
    }, []);

    // IntersectionObserver → track which section is in view
    useEffect(() => {
        const sectionIds = ['fitur', 'ekstrakurikuler', 'perbandingan', 'faq'];
        const observers = sectionIds.map(id => {
            const el = document.getElementById(id);
            if (!el) return null;
            const obs = new IntersectionObserver(
                ([entry]) => { if (entry.isIntersecting) setActiveSection(id); },
                { threshold: 0.25 }
            );
            obs.observe(el);
            return obs;
        });
        return () => observers.forEach(o => o?.disconnect());
    }, []);

    // Nav items definition
    const navItems = [
        { id: 'fitur',           label: 'Fitur',           href: '#fitur',           type: 'link' },
        { id: 'ekstrakurikuler', label: 'Ekstrakurikuler', href: '#ekstrakurikuler', type: 'link' },
        { id: 'cek-presensi',   label: 'Cek Presensi',    type: 'button' },
        { id: 'perbandingan',   label: 'Keunggulan',       href: '#perbandingan',    type: 'link' },
        { id: 'faq',            label: 'Bantuan',          href: '#faq',             type: 'link' },
    ];

    // Sync pill position → active section (when not hovering)
    useEffect(() => {
        if (hoveredNav) return; // don't override hover
        const el = navItemRefs.current[activeSection];
        if (el && navContainerRef.current) {
            const navRect = navContainerRef.current.getBoundingClientRect();
            const itemRect = el.getBoundingClientRect();
            setPillRect({ left: itemRect.left - navRect.left, width: itemRect.width });
        } else {
            setPillRect(null);
        }
    }, [activeSection, hoveredNav]);

    // GSAP ANIMATIONS
    useEffect(() => {
        const ctx = gsap.context(() => {
            // 1. Hero Text Entrance
            gsap.from('.gsap-badge', {
                y: -15,
                opacity: 0,
                duration: 0.7,
                ease: 'power3.out',
            });

            gsap.from('.gsap-headline', {
                y: 30,
                opacity: 0,
                duration: 0.9,
                delay: 0.15,
                ease: 'power3.out',
            });

            gsap.from('.gsap-subtitle', {
                y: 20,
                opacity: 0,
                duration: 0.8,
                delay: 0.3,
                ease: 'power3.out',
            });

            gsap.from('.gsap-cta', {
                y: 20,
                opacity: 0,
                duration: 0.8,
                delay: 0.45,
                ease: 'power3.out',
            });

            // 2. Hero Interactive Ribbon Entrance
            gsap.from('.gsap-hero-ribbon', {
                scale: 0.94,
                opacity: 0,
                duration: 1.1,
                delay: 0.5,
                ease: 'power2.out',
            });

            // 3. Center Glass Divider Beam Pulse (Subtle Frosted Glass)
            gsap.to('.gsap-laser-beam', {
                boxShadow: '0 0 10px rgba(255, 255, 255, 0.85), 0 0 16px rgba(56, 189, 248, 0.25)',
                duration: 2.2,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut',
            });

            // 4. Moving Student Avatar & Dot Stream (3D Perspective Funnel Motion)
            // Di tengah diperkecil (scale 0.55 - 0.74) dan konvergen ke sumbu tengah
            const streamConfigs = [
                // 9 Primary Avatars (Siswa 1 sampai 9 secara berurutan)
                { cls: '.stream-avatar-1', duration: 15, startY: '20%', midY: '34%', endY: '20%', startScale: 1.15, midScale: 0.70, progress: 0.02 },
                { cls: '.stream-avatar-2', duration: 13, startY: '36%', midY: '42%', endY: '36%', startScale: 1.08, midScale: 0.68, progress: 0.13 },
                { cls: '.stream-avatar-3', duration: 16, startY: '50%', midY: '50%', endY: '50%', startScale: 1.25, midScale: 0.74, progress: 0.24 },
                { cls: '.stream-avatar-4', duration: 14, startY: '66%', midY: '58%', endY: '66%', startScale: 1.10, midScale: 0.70, progress: 0.35 },
                { cls: '.stream-avatar-5', duration: 17, startY: '80%', midY: '66%', endY: '80%', startScale: 1.15, midScale: 0.70, progress: 0.46 },
                { cls: '.stream-avatar-6', duration: 18, startY: '16%', midY: '28%', endY: '16%', startScale: 1.05, midScale: 0.66, progress: 0.57 },
                { cls: '.stream-avatar-7', duration: 13.5, startY: '84%', midY: '68%', endY: '84%', startScale: 1.08, midScale: 0.68, progress: 0.68 },
                { cls: '.stream-avatar-8', duration: 15.5, startY: '28%', midY: '38%', endY: '28%', startScale: 1.12, midScale: 0.72, progress: 0.79 },
                { cls: '.stream-avatar-9', duration: 16.5, startY: '52%', midY: '50%', endY: '52%', startScale: 1.14, midScale: 0.72, progress: 0.90 },

                // 9 Secondary Micro Avatars / Bubbles (Kembali berulang dari Siswa 1 sampai 9)
                { cls: '.stream-bubble-1', duration: 14, startY: '12%', midY: '24%', endY: '12%', startScale: 1.0, midScale: 0.65, progress: 0.07 },
                { cls: '.stream-bubble-2', duration: 16, startY: '44%', midY: '46%', endY: '44%', startScale: 0.95, midScale: 0.62, progress: 0.18 },
                { cls: '.stream-bubble-3', duration: 13, startY: '72%', midY: '62%', endY: '72%', startScale: 1.05, midScale: 0.68, progress: 0.29 },
                { cls: '.stream-bubble-4', duration: 15, startY: '24%', midY: '34%', endY: '24%', startScale: 0.92, midScale: 0.60, progress: 0.40 },
                { cls: '.stream-bubble-5', duration: 17, startY: '58%', midY: '54%', endY: '58%', startScale: 1.0, midScale: 0.64, progress: 0.51 },
                { cls: '.stream-bubble-6', duration: 14.5, startY: '88%', midY: '72%', endY: '88%', startScale: 0.95, midScale: 0.62, progress: 0.62 },
                { cls: '.stream-bubble-7', duration: 13, startY: '30%', midY: '40%', endY: '30%', startScale: 1.02, midScale: 0.66, progress: 0.73 },
                { cls: '.stream-bubble-8', duration: 16, startY: '64%', midY: '56%', endY: '64%', startScale: 0.95, midScale: 0.62, progress: 0.84 },
                { cls: '.stream-bubble-9', duration: 15, startY: '48%', midY: '48%', endY: '48%', startScale: 0.98, midScale: 0.64, progress: 0.95 },

                // 8 Floating Particle Dots ("Titik-titik Berkas")
                { cls: '.stream-dot-1', duration: 12, startY: '10%', midY: '22%', endY: '10%', startScale: 1.2, midScale: 0.60, progress: 0.02 },
                { cls: '.stream-dot-2', duration: 14, startY: '22%', midY: '30%', endY: '22%', startScale: 1.0, midScale: 0.58, progress: 0.14 },
                { cls: '.stream-dot-3', duration: 11.5, startY: '38%', midY: '44%', endY: '38%', startScale: 1.3, midScale: 0.65, progress: 0.26 },
                { cls: '.stream-dot-4', duration: 15, startY: '48%', midY: '48%', endY: '48%', startScale: 0.9, midScale: 0.55, progress: 0.38 },
                { cls: '.stream-dot-5', duration: 13, startY: '62%', midY: '56%', endY: '62%', startScale: 1.1, midScale: 0.60, progress: 0.50 },
                { cls: '.stream-dot-6', duration: 16, startY: '76%', midY: '64%', endY: '76%', startScale: 1.2, midScale: 0.62, progress: 0.62 },
                { cls: '.stream-dot-7', duration: 12.5, startY: '86%', midY: '70%', endY: '86%', startScale: 1.0, midScale: 0.58, progress: 0.74 },
                { cls: '.stream-dot-8', duration: 14.5, startY: '18%', midY: '26%', endY: '18%', startScale: 1.1, midScale: 0.60, progress: 0.86 },

                // 8 Ambient Glow Particles
                { cls: '.stream-particle-1', duration: 11, startY: '14%', midY: '24%', endY: '14%', startScale: 1.1, midScale: 0.55, progress: 0.11 },
                { cls: '.stream-particle-2', duration: 13.5, startY: '32%', midY: '40%', endY: '32%', startScale: 0.9, midScale: 0.50, progress: 0.23 },
                { cls: '.stream-particle-3', duration: 15, startY: '42%', midY: '46%', endY: '42%', startScale: 1.2, midScale: 0.60, progress: 0.36 },
                { cls: '.stream-particle-4', duration: 12, startY: '54%', midY: '52%', endY: '54%', startScale: 1.0, midScale: 0.52, progress: 0.48 },
                { cls: '.stream-particle-5', duration: 14, startY: '68%', midY: '60%', endY: '68%', startScale: 1.1, midScale: 0.56, progress: 0.60 },
                { cls: '.stream-particle-6', duration: 16.5, startY: '82%', midY: '66%', endY: '82%', startScale: 0.9, midScale: 0.50, progress: 0.73 },
                { cls: '.stream-particle-7', duration: 12, startY: '90%', midY: '74%', endY: '90%', startScale: 1.0, midScale: 0.55, progress: 0.85 },
                { cls: '.stream-particle-8', duration: 13, startY: '26%', midY: '36%', endY: '26%', startScale: 1.1, midScale: 0.58, progress: 0.97 },
            ];

            streamConfigs.forEach((st) => {
                const tl = gsap.timeline({ repeat: -1 });
                tl.fromTo(
                    st.cls,
                    { left: '-12%', top: st.startY, scale: st.startScale },
                    {
                        left: '50%',
                        top: st.midY,
                        scale: st.midScale,
                        duration: st.duration * 0.5,
                        ease: 'sine.inOut',
                    }
                ).to(st.cls, {
                    left: '112%',
                    top: st.endY,
                    scale: st.startScale,
                    duration: st.duration * 0.5,
                    ease: 'sine.inOut',
                });

                if (st.progress !== undefined) {
                    tl.progress(st.progress);
                }
            });

            // Gentle floating physics oscillation across multiple wave groups
            gsap.to('.stream-float-a', {
                y: -6,
                duration: 2.3,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut',
            });

            gsap.to('.stream-float-b', {
                y: 6,
                duration: 2.8,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut',
                delay: 0.3,
            });

            gsap.to('.stream-float-c', {
                y: -4,
                duration: 1.9,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut',
                delay: 0.6,
            });
        }, containerRef);

        return () => ctx.revert();
    }, []);

    // Sort Handler
    const handleSort = (column) => {
        if (sortColumn === column) {
            setSortDirection(sortDirection === 'asc' ? 'desc' : 'asc');
        } else {
            setSortColumn(column);
            setSortDirection('asc');
        }
        setCurrentPage(1);
    };

    // Filter and Sort Eskul Records
    const filteredAndSortedEskuls = useMemo(() => {
        let result = eskulsList.filter((item) => {
            const matchesCat = selectedCategory === 'Semua' || item.category === selectedCategory;
            const q = searchQuery.toLowerCase();
            const matchesSearch =
                item.name.toLowerCase().includes(q) ||
                (item.instruktur && item.instruktur.name.toLowerCase().includes(q)) ||
                (item.day && item.day.toLowerCase().includes(q)) ||
                (item.location && item.location.name.toLowerCase().includes(q)) ||
                (item.category && item.category.toLowerCase().includes(q));
            return matchesCat && matchesSearch;
        });

        // Sorting
        result.sort((a, b) => {
            let valA = a[sortColumn] || '';
            let valB = b[sortColumn] || '';

            if (sortColumn === 'instruktur') {
                valA = a.instruktur?.name || '';
                valB = b.instruktur?.name || '';
            } else if (sortColumn === 'students') {
                valA = a.students?.length || a.total_students || 0;
                valB = b.students?.length || b.total_students || 0;
            }

            if (typeof valA === 'string') {
                const cmp = valA.localeCompare(valB);
                return sortDirection === 'asc' ? cmp : -cmp;
            } else {
                return sortDirection === 'asc' ? valA - valB : valB - valA;
            }
        });

        return result;
    }, [eskulsList, selectedCategory, searchQuery, sortColumn, sortDirection]);

    // Pagination calculations
    const totalEntries = filteredAndSortedEskuls.length;
    const totalPages = Math.max(1, Math.ceil(totalEntries / entriesPerPage));
    const startIndex = (currentPage - 1) * entriesPerPage;
    const paginatedEskuls = filteredAndSortedEskuls.slice(startIndex, startIndex + entriesPerPage);

    // Handle NIS Attendance Lookup
    const handleCekPresensi = async (e) => {
        if (e) e.preventDefault();
        if (!nisInput.trim()) return;

        setNisLoading(true);
        setNisError('');
        setNisResult(null);

        try {
            const res = await fetch(`/api/cek-presensi?q=${encodeURIComponent(nisInput.trim())}`);
            const json = await res.json();
            if (res.ok && json.success && json.data && json.data.length > 0) {
                setNisResult(json.data[0]);
            } else {
                setNisError(json.message || 'Data siswa dengan NIS tersebut tidak ditemukan.');
            }
        } catch (err) {
            setNisError('Gagal menghubungi server. Silakan coba kembali.');
        } finally {
            setNisLoading(false);
        }
    };

    return (
        <div ref={containerRef} className="min-h-screen bg-[#fafbfc] text-slate-800 font-sans antialiased selection:bg-[#0077b6] selection:text-white flex flex-col">
            <Head title="SIBAS - Portal Presensi Seni Budaya & Ekstrakurikuler" />

            {/* ============================================================== */}
            {/* 1. SMART NAVBAR — smooth morph: full-width → floating oval      */}
            {/* ============================================================== */}
            <header
                style={{
                    position: 'fixed',
                    top: 0,
                    left: '50%',
                    transform: 'translateX(-50%)',
                    zIndex: 50,
                    width: '100%',
                    maxWidth: scrolled ? '72rem' : '100%',
                    paddingTop: scrolled ? '0.75rem' : '0',
                    paddingLeft: scrolled ? '1rem' : '0',
                    paddingRight: scrolled ? '1rem' : '0',
                    transition: 'max-width 0.5s cubic-bezier(0.4,0,0.2,1), padding 0.5s cubic-bezier(0.4,0,0.2,1)',
                    pointerEvents: 'none',
                }}
            >
                <div
                    style={{
                        display: 'flex',
                        alignItems: 'center',
                        justifyContent: 'space-between',
                        pointerEvents: 'auto',
                        borderRadius: scrolled ? '9999px' : '0px',
                        backgroundColor: scrolled ? 'rgba(255,255,255,0.88)' : 'rgba(255,255,255,1)',
                        backdropFilter: scrolled ? 'blur(14px)' : 'none',
                        WebkitBackdropFilter: scrolled ? 'blur(14px)' : 'none',
                        borderBottom: scrolled ? 'none' : '1px solid rgba(226,232,240,0.6)',
                        border: scrolled ? '1px solid rgba(203,213,225,0.7)' : '0px solid transparent',
                        boxShadow: scrolled
                            ? '0 4px 24px rgba(15,23,42,0.08), 0 1px 4px rgba(15,23,42,0.04)'
                            : '0 1px 3px rgba(15,23,42,0.05)',
                        paddingTop: scrolled ? '0.5rem' : '0.875rem',
                        paddingBottom: scrolled ? '0.5rem' : '0.875rem',
                        paddingLeft: scrolled ? '1.25rem' : '2.5rem',
                        paddingRight: scrolled ? '1.25rem' : '2.5rem',
                        transition: [
                            'border-radius 0.5s cubic-bezier(0.4,0,0.2,1)',
                            'background-color 0.5s cubic-bezier(0.4,0,0.2,1)',
                            'backdrop-filter 0.5s cubic-bezier(0.4,0,0.2,1)',
                            'box-shadow 0.5s cubic-bezier(0.4,0,0.2,1)',
                            'border 0.5s cubic-bezier(0.4,0,0.2,1)',
                            'padding 0.5s cubic-bezier(0.4,0,0.2,1)',
                        ].join(', '),
                    }}
                >
                    {/* Brand Logo */}
                    <Link href="/" className="flex items-center gap-2.5 group flex-shrink-0">
                        <div className="w-8 h-8 rounded-full bg-slate-900 text-white flex items-center justify-center font-black text-xs shadow-sm">
                            <i className="bi bi-shield-check"></i>
                        </div>
                        <span className="font-extrabold text-base tracking-tight text-slate-900">
                            sibas<span className="text-sky-500">.</span>
                        </span>
                    </Link>

                    {/* Center Navigation — single sliding pill that follows cursor */}
                    <nav
                        ref={navContainerRef}
                        className="hidden md:flex items-center gap-0.5 relative"
                        onMouseLeave={() => {
                            setHoveredNav(null);
                            // slide pill to active section on mouse leave
                            const activeSectionId = activeSection;
                            const el = navItemRefs.current[activeSectionId];
                            if (el && navContainerRef.current) {
                                const navRect = navContainerRef.current.getBoundingClientRect();
                                const itemRect = el.getBoundingClientRect();
                                setPillRect({ left: itemRect.left - navRect.left, width: itemRect.width });
                            } else {
                                setPillRect(null);
                            }
                        }}
                    >
                        {/* Single sliding pill — absolutely positioned, moves between items */}
                        <span
                            aria-hidden="true"
                            style={{
                                position: 'absolute',
                                top: 0,
                                bottom: 0,
                                borderRadius: '9999px',
                                backgroundColor: '#1a73e8',
                                opacity: pillRect ? 0.1 : 0,
                                left: pillRect ? `${pillRect.left}px` : 0,
                                width: pillRect ? `${pillRect.width}px` : 0,
                                transition: 'left 0.22s cubic-bezier(0.4,0,0.2,1), width 0.22s cubic-bezier(0.4,0,0.2,1), opacity 0.2s ease',
                                pointerEvents: 'none',
                                zIndex: 0,
                            }}
                        />

                        {navItems.map(item => {
                            const isActive = (hoveredNav ?? activeSection) === item.id;

                            const sharedStyle = {
                                position: 'relative',
                                zIndex: 1,
                                padding: '0.4rem 0.875rem',
                                borderRadius: '9999px',
                                fontSize: '0.75rem',
                                fontWeight: 600,
                                cursor: 'pointer',
                                userSelect: 'none',
                                border: 'none',
                                background: 'transparent',
                                color: isActive ? '#1a73e8' : '#475569',
                                transition: 'color 0.2s ease',
                                display: 'inline-flex',
                                alignItems: 'center',
                                whiteSpace: 'nowrap',
                            };

                            const handleEnter = () => {
                                setHoveredNav(item.id);
                                const el = navItemRefs.current[item.id];
                                if (el && navContainerRef.current) {
                                    const navRect = navContainerRef.current.getBoundingClientRect();
                                    const itemRect = el.getBoundingClientRect();
                                    setPillRect({ left: itemRect.left - navRect.left, width: itemRect.width });
                                }
                            };

                            if (item.type === 'button') {
                                return (
                                    <button
                                        key={item.id}
                                        ref={el => navItemRefs.current[item.id] = el}
                                        onMouseEnter={handleEnter}
                                        onClick={() => setIsNisModalOpen(true)}
                                        style={sharedStyle}
                                    >
                                        {item.label}
                                    </button>
                                );
                            }
                            return (
                                <a
                                    key={item.id}
                                    ref={el => navItemRefs.current[item.id] = el}
                                    href={item.href}
                                    onMouseEnter={handleEnter}
                                    style={sharedStyle}
                                >
                                    {item.label}
                                </a>
                            );
                        })}
                    </nav>

                    {/* Right CTA Button */}
                    <div className="flex items-center gap-2.5 flex-shrink-0">
                        {auth?.user ? (
                            <Link
                                href="/dashboard"
                                className="px-5 py-2 rounded-full bg-[#1a73e8] hover:bg-[#1557b0] text-white font-bold text-xs tracking-wide shadow-md shadow-blue-500/20 transition-all flex items-center gap-1.5"
                            >
                                <span>Buka Dashboard</span>
                                <i className="bi bi-arrow-right text-[11px]"></i>
                            </Link>
                        ) : (
                            <Link
                                href="/login"
                                className="px-5 py-2 rounded-full bg-[#1a73e8] hover:bg-[#1557b0] text-white font-bold text-xs tracking-wide shadow-md shadow-blue-500/20 transition-all flex items-center gap-1.5"
                            >
                                <span>Login</span>
                                <i className="bi bi-arrow-right text-[11px]"></i>
                            </Link>
                        )}
                    </div>
                </div>
            </header>

            {/* ============================================================== */}
            {/* 2. HERO SECTION (OPPTICS "Turn your Shoppers..." STYLE)         */}
            {/* ============================================================== */}
            <section className="pt-28 pb-20 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto w-full text-center relative overflow-hidden">
                
                {/* Background Soft Glow Aura */}
                <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[680px] h-[450px] bg-gradient-to-tr from-sky-200/40 via-blue-100/30 to-indigo-100/20 blur-3xl rounded-full pointer-events-none -z-10"></div>

                {/* Badge Tag */}
                <div className="gsap-badge inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-slate-700 text-xs font-bold shadow-xs mb-6">
                    <span className="w-2 h-2 rounded-full bg-sky-500 animate-ping"></span>
                    <span>Sistem Presensi Siswa &amp; Jurnal Ekstrakurikuler</span>
                </div>

                {/* Giant Headline */}
                <h1 className="gsap-headline text-4xl sm:text-6xl lg:text-7xl font-black text-slate-900 tracking-tight leading-[1.08] max-w-4xl mx-auto">
                    Wujudkan Siswa Berprestasi Melalui Presensi Terpadu
                </h1>

                {/* Subtitle */}
                <p className="gsap-subtitle mt-5 text-sm sm:text-base text-slate-500 font-medium max-w-xl mx-auto leading-relaxed">
                    Platform presensi digital real-time untuk 32+ cabang ekstrakurikuler &amp; seni budaya. Pantau kehadiran, dispensasi rayon, dan rekapitulasi nilai secara transparan.
                </p>

                {/* Hero CTA Button Pill */}
                <div className="gsap-cta mt-8 flex flex-wrap items-center justify-center gap-3">
                    <button
                        onClick={() => setIsNisModalOpen(true)}
                        className="px-7 py-3.5 rounded-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs sm:text-sm tracking-wide shadow-xl shadow-slate-900/15 hover:shadow-2xl transition-all flex items-center gap-2 transform active:scale-98"
                    >
                        <span>Cek Kehadiran Siswa</span>
                        <i className="bi bi-arrow-up-right text-xs"></i>
                    </button>
                    <a
                        href="#ekstrakurikuler"
                        className="px-6 py-3.5 rounded-full bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-bold text-xs sm:text-sm shadow-xs transition-all"
                    >
                        Lihat 32+ Eskul Terdaftar
                    </a>
                </div>

                {/* ── HERO INTERACTIVE CURVED GLASS RIBBON (CONCAVE 3D PERSPECTIVE STREAM) ── */}
                <div className="gsap-hero-ribbon mt-16 relative max-w-4xl mx-auto">
                    
                    {/* SVG ClipPath Definition for Concave Funnel Ribbon */}
                    <svg width="0" height="0" className="absolute pointer-events-none" aria-hidden="true">
                        <defs>
                            <clipPath id="concaveRibbonClip" clipPathUnits="objectBoundingBox">
                                <path d="M 0.02,0.06 C 0.35,0.20 0.65,0.20 0.98,0.06 C 0.995,0.06 1,0.08 1,0.12 L 1,0.88 C 1,0.92 0.995,0.94 0.98,0.94 C 0.65,0.80 0.35,0.80 0.02,0.94 C 0.005,0.94 0,0.92 0,0.88 L 0,0.12 C 0,0.08 0.005,0.06 0.02,0.06 Z" />
                            </clipPath>
                        </defs>
                    </svg>

                    <div className="relative pt-6">
                        {/* Top Pill Callout Overlapping Center */}
                        <div className="absolute top-0 left-1/2 -translate-x-1/2 z-40">
                            <div className="inline-flex items-center gap-2 px-5 py-2 rounded-full bg-slate-900 text-white text-xs font-bold shadow-xl shadow-slate-900/25 border border-slate-700/60 backdrop-blur-md">
                                <span>Simulasi Transformasi Presensi Siswa</span>
                                <i className="bi bi-arrow-right text-sky-400 text-xs"></i>
                            </div>
                        </div>

                        {/* Horizon Curved Ribbon with Filter Drop Shadow Wrapper */}
                        <div className="relative filter drop-shadow-[0_20px_35px_rgba(26,115,232,0.14)] drop-shadow-[0_8px_16px_rgba(15,23,42,0.06)]">
                            <div
                                className="relative bg-gradient-to-b from-white/95 via-sky-50/30 to-white/90 backdrop-blur-2xl border border-white/80 overflow-hidden min-h-[340px] sm:min-h-[390px]"
                                style={{
                                    clipPath: 'url(#concaveRibbonClip)',
                                }}
                            >
                                
                                {/* Background Concave Curved Horizon Shading & Glow */}
                                <div className="absolute inset-0 bg-[radial-gradient(circle_at_50%_50%,rgba(56,189,248,0.24),rgba(26,115,232,0.10)_45%,transparent_75%)] pointer-events-none"></div>
                                <div className="absolute inset-x-0 top-0 h-40 bg-gradient-to-b from-sky-100/50 via-sky-50/20 to-transparent pointer-events-none"></div>
                                <div className="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-sky-100/50 via-sky-50/20 to-transparent pointer-events-none"></div>

                                {/* Ambient Dot Matrix Constellation Texture */}
                                <div className="absolute inset-0 bg-[radial-gradient(#94a3b8_1.2px,transparent_1.2px)] [background-size:20px_20px] opacity-25 pointer-events-none"></div>

                                {/* Subtle Ambient Depth Lighting */}
                                <div className="absolute top-1/2 left-1/4 -translate-y-1/2 w-64 h-48 bg-sky-200/30 rounded-full blur-3xl pointer-events-none"></div>
                                <div className="absolute top-1/2 right-1/4 -translate-y-1/2 w-64 h-48 bg-blue-300/30 rounded-full blur-3xl pointer-events-none"></div>

                                {/* Center Glass Divider Beam (Thin Frosted Glass) */}
                                <div className="gsap-laser-beam absolute left-1/2 top-3 bottom-3 -translate-x-1/2 w-[1.5px] bg-gradient-to-b from-transparent via-white/80 to-transparent backdrop-blur-md z-30 shadow-[0_0_8px_rgba(255,255,255,0.8),0_0_14px_rgba(56,189,248,0.25)]">
                                    <div className="absolute top-1/2 -translate-y-1/2 -left-[5px] w-3 h-3 rounded-full bg-white/60 backdrop-blur-md border border-white/80 shadow-[0_0_8px_rgba(255,255,255,0.8),0_0_10px_rgba(56,189,248,0.3)] flex items-center justify-center">
                                        <div className="w-1.5 h-1.5 rounded-full bg-sky-400/80 animate-ping"></div>
                                    </div>
                                </div>

                        {/* ─────────────────────────────────────────────────────────── */}
                        {/* LAYER 1: SISI KIRI (SEBELUM MELEWATI GARIS - PROFIL KOSONG & TITIK) */}
                        {/* ─────────────────────────────────────────────────────────── */}
                        <div
                            className="absolute inset-0 overflow-hidden pointer-events-none z-10"
                            style={{ clipPath: 'inset(0 50% 0 0)' }}
                        >
                            {/* ── 9 Primary Avatars ── */}
                            <div className="stream-avatar-1 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a w-14 h-14 rounded-full bg-white/90 border border-slate-200/90 shadow-md flex items-center justify-center text-slate-300">
                                    <i className="bi bi-person-fill text-2xl"></i>
                                </div>
                            </div>
                            <div className="stream-avatar-2 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b w-11 h-11 rounded-full bg-white/90 border border-slate-200/90 shadow-md flex items-center justify-center text-slate-300">
                                    <i className="bi bi-person-fill text-lg"></i>
                                </div>
                            </div>
                            <div className="stream-avatar-3 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a w-16 h-16 rounded-full bg-white/90 border-2 border-slate-200/90 shadow-lg flex items-center justify-center text-slate-300">
                                    <i className="bi bi-person-fill text-3xl"></i>
                                </div>
                            </div>
                            <div className="stream-avatar-4 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b w-12 h-12 rounded-full bg-white/90 border border-slate-200/90 shadow-md flex items-center justify-center text-slate-300">
                                    <i className="bi bi-person-fill text-xl"></i>
                                </div>
                            </div>
                            <div className="stream-avatar-5 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a w-15 h-15 rounded-full bg-white/90 border border-slate-200/90 shadow-md flex items-center justify-center text-slate-300">
                                    <i className="bi bi-person-fill text-2xl"></i>
                                </div>
                            </div>
                            <div className="stream-avatar-6 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b w-10 h-10 rounded-full bg-white/90 border border-slate-200/90 shadow-sm flex items-center justify-center text-slate-300">
                                    <i className="bi bi-person-fill text-base"></i>
                                </div>
                            </div>
                            <div className="stream-avatar-7 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a w-11 h-11 rounded-full bg-white/90 border border-slate-200/90 shadow-sm flex items-center justify-center text-slate-300">
                                    <i className="bi bi-person-fill text-lg"></i>
                                </div>
                            </div>
                            <div className="stream-avatar-8 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b w-13 h-13 rounded-full bg-white/90 border border-slate-200/90 shadow-md flex items-center justify-center text-slate-300">
                                    <i className="bi bi-person-fill text-xl"></i>
                                </div>
                            </div>
                            <div className="stream-avatar-9 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a w-12 h-12 rounded-full bg-white/90 border border-slate-200/90 shadow-md flex items-center justify-center text-slate-300">
                                    <i className="bi bi-person-fill text-xl"></i>
                                </div>
                            </div>

                            {/* ── 9 Secondary Micro-Avatars / Bubbles ── */}
                            <div className="stream-bubble-1 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-c w-9 h-9 rounded-full bg-white/90 border border-slate-200 shadow-sm flex items-center justify-center text-slate-300">
                                    <i className="bi bi-person-fill text-sm"></i>
                                </div>
                            </div>
                            <div className="stream-bubble-2 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a w-8 h-8 rounded-full bg-white/90 border border-slate-200 shadow-xs flex items-center justify-center text-slate-300">
                                    <i className="bi bi-person-fill text-xs"></i>
                                </div>
                            </div>
                            <div className="stream-bubble-3 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b w-9 h-9 rounded-full bg-white/90 border border-slate-200 shadow-sm flex items-center justify-center text-slate-300">
                                    <i className="bi bi-person-fill text-sm"></i>
                                </div>
                            </div>
                            <div className="stream-bubble-4 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-c w-8 h-8 rounded-full bg-white/90 border border-slate-200 shadow-xs flex items-center justify-center text-slate-300">
                                    <i className="bi bi-person-fill text-xs"></i>
                                </div>
                            </div>
                            <div className="stream-bubble-5 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a w-9 h-9 rounded-full bg-white/90 border border-slate-200 shadow-sm flex items-center justify-center text-slate-300">
                                    <i className="bi bi-person-fill text-sm"></i>
                                </div>
                            </div>
                            <div className="stream-bubble-6 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b w-8 h-8 rounded-full bg-white/90 border border-slate-200 shadow-xs flex items-center justify-center text-slate-300">
                                    <i className="bi bi-person-fill text-xs"></i>
                                </div>
                            </div>
                            <div className="stream-bubble-7 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-c w-9 h-9 rounded-full bg-white/90 border border-slate-200 shadow-sm flex items-center justify-center text-slate-300">
                                    <i className="bi bi-person-fill text-sm"></i>
                                </div>
                            </div>
                            <div className="stream-bubble-8 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a w-8 h-8 rounded-full bg-white/90 border border-slate-200 shadow-xs flex items-center justify-center text-slate-300">
                                    <i className="bi bi-person-fill text-xs"></i>
                                </div>
                            </div>
                            <div className="stream-bubble-9 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b w-8 h-8 rounded-full bg-white/90 border border-slate-200 shadow-xs flex items-center justify-center text-slate-300">
                                    <i className="bi bi-person-fill text-xs"></i>
                                </div>
                            </div>

                            {/* ── 8 Floating Particle Dots (Titik-titik Kosong) ── */}
                            <div className="stream-dot-1 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b w-4 h-4 rounded-full bg-white/90 border border-slate-200 shadow-xs"></div>
                            </div>
                            <div className="stream-dot-2 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-c w-3.5 h-3.5 rounded-full bg-slate-200/90 shadow-xs"></div>
                            </div>
                            <div className="stream-dot-3 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a w-5 h-5 rounded-full bg-white/90 border border-slate-200 shadow-xs"></div>
                            </div>
                            <div className="stream-dot-4 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b w-3.5 h-3.5 rounded-full bg-slate-200/90 shadow-xs"></div>
                            </div>
                            <div className="stream-dot-5 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-c w-4.5 h-4.5 rounded-full bg-white/90 border border-slate-200 shadow-xs"></div>
                            </div>
                            <div className="stream-dot-6 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a w-5 h-5 rounded-full bg-white/90 border border-slate-200 shadow-xs"></div>
                            </div>
                            <div className="stream-dot-7 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b w-3.5 h-3.5 rounded-full bg-slate-200/90 shadow-xs"></div>
                            </div>
                            <div className="stream-dot-8 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-c w-4 h-4 rounded-full bg-white/90 border border-slate-200 shadow-xs"></div>
                            </div>

                            {/* ── 8 Ambient Micro Particles ── */}
                            <div className="stream-particle-1 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a w-2.5 h-2.5 rounded-full bg-slate-300/80"></div>
                            </div>
                            <div className="stream-particle-2 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b w-2 h-2 rounded-full bg-slate-300/70"></div>
                            </div>
                            <div className="stream-particle-3 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-c w-2.5 h-2.5 rounded-full bg-slate-300/80"></div>
                            </div>
                            <div className="stream-particle-4 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a w-2 h-2 rounded-full bg-slate-300/70"></div>
                            </div>
                            <div className="stream-particle-5 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b w-2.5 h-2.5 rounded-full bg-slate-300/80"></div>
                            </div>
                            <div className="stream-particle-6 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-c w-2 h-2 rounded-full bg-slate-300/70"></div>
                            </div>
                            <div className="stream-particle-7 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a w-2.5 h-2.5 rounded-full bg-slate-300/80"></div>
                            </div>
                            <div className="stream-particle-8 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b w-2 h-2 rounded-full bg-slate-300/70"></div>
                            </div>
                        </div>

                        {/* ─────────────────────────────────────────────────────────── */}
                        {/* LAYER 2: SISI KANAN (SETELAH MELEWATI GARIS - FOTO PROFIL LIVE & TITIK BERCAHAYA) */}
                        {/* ─────────────────────────────────────────────────────────── */}
                        <div
                            className="absolute inset-0 overflow-hidden pointer-events-none z-20"
                            style={{ clipPath: 'inset(0 0 0 50%)' }}
                        >
                            {/* ── 9 Primary Student Photos (Siswa 1 sampai 9 secara berurutan) ── */}
                            <div className="stream-avatar-1 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a relative w-14 h-14 rounded-full p-0.5 bg-gradient-to-tr from-sky-400 to-[#1a73e8] shadow-xl">
                                    <img
                                        src={JURNALKU_STUDENTS[0]}
                                        alt="Siswa 1"
                                        className="w-full h-full object-cover rounded-full"
                                    />
                                </div>
                            </div>

                            <div className="stream-avatar-2 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b relative w-11 h-11 rounded-full p-0.5 bg-gradient-to-tr from-blue-400 to-sky-600 shadow-lg">
                                    <img
                                        src={JURNALKU_STUDENTS[1]}
                                        alt="Siswa 2"
                                        className="w-full h-full object-cover rounded-full"
                                    />
                                </div>
                            </div>

                            <div className="stream-avatar-3 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a relative w-16 h-16 rounded-full p-1 bg-gradient-to-tr from-sky-300 via-[#1a73e8] to-blue-700 shadow-2xl">
                                    <img
                                        src={JURNALKU_STUDENTS[2]}
                                        alt="Siswa 3"
                                        className="w-full h-full object-cover rounded-full"
                                    />
                                </div>
                            </div>

                            <div className="stream-avatar-4 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b relative w-12 h-12 rounded-full p-0.5 bg-gradient-to-tr from-sky-400 to-blue-600 shadow-xl">
                                    <img
                                        src={JURNALKU_STUDENTS[3]}
                                        alt="Siswa 4"
                                        className="w-full h-full object-cover rounded-full"
                                    />
                                </div>
                            </div>

                            <div className="stream-avatar-5 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a relative w-15 h-15 rounded-full p-0.5 bg-gradient-to-tr from-blue-500 to-sky-400 shadow-xl">
                                    <img
                                        src={JURNALKU_STUDENTS[4]}
                                        alt="Siswa 5"
                                        className="w-full h-full object-cover rounded-full"
                                    />
                                </div>
                            </div>

                            <div className="stream-avatar-6 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b relative w-10 h-10 rounded-full p-0.5 bg-gradient-to-tr from-sky-400 to-blue-700 shadow-md">
                                    <img
                                        src={JURNALKU_STUDENTS[5]}
                                        alt="Siswa 6"
                                        className="w-full h-full object-cover rounded-full"
                                    />
                                </div>
                            </div>

                            <div className="stream-avatar-7 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a relative w-11 h-11 rounded-full p-0.5 bg-gradient-to-tr from-blue-600 to-sky-400 shadow-md">
                                    <img
                                        src={JURNALKU_STUDENTS[6]}
                                        alt="Siswa 7"
                                        className="w-full h-full object-cover rounded-full"
                                    />
                                </div>
                            </div>

                            <div className="stream-avatar-8 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b relative w-13 h-13 rounded-full p-0.5 bg-gradient-to-tr from-sky-300 via-blue-500 to-blue-700 shadow-xl">
                                    <img
                                        src={JURNALKU_STUDENTS[7]}
                                        alt="Siswa 8"
                                        className="w-full h-full object-cover rounded-full"
                                    />
                                </div>
                            </div>

                            <div className="stream-avatar-9 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a relative w-12 h-12 rounded-full p-0.5 bg-gradient-to-tr from-sky-400 to-blue-600 shadow-xl">
                                    <img
                                        src={JURNALKU_STUDENTS[8]}
                                        alt="Siswa 9"
                                        className="w-full h-full object-cover rounded-full"
                                    />
                                </div>
                            </div>

                            {/* ── 9 Secondary Micro-Avatars / Bubbles (Kembali berulang dari Siswa 1 sampai 9) ── */}
                            <div className="stream-bubble-1 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-c relative w-9 h-9 rounded-full p-0.5 bg-gradient-to-tr from-sky-400 to-[#1a73e8] shadow-md">
                                    <img src={JURNALKU_STUDENTS[0]} alt="Siswa 1" className="w-full h-full object-cover rounded-full" />
                                </div>
                            </div>
                            <div className="stream-bubble-2 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a relative w-8 h-8 rounded-full p-0.5 bg-gradient-to-tr from-blue-400 to-sky-500 shadow-xs">
                                    <img src={JURNALKU_STUDENTS[1]} alt="Siswa 2" className="w-full h-full object-cover rounded-full" />
                                </div>
                            </div>
                            <div className="stream-bubble-3 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b relative w-9 h-9 rounded-full p-0.5 bg-gradient-to-tr from-sky-500 to-blue-700 shadow-md">
                                    <img src={JURNALKU_STUDENTS[2]} alt="Siswa 3" className="w-full h-full object-cover rounded-full" />
                                </div>
                            </div>
                            <div className="stream-bubble-4 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-c relative w-8 h-8 rounded-full p-0.5 bg-gradient-to-tr from-blue-500 to-sky-400 shadow-xs">
                                    <img src={JURNALKU_STUDENTS[3]} alt="Siswa 4" className="w-full h-full object-cover rounded-full" />
                                </div>
                            </div>
                            <div className="stream-bubble-5 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a relative w-9 h-9 rounded-full p-0.5 bg-gradient-to-tr from-sky-400 to-blue-600 shadow-md">
                                    <img src={JURNALKU_STUDENTS[4]} alt="Siswa 5" className="w-full h-full object-cover rounded-full" />
                                </div>
                            </div>
                            <div className="stream-bubble-6 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b relative w-8 h-8 rounded-full p-0.5 bg-gradient-to-tr from-blue-600 to-sky-500 shadow-xs">
                                    <img src={JURNALKU_STUDENTS[5]} alt="Siswa 6" className="w-full h-full object-cover rounded-full" />
                                </div>
                            </div>
                            <div className="stream-bubble-7 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-c relative w-9 h-9 rounded-full p-0.5 bg-gradient-to-tr from-sky-300 to-blue-600 shadow-md">
                                    <img src={JURNALKU_STUDENTS[6]} alt="Siswa 7" className="w-full h-full object-cover rounded-full" />
                                </div>
                            </div>
                            <div className="stream-bubble-8 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a relative w-8 h-8 rounded-full p-0.5 bg-gradient-to-tr from-sky-500 to-blue-500 shadow-xs">
                                    <img src={JURNALKU_STUDENTS[7]} alt="Siswa 8" className="w-full h-full object-cover rounded-full" />
                                </div>
                            </div>
                            <div className="stream-bubble-9 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b relative w-8 h-8 rounded-full p-0.5 bg-gradient-to-tr from-sky-400 to-blue-600 shadow-xs">
                                    <img src={JURNALKU_STUDENTS[8]} alt="Siswa 9" className="w-full h-full object-cover rounded-full" />
                                </div>
                            </div>

                            {/* ── 8 Floating Particle Dots (Titik-titik Bercahaya Biru) ── */}
                            <div className="stream-dot-1 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b w-4 h-4 rounded-full bg-sky-400 shadow-[0_0_12px_#38bdf8] ring-2 ring-sky-300/60"></div>
                            </div>
                            <div className="stream-dot-2 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-c w-3.5 h-3.5 rounded-full bg-cyan-400 shadow-[0_0_10px_#22d3ee] ring-2 ring-cyan-200/50"></div>
                            </div>
                            <div className="stream-dot-3 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a w-5 h-5 rounded-full bg-blue-500 shadow-[0_0_14px_#3b82f6] ring-2 ring-blue-300/60"></div>
                            </div>
                            <div className="stream-dot-4 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b w-3.5 h-3.5 rounded-full bg-sky-400 shadow-[0_0_10px_#38bdf8] ring-2 ring-sky-200/50"></div>
                            </div>
                            <div className="stream-dot-5 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-c w-4.5 h-4.5 rounded-full bg-[#1a73e8] shadow-[0_0_12px_#60a5fa] ring-2 ring-sky-300/60"></div>
                            </div>
                            <div className="stream-dot-6 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a w-5 h-5 rounded-full bg-cyan-400 shadow-[0_0_14px_#22d3ee] ring-2 ring-cyan-300/60"></div>
                            </div>
                            <div className="stream-dot-7 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b w-3.5 h-3.5 rounded-full bg-sky-400 shadow-[0_0_10px_#38bdf8] ring-2 ring-sky-200/50"></div>
                            </div>
                            <div className="stream-dot-8 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-c w-4 h-4 rounded-full bg-blue-500 shadow-[0_0_12px_#3b82f6] ring-2 ring-blue-300/60"></div>
                            </div>

                            {/* ── 8 Ambient Micro Particles ── */}
                            <div className="stream-particle-1 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a w-2.5 h-2.5 rounded-full bg-sky-400 shadow-[0_0_8px_#38bdf8]"></div>
                            </div>
                            <div className="stream-particle-2 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b w-2 h-2 rounded-full bg-cyan-300 shadow-[0_0_6px_#67e8f9]"></div>
                            </div>
                            <div className="stream-particle-3 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-c w-2.5 h-2.5 rounded-full bg-sky-400 shadow-[0_0_8px_#38bdf8]"></div>
                            </div>
                            <div className="stream-particle-4 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a w-2 h-2 rounded-full bg-cyan-300 shadow-[0_0_6px_#67e8f9]"></div>
                            </div>
                            <div className="stream-particle-5 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b w-2.5 h-2.5 rounded-full bg-sky-400 shadow-[0_0_8px_#38bdf8]"></div>
                            </div>
                            <div className="stream-particle-6 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-c w-2 h-2 rounded-full bg-cyan-300 shadow-[0_0_6px_#67e8f9]"></div>
                            </div>
                            <div className="stream-particle-7 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-a w-2.5 h-2.5 rounded-full bg-sky-400 shadow-[0_0_8px_#38bdf8]"></div>
                            </div>
                            <div className="stream-particle-8 absolute -translate-x-1/2 -translate-y-1/2">
                                <div className="stream-float-b w-2 h-2 rounded-full bg-cyan-300 shadow-[0_0_6px_#67e8f9]"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

            {/* ============================================================== */}
            {/* 3. SECTION: THREE COLUMN BENTO ("Transform Your eCom Store...") */}
            {/* ============================================================== */}
            <section id="fitur" className="py-20 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto w-full">
                
                <div className="text-center space-y-3 mb-14">
                    <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-50 text-[#0077b6] text-xs font-bold border border-sky-200">
                        <span>FITUR UTAMA</span>
                    </div>
                    <h2 className="text-3xl sm:text-5xl font-black text-slate-900 tracking-tight">
                        Transformasikan Sekolah Menjadi <br className="hidden sm:inline" />
                        <span className="text-sky-600">Pusat Presensi Digital Modern</span>
                    </h2>
                    <p className="text-xs sm:text-sm text-slate-500 font-medium max-w-md mx-auto">
                        Segala kebutuhan untuk mencatat, merekap, dan mengaudit kehadiran siswa dalam satu pintu.
                    </p>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    {/* Card 1: Subscription / Live Attendance Feed */}
                    <div className="bg-white rounded-3xl p-7 border border-slate-200/80 shadow-xs hover:shadow-lg transition-all flex flex-col justify-between space-y-6">
                        <div className="space-y-2">
                            <h3 className="text-base font-extrabold text-slate-900">
                                Aktivitas Presensi Real-Time
                            </h3>
                            <p className="text-xs text-slate-500 leading-relaxed">
                                Rekam presensi per pertemuan langsung di lokasi tanpa kertas formulir yang rentan hilang.
                            </p>
                        </div>

                        {/* Interactive Feed Mockup */}
                        <div className="space-y-2.5 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <div className="flex items-center justify-between p-2.5 rounded-xl bg-white border border-slate-200/60 shadow-2xs">
                                <div className="flex items-center gap-2.5">
                                    <div className="w-7 h-7 rounded-lg bg-sky-100 text-[#1a73e8] flex items-center justify-center text-xs font-black">
                                        <i className="bi bi-check2"></i>
                                    </div>
                                    <div>
                                        <div className="text-xs font-bold text-slate-800">Ahmad Rizky Pratama</div>
                                        <div className="text-[10px] text-slate-400">Pramuka • Hadir</div>
                                    </div>
                                </div>
                                <span className="text-[10px] font-bold text-slate-400">10 mnt lalu</span>
                            </div>

                            <div className="flex items-center justify-between p-2.5 rounded-xl bg-white border border-slate-200/60 shadow-2xs">
                                <div className="flex items-center gap-2.5">
                                    <div className="w-7 h-7 rounded-lg bg-sky-100 text-[#1a73e8] flex items-center justify-center text-xs font-black">
                                        <i className="bi bi-check2"></i>
                                    </div>
                                    <div>
                                        <div className="text-xs font-bold text-slate-800">Siti Nurhaliza</div>
                                        <div className="text-[10px] text-slate-400">Tari Nusantara • Hadir</div>
                                    </div>
                                </div>
                                <span className="text-[10px] font-bold text-slate-400">12 mnt lalu</span>
                            </div>

                            <div className="flex items-center justify-between p-2.5 rounded-xl bg-white border border-slate-200/60 shadow-2xs">
                                <div className="flex items-center gap-2.5">
                                    <div className="w-7 h-7 rounded-lg bg-sky-100 text-[#1a73e8] flex items-center justify-center text-xs font-black">
                                        <i className="bi bi-file-earmark-medical"></i>
                                    </div>
                                    <div>
                                        <div className="text-xs font-bold text-slate-800">Budi Santoso</div>
                                        <div className="text-[10px] text-sky-600">Dispensasi Rayon</div>
                                    </div>
                                </div>
                                <span className="text-[10px] font-bold text-slate-400">15 mnt lalu</span>
                            </div>
                        </div>
                    </div>

                    {/* Card 2: Custom Checkout / NIS Card Mockup */}
                    <div className="bg-white rounded-3xl p-7 border border-slate-200/80 shadow-xs hover:shadow-lg transition-all flex flex-col justify-between space-y-6">
                        <div className="space-y-2">
                            <h3 className="text-base font-extrabold text-slate-900">
                                Lembar Presensi Siswa Cepat
                            </h3>
                            <p className="text-xs text-slate-500 leading-relaxed">
                                Cek kehadiran mandiri tanpa login hanya dengan memasukkan NIS siswa sekolah.
                            </p>
                        </div>

                        {/* Interactive NIS Card Mockup */}
                        <div className="bg-gradient-to-br from-slate-900 to-slate-800 text-white p-5 rounded-2xl shadow-md space-y-4">
                            <div className="flex items-center justify-between">
                                <div className="flex items-center gap-2">
                                    <div className="w-6 h-6 rounded-md bg-white/20 flex items-center justify-center text-xs font-bold">
                                        SB
                                    </div>
                                    <span className="text-xs font-bold tracking-tight">KARTU SISWA DIGITAL</span>
                                </div>
                                <span className="text-[10px] px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 font-bold">
                                    AKTIF
                                </span>
                            </div>

                            <div className="space-y-1">
                                <div className="text-sm font-black tracking-wide">Muhammad Fathir</div>
                                <div className="text-[11px] text-slate-300 font-medium">NIS: 12108765 • Rayon: Cicurug 1</div>
                            </div>

                            <button
                                onClick={() => setIsNisModalOpen(true)}
                                className="w-full py-2 bg-white text-slate-900 hover:bg-sky-50 rounded-xl text-xs font-black tracking-wide transition-all shadow-xs"
                            >
                                Cari NIS Sekarang →
                            </button>
                        </div>
                    </div>

                    {/* Card 3: Analytics Revenue / 9-Week Trend Chart */}
                    <div className="bg-white rounded-3xl p-7 border border-slate-200/80 shadow-xs hover:shadow-lg transition-all flex flex-col justify-between space-y-6">
                        <div className="space-y-2">
                            <h3 className="text-base font-extrabold text-slate-900">
                                Tren Kehadiran 9 Minggu
                            </h3>
                            <p className="text-xs text-slate-500 leading-relaxed">
                                Kurva analitik otomatis per pertemuan M1 hingga evaluasi akhir pekan M9.
                            </p>
                        </div>

                        {/* Mini Curve Line Chart Simulation */}
                        <div className="bg-slate-50 p-4 rounded-2xl border border-slate-100 space-y-3">
                            <div className="flex items-center justify-between text-xs font-bold text-slate-800">
                                <span>Rata-rata: {globalAvg}%</span>
                                <span className="text-emerald-600 text-[10px] font-extrabold">+4.2% meningkat</span>
                            </div>

                            {/* Bar Trend Mini */}
                            <div className="h-24 flex items-end justify-between gap-1 pt-2">
                                {weeklyTrend.map((item, idx) => (
                                    <div key={idx} className="flex-1 flex flex-col items-center gap-1">
                                        <div
                                            style={{ height: item.pending ? '10%' : `${item.pct}%` }}
                                            className={`w-full rounded-t-sm transition-all ${
                                                item.pending ? 'bg-slate-200' : 'bg-gradient-to-t from-sky-600 to-sky-400'
                                            }`}
                                        ></div>
                                        <span className="text-[9px] font-bold text-slate-400">{item.week}</span>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>

                </div>
            </section>

            {/* ============================================================== */}
            {/* 4. SECTION: BENTO GRID 6 CARDS ("Built to Help You Grow")       */}
            {/* ============================================================== */}
            <section className="py-20 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto w-full">
                
                <div className="text-center space-y-3 mb-14">
                    <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200">
                        <span>MANFAAT</span>
                    </div>
                    <h2 className="text-3xl sm:text-5xl font-black text-slate-900 tracking-tight">
                        Dirancang untuk Mendukung <span className="text-sky-600">Kemajuan Sekolah</span>
                    </h2>
                    <p className="text-xs sm:text-sm text-slate-500 font-medium max-w-md mx-auto">
                        Dibangun dengan arsitektur modern untuk memastikan setiap siswa terdata dan tidak ada kegiatan bentrok.
                    </p>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    {/* Bento 1: Funnel / Siswa Terdata */}
                    <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-6">
                        <div className="space-y-1.5">
                            <h3 className="text-sm font-extrabold text-slate-900">
                                Rekam Jejak Terverifikasi
                            </h3>
                            <p className="text-xs text-slate-500 leading-relaxed">
                                Kehadiran siswa diverifikasi langsung oleh instruktur cabang dan pembimbing siswa rayon.
                            </p>
                        </div>
                        <div className="p-4 rounded-2xl bg-sky-50 border border-sky-100 flex items-center justify-between">
                            <div className="text-2xl font-black text-slate-900">{totalStudents}</div>
                            <span className="text-xs font-bold text-sky-700 bg-white px-2.5 py-1 rounded-full shadow-2xs">
                                Siswa Aktif
                            </span>
                        </div>
                    </div>

                    {/* Bento 2: Real-time Soundwave Indicator */}
                    <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-6">
                        <div className="space-y-1.5">
                            <h3 className="text-sm font-extrabold text-slate-900">
                                Frekuensi Kegiatan Mingguan
                            </h3>
                            <p className="text-xs text-slate-500 leading-relaxed">
                                Pantau sebaran jadwal eskul Senin hingga Sabtu secara merata.
                            </p>
                        </div>
                        {/* Audio / Soundwave Bar Simulation */}
                        <div className="flex items-center justify-center gap-1.5 h-14 bg-slate-50 rounded-2xl p-3 border border-slate-100">
                            {[30, 60, 45, 90, 75, 40, 85, 95, 60, 80, 45, 70, 90, 50].map((h, i) => (
                                <div
                                    key={i}
                                    style={{ height: `${h}%` }}
                                    className="w-1.5 bg-[#1a73e8] rounded-full transition-all"
                                ></div>
                            ))}
                        </div>
                    </div>

                    {/* Bento 3: Powerful Dispensasi Payouts */}
                    <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-6">
                        <div className="space-y-1.5">
                            <h3 className="text-sm font-extrabold text-slate-900">
                                Dispensasi &amp; Izin Resmi
                            </h3>
                            <p className="text-xs text-slate-500 leading-relaxed">
                                Pembimbing siswa dapat mengajukan surat izin dan dispensasi lomba dengan cepat.
                            </p>
                        </div>
                        <div className="p-3.5 bg-sky-50 border border-sky-100 rounded-2xl flex items-center justify-between">
                            <span className="text-xs font-bold text-sky-900">Status Dispensasi</span>
                            <span className="text-xs font-black text-sky-700 bg-white px-2.5 py-1 rounded-full shadow-2xs">
                                Terhubung PS
                            </span>
                        </div>
                    </div>

                    {/* Bento 4: Fast Setup No Headaches */}
                    <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-6">
                        <div className="space-y-1.5">
                            <h3 className="text-sm font-extrabold text-slate-900">
                                Anti-Bentrok Jadwal
                            </h3>
                            <p className="text-xs text-slate-500 leading-relaxed">
                                Sistem secara otomatis mendeteksi siswa yang terdaftar di 2 eskul dengan jadwal bersamaan.
                            </p>
                        </div>
                        <div className="p-3 bg-sky-50 border border-sky-100 rounded-2xl flex items-center gap-2.5">
                            <i className="bi bi-shield-check text-[#1a73e8] text-lg"></i>
                            <span className="text-xs font-bold text-sky-900">Deteksi Otomatis Aktif</span>
                        </div>
                    </div>

                    {/* Bento 5: Jurnal Dokumentasi Foto */}
                    <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-6">
                        <div className="space-y-1.5">
                            <h3 className="text-sm font-extrabold text-slate-900">
                                Galeri &amp; Dokumentasi Foto
                            </h3>
                            <p className="text-xs text-slate-500 leading-relaxed">
                                Setiap sesi pertemuan dilengkapi foto kegiatan langsung dari lapangan.
                            </p>
                        </div>
                        <div className="p-3 bg-sky-50 border border-sky-100 rounded-2xl flex items-center gap-2.5">
                            <i className="bi bi-camera-fill text-sky-600 text-lg"></i>
                            <span className="text-xs font-bold text-sky-900">Foto Terverifikasi Lapangan</span>
                        </div>
                    </div>

                    {/* Bento 6: Gradient CTA Card */}
                    <div className="bg-gradient-to-br from-sky-500 to-[#0077b6] text-white rounded-3xl p-6 shadow-lg shadow-sky-900/15 flex flex-col justify-between space-y-6">
                        <div className="space-y-1.5">
                            <h3 className="text-sm font-black text-white">
                                Cek Kehadiran Personal Anda
                            </h3>
                            <p className="text-xs text-sky-100 leading-relaxed">
                                Masukkan NIS Anda untuk melihat riwayat kehadiran mingguan secara mandiri.
                            </p>
                        </div>
                        <button
                            onClick={() => setIsNisModalOpen(true)}
                            className="w-full py-2.5 bg-white text-slate-900 hover:bg-sky-50 rounded-full text-xs font-black tracking-wide shadow-md transition-all"
                        >
                            Buka Lembar Siswa →
                        </button>
                    </div>

                </div>
            </section>

            {/* ============================================================== */}
            {/* 5. SECTION: COMPARISON TABLE (OPPTICS "Why Beats Competitor")   */}
            {/* ============================================================== */}
            <section id="perbandingan" className="py-20 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto w-full">
                <div className="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/80 shadow-sm flex flex-col lg:flex-row items-start justify-between gap-10">
                    
                    {/* Left Column Description */}
                    <div className="lg:w-[40%] space-y-4">
                        <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                            <span>PERBANDINGAN</span>
                        </div>
                        <h2 className="text-2xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                            Mengapa SIBAS Jauh Lebih Unggul Dibanding Manual?
                        </h2>
                        <p className="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed">
                            Tinggalkan lembaran absensi kertas yang mudah rusak dan spreadsheet yang lambat. Beralih ke platform terpadu sekolah modern.
                        </p>
                        <div className="pt-2">
                            <button
                                onClick={() => setIsNisModalOpen(true)}
                                className="px-6 py-3 rounded-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs tracking-wide shadow-md transition-all"
                            >
                                Cek Presensi Siswa Sekarang
                            </button>
                        </div>
                    </div>

                    {/* Right Column Checklist Comparison Table */}
                    <div className="lg:w-[55%] w-full overflow-hidden rounded-2xl border border-slate-200">
                        <table className="w-full text-left text-xs">
                            <thead>
                                <tr className="border-b border-slate-200 bg-slate-50/80 text-slate-500 font-bold">
                                    <th className="py-3 px-4">Fitur &amp; Kemampuan</th>
                                    <th className="py-3 px-4 text-center">Kertas / Manual</th>
                                    <th className="py-3 px-4 text-center bg-sky-50 text-[#0077b6] font-black">
                                        SIBAS Cloud
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 font-medium text-slate-700">
                                <tr>
                                    <td className="py-3 px-4 font-bold">Perekaman Absensi Real-Time</td>
                                    <td className="py-3 px-4 text-center text-slate-400">
                                        <i className="bi bi-x-circle text-slate-300 text-sm"></i>
                                    </td>
                                    <td className="py-3 px-4 text-center bg-sky-50/50 text-[#1a73e8] font-bold inline-flex items-center justify-center gap-1.5 w-full">
                                        <i className="bi bi-check-circle-fill text-[#1a73e8]"></i>
                                        <span>Tersedia</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td className="py-3 px-4 font-bold">Cek Presensi Mandiri Siswa (NIS)</td>
                                    <td className="py-3 px-4 text-center text-slate-400">
                                        <i className="bi bi-x-circle text-slate-300 text-sm"></i>
                                    </td>
                                    <td className="py-3 px-4 text-center bg-sky-50/50 text-[#1a73e8] font-bold inline-flex items-center justify-center gap-1.5 w-full">
                                        <i className="bi bi-check-circle-fill text-[#1a73e8]"></i>
                                        <span>Tersedia</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td className="py-3 px-4 font-bold">Peringatan Bentrok Jadwal Siswa</td>
                                    <td className="py-3 px-4 text-center text-slate-400">
                                        <i className="bi bi-x-circle text-slate-300 text-sm"></i>
                                    </td>
                                    <td className="py-3 px-4 text-center bg-sky-50/50 text-[#1a73e8] font-bold inline-flex items-center justify-center gap-1.5 w-full">
                                        <i className="bi bi-check-circle-fill text-[#1a73e8]"></i>
                                        <span>Tersedia</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td className="py-3 px-4 font-bold">Dispensasi Terhubung Pembimbing (PS)</td>
                                    <td className="py-3 px-4 text-center text-slate-400">
                                        <i className="bi bi-x-circle text-slate-300 text-sm"></i>
                                    </td>
                                    <td className="py-3 px-4 text-center bg-sky-50/50 text-[#1a73e8] font-bold inline-flex items-center justify-center gap-1.5 w-full">
                                        <i className="bi bi-check-circle-fill text-[#1a73e8]"></i>
                                        <span>Tersedia</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td className="py-3 px-4 font-bold">Export Rekap Excel &amp; PDF Otomatis</td>
                                    <td className="py-3 px-4 text-center text-slate-400">
                                        <i className="bi bi-x-circle text-slate-300 text-sm"></i>
                                    </td>
                                    <td className="py-3 px-4 text-center bg-sky-50/50 text-[#1a73e8] font-bold inline-flex items-center justify-center gap-1.5 w-full">
                                        <i className="bi bi-check-circle-fill text-[#1a73e8]"></i>
                                        <span>Tersedia</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </section>

            {/* ============================================================== */}
            {/* 6. SECTION: INTERACTIVE DATATABLE & SCHEDULE MATRIX            */}
            {/* ============================================================== */}
            <section id="ekstrakurikuler" className="py-16 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto w-full">
                
                {/* Header Tab Switcher */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 className="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                            Eksplorasi Cabang Ekstrakurikuler
                        </h2>
                        <p className="text-xs text-slate-500 mt-1">
                            Pilih cabang kegiatan untuk melihat jadwal sesi, ruangan, dan instruktur pembina.
                        </p>
                    </div>

                    <div className="flex items-center gap-2 bg-slate-100 p-1.5 rounded-full border border-slate-200/80 self-start sm:self-auto">
                        <button
                            onClick={() => setActiveTab('jadwal')}
                            className={`px-4 py-1.5 rounded-full text-xs font-bold transition-all ${
                                activeTab === 'jadwal'
                                    ? 'bg-slate-900 text-white shadow-xs'
                                    : 'text-slate-600 hover:text-slate-900'
                            }`}
                        >
                            Tabel Jadwal
                        </button>
                        <button
                            onClick={() => setActiveTab('rekap')}
                            className={`px-4 py-1.5 rounded-full text-xs font-bold transition-all ${
                                activeTab === 'rekap'
                                    ? 'bg-slate-900 text-white shadow-xs'
                                    : 'text-slate-600 hover:text-slate-900'
                            }`}
                        >
                            Tren Kehadiran
                        </button>
                    </div>
                </div>

                {/* TAB 1: JADWAL DATATABLE */}
                {activeTab === 'jadwal' && (
                    <div className="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
                        
                        {/* Search & Category Filter Pills */}
                        <div className="flex flex-col md:flex-row items-center justify-between gap-4">
                            {/* Category Filter Pills */}
                            <div className="flex flex-wrap gap-1.5 w-full md:w-auto">
                                {categories.map((cat) => (
                                    <button
                                        key={cat}
                                        onClick={() => {
                                            setSelectedCategory(cat);
                                            setCurrentPage(1);
                                        }}
                                        className={`px-3.5 py-1.5 rounded-full text-xs font-bold transition-all ${
                                            selectedCategory === cat
                                                ? 'bg-[#0077b6] text-white shadow-xs'
                                                : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
                                        }`}
                                    >
                                        {cat}
                                    </button>
                                ))}
                            </div>

                            {/* Search Box */}
                            <div className="relative w-full md:w-72">
                                <span className="absolute left-3.5 top-2.5 text-slate-400 text-xs">
                                    <i className="bi bi-search"></i>
                                </span>
                                <input
                                    type="text"
                                    placeholder="Cari eskul, instruktur, hari..."
                                    value={searchQuery}
                                    onChange={(e) => {
                                        setSearchQuery(e.target.value);
                                        setCurrentPage(1);
                                    }}
                                    className="w-full bg-slate-50 border border-slate-200 rounded-full py-2 pl-9 pr-4 text-xs font-medium text-slate-700 placeholder-slate-400 focus:outline-none focus:border-[#0077b6]"
                                />
                            </div>
                        </div>

                        {/* DataTable Records */}
                        <div className="overflow-x-auto">
                            <table className="w-full text-left text-xs">
                                <thead>
                                    <tr className="border-b border-slate-100 text-[11px] font-black uppercase tracking-wider text-slate-400">
                                        <th onClick={() => handleSort('name')} className="pb-3 px-3 cursor-pointer hover:text-slate-700">
                                            Cabang Eskul
                                        </th>
                                        <th onClick={() => handleSort('category')} className="pb-3 px-3 cursor-pointer hover:text-slate-700">
                                            Kategori
                                        </th>
                                        <th onClick={() => handleSort('instruktur')} className="pb-3 px-3 cursor-pointer hover:text-slate-700">
                                            Instruktur
                                        </th>
                                        <th className="pb-3 px-3">Hari &amp; Waktu</th>
                                        <th className="pb-3 px-3">Lokasi</th>
                                        <th className="pb-3 px-3 text-right">Detail</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-100 font-medium text-slate-700">
                                    {paginatedEskuls.map((item) => (
                                        <tr key={item.id} className="hover:bg-slate-50 transition-colors">
                                            <td className="py-3 px-3">
                                                <div className="font-extrabold text-slate-900">{item.name}</div>
                                                <div className="text-[10px] text-slate-400">{item.sub_category}</div>
                                            </td>
                                            <td className="py-3 px-3">
                                                <span className="px-2.5 py-1 rounded-full bg-sky-50 text-[#0077b6] font-bold text-[10px]">
                                                    {item.category}
                                                </span>
                                            </td>
                                            <td className="py-3 px-3 font-semibold text-slate-800">
                                                {item.instruktur_name || 'Instruktur Utama'}
                                            </td>
                                            <td className="py-3 px-3 whitespace-nowrap">
                                                {item.day}, {item.time}
                                            </td>
                                            <td className="py-3 px-3 text-slate-500">
                                                {item.location_name}
                                            </td>
                                            <td className="py-3 px-3 text-right">
                                                <button
                                                    onClick={() => setSelectedEskulDetail(item)}
                                                    className="px-3 py-1 bg-slate-100 hover:bg-[#0077b6] hover:text-white rounded-lg text-[11px] font-bold transition-colors"
                                                >
                                                    Lihat
                                                </button>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>

                        {/* Pagination */}
                        <div className="flex items-center justify-between pt-2 border-t border-slate-100 text-xs text-slate-500">
                            <div>
                                Menampilkan {startIndex + 1} - {Math.min(startIndex + entriesPerPage, totalEntries)} dari {totalEntries} eskul
                            </div>
                            <div className="flex items-center gap-1.5">
                                <button
                                    disabled={currentPage === 1}
                                    onClick={() => setCurrentPage((p) => Math.max(1, p - 1))}
                                    className="px-3 py-1 rounded-lg border border-slate-200 disabled:opacity-40"
                                >
                                    Sebelumnya
                                </button>
                                <span className="px-2 font-bold">{currentPage} / {totalPages}</span>
                                <button
                                    disabled={currentPage === totalPages}
                                    onClick={() => setCurrentPage((p) => Math.min(totalPages, p + 1))}
                                    className="px-3 py-1 rounded-lg border border-slate-200 disabled:opacity-40"
                                >
                                    Selanjutnya
                                </button>
                            </div>
                        </div>

                    </div>
                )}

                {/* TAB 2: TREN KEHADIRAN (9 MINGGU) */}
                {activeTab === 'rekap' && (
                    <div className="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
                        <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h3 className="text-xl font-black text-slate-900">
                                    Tren Kehadiran Global (9 Minggu)
                                </h3>
                                <p className="text-xs text-slate-500 mt-1">
                                    Persentase rata-rata kehadiran siswa per pertemuan minggu 1 hingga minggu 9.
                                </p>
                            </div>
                            <div className="text-right">
                                <span className="px-3.5 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-xl text-xs font-bold">
                                    {globalAvg > 0 ? `Rata-rata: ${globalAvg}%` : 'Belum ada data'}
                                </span>
                            </div>
                        </div>

                        {/* Weekly Trend Bar Cards */}
                        <div className="grid grid-cols-3 sm:grid-cols-9 gap-3">
                            {weeklyTrend.map((item, idx) => (
                                <div
                                    key={idx}
                                    className={`rounded-2xl p-3 border flex flex-col items-center justify-between h-44 transition-colors ${
                                        item.pending
                                            ? 'bg-slate-100 border-slate-200/60 opacity-60'
                                            : 'bg-slate-50 border-slate-200/80 hover:bg-sky-50/50'
                                    }`}
                                >
                                    <div className={`text-xs font-black ${item.pending ? 'text-slate-400' : 'text-sky-700'}`}>
                                        {item.pending ? '—' : `${item.pct}%`}
                                    </div>
                                    <div className="w-full flex-1 flex items-end justify-center py-2">
                                        <div
                                            style={{ height: item.pending ? '8%' : `${item.pct}%` }}
                                            className={`w-5 rounded-t-lg transition-all duration-500 shadow-xs ${
                                                item.pending ? 'bg-slate-300' : 'bg-gradient-to-t from-sky-600 to-sky-400'
                                            }`}
                                        ></div>
                                    </div>
                                    <div className="text-center">
                                        <div className="text-xs font-extrabold text-slate-800">{item.week}</div>
                                        <div className="text-[10px] text-slate-400 truncate max-w-[60px]">
                                            {item.pending ? 'Belum ada' : item.title}
                                        </div>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                )}
            </section>

            {/* ============================================================== */}
            {/* 7. MODAL: CEK PRESENSI SISWA (NIS LOOKUP)                       */}
            {/* ============================================================== */}
            {isNisModalOpen && (
                <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                    <div className="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-6 animate-in fade-in zoom-in-95">
                        <div className="flex items-center justify-between">
                            <div className="flex items-center gap-3">
                                <div className="w-10 h-10 rounded-xl bg-sky-100 text-[#0077b6] flex items-center justify-center font-bold text-lg">
                                    <i className="bi bi-person-check-fill"></i>
                                </div>
                                <div>
                                    <h3 className="text-lg font-black text-slate-900">Cek Presensi Siswa</h3>
                                    <p className="text-xs text-slate-500">Transparansi Kehadiran Ekstrakurikuler SIBAS</p>
                                </div>
                            </div>
                            <button
                                onClick={() => setIsNisModalOpen(false)}
                                className="w-8 h-8 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center"
                            >
                                <i className="bi bi-x-lg"></i>
                            </button>
                        </div>

                        <form onSubmit={handleCekPresensi} className="flex gap-2">
                            <input
                                type="text"
                                placeholder="Ketik NIS atau Nama Siswa..."
                                value={nisInput}
                                onChange={(e) => setNisInput(e.target.value)}
                                className="flex-1 px-4 py-2.5 text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#0077b6]"
                            />
                            <button
                                type="submit"
                                disabled={nisLoading}
                                className="px-5 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-bold transition-all shadow-xs disabled:opacity-50"
                            >
                                {nisLoading ? 'Mencari...' : 'Cari'}
                            </button>
                        </form>

                        {nisError && (
                            <div className="p-3.5 bg-rose-50 border border-rose-200 rounded-2xl text-xs font-semibold text-rose-700 flex items-center gap-2">
                                <i className="bi bi-exclamation-circle-fill text-rose-500"></i>
                                <span>{nisError}</span>
                            </div>
                        )}

                        {nisResult && (
                            <div className="bg-slate-50 rounded-2xl p-4 border border-slate-200/80 space-y-4">
                                <div className="flex items-center justify-between border-b border-slate-200 pb-3">
                                    <div>
                                        <h4 className="text-sm font-black text-slate-900">{nisResult.name}</h4>
                                        <p className="text-[11px] text-slate-500">
                                            NIS: {nisResult.nis} • Rayon: {nisResult.rayon}
                                        </p>
                                    </div>
                                    <div className="text-right">
                                        <div className="text-xs font-black text-[#1a73e8]">{nisResult.percentage}%</div>
                                        <div className="text-[10px] text-slate-400">Tingkat Kehadiran</div>
                                    </div>
                                </div>

                                <div className="grid grid-cols-4 gap-2 text-center text-xs">
                                    <div className="bg-white p-2 rounded-xl border border-slate-100">
                                        <div className="font-extrabold text-[#1a73e8]">{nisResult.hadir}</div>
                                        <div className="text-[10px] text-slate-400">Hadir</div>
                                    </div>
                                    <div className="bg-white p-2 rounded-xl border border-slate-100">
                                        <div className="font-extrabold text-sky-600">{nisResult.sakit}</div>
                                        <div className="text-[10px] text-slate-400">Sakit</div>
                                    </div>
                                    <div className="bg-white p-2 rounded-xl border border-slate-100">
                                        <div className="font-extrabold text-slate-600">{nisResult.izin}</div>
                                        <div className="text-[10px] text-slate-400">Izin</div>
                                    </div>
                                    <div className="bg-white p-2 rounded-xl border border-slate-100">
                                        <div className="font-extrabold text-slate-400">{nisResult.alpa}</div>
                                        <div className="text-[10px] text-slate-400">Alpa</div>
                                    </div>
                                </div>
                            </div>
                        )}
                    </div>
                </div>
            )}

            {/* ============================================================== */}
            {/* 8. MODAL: DETAIL ESKUL                                         */}
            {/* ============================================================== */}
            {selectedEskulDetail && (
                <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                    <div className="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-6 animate-in fade-in zoom-in-95">
                        <div className="flex items-center justify-between">
                            <div className="flex items-center gap-3">
                                <div className="w-10 h-10 rounded-xl bg-sky-100 text-[#0077b6] flex items-center justify-center font-bold text-lg">
                                    <i className="bi bi-info-circle-fill"></i>
                                </div>
                                <div>
                                    <h3 className="text-lg font-black text-slate-900">{selectedEskulDetail.name}</h3>
                                    <p className="text-xs text-slate-500">{selectedEskulDetail.category}</p>
                                </div>
                            </div>
                            <button
                                onClick={() => setSelectedEskulDetail(null)}
                                className="w-8 h-8 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center"
                            >
                                <i className="bi bi-x-lg"></i>
                            </button>
                        </div>

                        <div className="space-y-3 text-xs text-slate-600 bg-slate-50 p-4 rounded-2xl border border-slate-200">
                            <div className="flex justify-between">
                                <span className="font-semibold text-slate-500">Instruktur:</span>
                                <span className="font-bold text-slate-800">{selectedEskulDetail.instruktur_name || '-'}</span>
                            </div>
                            <div className="flex justify-between">
                                <span className="font-semibold text-slate-500">Hari &amp; Waktu:</span>
                                <span className="font-bold text-slate-800">{selectedEskulDetail.day} ({selectedEskulDetail.time})</span>
                            </div>
                            <div className="flex justify-between">
                                <span className="font-semibold text-slate-500">Lokasi / Ruangan:</span>
                                <span className="font-bold text-slate-800">{selectedEskulDetail.location_name}</span>
                            </div>
                            <div className="flex justify-between">
                                <span className="font-semibold text-slate-500">Total Anggota:</span>
                                <span className="font-bold text-slate-800">{selectedEskulDetail.total_students || 0} Siswa</span>
                            </div>
                        </div>

                        <button
                            onClick={() => setSelectedEskulDetail(null)}
                            className="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition-all"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            )}

            {/* ============================================================== */}
            {/* 9. FOOTER CLEAN MODERN                                         */}
            {/* ============================================================== */}
            <footer className="mt-auto border-t border-slate-200 bg-white py-10">
                <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs font-medium text-slate-500">
                    <div className="flex items-center gap-3">
                        <div className="w-8 h-8 rounded-full bg-slate-900 text-white font-black text-xs flex items-center justify-center">
                            SB
                        </div>
                        <span className="font-black text-slate-900">SIBAS Cloud</span>
                        <span>• Sistem Informasi &amp; Presensi Seni Budaya / Eskul</span>
                    </div>
                    <div>
                        © {new Date().getFullYear()} SIBAS • Dioptimalkan dengan GSAP Motion &amp; React
                    </div>
                </div>
            </footer>
        </div>
    );
}
