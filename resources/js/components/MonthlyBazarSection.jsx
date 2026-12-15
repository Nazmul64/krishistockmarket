import React from 'react';

const toBengaliNumber = (str) => {
    if (!str) return '';
    const bnDigits = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
    return String(str).replace(/[0-9]/g, d => bnDigits[d]);
};

const translateUnit = (unit, isBn) => {
    if (!unit) return '';
    if (!isBn) return unit;
    const lower = unit.toLowerCase();
    if (lower === 'kg' || lower === 'কেজি') return 'কেজি';
    if (lower === 'gm' || lower === 'গ্রাম') return 'গ্রাম';
    if (lower === 'l' || lower === 'ltr' || lower === 'liter' || lower === 'লিটার') return 'লিটার';
    if (lower === 'pc' || lower === 'pcs' || lower === 'টি') return 'টি';
    return unit;
};

export default function MonthlyBazarSection({ products = [], routes = {}, site = {}, lang = 'bn' }) {
    if (!products || products.length === 0) {
        return null;
    }

    const isBn = (lang === 'bn');
    const shopUrl = routes.our_products ? `${routes.our_products}?badge=monthly-bazar` : '/our-products?badge=monthly-bazar';
    const activeBtnColor = (site && (site.global_button_bg_color || site.button_color)) ? (site.global_button_bg_color || site.button_color) : 'var(--btn-theme-color, #007e8a)';
    const isBtnAnimated = site && site.button_animation !== '0' && site.button_animation !== false;
    
    // Guaranteed Bengali translation when switched to Bengali
    const dynamicOrderBtnText = isBn
        ? 'অর্ডার করুন'
        : ((site && site.product_order_btn_text && site.product_order_btn_text !== 'অর্ডার করুন') ? site.product_order_btn_text : 'Order Now');

    return (
        <section className="monthly-bazar-home-showcase py-4" style={{ backgroundColor: '#ffffff', borderBottom: '1px solid #e2e8f0' }}>
            <div className="container">
                {/* Product Grid */}
                <div className="row g-2 g-md-3">
                    {products.slice(0, 10).map((prod) => {
                        const displayName = (isBn && prod.name_bn) ? prod.name_bn : prod.name;
                        const displayPrice = isBn ? toBengaliNumber(prod.formatted_price) : prod.formatted_price;
                        const displayDelivery = isBn ? '১-২ ঘণ্টায় ডেলিভারি' : (prod.delivery_time || 'Delivery 1-2 hours');
                        const displayUnit = translateUnit(prod.unit, isBn);

                        return (
                            <div className="col-6 col-md-4 col-lg-2-4 col-xl-2" key={prod.id}>
                                <div className="card h-100 border shadow-sm rounded-3 overflow-hidden position-relative product-card-hover" style={{ transition: 'transform 0.2s, box-shadow 0.2s' }}>
                                    {/* Product Image */}
                                    <a href={prod.url} className="d-block p-2 text-center bg-light product-img-wrap" style={{ height: 'var(--product-img-height, 145px)' }}>
                                        <img
                                            src={prod.image}
                                            alt={displayName}
                                            style={{ width: 'var(--product-img-width, 100%)', height: '100%', objectFit: 'var(--product-img-fit, contain)' }}
                                            loading="lazy"
                                            onError={(e) => { e.target.src = '/uploads/products/default.png'; }}
                                        />
                                    </a>

                                    {/* Body */}
                                    <div className="card-body p-2 d-flex flex-column justify-content-between">
                                        <div>
                                            <a
                                                href={prod.url}
                                                className="product-title text-dark fw-bold d-block mt-1 text-decoration-none"
                                                title={displayName}
                                                style={{
                                                    fontSize: 'var(--product-title-size, 15px)',
                                                    lineHeight: '1.3',
                                                    display: '-webkit-box',
                                                    WebkitLineClamp: 2,
                                                    WebkitBoxOrient: 'vertical',
                                                    overflow: 'hidden',
                                                }}
                                            >
                                                {displayName}
                                            </a>
                                        </div>

                                        <div className="mt-2 pt-2 border-top">
                                            <div className="d-flex align-items-baseline justify-content-between gap-1 mb-2">
                                                <span className="product-price fw-bold text-success" style={{ fontSize: 'var(--product-price-size, 18px)' }}>{displayPrice}</span>
                                                {displayUnit && (
                                                    <small className="text-muted fw-bold product-price-unit" style={{ fontSize: '12px' }}>/{displayUnit}</small>
                                                )}
                                            </div>

                                            <a
                                                href={prod.url}
                                                className={`btn w-100 text-white rounded-pill py-2 fw-bold shadow-sm product-order-btn ${isBtnAnimated ? 'btn-animated-pulse' : ''}`}
                                                style={{ background: activeBtnColor, borderColor: activeBtnColor, fontSize: 'var(--product-btn-size, 14px)' }}
                                            >
                                                <i className="fa fa-shopping-bag me-1"></i>
                                                <span>{dynamicOrderBtnText}</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        );
                    })}
                </div>
            </div>
        </section>
    );
}
