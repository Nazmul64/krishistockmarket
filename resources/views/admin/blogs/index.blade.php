@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header -->
        <div class="content-header">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="me-auto">
                    <h3 class="page-title text-dark fw-bold mb-1">
                        <i class="fa fa-newspaper-o text-success me-2"></i>ব্লগ ম্যানেজমেন্ট (Blog Posts)
                    </h3>
                    <p class="text-muted small mb-0">ক্যাটাগরি ও ট্যাগসহ নতুন ব্লগ পোস্ট তৈরি, এডিট এবং পাবলিশ করুন</p>
                </div>
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <a href="{{ route('blogs.index') }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm">
                        <i class="fa fa-external-link me-1"></i> লাইভ ব্লগ দেখুন
                    </a>
                    <a href="{{ route('admin.blog_categories.index') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3 shadow-sm">
                        <i class="fa fa-folder-open me-1"></i> ব্লগ ক্যাটাগরি
                    </a>
                    <a href="{{ route('admin.blogs.create') }}" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm fw-bold">
                        <i class="fa fa-plus me-1"></i> নতুন ব্লগ যোগ করুন
                    </a>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="fa fa-exclamation-triangle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-xl-3 col-md-6 col-12">
                    <div class="box box-body py-3 border-start border-4 border-primary rounded-4 shadow-sm bg-white">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted text-uppercase fw-bold mb-1 font-size-12">মোট ব্লগ</h6>
                                <h3 class="fw-bold mb-0 text-dark">{{ $totalBlogs }}</h3>
                            </div>
                            <span class="avatar avatar-lg rounded-circle bg-primary-light text-primary">
                                <i class="fa fa-newspaper-o font-size-20"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-12">
                    <div class="box box-body py-3 border-start border-4 border-success rounded-4 shadow-sm bg-white">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted text-uppercase fw-bold mb-1 font-size-12">পাবলিশড (Published)</h6>
                                <h3 class="fw-bold mb-0 text-success">{{ $publishedBlogs }}</h3>
                            </div>
                            <span class="avatar avatar-lg rounded-circle bg-success-light text-success">
                                <i class="fa fa-check-circle font-size-20"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-12">
                    <div class="box box-body py-3 border-start border-4 border-warning rounded-4 shadow-sm bg-white">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted text-uppercase fw-bold mb-1 font-size-12">ড্রাফট (Draft)</h6>
                                <h3 class="fw-bold mb-0 text-warning">{{ $draftBlogs }}</h3>
                            </div>
                            <span class="avatar avatar-lg rounded-circle bg-warning-light text-warning">
                                <i class="fa fa-pencil-square-o font-size-20"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-12">
                    <div class="box box-body py-3 border-start border-4 border-info rounded-4 shadow-sm bg-white">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted text-uppercase fw-bold mb-1 font-size-12">ক্যাটাগরি সংখ্যা</h6>
                                <h3 class="fw-bold mb-0 text-info">{{ $totalCategories }}</h3>
                            </div>
                            <span class="avatar avatar-lg rounded-circle bg-info-light text-info">
                                <i class="fa fa-folder-open font-size-20"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="box rounded-4 shadow-sm border mb-4 bg-white">
                <div class="box-body p-3">
                    <form action="{{ route('admin.blogs.index') }}" method="GET" class="row g-2 align-items-center">
                        <div class="col-md-4 col-12">
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="ব্লগের টাইটেল বা ট্যাগ দিয়ে খুঁজুন...">
                        </div>
                        <div class="col-md-3 col-6">
                            <select name="category_id" class="form-select">
                                <option value="">সকল ক্যাটাগরি</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 col-6">
                            <select name="status" class="form-select">
                                <option value="">সকল স্ট্যাটাস</option>
                                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Published</option>
                                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Draft</option>
                            </select>
                        </div>
                        <div class="col-md-3 col-12 d-flex gap-2">
                            <button type="submit" class="btn text-white fw-bold px-3 flex-grow-1" style="background: #007e8a;">
                                <i class="fa fa-search me-1"></i> ফিল্টার
                            </button>
                            <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary">রিসেট</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Blogs Table -->
            <div class="box rounded-4 shadow-sm border bg-white">
                <div class="box-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">ছবি</th>
                                    <th>টাইটেল ও ট্যাগসমূহ</th>
                                    <th>ক্যাটাগরি</th>
                                    <th class="text-center">ভিউ</th>
                                    <th class="text-center">স্ট্যাটাস</th>
                                    <th class="text-end pe-4">অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($blogs as $blog)
                                    <tr>
                                        <td class="ps-4" style="width: 96px;">
                                            @if($blog->image_url)
                                                <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="rounded-3 shadow-sm" style="width: 76px; height: 54px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted" style="width: 76px; height: 54px;">
                                                    <i class="fa fa-image"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">
                                                {{ $blog->title }}
                                                @if($blog->is_featured)
                                                    <span class="badge bg-warning text-dark ms-1">Featured</span>
                                                @endif
                                            </div>
                                            <div class="small text-muted mb-1">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($blog->short_description ?: $blog->description), 85) }}
                                            </div>
                                            @if($blog->tagItems->count())
                                                <div class="d-flex flex-wrap gap-1 mt-1">
                                                    @foreach($blog->tagItems as $tag)
                                                        <a href="{{ route('blogs.tag', $tag->slug) }}" target="_blank" class="badge bg-light text-dark border text-decoration-none">
                                                            #{{ $tag->name }}
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            @if($blog->category)
                                                <span class="badge bg-primary-light text-primary px-3 py-1 rounded-pill fw-bold">
                                                    {{ $blog->category->name }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="text-muted fw-bold"><i class="fa fa-eye me-1"></i>{{ number_format($blog->views) }}</span>
                                        </td>
                                        <td class="text-center">
                                            <form action="{{ route('admin.blogs.toggle_status', $blog->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-xs rounded-pill px-3 {{ $blog->status == 1 ? 'btn-success' : 'btn-warning' }}">
                                                    {{ $blog->status == 1 ? 'Published' : 'Draft' }}
                                                </button>
                                            </form>
                                        </td>
                                        <td class="text-end pe-4 text-nowrap">
                                            <a href="{{ route('blogs.show', $blog->slug) }}" target="_blank" class="btn btn-sm btn-outline-info rounded-pill px-2" title="ডিটেইলস দেখুন">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-2" title="এডিট">
                                                <i class="fa fa-edit"></i> এডিট
                                            </a>
                                            <a href="{{ route('admin.blogs.destroy', $blog->id) }}"
                                               onclick="return confirm('আপনি কি নিশ্চিতভাবে এই ব্লগটি মুছে ফেলতে চান?')"
                                               class="btn btn-sm btn-outline-danger rounded-pill px-2" title="ডিলিট">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="fa fa-newspaper-o fa-3x mb-2 d-block opacity-50"></i>
                                            কোনো ব্লগ পাওয়া যায়নি। নতুন ব্লগ যোগ করতে উপরের <strong>"নতুন ব্লগ যোগ করুন"</strong> বাটনে ক্লিক করুন।
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($blogs->hasPages())
                    <div class="box-footer bg-white px-4 py-3">
                        {{ $blogs->links() }}
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
