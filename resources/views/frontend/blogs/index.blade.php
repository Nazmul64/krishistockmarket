@extends('layouts.frontend.app')

@section('content')
@php
    $isBn = $isBn ?? (request()->cookie('ekrishi_lang', 'en') === 'bn');
@endphp

<div class="eks-blog-page">
    <!-- Hero Banner -->
    <section class="eks-blog-hero">
        <div class="container">
            <div class="eks-blog-hero-grid">
                <div class="eks-blog-hero-text">
                    <span class="eks-blog-hero-pill">
                        <i class="fa fa-newspaper-o"></i>
                        <span>{{ $isBn ? 'ই-কৃষি সেবা ব্লগ ও আর্টিকেল' : 'E-Krishi Sheba Blog & Articles' }}</span>
                    </span>
                    <h1 class="eks-blog-hero-title">
                        @if($activeTag)
                            #{{ $activeTag->name }} {{ $isBn ? 'ট্যাগের সকল ব্লগ' : 'Tagged Blogs' }}
                        @elseif($activeCategory)
                            {{ $activeCategory->name }}
                        @else
                            {{ $isBn ? 'আমাদের সাম্প্রতিক ব্লগ ও সংবাদ' : 'Our Latest Blogs & Stories' }}
                        @endif
                    </h1>
                    <p class="eks-blog-hero-sub">
                        @if($activeTag)
                            {{ $isBn ? "\"#{$activeTag->name}\" ট্যাগ সম্পর্কিত সকল প্রকাশিত আর্টিকেল নিচে দেখানো হয়েছে।" : "Showing all published articles tagged with \"#{$activeTag->name}\"." }}
                        @elseif($activeCategory && $activeCategory->description)
                            {{ $activeCategory->description }}
                        @else
                            {{ $isBn ? 'আধুনিক কৃষি, অর্গানিক উৎপাদন, বিনিয়োগ ও আমাদের সর্বশেষ আপডেট পড়ুন।' : 'Read the latest insights on modern agriculture, organic farming, investments, and updates.' }}
                        @endif
                    </p>
                </div>
                <div class="eks-blog-hero-search">
                    <form action="{{ route('blogs.index') }}" method="GET" class="eks-search-box">
                        @if($activeCategory)
                            <input type="hidden" name="category" value="{{ $activeCategory->slug }}">
                        @endif
                        @if($activeTag)
                            <input type="hidden" name="tag" value="{{ $activeTag->slug }}">
                        @endif
                        <input type="text" name="q" value="{{ request('q') }}" class="eks-search-input" placeholder="{{ $isBn ? 'ব্লগ বা ট্যাগ খুঁজুন...' : 'Search blogs or tags...' }}">
                        <button type="submit" class="eks-search-btn" aria-label="Search">
                            <i class="fa fa-search"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Category Filter Bar -->
    <div class="eks-blog-filter-bar">
        <div class="container">
            <div class="eks-cat-pills">
                <a href="{{ route('blogs.index') }}"
                   class="eks-cat-pill {{ (!$activeCategory && !$activeTag) ? 'is-active' : '' }}">
                    <span>{{ $isBn ? 'সকল ব্লগ' : 'All Blogs' }}</span>
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('blogs.category', $cat->slug) }}"
                       class="eks-cat-pill {{ ($activeCategory && $activeCategory->id === $cat->id) ? 'is-active' : '' }}">
                        <span>{{ $cat->name }}</span>
                        <span class="eks-cat-count">{{ $cat->published_blogs_count }}</span>
                    </a>
                @endforeach
            </div>

            @if($activeTag || $activeCategory || request('q'))
                <div class="eks-active-filters">
                    <span class="eks-active-label">{{ $isBn ? 'সক্রিয় ফিল্টার:' : 'Active Filters:' }}</span>
                    @if($activeCategory)
                        <span class="eks-filter-chip chip-cat">
                            <i class="fa fa-folder-open"></i> {{ $activeCategory->name }}
                        </span>
                    @endif
                    @if($activeTag)
                        <span class="eks-filter-chip chip-tag">
                            <i class="fa fa-tag"></i> #{{ $activeTag->name }}
                        </span>
                    @endif
                    @if(request('q'))
                        <span class="eks-filter-chip chip-q">
                            <i class="fa fa-search"></i> "{{ request('q') }}"
                        </span>
                    @endif
                    <a href="{{ route('blogs.index') }}" class="eks-clear-filter">
                        <i class="fa fa-times-circle"></i> {{ $isBn ? 'সব ফিল্টার মুছুন' : 'Clear All' }}
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Main Blog Layout -->
    <section class="eks-blog-main">
        <div class="container">
            <div class="eks-blog-layout">
                <!-- Left: Blog Cards Grid -->
                <div class="eks-blog-content">
                    @if($blogs->count())
                        <div class="eks-blog-grid">
                            @foreach($blogs as $blog)
                                <article class="eks-blog-card">
                                    <a href="{{ route('blogs.show', $blog->slug) }}" class="eks-card-thumb">
                                        @if($blog->image_url)
                                            <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" loading="lazy">
                                        @else
                                            <div class="eks-thumb-placeholder">
                                                <i class="fa fa-newspaper-o"></i>
                                            </div>
                                        @endif

                                        <div class="eks-thumb-badges">
                                            @if($blog->category)
                                                <span class="eks-badge-cat">{{ $blog->category->name }}</span>
                                            @endif
                                            @if($blog->is_featured)
                                                <span class="eks-badge-featured"><i class="fa fa-star"></i> Featured</span>
                                            @endif
                                        </div>
                                    </a>

                                    <div class="eks-card-body">
                                        <div class="eks-card-meta">
                                            <span><i class="fa fa-calendar"></i> {{ ($blog->published_at ?? $blog->created_at)->format('d M, Y') }}</span>
                                            <span><i class="fa fa-eye"></i> {{ number_format($blog->views) }}</span>
                                        </div>

                                        <h3 class="eks-card-title">
                                            <a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a>
                                        </h3>

                                        <p class="eks-card-excerpt">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($blog->short_description ?: $blog->description), 120) }}
                                        </p>

                                        @if($blog->tagItems->count())
                                            <div class="eks-card-tags">
                                                @foreach($blog->tagItems->take(4) as $tag)
                                                    <a href="{{ route('blogs.tag', $tag->slug) }}" class="eks-tag-chip">
                                                        #{{ $tag->name }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif

                                        <div class="eks-card-footer">
                                            <a href="{{ route('blogs.show', $blog->slug) }}" class="eks-read-more">
                                                <span>{{ $isBn ? 'বিস্তারিত পড়ুন' : 'Read More' }}</span>
                                                <i class="fa fa-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        @if($blogs->hasPages())
                            <div class="eks-pagination-wrap">
                                {{ $blogs->links() }}
                            </div>
                        @endif
                    @else
                        <div class="eks-empty-state">
                            <i class="fa fa-newspaper-o"></i>
                            <h4>{{ $isBn ? 'কোনো ব্লগ পাওয়া যায়নি' : 'No Blogs Found' }}</h4>
                            <p>{{ $isBn ? 'এই ক্যাটাগরি বা ট্যাগে এখনো কোনো ব্লগ প্রকাশিত হয়নি।' : 'No published blog posts match your current selection.' }}</p>
                            <a href="{{ route('blogs.index') }}" class="eks-empty-btn">
                                {{ $isBn ? 'সকল ব্লগ দেখুন' : 'View All Blogs' }}
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Right: Sidebar -->
                <aside class="eks-blog-sidebar">
                    <!-- Categories Widget -->
                    <div class="eks-widget">
                        <h4 class="eks-widget-title">
                            <i class="fa fa-folder-open"></i>
                            <span>{{ $isBn ? 'ক্যাটাগরিসমূহ' : 'Categories' }}</span>
                        </h4>
                        <ul class="eks-cat-list">
                            @forelse($categories as $cat)
                                <li>
                                    <a href="{{ route('blogs.category', $cat->slug) }}"
                                       class="eks-cat-row {{ ($activeCategory && $activeCategory->id === $cat->id) ? 'is-active' : '' }}">
                                        <span class="eks-cat-name"><i class="fa fa-angle-right"></i> {{ $cat->name }}</span>
                                        <span class="eks-cat-badge">{{ $cat->published_blogs_count }}</span>
                                    </a>
                                </li>
                            @empty
                                <li class="eks-muted-note">{{ $isBn ? 'কোনো ক্যাটাগরি নেই' : 'No categories available' }}</li>
                            @endforelse
                        </ul>
                    </div>

                    <!-- Popular Tags Widget -->
                    <div class="eks-widget">
                        <h4 class="eks-widget-title">
                            <i class="fa fa-tags"></i>
                            <span>{{ $isBn ? 'জনপ্রিয় ট্যাগসমূহ' : 'Popular Tags' }}</span>
                        </h4>
                        <div class="eks-tag-cloud">
                            @forelse($allTags as $tag)
                                <a href="{{ route('blogs.tag', $tag->slug) }}"
                                   class="eks-cloud-tag {{ ($activeTag && $activeTag->id === $tag->id) ? 'is-active' : '' }}">
                                    #{{ $tag->name }} <span>({{ $tag->published_blogs_count }})</span>
                                </a>
                            @empty
                                <span class="eks-muted-note">{{ $isBn ? 'কোনো ট্যাগ নেই' : 'No tags yet' }}</span>
                            @endforelse
                        </div>
                    </div>

                    <!-- Recent Posts Widget -->
                    @if($recentBlogs->count())
                        <div class="eks-widget">
                            <h4 class="eks-widget-title">
                                <i class="fa fa-clock-o"></i>
                                <span>{{ $isBn ? 'সাম্প্রতিক পোস্ট' : 'Recent Posts' }}</span>
                            </h4>
                            <div class="eks-recent-list">
                                @foreach($recentBlogs as $recent)
                                    <a href="{{ route('blogs.show', $recent->slug) }}" class="eks-recent-item">
                                        @if($recent->image_url)
                                            <img src="{{ $recent->image_url }}" alt="{{ $recent->title }}" loading="lazy">
                                        @else
                                            <div class="eks-recent-placeholder"><i class="fa fa-image"></i></div>
                                        @endif
                                        <div class="eks-recent-info">
                                            <div class="eks-recent-title">{{ \Illuminate\Support\Str::limit($recent->title, 58) }}</div>
                                            <div class="eks-recent-date">
                                                <i class="fa fa-calendar"></i> {{ ($recent->published_at ?? $recent->created_at)->format('d M, Y') }}
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </section>
</div>

<style>
    .eks-blog-page {
        background: #f4f7f9;
        min-height: 70vh;
    }

    /* Hero Banner */
    .eks-blog-hero {
        background: linear-gradient(135deg, #0f172a 0%, #004d53 55%, #065f46 100%);
        color: #ffffff;
        padding: 44px 0 38px;
    }
    .eks-blog-hero-grid {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
    }
    .eks-blog-hero-text {
        flex: 1 1 520px;
    }
    .eks-blog-hero-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #facc15;
        color: #0f172a;
        font-size: 13px;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 999px;
        margin-bottom: 14px;
    }
    .eks-blog-hero-title {
        font-size: 32px;
        font-weight: 800;
        color: #ffffff !important;
        margin: 0 0 10px;
        line-height: 1.3;
    }
    .eks-blog-hero-sub {
        color: #cbd5e1;
        font-size: 15px;
        margin: 0;
        line-height: 1.6;
    }
    .eks-blog-hero-search {
        flex: 0 1 380px;
        width: 100%;
    }
    .eks-search-box {
        display: flex;
        align-items: center;
        background: #ffffff;
        border-radius: 999px;
        padding: 5px 6px 5px 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.18);
    }
    .eks-search-input {
        flex: 1;
        border: none;
        outline: none;
        background: transparent;
        font-size: 14px;
        color: #0f172a;
        min-width: 0;
    }
    .eks-search-btn {
        background: #007e8a;
        color: #ffffff;
        border: none;
        border-radius: 999px;
        padding: 9px 18px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.2s ease;
    }
    .eks-search-btn:hover {
        background: #005f68;
    }

    /* Filter Bar */
    .eks-blog-filter-bar {
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        padding: 16px 0;
    }
    .eks-cat-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }
    .eks-cat-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 15px;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155 !important;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }
    .eks-cat-pill:hover {
        border-color: #007e8a;
        color: #007e8a !important;
        background: #f0fdfa;
    }
    .eks-cat-pill.is-active {
        background: #007e8a;
        border-color: #007e8a;
        color: #ffffff !important;
    }
    .eks-cat-count {
        background: rgba(15, 23, 42, 0.08);
        color: inherit;
        font-size: 12px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
    }
    .eks-cat-pill.is-active .eks-cat-count {
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
    }
    .eks-active-filters {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
        font-size: 13px;
    }
    .eks-active-label {
        font-weight: 700;
        color: #64748b;
    }
    .eks-filter-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 999px;
        font-weight: 600;
        color: #ffffff;
    }
    .eks-filter-chip.chip-cat { background: #0284c7; }
    .eks-filter-chip.chip-tag { background: #059669; }
    .eks-filter-chip.chip-q { background: #0f172a; }
    .eks-clear-filter {
        color: #dc2626 !important;
        font-weight: 700;
        text-decoration: none !important;
        margin-left: 6px;
    }

    /* Main Grid & Sidebar Layout */
    .eks-blog-main {
        padding: 36px 0 56px;
    }
    .eks-blog-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 28px;
        align-items: start;
    }
    .eks-blog-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
    }

    /* Blog Card */
    .eks-blog-card {
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06);
        border: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .eks-blog-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.11);
    }
    .eks-card-thumb {
        position: relative;
        display: block;
        width: 100%;
        height: 220px;
        overflow: hidden;
        background: #e2e8f0;
    }
    .eks-card-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.35s ease;
    }
    .eks-blog-card:hover .eks-card-thumb img {
        transform: scale(1.05);
    }
    .eks-thumb-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 42px;
        color: #94a3b8;
    }
    .eks-thumb-badges {
        position: absolute;
        top: 12px;
        left: 12px;
        right: 12px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 8px;
        pointer-events: none;
        z-index: 2;
    }
    .eks-badge-cat {
        background: rgba(0, 126, 138, 0.94);
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 999px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
        line-height: 1.2;
    }
    .eks-badge-featured {
        background: #facc15;
        color: #0f172a;
        font-size: 11.5px;
        font-weight: 700;
        padding: 5px 10px;
        border-radius: 999px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.18);
        line-height: 1.2;
        white-space: nowrap;
    }

    .eks-card-body {
        padding: 18px 20px 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .eks-card-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        font-size: 12.5px;
        color: #64748b;
        margin-bottom: 10px;
    }
    .eks-card-meta i {
        margin-right: 4px;
        color: #007e8a;
    }
    .eks-card-title {
        font-size: 18px;
        font-weight: 700;
        line-height: 1.45;
        margin: 0 0 10px;
    }
    .eks-card-title a {
        color: #0f172a !important;
        text-decoration: none !important;
        transition: color 0.2s ease;
    }
    .eks-card-title a:hover {
        color: #007e8a !important;
    }
    .eks-card-excerpt {
        font-size: 14px;
        color: #475569;
        line-height: 1.65;
        margin: 0 0 14px;
        flex: 1;
    }
    .eks-card-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 14px;
    }
    .eks-tag-chip {
        display: inline-block;
        font-size: 12px;
        font-weight: 600;
        color: #007e8a !important;
        background: #f0fdfa;
        border: 1px solid #ccfbf1;
        padding: 3px 10px;
        border-radius: 999px;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }
    .eks-tag-chip:hover {
        background: #007e8a;
        color: #ffffff !important;
        border-color: #007e8a;
    }
    .eks-card-footer {
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
    }
    .eks-read-more {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #007e8a !important;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none !important;
    }
    .eks-read-more:hover {
        color: #005f68 !important;
    }

    /* Sidebar Widgets */
    .eks-blog-sidebar {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }
    .eks-widget {
        background: #ffffff;
        border-radius: 16px;
        padding: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
    }
    .eks-widget-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 17px;
        font-weight: 700;
        color: #0f172a;
        padding-bottom: 12px;
        margin: 0 0 14px;
        border-bottom: 2px solid #f1f5f9;
    }
    .eks-widget-title i {
        color: #007e8a;
    }
    .eks-cat-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .eks-cat-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 9px 12px;
        border-radius: 10px;
        color: #334155 !important;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none !important;
        transition: background 0.2s ease, color 0.2s ease;
    }
    .eks-cat-row:hover,
    .eks-cat-row.is-active {
        background: #f0fdfa;
        color: #007e8a !important;
    }
    .eks-cat-name i {
        margin-right: 6px;
        color: #94a3b8;
    }
    .eks-cat-badge {
        background: #f1f5f9;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        padding: 2px 9px;
        border-radius: 999px;
    }
    .eks-tag-cloud {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .eks-cloud-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 12.5px;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 999px;
        background: #f8fafc;
        color: #334155 !important;
        border: 1px solid #e2e8f0;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }
    .eks-cloud-tag:hover,
    .eks-cloud-tag.is-active {
        background: #007e8a;
        color: #ffffff !important;
        border-color: #007e8a;
    }
    .eks-recent-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .eks-recent-item {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none !important;
    }
    .eks-recent-item img,
    .eks-recent-placeholder {
        width: 72px;
        height: 56px;
        border-radius: 10px;
        object-fit: cover;
        flex-shrink: 0;
        background: #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
    }
    .eks-recent-info {
        min-width: 0;
    }
    .eks-recent-title {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.35;
        margin-bottom: 4px;
    }
    .eks-recent-item:hover .eks-recent-title {
        color: #007e8a;
    }
    .eks-recent-date {
        font-size: 12px;
        color: #64748b;
    }
    .eks-muted-note {
        font-size: 13px;
        color: #64748b;
    }
    .eks-empty-state {
        background: #ffffff;
        border-radius: 16px;
        padding: 54px 24px;
        text-align: center;
        border: 1px solid #e2e8f0;
    }
    .eks-empty-state i {
        font-size: 46px;
        color: #94a3b8;
        margin-bottom: 14px;
    }
    .eks-empty-btn {
        display: inline-block;
        margin-top: 12px;
        background: #007e8a;
        color: #ffffff !important;
        padding: 10px 24px;
        border-radius: 999px;
        font-weight: 700;
        text-decoration: none !important;
    }
    .eks-pagination-wrap {
        margin-top: 32px;
        display: flex;
        justify-content: center;
    }

    /* Responsive Breakpoints */
    @media (max-width: 1024px) {
        .eks-blog-layout {
            grid-template-columns: minmax(0, 1fr) 290px;
            gap: 20px;
        }
    }
    @media (max-width: 900px) {
        .eks-blog-layout {
            grid-template-columns: 1fr;
        }
        .eks-blog-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 640px) {
        .eks-blog-hero {
            padding: 28px 0 24px;
        }
        .eks-blog-hero-title {
            font-size: 24px;
        }
        .eks-blog-hero-sub {
            font-size: 14px;
        }
        .eks-blog-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }
        .eks-card-thumb {
            height: 200px;
        }
        .eks-card-body {
            padding: 16px;
        }
        .eks-cat-pills {
            flex-wrap: nowrap;
            overflow-x: auto;
            padding-bottom: 4px;
            -webkit-overflow-scrolling: touch;
        }
        .eks-cat-pill {
            white-space: nowrap;
            flex-shrink: 0;
        }
    }
</style>
@endsection
