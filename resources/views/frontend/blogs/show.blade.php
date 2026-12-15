@extends('layouts.frontend.app')

@section('content')
@php
    $isBn = $isBn ?? (request()->cookie('ekrishi_lang', 'en') === 'bn');
@endphp

<div class="eks-detail-page">
    <!-- Breadcrumb Bar -->
    <div class="eks-breadcrumb-bar">
        <div class="container">
            <nav class="eks-breadcrumb" aria-label="breadcrumb">
                <a href="{{ route('/') }}">{{ $isBn ? 'হোম' : 'Home' }}</a>
                <span class="eks-sep">/</span>
                <a href="{{ route('blogs.index') }}">{{ $isBn ? 'আওয়ার ব্লগ পার্ট' : 'Our Blog Part' }}</a>
                @if($blog->category)
                    <span class="eks-sep">/</span>
                    <a href="{{ route('blogs.category', $blog->category->slug) }}">{{ $blog->category->name }}</a>
                @endif
                <span class="eks-sep">/</span>
                <span class="eks-current">{{ \Illuminate\Support\Str::limit($blog->title, 55) }}</span>
            </nav>
        </div>
    </div>

    <!-- Main Detail Content -->
    <section class="eks-detail-main">
        <div class="container">
            <div class="eks-detail-layout">
                <!-- Left: Article -->
                <div class="eks-detail-content">
                    <article class="eks-article-card">
                        @if($blog->image_url)
                            <div class="eks-article-cover">
                                <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}">
                            </div>
                        @endif

                        <div class="eks-article-body">
                            <div class="eks-article-meta">
                                @if($blog->category)
                                    <a href="{{ route('blogs.category', $blog->category->slug) }}" class="eks-meta-cat">
                                        <i class="fa fa-folder-open"></i> {{ $blog->category->name }}
                                    </a>
                                @endif
                                <span><i class="fa fa-calendar"></i> {{ ($blog->published_at ?? $blog->created_at)->format('d M, Y') }}</span>
                                @if($blog->author)
                                    <span><i class="fa fa-user"></i> {{ $blog->author->name }}</span>
                                @endif
                                <span><i class="fa fa-eye"></i> {{ number_format($blog->views) }} {{ $isBn ? 'বার পড়া হয়েছে' : 'views' }}</span>
                            </div>

                            <h1 class="eks-article-title">{{ $blog->title }}</h1>

                            @if($blog->short_description)
                                <div class="eks-article-summary">
                                    {{ $blog->short_description }}
                                </div>
                            @endif

                            <div class="eks-article-text">
                                {!! nl2br(e($blog->description)) !!}
                            </div>

                            @if($blog->tagItems->count())
                                <div class="eks-article-tags">
                                    <span class="eks-tags-label">
                                        <i class="fa fa-tags"></i> {{ $isBn ? 'ট্যাগসমূহ:' : 'Tags:' }}
                                    </span>
                                    @foreach($blog->tagItems as $tag)
                                        <a href="{{ route('blogs.tag', $tag->slug) }}" class="eks-detail-tag">
                                            #{{ $tag->name }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            <div class="eks-article-nav">
                                <a href="{{ route('blogs.index') }}" class="eks-btn-outline">
                                    <i class="fa fa-arrow-left"></i> {{ $isBn ? 'সকল ব্লগে ফিরুন' : 'Back to All Blogs' }}
                                </a>
                                @if($blog->category)
                                    <a href="{{ route('blogs.category', $blog->category->slug) }}" class="eks-btn-primary">
                                        {{ $blog->category->name }} {{ $isBn ? '-এর আরও ব্লগ' : 'More Posts' }} <i class="fa fa-arrow-right"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>

                    @if($relatedBlogs->count())
                        <div class="eks-related-section">
                            <h3 class="eks-related-heading">
                                <i class="fa fa-th-large"></i> {{ $isBn ? 'সম্পর্কিত আরও ব্লগ' : 'Related Blogs' }}
                            </h3>
                            <div class="eks-related-grid">
                                @foreach($relatedBlogs as $rel)
                                    <a href="{{ route('blogs.show', $rel->slug) }}" class="eks-related-card">
                                        <div class="eks-related-thumb">
                                            @if($rel->image_url)
                                                <img src="{{ $rel->image_url }}" alt="{{ $rel->title }}" loading="lazy">
                                            @endif
                                        </div>
                                        <div class="eks-related-body">
                                            <div class="eks-related-title">{{ \Illuminate\Support\Str::limit($rel->title, 58) }}</div>
                                            <div class="eks-related-date">
                                                <i class="fa fa-calendar"></i> {{ ($rel->published_at ?? $rel->created_at)->format('d M, Y') }}
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Right: Sidebar -->
                <aside class="eks-detail-sidebar">
                    <div class="eks-widget">
                        <h4 class="eks-widget-title">
                            <i class="fa fa-search"></i>
                            <span>{{ $isBn ? 'ব্লগ খুঁজুন' : 'Search Blog' }}</span>
                        </h4>
                        <form action="{{ route('blogs.index') }}" method="GET" class="eks-side-search">
                            <input type="text" name="q" placeholder="{{ $isBn ? 'কীওয়ার্ড লিখুন...' : 'Type keyword...' }}">
                            <button type="submit" aria-label="Search"><i class="fa fa-search"></i></button>
                        </form>
                    </div>

                    <div class="eks-widget">
                        <h4 class="eks-widget-title">
                            <i class="fa fa-folder-open"></i>
                            <span>{{ $isBn ? 'ক্যাটাগরিসমূহ' : 'Categories' }}</span>
                        </h4>
                        <ul class="eks-cat-list">
                            @foreach($categories as $cat)
                                <li>
                                    <a href="{{ route('blogs.category', $cat->slug) }}" class="eks-cat-row">
                                        <span><i class="fa fa-angle-right"></i> {{ $cat->name }}</span>
                                        <span class="eks-cat-badge">{{ $cat->published_blogs_count }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="eks-widget">
                        <h4 class="eks-widget-title">
                            <i class="fa fa-tags"></i>
                            <span>{{ $isBn ? 'ট্যাগ অনুযায়ী পড়ুন' : 'Browse by Tag' }}</span>
                        </h4>
                        <div class="eks-tag-cloud">
                            @foreach($allTags as $tag)
                                <a href="{{ route('blogs.tag', $tag->slug) }}" class="eks-detail-tag">
                                    #{{ $tag->name }} ({{ $tag->published_blogs_count }})
                                </a>
                            @endforeach
                        </div>
                    </div>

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
    .eks-detail-page {
        background: #f4f7f9;
        min-height: 75vh;
    }
    .eks-breadcrumb-bar {
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        padding: 14px 0;
    }
    .eks-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: 13.5px;
    }
    .eks-breadcrumb a {
        color: #007e8a !important;
        font-weight: 600;
        text-decoration: none !important;
    }
    .eks-breadcrumb .eks-sep {
        color: #94a3b8;
    }
    .eks-breadcrumb .eks-current {
        color: #475569;
    }

    .eks-detail-main {
        padding: 32px 0 56px;
    }
    .eks-detail-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 28px;
        align-items: start;
    }

    .eks-article-card {
        background: #ffffff;
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        box-shadow: 0 6px 22px rgba(15, 23, 42, 0.06);
    }
    .eks-article-cover {
        width: 100%;
        max-height: 440px;
        overflow: hidden;
        background: #0f172a;
    }
    .eks-article-cover img {
        width: 100%;
        max-height: 440px;
        object-fit: cover;
        display: block;
    }
    .eks-article-body {
        padding: 28px 32px 32px;
    }
    .eks-article-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 14px;
        margin-bottom: 16px;
        font-size: 13.5px;
        color: #64748b;
    }
    .eks-meta-cat {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #007e8a;
        color: #ffffff !important;
        padding: 5px 14px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 12.5px;
        text-decoration: none !important;
    }
    .eks-article-title {
        font-size: 28px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.38;
        margin: 0 0 18px;
    }
    .eks-article-summary {
        background: #f0fdfa;
        border-left: 4px solid #007e8a;
        padding: 14px 18px;
        border-radius: 0 10px 10px 0;
        color: #0f172a;
        font-weight: 600;
        font-size: 15px;
        line-height: 1.65;
        margin-bottom: 22px;
    }
    .eks-article-text {
        font-size: 16px;
        color: #1e293b;
        line-height: 1.9;
        margin-bottom: 24px;
        word-break: break-word;
    }
    .eks-article-tags {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        padding-top: 20px;
        margin-top: 20px;
        border-top: 1px solid #e2e8f0;
    }
    .eks-tags-label {
        font-weight: 700;
        color: #0f172a;
        font-size: 14px;
        margin-right: 4px;
    }
    .eks-tags-label i {
        color: #007e8a;
    }
    .eks-detail-tag {
        display: inline-block;
        background: #f0fdfa;
        color: #007e8a !important;
        border: 1px solid #99f6e4;
        padding: 5px 13px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }
    .eks-detail-tag:hover {
        background: #007e8a;
        color: #ffffff !important;
        border-color: #007e8a;
    }
    .eks-article-nav {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding-top: 22px;
        margin-top: 22px;
        border-top: 1px solid #e2e8f0;
    }
    .eks-btn-outline {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        color: #334155 !important;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none !important;
    }
    .eks-btn-outline:hover {
        background: #f1f5f9;
    }
    .eks-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 22px;
        border-radius: 999px;
        background: #007e8a;
        color: #ffffff !important;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none !important;
    }
    .eks-btn-primary:hover {
        background: #005f68;
    }

    /* Related Blogs */
    .eks-related-section {
        margin-top: 32px;
    }
    .eks-related-heading {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .eks-related-heading i {
        color: #007e8a;
    }
    .eks-related-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }
    .eks-related-card {
        background: #ffffff;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        text-decoration: none !important;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .eks-related-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(15, 23, 42, 0.08);
    }
    .eks-related-thumb {
        height: 140px;
        background: #e2e8f0;
        overflow: hidden;
    }
    .eks-related-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .eks-related-body {
        padding: 14px;
    }
    .eks-related-title {
        font-size: 14.5px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.4;
        margin-bottom: 6px;
    }
    .eks-related-date {
        font-size: 12px;
        color: #64748b;
    }

    /* Sidebar */
    .eks-detail-sidebar {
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
    .eks-side-search {
        display: flex;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        overflow: hidden;
    }
    .eks-side-search input {
        flex: 1;
        border: none;
        outline: none;
        padding: 9px 12px;
        font-size: 14px;
        min-width: 0;
    }
    .eks-side-search button {
        background: #007e8a;
        color: #ffffff;
        border: none;
        padding: 0 16px;
        cursor: pointer;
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
    }
    .eks-cat-row:hover {
        background: #f0fdfa;
        color: #007e8a !important;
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
    .eks-recent-item img {
        width: 72px;
        height: 56px;
        border-radius: 10px;
        object-fit: cover;
        flex-shrink: 0;
    }
    .eks-recent-title {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.35;
        margin-bottom: 4px;
    }
    .eks-recent-date {
        font-size: 12px;
        color: #64748b;
    }

    /* Responsive Breakpoints */
    @media (max-width: 1024px) {
        .eks-detail-layout {
            grid-template-columns: minmax(0, 1fr) 290px;
            gap: 20px;
        }
    }
    @media (max-width: 900px) {
        .eks-detail-layout {
            grid-template-columns: 1fr;
        }
        .eks-related-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 640px) {
        .eks-article-body {
            padding: 20px 18px 24px;
        }
        .eks-article-title {
            font-size: 22px;
        }
        .eks-article-text {
            font-size: 15px;
        }
        .eks-related-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection
