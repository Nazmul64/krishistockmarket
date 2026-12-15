@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header -->
        <div class="content-header">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="me-auto">
                    <h3 class="page-title text-dark fw-bold mb-1">
                        <i class="fa fa-plus-circle text-success me-2"></i>নতুন ব্লগ যোগ করুন (Create New Blog)
                    </h3>
                    <p class="text-muted small mb-0">ক্যাটাগরি সিলেক্ট করে ছবি, টাইটেল, ডেসক্রিপশন ও ট্যাগসহ নতুন ব্লগ পাবলিশ করুন</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('admin.blog_categories.index') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                        <i class="fa fa-folder-open me-1"></i> ক্যাটাগরি ম্যানেজ
                    </a>
                    <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                        <i class="fa fa-arrow-left me-1"></i> ব্লগ তালিকায় ফিরুন
                    </a>
                </div>
            </div>
        </div>

        <section class="content">
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <strong>অনুগ্রহ করে নিচের ত্রুটিগুলো ঠিক করুন:</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($categories->isEmpty())
                <div class="alert alert-warning rounded-3 shadow-sm">
                    <i class="fa fa-exclamation-circle me-1"></i>
                    এখনো কোনো সক্রিয় ব্লগ ক্যাটাগরি তৈরি করা হয়নি! ব্লগ যোগ করার আগে প্রথমে
                    <a href="{{ route('admin.blog_categories.index') }}" class="fw-bold text-decoration-underline">এখানে ক্লিক করে একটি ব্লগ ক্যাটাগরি তৈরি করুন</a>।
                </div>
            @endif

            <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    <!-- Left Column: Main Content -->
                    <div class="col-lg-8 col-12">
                        <div class="box rounded-4 shadow-sm border bg-white">
                            <div class="box-header with-border" style="background: linear-gradient(135deg, #007e8a 0%, #004d53 100%); color: #fff; padding: 14px 20px;">
                                <h4 class="box-title text-white fw-bold mb-0">
                                    <i class="fa fa-pencil me-2 text-warning"></i>ব্লগের মূল তথ্য
                                </h4>
                            </div>
                            <div class="box-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-bold text-dark">ব্লগের টাইটেল (Title) <span class="text-danger">*</span></label>
                                    <input type="text" name="title" value="{{ old('title') }}" class="form-control form-control-lg" placeholder="আকর্ষণীয় একটি ব্লগ টাইটেল লিখুন..." required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold text-dark">সংক্ষিপ্ত সারসংক্ষেপ (Short Description) <small class="text-muted">(ঐচ্ছিক)</small></label>
                                    <textarea name="short_description" rows="2" class="form-control" placeholder="ব্লগ কার্ডে দেখানোর জন্য ২-৩ লাইনের সংক্ষিপ্ত বিবরণ...">{{ old('short_description') }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold text-dark">বিস্তারিত ডেসক্রিপশন (Full Description) <span class="text-danger">*</span></label>
                                    <textarea name="description" rows="12" class="form-control" placeholder="ব্লগের সম্পূর্ণ বিস্তারিত বিবরণ এখানে লিখুন..." required>{{ old('description') }}</textarea>
                                </div>

                                <div class="mb-2">
                                    <label class="form-label fw-bold text-dark">
                                        <i class="fa fa-tags text-success me-1"></i>ট্যাগসমূহ (Tags) <small class="text-muted">(কমা দিয়ে আলাদা করুন, যেমন: কৃষি, অর্গানিক, ধান চাষ)</small>
                                    </label>
                                    <input type="text" name="tags" id="blogTagsInput" value="{{ old('tags') }}" class="form-control" placeholder="কৃষি, অর্গানিক, স্মার্ট ফার্মিং, বাগান">
                                    @if($existingTags->count())
                                        <div class="mt-2">
                                            <small class="text-muted d-block mb-1">বিদ্যমান ট্যাগ থেকে ক্লিক করে যোগ করুন:</small>
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach($existingTags->take(20) as $tagName)
                                                    <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill" onclick="appendBlogTag(@js($tagName))">
                                                        + {{ $tagName }}
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Category, Picture & Publish Options -->
                    <div class="col-lg-4 col-12">
                        <div class="box rounded-4 shadow-sm border bg-white mb-4">
                            <div class="box-header with-border bg-light py-3 px-4">
                                <h5 class="box-title fw-bold text-dark mb-0"><i class="fa fa-folder-open text-primary me-1"></i> ক্যাটাগরি ও স্ট্যাটাস</h5>
                            </div>
                            <div class="box-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-bold text-dark">ব্লগ ক্যাটাগরি নির্বাচন করুন <span class="text-danger">*</span></label>
                                    <select name="blog_category_id" class="form-select" required>
                                        <option value="">-- ক্যাটাগরি সিলেক্ট করুন --</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('blog_category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold text-dark">পাবলিশ স্ট্যাটাস</label>
                                    <select name="status" class="form-select">
                                        <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Published (পাবলিশড)</option>
                                        <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>Draft (ড্রাফট)</option>
                                    </select>
                                </div>

                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="is_featured" id="isFeaturedSwitch" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold text-dark" for="isFeaturedSwitch">
                                        ফিচার্ড ব্লগ হিসেবে দেখান (Featured)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Picture Upload Box -->
                        <div class="box rounded-4 shadow-sm border bg-white mb-4">
                            <div class="box-header with-border bg-light py-3 px-4">
                                <h5 class="box-title fw-bold text-dark mb-0"><i class="fa fa-image text-success me-1"></i> ব্লগের পিকচার <span class="text-danger">*</span></h5>
                            </div>
                            <div class="box-body p-4">
                                <div class="p-3 text-center rounded-3 mb-3" style="border: 2px dashed #007e8a; background: #f0fdfa; cursor: pointer;" onclick="document.getElementById('blogImageInput').click();">
                                    <img id="blogImagePreview" src="" alt="Preview" class="img-fluid rounded-3 mb-2 d-none" style="max-height: 200px; object-fit: cover;">
                                    <div id="blogImagePlaceholder">
                                        <i class="fa fa-cloud-upload fa-2x mb-2" style="color: #007e8a;"></i>
                                        <div class="fw-bold text-dark small">কভার পিকচার সিলেক্ট করুন</div>
                                        <div class="text-muted" style="font-size: 12px;">JPG, PNG, WEBP (সর্বোচ্চ 10MB)</div>
                                    </div>
                                    <input type="file" id="blogImageInput" name="image" class="d-none" accept="image/*" required onchange="previewBlogImage(this)">
                                </div>
                                <button type="submit" class="btn w-100 text-white fw-bold py-2 rounded-pill shadow" style="background: #007e8a;">
                                    <i class="fa fa-check-circle me-1"></i> ব্লগ পাবলিশ করুন
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
</div>

<script>
    function previewBlogImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const preview = document.getElementById('blogImagePreview');
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                document.getElementById('blogImagePlaceholder').classList.add('d-none');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function appendBlogTag(tag) {
        const input = document.getElementById('blogTagsInput');
        const current = input.value.split(',').map(t => t.trim()).filter(Boolean);
        if (!current.some(t => t.toLowerCase() === tag.toLowerCase())) {
            current.push(tag);
            input.value = current.join(', ');
        }
    }
</script>
@endsection
