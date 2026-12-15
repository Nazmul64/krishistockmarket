import React, { useEffect, useRef, useState } from 'react';

export default function OurTeamSection({ lang = 'bn' }) {
    const [members, setMembers] = useState([]);
    const [loading, setLoading] = useState(true);
    const sliderRef = useRef(null);
    const isBn = lang === 'bn';

    useEffect(() => {
        let active = true;
        fetch('/api/team-members', { headers: { Accept: 'application/json' } })
            .then((r) => r.json())
            .then((data) => {
                if (active && data && data.success && Array.isArray(data.members)) {
                    setMembers(data.members);
                }
            })
            .catch(() => {})
            .finally(() => {
                if (active) setLoading(false);
            });
        return () => { active = false; };
    }, []);

    // Smooth auto-slide every 3.5 seconds
    useEffect(() => {
        if (members.length <= 1) return;
        const timer = setInterval(() => {
            const el = sliderRef.current;
            if (!el) return;
            const maxScroll = el.scrollWidth - el.clientWidth;
            if (maxScroll <= 0) return;
            if (el.scrollLeft + 260 >= maxScroll - 5) {
                el.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                el.scrollBy({ left: 260, behavior: 'smooth' });
            }
        }, 3500);
        return () => clearInterval(timer);
    }, [members]);

    if (!loading && members.length === 0) {
        return null;
    }

    const slideBy = (dir) => {
        if (!sliderRef.current) return;
        sliderRef.current.scrollBy({ left: dir * 280, behavior: 'smooth' });
    };

    return (
        <section className="py-5" style={{ background: '#f8fafc', borderTop: '1px solid #e2e8f0' }}>
            <div className="container">
                <div className="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
                    <div>
                        <span
                            className="badge rounded-pill px-3 py-2 mb-2"
                            style={{ background: 'rgba(0,126,138,0.12)', color: '#007e8a', fontWeight: 700, fontSize: '12px' }}
                        >
                            {isBn ? 'টিম মেম্বার' : 'OUR TEAM MEMBER'}
                        </span>
                        <h2 className="fw-bold text-dark mb-0" style={{ fontSize: 'clamp(20px, 3.2vw, 28px)' }}>
                            {isBn ? 'আমাদের টিম মেম্বার' : 'Our Team Members'}
                        </h2>
                    </div>

                    <div className="d-flex align-items-center gap-2">
                        <button
                            type="button"
                            onClick={() => slideBy(-1)}
                            className="btn btn-sm rounded-circle shadow-sm"
                            style={{ width: 36, height: 36, background: '#fff', border: '1px solid #cbd5e1', color: '#007e8a' }}
                            aria-label="Previous"
                        >
                            <i className="fa fa-chevron-left"></i>
                        </button>
                        <button
                            type="button"
                            onClick={() => slideBy(1)}
                            className="btn btn-sm rounded-circle shadow-sm"
                            style={{ width: 36, height: 36, background: '#007e8a', border: '1px solid #007e8a', color: '#fff' }}
                            aria-label="Next"
                        >
                            <i className="fa fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                {loading ? (
                    <div className="text-center py-4 text-muted">Loading...</div>
                ) : (
                    <div
                        ref={sliderRef}
                        style={{
                            display: 'flex',
                            gap: '20px',
                            paddingBottom: '10px',
                            overflowX: 'auto',
                            scrollSnapType: 'x mandatory',
                            scrollbarWidth: 'none',
                            msOverflowStyle: 'none',
                        }}
                    >
                        {members.map((m) => (
                            <div
                                key={m.id}
                                style={{
                                    flex: members.length <= 4 ? '1 0 240px' : '0 0 265px',
                                    minWidth: '220px',
                                    scrollSnapAlign: 'start',
                                }}
                            >
                                <div
                                    className="card h-100 rounded-4 overflow-hidden bg-white text-center"
                                    style={{
                                        border: '1px solid #e2e8f0',
                                        boxShadow: '0 6px 18px rgba(15, 23, 42, 0.06)',
                                    }}
                                >
                                    <div style={{ width: '100%', aspectRatio: '4 / 5', background: '#e2e8f0', overflow: 'hidden' }}>
                                        {m.photo ? (
                                            <img
                                                src={m.photo}
                                                alt={m.name}
                                                style={{ width: '100%', height: '100%', objectFit: 'cover', objectPosition: 'center top', display: 'block' }}
                                                loading="lazy"
                                            />
                                        ) : (
                                            <div
                                                className="w-100 h-100 d-flex align-items-center justify-content-center"
                                                style={{
                                                    background: 'linear-gradient(135deg, #007e8a, #0f766e)',
                                                    color: '#ffffff',
                                                    fontSize: '42px',
                                                    fontWeight: 700,
                                                }}
                                            >
                                                {(m.name || 'T').charAt(0).toUpperCase()}
                                            </div>
                                        )}
                                    </div>
                                    <div className="card-body p-3">
                                        <h6 className="fw-bold text-dark mb-1 text-truncate" style={{ fontSize: '15px' }}>
                                            {isBn ? (m.name_bn || m.name) : m.name}
                                        </h6>
                                        <div className="fw-semibold text-truncate" style={{ color: '#007e8a', fontSize: '12.5px' }}>
                                            {m.designation}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        ))}
                    </div>
                )}

                <div className="text-center mt-4">
                    <a
                        href="/our-team"
                        className="btn rounded-pill px-4 py-2 fw-bold text-white shadow-sm"
                        style={{ background: '#007e8a', fontSize: '13.5px' }}
                    >
                        {isBn ? 'সকল টিম মেম্বার দেখুন' : 'View All Team Members'} <i className="fa fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </section>
    );
}
