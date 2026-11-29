import React, { useState, useEffect, useRef } from 'react';

export default function Navbar({
    site = {},
    auth = {},
    routes = {},
    stocks = [],
    packages = [],
    cardBenefits = [],
    lang = 'en',
    onSwitchLang = () => {},
    theme = 'light',
    onToggleTheme = () => {},
    t = {},
    uiConfig = {},
    activeTemplate = 'template_01_modern_agriculture'
}) {
    const [scrolled, setScrolled] = useState(false);
    const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

    // Search state
    const [searchQuery, setSearchQuery] = useState('');
    const [searchOpen, setSearchOpen] = useState(false);
    const [isSearching, setIsSearching] = useState(false);
    const [searchResults, setSearchResults] = useState({
        stocks: [],
        packages: [],
        cards: [],
        pages: [],
        total: 0
    });

    const searchWrapRef = useRef(null);
    const mobileSearchWrapRef = useRef(null);
    const debounceTimerRef = useRef(null);
    const loginDropdownRef = useRef(null);
    const registerDropdownRef = useRef(null);
    const [loginDropdownOpen, setLoginDropdownOpen] = useState(false);
    const [registerDropdownOpen, setRegisterDropdownOpen] = useState(false);

    // Dynamic Typewriter Search Placeholder Effect (Web & Apps synchronization)
    const searchPhrases = lang === 'bn' ? [
        'সার্চ করুন স্টক, প্যাকেজ, পণ্য ও কার্ড...',
        'মাসিক বাজার ও নিত্যপ্রয়োজনীয় সুপারশপ অফার খুঁজুন...',
        'কৃষি প্যাকেজ, স্টোর ও স্পেশাল ডিসকাউন্ট খুঁজুন...',
        'লাইভ স্টক মার্কেট রেট ও বাজারদর যাচাই করুন...',
        'জমি, প্লট, ফ্ল্যাট ও প্রোপার্টি লিস্ট খুঁজুন...',
        'মেম্বারশিপ কার্ড ও বিশেষ ক্যাশব্যাক অফার খুঁজুন...'
    ] : [
        'Search stocks, packages, products & cards...',
        'Search monthly bazar & daily supermarket items...',
        'Search agri packages, store items & cart deals...',
        'Search live stock market & commodity rates...',
        'Search land, plots, flats & properties...',
        'Search membership cards & exclusive bonus...'
    ];

    const [typedPlaceholder, setTypedPlaceholder] = useState('');

    useEffect(() => {
        let phraseIdx = 0;
        let charIdx = 0;
        let isDeleting = false;
        let timer = null;

        const loop = () => {
            const current = searchPhrases[phraseIdx % searchPhrases.length];

            if (isDeleting) {
                setTypedPlaceholder(current.substring(0, charIdx - 1));
                charIdx--;
            } else {
                setTypedPlaceholder(current.substring(0, charIdx + 1));
                charIdx++;
            }

            let delay = isDeleting ? 35 : 75;

            if (!isDeleting && charIdx === current.length) {
                delay = 2200;
                isDeleting = true;
            } else if (isDeleting && charIdx === 0) {
                isDeleting = false;
                phraseIdx++;
                delay = 400;
            }

            timer = setTimeout(loop, delay);
        };

        loop();

        return () => {
            if (timer) clearTimeout(timer);
        };
    }, [lang]);

    useEffect(() => {
        const handleScroll = () => {
            if (window.scrollY > 30) {
                setScrolled(true);
            } else {
                setScrolled(false);
            }
        };
        window.addEventListener('scroll', handleScroll, { passive: true });
        return () => window.removeEventListener('scroll', handleScroll);
    }, []);

    // Prevent body scroll when mobile menu is open
    useEffect(() => {
        if (mobileMenuOpen) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = 'unset';
        }
    }, [mobileMenuOpen]);

    // Close search dropdown and auth dropdowns on click outside / escape
    useEffect(() => {
        const handleClickOutside = (event) => {
            if (
                searchWrapRef.current &&
                !searchWrapRef.current.contains(event.target) &&
                mobileSearchWrapRef.current &&
                !mobileSearchWrapRef.current.contains(event.target)
            ) {
                setSearchOpen(false);
            }
            if (loginDropdownRef.current && !loginDropdownRef.current.contains(event.target)) {
                setLoginDropdownOpen(false);
            }
            if (registerDropdownRef.current && !registerDropdownRef.current.contains(event.target)) {
                setRegisterDropdownOpen(false);
            }
        };

        const handleKeyDown = (event) => {
            if (event.key === 'Escape') {
                setSearchOpen(false);
                setLoginDropdownOpen(false);
                setRegisterDropdownOpen(false);
            }
        };

        document.addEventListener('mousedown', handleClickOutside);
        document.addEventListener('keydown', handleKeyDown);
        return () => {
            document.removeEventListener('mousedown', handleClickOutside);
            document.removeEventListener('keydown', handleKeyDown);
        };
    }, []);

    const currentPath = typeof window !== 'undefined' ? window.location.pathname : '/';

    // Dynamic Navigation Menu from Admin Settings & Appearance Builder
    const dynamicHeaderMenuItems = (uiConfig && uiConfig.menus && Array.isArray(uiConfig.menus.header_menu) && uiConfig.menus.header_menu.length > 0)
        ? uiConfig.menus.header_menu
        : null;

    const defaultNavItems = [
        { label: t.home || 'Home', url: routes.home || '/', active: currentPath === '/' || currentPath === '' },
        { 
            label: lang === 'bn' ? 'আমাদের পণ্য' : 'Our Products', 
            url: routes.our_products || '/our-products', 
            active: currentPath.includes('/our-products') || currentPath.includes('/shop'),
            badge: null,
            highlight: false
        },
        ...(site.menu_packages_status !== false && site.menu_packages_status !== '0' ? [{
            label: lang === 'bn' ? (site.menu_packages_name_bn || 'প্যাকেজসমূহ') : (site.menu_packages_name_en || 'Our Packages'),
            url: (routes.home || '/') + '#packages',
            active: false
        }] : []),
        ...(site.menu_stock_status !== false && site.menu_stock_status !== '0' ? [{
            label: lang === 'bn' ? (site.menu_stock_name_bn || 'স্টক মার্কেট') : (site.menu_stock_name_en || 'Stock Market'),
            url: routes.stock_index || '/stocks',
            active: currentPath.includes('/stocks') || currentPath.includes('/stock')
        }] : []),
        { 
            label: t.properties || (lang === 'bn' ? 'জমি ও প্রপার্টি' : 'Land & Properties'), 
            url: routes.properties || '/properties', 
            active: currentPath.includes('/properties')
        },
        ...(site.menu_membership_status !== false && site.menu_membership_status !== '0' ? [{
            label: lang === 'bn' ? (site.menu_membership_name_bn || 'মেম্বারশিপ কার্ড') : (site.menu_membership_name_en || 'Membership Cards'),
            url: (routes.home || '/') + '#card-benefits',
            active: false
        }] : []),
        { label: t.gallery || (lang === 'bn' ? 'গ্যালারি' : 'Gallery'), url: routes.gallery || '/gallery', active: currentPath.includes('/gallery') },
        { 
            label: lang === 'bn' ? 'আমাদের ভিডিও' : 'Our Videos', 
            url: routes.our_videos || '/our-videos', 
            active: currentPath.includes('/our-videos') 
        },
        { 
            label: t.career || (lang === 'bn' ? 'ক্যারিয়ার' : 'Career'), 
            url: routes.career || '/career', 
            active: currentPath.includes('/career')
        },
        { label: t.about || (lang === 'bn' ? 'আমাদের সম্পর্কে' : 'About Us'), url: routes.about || '/about', active: currentPath.includes('/about') },
        { label: t.contact || (lang === 'bn' ? 'যোগাযোগ' : 'Contact'), url: routes.contact || '/contact', active: currentPath.includes('/contact') },
    ];

    const navLinks = dynamicHeaderMenuItems
        ? dynamicHeaderMenuItems.map((item) => {
            let label = lang === 'bn' ? item.title_bn : item.title_en;
            const u = (item.url || '').toLowerCase();
            const lbl = (label || '').toLowerCase();
            if (u.includes('package') || lbl.includes('package') || lbl.includes('প্যাকেজ')) {
                label = lang === 'bn' ? (site.menu_packages_name_bn || label) : (site.menu_packages_name_en || label);
            } else if (u.includes('stock') || lbl.includes('stock') || lbl.includes('স্টক')) {
                label = lang === 'bn' ? (site.menu_stock_name_bn || label) : (site.menu_stock_name_en || label);
            } else if (u.includes('card') || lbl.includes('card') || lbl.includes('কার্ড')) {
                label = lang === 'bn' ? (site.menu_membership_name_bn || label) : (site.menu_membership_name_en || label);
            }
            return {
                label,
                url: item.url || '/',
                active: currentPath === item.url || (item.url !== '/' && currentPath.includes(item.url)),
                badge: (item.badge_text === 'Shop' || item.badge_text === 'সব') ? null : item.badge_text,
                highlight: false,
                icon: item.icon,
            };
        }).filter(item => {
            const u = (item.url || '').toLowerCase();
            const lbl = (item.label || '').toLowerCase();
            const isPkg = u.includes('package') || lbl.includes('package') || lbl.includes('প্যাকেজ');
            const isStock = u.includes('stock') || lbl.includes('stock') || lbl.includes('স্টক');
            const isCard = u.includes('card') || lbl.includes('card') || lbl.includes('কার্ড');

            if (isPkg && (site.menu_packages_status === false || site.menu_packages_status === '0')) return false;
            if (isStock && (site.menu_stock_status === false || site.menu_stock_status === '0')) return false;
            if (isCard && (site.menu_membership_status === false || site.menu_membership_status === '0')) return false;
            return true;
        })
        : defaultNavItems;

    // Static pages lookup definition
    const staticPages = [
        { title: t.home || 'Home', subtitle: 'Main Homepage', url: routes.home || '/', keywords: 'home main index হোম ekrishisheba' },
        { title: t.about || 'About Us', subtitle: 'Who We Are', url: routes.about || '/about', keywords: 'about us info কোম্পানি আমাদের সম্পর্কে' },
        ...(site.menu_stock_status !== false && site.menu_stock_status !== '0' ? [{
            title: lang === 'bn' ? (site.menu_stock_name_bn || 'স্টক মার্কেট') : (site.menu_stock_name_en || 'Stock Market'),
            subtitle: 'Live Rates & Trading',
            url: routes.stock_index || '/stocks',
            keywords: 'stocks market live price দর স্টক মার্কেট কৃষি পণ্য'
        }] : []),
        ...(site.menu_packages_status !== false && site.menu_packages_status !== '0' ? [{
            title: lang === 'bn' ? (site.menu_packages_name_bn || 'প্যাকেজসমূহ') : (site.menu_packages_name_en || 'Our Packages'),
            subtitle: 'Exclusive Packages',
            url: (routes.home || '/') + '#packages',
            keywords: 'packages offer discount প্যাকেজ আওয়ার প্যাকেজ'
        }] : []),
        ...(site.menu_membership_status !== false && site.menu_membership_status !== '0' ? [{
            title: lang === 'bn' ? (site.menu_membership_name_bn || 'মেম্বারশিপ কার্ড') : (site.menu_membership_name_en || 'Membership Cards'),
            subtitle: 'SME & Gold Cards',
            url: (routes.home || '/') + '#card-benefits',
            keywords: 'cards sme gold card membership মেম্বারশিপ কার্ড গোল্ড'
        }] : []),
        { title: t.gallery || 'Produce Gallery', subtitle: 'Farm & Commodity Photos', url: routes.gallery || '/gallery', keywords: 'gallery photo images ছবি গ্যালারি' },
        { title: t.contact || 'Contact Us', subtitle: 'Support & Helpline', url: routes.contact || '/contact', keywords: 'contact support helpline যোগাযোগ হেল্পলাইন ফোন' },
        { title: lang === 'bn' ? 'আমাদের ভিডিওসমূহ' : 'Our Videos', subtitle: 'Video Gallery', url: routes.our_videos || '/our-videos', keywords: 'video videos youtube আমাদের ভিডিও গ্যালারি প্লেয়ার' },
        { title: t.terms || 'Terms & Conditions', subtitle: 'Platform Policies', url: routes.terms || '/terms', keywords: 'terms conditions নিয়মাবলী শর্তাবলী টার্মস' },
        { title: t.privacy || 'Privacy Policy', subtitle: 'User Data Security', url: routes.privacy || '/privacy-policy', keywords: 'privacy policy সিকিউরিটি প্রাইভেসি পলিসি' },
        { title: t.login || 'Login', subtitle: 'Access Account', url: routes.login || '/login', keywords: 'login signin প্রবেশ লগইন একাউন্ট' },
        { title: lang === 'bn' ? 'এজেন্ট পয়েন্ট লগইন' : 'Agent Point Login', subtitle: 'Agent Point Hub & Manager Portal', url: '/agentpoint/login', keywords: 'agent point login এজেন্ট পয়েন্ট ম্যানেজার লগইন hub' },
        { title: lang === 'bn' ? 'সাপ্লায়ার পোর্টাল' : 'Supplier Portal', subtitle: 'Vendor & Supply Management', url: '/supplier/login', keywords: 'supplier vendor supply বিক্রেতা সরবরাহকারী লগইন' },
        { title: t.register || 'Register', subtitle: 'Create Account', url: routes.register || '/register', keywords: 'register signup registration নিবন্ধন রেজিস্ট্রেশন অ্যাকাউন্ট তৈরি' },
    ];

    // Instant local filter combined with backend search
    const performSearch = (query) => {
        const q = query.trim().toLowerCase();
        if (!q) {
            setSearchResults({ stocks: [], packages: [], cards: [], pages: [], total: 0 });
            setSearchOpen(false);
            return;
        }

        // 1. Filter local stocks
        const matchedStocks = stocks.filter((s) => {
            const name = (s.name || '').toLowerCase();
            const cat = (s.category || '').toLowerCase();
            return name.includes(q) || cat.includes(q);
        }).slice(0, 5).map((s) => ({
            id: s.id,
            type: 'stock',
            title: s.name,
            subtitle: s.category || 'Agro Stock',
            price: `৳${Number(s.selling_price || 0).toLocaleString('en-US')}`,
            image: s.image,
            url: s.details_url || `/stock/${s.id}`
        }));

        // 2. Filter local packages
        const matchedPackages = packages.filter((p) => {
            const title = (p.title || '').toLowerCase();
            const desc = (p.description || '').toLowerCase();
            return title.includes(q) || desc.includes(q);
        }).slice(0, 4).map((p) => ({
            id: p.id,
            type: 'package',
            title: p.title || 'Package',
            subtitle: p.price ? `Price: ${p.price}` : 'Special Offer',
            image: p.image,
            url: (routes.home || '/') + '#packages'
        }));

        // 3. Filter local cards
        const matchedCards = cardBenefits.filter((c) => {
            const name = (c.card_name || '').toLowerCase();
            const type = (c.card_type || '').toLowerCase();
            const desc = (c.short_description || '').toLowerCase();
            return name.includes(q) || type.includes(q) || desc.includes(q);
        }).slice(0, 3).map((c) => ({
            id: c.id,
            type: 'card',
            title: c.card_name,
            subtitle: c.badge_text || c.card_type || 'Membership Card',
            image: c.image,
            url: (routes.home || '/') + '#card-benefits'
        }));

        // 4. Filter static pages
        const matchedPages = staticPages.filter((p) => {
            const title = (p.title || '').toLowerCase();
            const sub = (p.subtitle || '').toLowerCase();
            const kw = (p.keywords || '').toLowerCase();
            return title.includes(q) || sub.includes(q) || kw.includes(q);
        }).slice(0, 4);

        const localTotal = matchedStocks.length + matchedPackages.length + matchedCards.length + matchedPages.length;

        setSearchResults({
            stocks: matchedStocks,
            packages: matchedPackages,
            cards: matchedCards,
            pages: matchedPages,
            total: localTotal
        });
        setSearchOpen(true);

        // Debounced Deep Search from API
        if (debounceTimerRef.current) clearTimeout(debounceTimerRef.current);
        debounceTimerRef.current = setTimeout(async () => {
            try {
                setIsSearching(true);
                const searchApiUrl = routes.live_search || '/api/live-search';
                const res = await fetch(`${searchApiUrl}?q=${encodeURIComponent(query)}`);
                if (res.ok) {
                    const data = await res.json();
                    if (data && typeof data.total !== 'undefined') {
                        setSearchResults({
                            stocks: data.stocks && data.stocks.length > 0 ? data.stocks : matchedStocks,
                            packages: data.packages && data.packages.length > 0 ? data.packages : matchedPackages,
                            cards: data.cards && data.cards.length > 0 ? data.cards : matchedCards,
                            pages: data.pages && data.pages.length > 0 ? data.pages : matchedPages,
                            total: data.total || localTotal
                        });
                    }
                }
            } catch (err) {
                // Keep local results if network error
            } finally {
                setIsSearching(false);
            }
        }, 300);
    };

    const handleSearchChange = (e) => {
        const val = e.target.value;
        setSearchQuery(val);
        performSearch(val);
    };

    const handleSearchSubmit = (e) => {
        if (e) e.preventDefault();
        if (searchQuery.trim().length > 0) {
            performSearch(searchQuery);
            setSearchOpen(true);
        }
    };

    const clearSearch = () => {
        setSearchQuery('');
        setSearchResults({ stocks: [], packages: [], cards: [], pages: [], total: 0 });
        setSearchOpen(false);
    };

    const handleResultClick = (url) => {
        setSearchOpen(false);
        setMobileMenuOpen(false);
        if (url) {
            window.location.href = url;
        }
    };

    // Render results dropdown items
    const renderSearchResultsDropdown = () => (
        <div className="header-search-dropdown-menu">
            <div className="search-dropdown-header d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
                <span className="small text-muted fw-bold">
                    {isSearching ? (
                        <span><i className="fa fa-spinner fa-spin me-1 text-warning"></i> Searching...</span>
                    ) : (
                        <span>Results ({searchResults.total})</span>
                    )}
                </span>
                <button
                    type="button"
                    className="btn btn-sm btn-link text-muted p-0 text-decoration-none"
                    onClick={() => setSearchOpen(false)}
                >
                    <i className="fa fa-times"></i>
                </button>
            </div>

            <div className="search-dropdown-body">
                {searchResults.total === 0 ? (
                    <div className="p-4 text-center text-muted">
                        <i className="fa fa-search fa-2x mb-2 text-warning opacity-75"></i>
                        <p className="mb-0 small">{t.search_no_results} "{searchQuery}"</p>
                    </div>
                ) : (
                    <>
                        {/* Stocks */}
                        {searchResults.stocks && searchResults.stocks.length > 0 && (
                            <div className="search-group-section">
                                <div className="search-group-title">
                                    <i className="fa fa-line-chart me-1 text-success"></i> {t.stocks_group}
                                </div>
                                {searchResults.stocks.map((item) => (
                                    <div
                                        key={`stock-${item.id}`}
                                        className="search-result-row"
                                        onClick={() => handleResultClick(item.url)}
                                    >
                                        <div className="result-thumb-box">
                                            {item.image ? (
                                                <img src={item.image} alt={item.title} />
                                            ) : (
                                                <i className="fa fa-cubes text-muted"></i>
                                            )}
                                        </div>
                                        <div className="result-info-box flex-grow-1">
                                            <div className="result-title">{item.title}</div>
                                            <div className="result-sub text-muted small">{item.subtitle}</div>
                                        </div>
                                        {item.price && (
                                            <div className="result-price-badge">
                                                {item.price}
                                            </div>
                                        )}
                                    </div>
                                ))}
                            </div>
                        )}

                        {/* Packages */}
                        {searchResults.packages && searchResults.packages.length > 0 && (
                            <div className="search-group-section">
                                <div className="search-group-title">
                                    <i className="fa fa-gift me-1 text-warning"></i> {t.packages_group}
                                </div>
                                {searchResults.packages.map((item) => (
                                    <div
                                        key={`pkg-${item.id}`}
                                        className="search-result-row"
                                        onClick={() => handleResultClick(item.url)}
                                    >
                                        <div className="result-thumb-box">
                                            {item.image ? (
                                                <img src={item.image} alt={item.title} />
                                            ) : (
                                                <i className="fa fa-gift text-muted"></i>
                                            )}
                                        </div>
                                        <div className="result-info-box flex-grow-1">
                                            <div className="result-title">{item.title}</div>
                                            <div className="result-sub text-muted small">{item.subtitle}</div>
                                        </div>
                                        <i className="fa fa-angle-right text-muted"></i>
                                    </div>
                                ))}
                            </div>
                        )}

                        {/* Membership Cards */}
                        {searchResults.cards && searchResults.cards.length > 0 && (
                            <div className="search-group-section">
                                <div className="search-group-title">
                                    <i className="fa fa-credit-card me-1 text-primary"></i> {t.cards_group}
                                </div>
                                {searchResults.cards.map((item) => (
                                    <div
                                        key={`card-${item.id}`}
                                        className="search-result-row"
                                        onClick={() => handleResultClick(item.url)}
                                    >
                                        <div className="result-thumb-box">
                                            {item.image ? (
                                                <img src={item.image} alt={item.title} />
                                            ) : (
                                                <i className="fa fa-id-card text-muted"></i>
                                            )}
                                        </div>
                                        <div className="result-info-box flex-grow-1">
                                            <div className="result-title">{item.title}</div>
                                            <div className="result-sub text-muted small">{item.subtitle}</div>
                                        </div>
                                        <i className="fa fa-angle-right text-muted"></i>
                                    </div>
                                ))}
                            </div>
                        )}

                        {/* Static Pages */}
                        {searchResults.pages && searchResults.pages.length > 0 && (
                            <div className="search-group-section">
                                <div className="search-group-title">
                                    <i className="fa fa-link me-1 text-info"></i> {t.pages_group}
                                </div>
                                {searchResults.pages.map((item, idx) => (
                                    <div
                                        key={`page-${idx}`}
                                        className="search-result-row"
                                        onClick={() => handleResultClick(item.url)}
                                    >
                                        <div className="result-icon-circle">
                                            <i className={`fa ${item.icon || 'fa-file-text-o'}`}></i>
                                        </div>
                                        <div className="result-info-box flex-grow-1">
                                            <div className="result-title">{item.title}</div>
                                            <div className="result-sub text-muted small">{item.subtitle}</div>
                                        </div>
                                        <i className="fa fa-arrow-right text-muted small"></i>
                                    </div>
                                ))}
                            </div>
                        )}
                    </>
                )}
            </div>
        </div>
    );

    return (
        <>
            {/* Top Marquee Notice Header Bar - Inside Container */}
            <div className="top-marquee-notice-bar">
                <div className="container">
                    <div className="d-flex align-items-center w-100">
                        {/* Notice Badge */}
                        <div
                            className="marquee-badge-wrap d-flex align-items-center flex-shrink-0"
                            style={{
                                background: (site && site.button_color) ? site.button_color : 'var(--btn-theme-color, #007e8a)',
                                marginRight: '14px'
                            }}
                        >
                            <span className="marquee-live-dot" style={{ marginRight: '6px' }}></span>
                            <i className="fa fa-bullhorn marquee-icon" style={{ marginRight: '6px' }}></i>
                            <span className="marquee-badge-title">{t.notice_badge}</span>
                        </div>

                        {/* Scrolling Marquee Area */}
                        <div className="marquee-ticker-wrap flex-grow-1 overflow-hidden" style={{ minWidth: 0, width: '100%' }}>
                            <marquee
                                behavior="scroll"
                                direction="left"
                                scrollamount="5"
                                onMouseOver={(e) => e.target.stop()}
                                onMouseOut={(e) => e.target.start()}
                                className="marquee-ticker-content"
                                width="100%"
                                style={{ width: '100%', display: 'block' }}
                            >
                                {site.top_notice || t.default_notice}
                            </marquee>
                        </div>
                    </div>
                </div>
            </div>

            {/* Main Header Row: Logo + Prominent Full-Width Search Bar + Language + Dark Mode + Auth */}
            <header
                className={`react-main-header golden-navbar sticky-top ${scrolled ? 'header-scrolled shadow-lg' : ''}`}
                style={theme !== 'dark' && site.header_color ? { background: site.header_color } : undefined}
            >
                <div className="container">
                    <div className="d-flex align-items-center justify-content-between header-inner-row">
                        {/* Brand Logo */}
                        <a href={routes.home || '/'} className="react-brand-logo flex-shrink-0">
                            <img src={site.logo} alt={site.title} />
                        </a>

                        {/* Center Prominent Search Bar (Taking Full Space on Desktop as requested) */}
                        <div className="d-none d-lg-flex flex-grow-1 search-container-col" ref={searchWrapRef} style={{ margin: '0 18px' }}>
                            <form className="header-search-bar-unified w-100" onSubmit={handleSearchSubmit}>
                                <input
                                    type="text"
                                    className="unified-search-input"
                                    placeholder={typedPlaceholder || t.search_placeholder}
                                    value={searchQuery}
                                    onChange={handleSearchChange}
                                    onFocus={() => { if (searchQuery.trim().length > 0) setSearchOpen(true); }}
                                    onKeyDown={(e) => { if (e.key === 'Escape') setSearchOpen(false); }}
                                />
                                {searchQuery ? (
                                    <button
                                        type="button"
                                        className="search-clear-inline-btn"
                                        onClick={clearSearch}
                                        aria-label="Clear Search"
                                    >
                                        <i className="fa fa-times-circle"></i>
                                    </button>
                                ) : null}
                                <button
                                    type="submit"
                                    className="unified-search-submit-btn"
                                    onClick={handleSearchSubmit}
                                >
                                    <i className="fa fa-search me-1"></i>
                                    <span>{t.search_btn || 'Search'}</span>
                                </button>
                            </form>

                            {/* Dropdown Menu Popup */}
                            {searchOpen && renderSearchResultsDropdown()}
                        </div>

                        {/* Right Action Icons: Language Pill + Dark Mode Moon/Sun + Auth Buttons (With clear spacing) */}
                        <div className="d-none d-lg-flex align-items-center header-right-actions flex-shrink-0">
                            {/* Language Switcher Pill [ EN | বাংলা ] */}
                            <div className="header-lang-switcher-pill" style={{ marginRight: '16px' }}>
                                <button
                                    type="button"
                                    className={`lang-btn ${lang === 'en' ? 'active' : ''}`}
                                    onClick={() => onSwitchLang('en')}
                                    title="Switch to English (Default)"
                                >
                                    EN
                                </button>
                                <span className="lang-divider">|</span>
                                <button
                                    type="button"
                                    className={`lang-btn ${lang === 'bn' ? 'active' : ''}`}
                                    onClick={() => onSwitchLang('bn')}
                                    title="বাংলা ভাষায় পরিবর্তন করুন"
                                >
                                    বাংলা
                                </button>
                            </div>

                            {/* Black Mode / Dark Mode Toggle Button (Moon 🌙 in light mode, Sun ☀️ in dark mode) */}
                            <button
                                type="button"
                                className={`header-theme-toggle-btn ${theme === 'dark' ? 'is-dark' : ''}`}
                                onClick={onToggleTheme}
                                title={theme === 'dark' ? (t.theme_light || 'Switch to Light Mode') : (t.theme_dark || 'Switch to Dark Mode / ব্ল্যাক মোড')}
                                aria-label="Toggle Black/Dark Mode"
                                style={{ marginRight: '16px' }}
                            >
                                {theme === 'dark' ? (
                                    <i className="fa fa-sun-o theme-icon-sun"></i>
                                ) : (
                                    <i className="fa fa-moon-o theme-icon-moon"></i>
                                )}
                            </button>

                            {/* Auth / Dashboard Buttons */}
                            <div className="header-auth-buttons">
                                {auth.is_authenticated ? (
                                    <a href={auth.dashboard_url} className="btn-golden-action">
                                        <i className="fa fa-tachometer me-2"></i> {t.dashboard}
                                    </a>
                                ) : (
                                    <div className="d-flex align-items-center">
                                        {/* Login Dropdown */}
                                        <div className="position-relative auth-dropdown-wrapper" ref={loginDropdownRef}>
                                            <button
                                                type="button"
                                                className="btn-golden-action-outline d-inline-flex align-items-center"
                                                onClick={() => {
                                                    setLoginDropdownOpen(prev => !prev);
                                                    setRegisterDropdownOpen(false);
                                                }}
                                                aria-expanded={loginDropdownOpen}
                                                style={{ marginRight: '14px', cursor: 'pointer' }}
                                            >
                                                <i className="fa fa-sign-in me-1"></i>
                                                <span>{t.login || (lang === 'bn' ? 'লগইন' : 'Login')}</span>
                                                <i className={`fa fa-chevron-${loginDropdownOpen ? 'up' : 'down'} ms-2`} style={{ fontSize: '10px' }}></i>
                                            </button>

                                            {loginDropdownOpen && (
                                                <div className="auth-portal-dropdown-menu shadow-lg">
                                                    <div className="auth-dropdown-header">
                                                        <span className="auth-dropdown-title">
                                                            <i className="fa fa-lock text-warning me-1"></i>
                                                            {lang === 'bn' ? 'লগইন ও প্রবেশ পোর্টাল' : 'Portal Login Access'}
                                                        </span>
                                                    </div>

                                                    <a href={routes.customer_login || routes.login || auth.customer_login_url || auth.login_url || '/login'} className="auth-dropdown-item" onClick={() => setLoginDropdownOpen(false)}>
                                                        <div className="auth-icon-badge bg-emerald">
                                                            <i className="fa fa-user"></i>
                                                        </div>
                                                        <div className="auth-item-info">
                                                            <div className="auth-item-title">{lang === 'bn' ? 'কাস্টমার লগইন' : 'Customer Login'}</div>
                                                            <div className="auth-item-sub">{lang === 'bn' ? 'কেনাকাটা ও সাধারণ গ্রাহক একাউন্ট' : 'Shopper & Customer Account'}</div>
                                                        </div>
                                                        <i className="fa fa-angle-right auth-arrow"></i>
                                                    </a>

                                                    <a href={routes.agent_login || auth.agent_login_url || '/agent/login'} className="auth-dropdown-item" onClick={() => setLoginDropdownOpen(false)}>
                                                        <div className="auth-icon-badge bg-amber">
                                                            <i className="fa fa-handshake-o"></i>
                                                        </div>
                                                        <div className="auth-item-info">
                                                            <div className="auth-item-title">{lang === 'bn' ? 'এজেন্ট পয়েন্ট লগইন' : 'Agent Point Login'}</div>
                                                            <div className="auth-item-sub">{lang === 'bn' ? 'মাসিক বাজার ডেলিভারি হাব ও পয়েন্ট' : 'Delivery Hub & Cash Collection'}</div>
                                                        </div>
                                                        <i className="fa fa-angle-right auth-arrow"></i>
                                                    </a>

                                                    <a href={routes.supplier_login || auth.supplier_login_url || '/supplier/login'} className="auth-dropdown-item" onClick={() => setLoginDropdownOpen(false)}>
                                                        <div className="auth-icon-badge bg-orange">
                                                            <i className="fa fa-truck"></i>
                                                        </div>
                                                        <div className="auth-item-info">
                                                            <div className="auth-item-title">{lang === 'bn' ? 'সাপ্লায়ার লগইন' : 'Supplier Login'}</div>
                                                            <div className="auth-item-sub">{lang === 'bn' ? 'পণ্য সরবরাহ, চালান ও লেজার পোর্টাল' : 'Product Supply & Invoices'}</div>
                                                        </div>
                                                        <i className="fa fa-angle-right auth-arrow"></i>
                                                    </a>

                                                    <div className="auth-dropdown-divider"></div>

                                                    <a href={routes.admin_login || auth.admin_login_url || '/admin/login'} className="auth-dropdown-item admin-item" onClick={() => setLoginDropdownOpen(false)}>
                                                        <div className="auth-icon-badge bg-indigo">
                                                            <i className="fa fa-shield"></i>
                                                        </div>
                                                        <div className="auth-item-info">
                                                            <div className="auth-item-title">{lang === 'bn' ? 'অ্যাডমিন ও স্টাফ লগইন' : 'Admin & Staff Portal'}</div>
                                                            <div className="auth-item-sub">{lang === 'bn' ? 'সিস্টেম সেন্ট্রাল কন্ট্রোল প্যানেল' : 'System Administration & ERP'}</div>
                                                        </div>
                                                        <i className="fa fa-angle-right auth-arrow"></i>
                                                    </a>
                                                </div>
                                            )}
                                        </div>

                                        {/* Register Dropdown */}
                                        <div className="position-relative auth-dropdown-wrapper" ref={registerDropdownRef}>
                                            <button
                                                type="button"
                                                className="btn-golden-action d-inline-flex align-items-center"
                                                onClick={() => {
                                                    setRegisterDropdownOpen(prev => !prev);
                                                    setLoginDropdownOpen(false);
                                                }}
                                                aria-expanded={registerDropdownOpen}
                                                style={{ cursor: 'pointer' }}
                                            >
                                                <i className="fa fa-user-plus me-1"></i>
                                                <span>{t.register || (lang === 'bn' ? 'রেজিস্ট্রেশন' : 'Register')}</span>
                                                <i className={`fa fa-chevron-${registerDropdownOpen ? 'up' : 'down'} ms-2`} style={{ fontSize: '10px' }}></i>
                                            </button>

                                            {registerDropdownOpen && (
                                                <div className="auth-portal-dropdown-menu shadow-lg">
                                                    <div className="auth-dropdown-header">
                                                        <span className="auth-dropdown-title">
                                                            <i className="fa fa-user-plus text-success me-1"></i>
                                                            {lang === 'bn' ? 'নতুন একাউন্ট নিবন্ধন' : 'Create New Account'}
                                                        </span>
                                                    </div>

                                                    <a href={routes.customer_register || routes.register_referlink || routes.register || auth.customer_register_url || auth.register_url || '/user/register'} className="auth-dropdown-item" onClick={() => setRegisterDropdownOpen(false)}>
                                                        <div className="auth-icon-badge bg-emerald">
                                                            <i className="fa fa-user"></i>
                                                        </div>
                                                        <div className="auth-item-info">
                                                            <div className="auth-item-title">{lang === 'bn' ? 'কাস্টমার রেজিস্ট্রেশন' : 'Customer Registration'}</div>
                                                            <div className="auth-item-sub">{lang === 'bn' ? 'নতুন গ্রাহক ও সাধারণ মেম্বারশিপ' : 'New Shopper & Member Account'}</div>
                                                        </div>
                                                        <i className="fa fa-angle-right auth-arrow"></i>
                                                    </a>

                                                    <a href={routes.supplier_register || auth.supplier_register_url || '/supplier/register'} className="auth-dropdown-item" onClick={() => setRegisterDropdownOpen(false)}>
                                                        <div className="auth-icon-badge bg-orange">
                                                            <i className="fa fa-truck"></i>
                                                        </div>
                                                        <div className="auth-item-info">
                                                            <div className="auth-item-title">{lang === 'bn' ? 'সাপ্লায়ার রেজিস্ট্রেশন' : 'Supplier Registration'}</div>
                                                            <div className="auth-item-sub">{lang === 'bn' ? 'পাইকারি মার্চেন্ট ও ভেন্ডর পার্টনার' : 'Vendor & Supply Partner Signup'}</div>
                                                        </div>
                                                        <i className="fa fa-angle-right auth-arrow"></i>
                                                    </a>
                                                </div>
                                            )}
                                        </div>
                                    </div>
                                )}
                            </div>
                        </div>

                        {/* Mobile Header Controls - Clean Hamburger Toggle Only */}
                        <div className="mobile-header-controls d-flex d-lg-none align-items-center">
                            <button
                                type="button"
                                className="mobile-nav-toggle-btn-golden"
                                onClick={() => setMobileMenuOpen(true)}
                                aria-label="Open Navigation Menu"
                            >
                                <i className="fa fa-bars"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {/* Sub-Navigation Strip (Desktop Navigation Bar below header with active highlights) */}
                <div className="header-sub-nav-bar d-none d-lg-block">
                    <div className="container">
                        <nav className="d-flex align-items-center sub-nav-links-row">
                            {navLinks.map((item, index) => (
                                <a
                                    key={index}
                                    href={item.url}
                                    className={`sub-nav-link-item ${item.active ? 'active' : ''} ${item.highlight ? 'sub-nav-highlight-btn' : ''}`}
                                >
                                    {item.label}
                                    {item.badge && <span className="badge bg-danger ms-1" style={{ fontSize: '10px', verticalAlign: 'middle' }}>{item.badge}</span>}
                                </a>
                            ))}
                        </nav>
                    </div>
                </div>
            </header>

            {/* Mobile Slide-out Drawer */}
            <div className={`mobile-drawer-overlay ${mobileMenuOpen ? 'show' : ''}`} onClick={() => setMobileMenuOpen(false)}></div>
            <div className={`mobile-nav-drawer ${mobileMenuOpen ? 'open' : ''}`}>
                {/* 0. Mobile Drawer Header with Logo & Close Button */}
                <div
                    className="mobile-drawer-header golden-drawer-head"
                    style={theme !== 'dark' ? { background: site.header_color || site.button_color || 'var(--btn-theme-color, #007e8a)' } : undefined}
                >
                    <a href={routes.home || '/'} className="d-inline-flex align-items-center text-decoration-none">
                        <img src={site.logo} alt={site.title} className="mobile-drawer-logo" />
                    </a>
                    <button
                        type="button"
                        className="mobile-drawer-close"
                        onClick={() => setMobileMenuOpen(false)}
                        aria-label="Close navigation"
                    >
                        <i className="fa fa-times font-size-18"></i>
                    </button>
                </div>

                <div className="mobile-drawer-body pt-3">
                    {/* 1. Login & Registration / Dashboard in Mobile Drawer */}
                    <div className="mobile-user-card mb-3 p-3 rounded-3" style={{ background: 'linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%)', border: '1px solid #fed7aa' }}>
                        {auth.is_authenticated ? (
                            <a href={auth.dashboard_url} className="btn-golden-action w-100 py-2 d-flex align-items-center justify-content-center text-decoration-none">
                                <i className="fa fa-tachometer me-2"></i> {t.dashboard}
                            </a>
                        ) : (
                            <div>
                                <div className="small text-muted mb-2 fw-bold text-center">
                                    <i className="fa fa-users text-warning me-1"></i>
                                    {lang === 'bn' ? 'পোর্টাল নির্বাচন করুন (লগইন ও রেজিস্ট্রেশন)' : 'Select Portal (Login & Register)'}
                                </div>

                                <div className="d-flex flex-column gap-2">
                                    {/* Customer Portal Card */}
                                    <div className="p-2 bg-white rounded-3 shadow-sm border">
                                        <div className="d-flex align-items-center justify-content-between mb-2 pb-1 border-bottom">
                                            <div className="d-flex align-items-center gap-2">
                                                <span className="badge rounded-circle p-1 bg-success text-white"><i className="fa fa-user"></i></span>
                                                <span className="small fw-bold text-dark">{lang === 'bn' ? 'কাস্টমার পোর্টাল' : 'Customer Portal'}</span>
                                            </div>
                                            <small className="text-muted">{lang === 'bn' ? 'গ্রাহক' : 'Shopper'}</small>
                                        </div>
                                        <div className="d-flex gap-2">
                                            <a href={routes.customer_login || routes.login || auth.login_url || '/login'} className="btn btn-sm btn-outline-dark flex-fill fw-bold py-1 text-decoration-none" style={{ fontSize: '12px' }}>
                                                <i className="fa fa-sign-in me-1"></i> {lang === 'bn' ? 'লগইন' : 'Login'}
                                            </a>
                                            <a href={routes.customer_register || routes.register_referlink || routes.register || auth.register_url || '/user/register'} className="btn btn-sm btn-success flex-fill fw-bold py-1 text-decoration-none text-white" style={{ fontSize: '12px' }}>
                                                <i className="fa fa-user-plus me-1"></i> {lang === 'bn' ? 'রেজিস্টার' : 'Register'}
                                            </a>
                                        </div>
                                    </div>

                                    {/* Agent Point Portal Card */}
                                    <div className="p-2 bg-white rounded-3 shadow-sm border">
                                        <div className="d-flex align-items-center justify-content-between mb-2 pb-1 border-bottom">
                                            <div className="d-flex align-items-center gap-2">
                                                <span className="badge rounded-circle p-1 bg-warning text-dark"><i className="fa fa-handshake-o"></i></span>
                                                <span className="small fw-bold text-dark">{lang === 'bn' ? 'এজেন্ট পয়েন্ট হাব' : 'Agent Point Hub'}</span>
                                            </div>
                                            <small className="text-muted">{lang === 'bn' ? 'ডেলিভারি' : 'Delivery'}</small>
                                        </div>
                                        <a href={routes.agent_login || auth.agent_login_url || '/agent/login'} className="btn btn-sm btn-outline-warning w-100 fw-bold py-1 text-decoration-none text-dark" style={{ fontSize: '12px', background: '#fffbeb' }}>
                                            <i className="fa fa-sign-in me-1"></i> {lang === 'bn' ? 'এজেন্ট পয়েন্ট লগইন' : 'Agent Login'}
                                        </a>
                                    </div>

                                    {/* Supplier Portal Card */}
                                    <div className="p-2 bg-white rounded-3 shadow-sm border">
                                        <div className="d-flex align-items-center justify-content-between mb-2 pb-1 border-bottom">
                                            <div className="d-flex align-items-center gap-2">
                                                <span className="badge rounded-circle p-1 bg-info text-white"><i className="fa fa-truck"></i></span>
                                                <span className="small fw-bold text-dark">{lang === 'bn' ? 'সাপ্লায়ার পোর্টাল' : 'Supplier Portal'}</span>
                                            </div>
                                            <small className="text-muted">{lang === 'bn' ? 'ভেন্ডর' : 'Vendor'}</small>
                                        </div>
                                        <div className="d-flex gap-2">
                                            <a href={routes.supplier_login || auth.supplier_login_url || '/supplier/login'} className="btn btn-sm btn-outline-primary flex-fill fw-bold py-1 text-decoration-none" style={{ fontSize: '12px' }}>
                                                <i className="fa fa-sign-in me-1"></i> {lang === 'bn' ? 'লগইন' : 'Login'}
                                            </a>
                                            <a href={routes.supplier_register || auth.supplier_register_url || '/supplier/register'} className="btn btn-sm btn-primary flex-fill fw-bold py-1 text-decoration-none text-white" style={{ fontSize: '12px' }}>
                                                <i className="fa fa-user-plus me-1"></i> {lang === 'bn' ? 'রেজিস্টার' : 'Register'}
                                            </a>
                                        </div>
                                    </div>

                                    {/* Admin & Staff Portal Card */}
                                    <div className="p-2 bg-white rounded-3 shadow-sm border">
                                        <div className="d-flex align-items-center justify-content-between mb-2 pb-1 border-bottom">
                                            <div className="d-flex align-items-center gap-2">
                                                <span className="badge rounded-circle p-1 bg-secondary text-white"><i className="fa fa-shield"></i></span>
                                                <span className="small fw-bold text-dark">{lang === 'bn' ? 'অ্যাডমিন ও স্টাফ' : 'Admin & Staff'}</span>
                                            </div>
                                            <small className="text-muted">{lang === 'bn' ? 'কন্ট্রোল' : 'Control'}</small>
                                        </div>
                                        <a href={routes.admin_login || auth.admin_login_url || '/admin/login'} className="btn btn-sm btn-outline-secondary w-100 fw-bold py-1 text-decoration-none text-dark" style={{ fontSize: '12px' }}>
                                            <i className="fa fa-lock me-1"></i> {lang === 'bn' ? 'অ্যাডমিন লগইন' : 'Admin Portal Login'}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        )}
                    </div>

                    {/* 2. Theme & Language Switchers in Mobile Drawer */}
                    <div className="d-flex align-items-center justify-content-between mb-3 p-2 bg-slate-100 rounded mobile-pref-card" style={{ background: '#f8fafc', border: '1px solid #e2e8f0' }}>
                        {/* Theme Toggle (Dark / Light) */}
                        <div className="d-flex align-items-center">
                            <span className="small text-muted fw-bold me-2" style={{ marginRight: '8px' }}>
                                {lang === 'bn' ? 'থিম:' : 'Theme:'}
                            </span>
                            <button
                                type="button"
                                className={`btn btn-sm ${theme === 'dark' ? 'btn-dark text-warning' : 'btn-light text-dark'} border fw-bold px-3 py-1`}
                                onClick={onToggleTheme}
                                style={{ borderRadius: '20px' }}
                            >
                                {theme === 'dark' ? (
                                    <span><i className="fa fa-sun-o text-warning me-1"></i> Light</span>
                                ) : (
                                    <span><i className="fa fa-moon-o text-warning me-1"></i> Dark</span>
                                )}
                            </button>
                        </div>

                        {/* Language Switcher Pill [ EN | বাংলা ] */}
                        <div className="d-flex align-items-center">
                            <span className="small text-muted fw-bold me-2" style={{ marginRight: '8px' }}>
                                {lang === 'bn' ? 'ভাষা:' : 'Lang:'}
                            </span>
                            <div className="header-lang-switcher-pill d-inline-flex">
                                <button
                                    type="button"
                                    className={`lang-btn ${lang === 'en' ? 'active' : ''}`}
                                    onClick={() => onSwitchLang('en')}
                                >
                                    EN
                                </button>
                                <span className="lang-divider">|</span>
                                <button
                                    type="button"
                                    className={`lang-btn ${lang === 'bn' ? 'active' : ''}`}
                                    onClick={() => onSwitchLang('bn')}
                                >
                                    বাংলা
                                </button>
                            </div>
                        </div>
                    </div>

                    {/* 3. Mobile Search Box with Integrated Search Button */}
                    <div className="mobile-search-holder mb-3" ref={mobileSearchWrapRef}>
                        <form className="header-search-bar-unified w-100" onSubmit={handleSearchSubmit}>
                            <input
                                type="text"
                                className="unified-search-input"
                                placeholder={typedPlaceholder || t.search_placeholder}
                                value={searchQuery}
                                onChange={handleSearchChange}
                                onFocus={() => { if (searchQuery.trim().length > 0) setSearchOpen(true); }}
                            />
                            {searchQuery && (
                                <button
                                    type="button"
                                    className="search-clear-inline-btn"
                                    onClick={clearSearch}
                                >
                                    <i className="fa fa-times-circle"></i>
                                </button>
                            )}
                            <button
                                type="submit"
                                className="unified-search-submit-btn px-3"
                                onClick={handleSearchSubmit}
                            >
                                <i className="fa fa-search"></i>
                            </button>
                        </form>
                        {searchOpen && renderSearchResultsDropdown()}
                    </div>

                    {/* Nav Links List */}
                    <ul className="mobile-nav-list">
                        {navLinks.map((item, index) => (
                            <li key={index} className="mobile-nav-item">
                                <a
                                    href={item.url}
                                    className={`mobile-nav-link ${item.active ? 'active' : ''}`}
                                    onClick={() => setMobileMenuOpen(false)}
                                >
                                    <span>
                                        {item.label}
                                        {item.badge && <span className="badge bg-danger ms-1" style={{ fontSize: '10px' }}>{item.badge}</span>}
                                    </span>
                                    <i className="fa fa-angle-right"></i>
                                </a>
                            </li>
                        ))}
                    </ul>

                    {/* Quick Contacts inside Mobile Drawer */}
                    <div className="mobile-drawer-contact mt-4 pt-3 border-top">
                        <div className="small text-muted mb-2 fw-bold">Contact & Helpline:</div>
                        {site.phone1 && (
                            <a href={`tel:${site.phone1}`} className="d-block text-dark mb-2 small text-decoration-none">
                                <i className="fa fa-phone text-warning me-2"></i> {site.phone1}
                            </a>
                        )}
                        {site.email1 && (
                            <a href={`mailto:${site.email1}`} className="d-block text-dark small text-decoration-none">
                                <i className="fa fa-envelope text-warning me-2"></i> {site.email1}
                            </a>
                        )}
                    </div>
                </div>
            </div>
        </>
    );
}
