@if(setting('tracking_master_enabled', '1') === '1')
    @php
        $gtmEnabled = setting('tracking_gtm_enabled') === '1' && !empty(setting('tracking_gtm_id'));
        $gtmId = setting('tracking_gtm_id');
        $ga4Enabled = !$gtmEnabled && setting('tracking_ga4_enabled') === '1' && !empty(setting('tracking_ga4_id'));
        $ga4Id = setting('tracking_ga4_id');
        $fbEnabled = setting('tracking_fb_pixel_enabled') === '1' && !empty(setting('tracking_fb_pixel_id'));
        $fbId = setting('tracking_fb_pixel_id');
        $ttEnabled = setting('tracking_tiktok_enabled') === '1' && !empty(setting('tracking_tiktok_id'));
        $ttId = setting('tracking_tiktok_id');
    @endphp

    <script>
        window.dataLayer = window.dataLayer || [];
        window.ekrishiTrackingConfig = {
            home_view_item_list: {{ setting('dl_home_view_item_list', '1') === '1' ? 'true' : 'false' }},
            home_select_item: {{ setting('dl_home_select_item', '1') === '1' ? 'true' : 'false' }},
            home_add_to_cart: {{ setting('dl_home_add_to_cart', '1') === '1' ? 'true' : 'false' }},
            detail_view_item: {{ setting('dl_detail_view_item', '1') === '1' ? 'true' : 'false' }},
            detail_add_to_cart: {{ setting('dl_detail_add_to_cart', '1') === '1' ? 'true' : 'false' }},
            cart_begin_checkout: {{ setting('dl_cart_begin_checkout', '1') === '1' ? 'true' : 'false' }},
            cart_purchase: {{ setting('dl_cart_purchase', '1') === '1' ? 'true' : 'false' }}
        };
        window.ekrishiTrack = function(eventName, payload) {
            try {
                window.dataLayer.push(Object.assign({ event: eventName }, payload || {}));
                if (typeof window.fbq === 'function') {
                    var fbMap = { view_item: 'ViewContent', add_to_cart: 'AddToCart', begin_checkout: 'InitiateCheckout', purchase: 'Purchase' };
                    if (fbMap[eventName]) {
                        window.fbq('track', fbMap[eventName], payload || {});
                    }
                }
                if (typeof window.ttq !== 'undefined' && typeof window.ttq.track === 'function') {
                    var ttMap = { view_item: 'ViewContent', add_to_cart: 'AddToCart', begin_checkout: 'InitiateCheckout', purchase: 'CompletePayment' };
                    if (ttMap[eventName]) {
                        window.ttq.track(ttMap[eventName], payload || {});
                    }
                }
            } catch (e) {}
        };
    </script>

    @if($gtmEnabled)
        <!-- Google Tag Manager -->
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','{{ $gtmId }}');</script>
    @endif

    @if($ga4Enabled)
        <!-- Google Analytics GA4 -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga4Id }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $ga4Id }}');
        </script>
    @endif

    @if($fbEnabled)
        <!-- Facebook Pixel -->
        <script>
            !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
            n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
            document,'script','https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '{{ $fbId }}');
            fbq('track', 'PageView');
        </script>
    @endif

    @if($ttEnabled)
        <!-- TikTok Pixel -->
        <script>
            !function (w, d, t) {
                w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie"];
                ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};
                for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);
                ttq.load=function(e,n){var i="https://analytics.tiktok.com/i18n/pixel/events.js";ttq._i=ttq._i||{};ttq._i[e]=[];ttq._i[e]._u=i;ttq._t=ttq._t||{};ttq._t[e]=+new Date;ttq._o=ttq._o||{};ttq._o[e]=n||{};var o=document.createElement("script");o.type="text/javascript";o.async=!0;o.src=i+"?sdkid="+e+"&lib="+t;var a=document.getElementsByTagName("script")[0];a.parentNode.insertBefore(o,a)};
                ttq.load('{{ $ttId }}');ttq.page();
            }(window, document, 'ttq');
        </script>
    @endif
@endif
