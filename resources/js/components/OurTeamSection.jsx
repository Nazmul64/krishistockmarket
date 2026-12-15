import React, { useEffect, useState } from 'react';

export default function OurTeamSection({ lang = 'bn' }) {
    const [members, setMembers] = useState([]);
    const [roleFilter, setRoleFilter] = useState('all');
    const [loading, setLoading] = useState(true);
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

    if (!loading && members.length === 0) {
        return null;
    }

    const roles = [
        { key: 'all', label: isBn ? 'সকল' : 'All' },
        { key: 'ceo', label: isBn ? 'সিইও (CEO)' : 'CEO' },
        { key: 'manager', label: isBn ? 'ম্যানেজার' : 'Manager' },
        { key: 'salesman', label: isBn ? 'সেলসম্যান' : 'Salesman' },
        { key: 'officer', label: isBn ? 'কর্মকর্তা' : 'Officer' },
    ];

    const filtered = roleFilter === 'all'
        ? members
        : members.filter((m) => m.role_type === roleFilter);

    return (
        <section className="py-5" style={{ background: '#f8fafc', borderTop: '1px solid #e2e8f0' }}>
            <div className="container">
                <div className="text-center mb-4">
                    <span
                        className="badge rounded-pill px-3 py-2 mb-2"
                        style={{ background: 'rgba(0,126,138,0.12)', color: '#007e8a', fontWeight: 700, fontSize: '12px' }}
                    >
                        {isBn ? 'আমাদের টিম মেম্বার' : 'OUR TEAM MEMBER'}
                    </span>
                    <h2 className="fw-bold text-dark mb-2" style={{ fontSize: 'clamp(22px, 3.5vw, 30px)' }}>
                        {isBn ? 'আমাদের দক্ষ টিম মেম্বারবৃন্দ' : 'Meet Our Team Members'}
                    </h2>
                    <p className="text-muted mx-auto mb-3" style={{ maxWidth: '620px', fontSize: '14px' }}>
                        {isBn
                            ? 'সিইও, ম্যানেজার, সেলসম্যান ও অভিজ্ঞ কর্মকর্তাবৃন্দ যারা প্রতিনিয়ত আপনার সেবায় কাজ করছেন।'
                            : 'Our CEO, Managers, Salesmen, and dedicated team serving you every day.'}
                    </p>

                    <div className="d-flex flex-wrap justify-content-center gap-2">
                        {roles.map((r) => (
                            <button
                                key={r.key}
                                type="button"
                                onClick={() => setRoleFilter(r.key)}
                                className="btn btn-sm rounded-pill px-3 fw-bold"
                                style={{
                                    background: roleFilter === r.key ? '#007e8a' : '#ffffff',
                                    color: roleFilter === r.key ? '#ffffff' : '#334155',
                                    border: '1px solid #cbd5e1',
                                }}
                            >
                                {r.label}
                            </button>
                        ))}
                    </div>
                </div>

                {loading ? (
                    <div className="text-center py-4 text-muted">Loading...</div>
                ) : (
                    <div className="row g-3 g-md-4 justify-content-center">
                        {filtered.slice(0, 8).map((m) => (
                            <div className="col-6 col-md-4 col-lg-3" key={m.id}>
                                <div className="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white text-center">
                                    <div className="position-relative" style={{ height: '195px', background: '#e2e8f0', overflow: 'hidden' }}>
                                        {m.photo ? (
                                            <img
                                                src={m.photo}
                                                alt={m.name}
                                                className="w-100 h-100"
                                                style={{ objectFit: 'cover' }}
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
                                        <span
                                            className="badge position-absolute top-0 end-0 m-2 rounded-pill px-2 py-1"
                                            style={{ background: 'rgba(0,126,138,0.92)', fontSize: '10.5px', color: '#fff' }}
                                        >
                                            {m.role_label || m.role_type}
                                        </span>
                                    </div>
                                    <div className="card-body p-3">
                                        <h6 className="fw-bold text-dark mb-1" style={{ fontSize: '14.5px' }}>
                                            {isBn ? (m.name_bn || m.name) : m.name}
                                        </h6>
                                        <div className="fw-semibold" style={{ color: '#007e8a', fontSize: '12.5px' }}>
                                            {m.designation}
                                        </div>
                                        {m.phone && (
                                            <div className="text-muted mt-1" style={{ fontSize: '11.5px' }}>
                                                <i className="fa fa-phone me-1" style={{ color: '#007e8a' }}></i>
                                                {m.phone}
                                            </div>
                                        )}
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
