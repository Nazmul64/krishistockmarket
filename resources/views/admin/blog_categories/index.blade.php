@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header -->
        <div class="content-header">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="me-auto">
                    <h3 class="page-title text-dark fw-bold mb-1">
                        <i class="fa fa-folder-open text-success me-2"></i>ব্লগ ক্যাটাগরি ম্যানেজমেন্ট (Blog Categories)
                    </h3>
                    <p class="text-muted small mb-0">ব্লগের জন্য নতুন ক্যাটাগরি যোগ, এডিট ও নিয়ন্ত্রণ করুন</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('admin.blogs.index') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                        <i class="fa fa-newspaper-o me-1"></i> ব্লগ তালিকা (All Blogs)
                    </a>
                    <a href="{{ route('admin.blogs.create') }}" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm">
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
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-4 col-12">
                    <div class="box box-body py-3 border-start border-4 border-primary rounded-4 shadow-sm bg-white">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted text-uppercase fw-bold mb-1 font-size-12">মোট ক্যাটাগরি</h6>
                                <h3 class="fw-bold mb-0 text-dark">{{ $totalCategories }}</h3>
                            </div>
                            <span class="avatar avatar-lg rounded-circle bg-primary-light text-primary">
                                <i class="fa fa-folder font-size-20"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <div class="box box-body py-3 border-start border-4 border-success rounded-4 shadow-sm bg-white">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted text-uppercase fw-bold mb-1 font-size-12">সক্রিয় (Active)</h6>
                                <h3 class="fw-bold mb-0 text-success">{{ $activeCategories }}</h3>
                            </div>
                            <span class="avatar avatar-lg rounded-circle bg-success-light text-success">
                                <i class="fa fa-check-circle font-size-20"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <div class="box box-body py-3 border-start border-4 border-warning rounded-4 shadow-sm bg-white">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted text-uppercase fw-bold mb-1 font-size-12">নিষ্ক্রিয় (Inactive)</h6>
                                <h3 class="fw-bold mb-0 text-warning">{{ $inactiveCategories }}</h3>
                            </div>
                            <span class="avatar avatar-lg rounded-circle bg-warning-light text-warning">
                                <i class="fa fa-eye-slash font-size-20"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Left: Add New Category Form -->
                <div class="col-lg-4 col-12">
                    <div class="box rounded-4 shadow-sm border">
                        <div class="box-header with-border" style="background: linear-gradient(135deg, #007e8a 0%, #004d53 100%); color: #ffffff; padding: 14px 20px;">
                            <h4 class="box-title text-white fw-bold mb-0">
                                <i class="fa fa-plus-circle me-2 text-warning"></i>নতুন ক্যাটাগরি যোগ করুন
                            </h4>
                        </div>
                        <div class="box-body p-4 bg-white">
                            <form action="{{ route('admin.blog_categories.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-bold text-dark">ক্যাটাগরির নাম (Category Name) <span class="text-danger">*</span></label>
                                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="যেমন: আধুনিক কৃষি, অর্গানিক চাষ, সংবাদ" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold text-dark">সংক্ষিপ্ত বিবরণ (Description)</label>
                                    <textarea name="description" rows="3" class="form-control" placeholder="ক্যাটাগরি সম্পর্কে সংক্ষিপ্ত তথ্য (ঐচ্ছিক)">{{ old('description') }}</textarea>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label fw-bold text-dark">ক্রম (Sort Order)</label>
                                        <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="form-control">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label fw-bold text-dark">স্ট্যাটাস (Status)</label>
                                        <select name="status" class="form-select">
                                            <option value="1" selected>Active (সক্রিয়)</option>
                                            <option value="0">Inactive (নিষ্ক্রিয়)</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="btn w-100 text-white fw-bold py-2 rounded-pill shadow-sm" style="background: #007e8a;">
                                    <i class="fa fa-save me-1"></i> ক্যাটাগরি সেভ করুন
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Right: Category List Table -->
                <div class="col-lg-8 col-12">
                    <div class="box rounded-4 shadow-sm border">
                        <div class="box-header with-border d-flex justify-content-between align-items-center bg-white py-3 px-4">
                            <h4 class="box-title fw-bold text-dark mb-0">
                                <i class="fa fa-list text-primary me-2"></i>সকল ব্লগ ক্যাটাগরি ({{ $categories->total() }})
                            </h4>
                        </div>
                        <div class="box-body p-0 bg-white">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="ps-4">#</th>
                                            <th>ক্যাটাগরির নাম ও স্লাগ</th>
                                            <th class="text-center">মোট ব্লগ</th>
                                            <th class="text-center">ক্রম</th>
                                            <th class="text-center">স্ট্যাটাস</th>
                                            <th class="text-end pe-4">অ্যাকশন</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($categories as $index => $category)
                                            <tr>
                                                <td class="ps-4 fw-bold text-muted">{{ $categories->firstItem() + $index }}</td>
                                                <td>
                                                    <div class="fw-bold text-dark">{{ $category->name }}</div>
                                                    <small class="text-muted"><code>{{ $category->slug }}</code></small>
                                                    @if($category->description)
                                                        <div class="small text-muted mt-1">{{ \Illuminate\Support\Str::limit($category->description, 70) }}</div>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-info-light text-info px-3 py-1 rounded-pill fw-bold">
                                                        {{ $category->blogs_count }} টি ব্লগ
                                                    </span>
                                                </td>
                                                <td class="text-center">{{ $category->sort_order }}</td>
                                                <td class="text-center">
                                                    <form action="{{ route('admin.blog_categories.toggle_status', $category->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-xs rounded-pill px-3 {{ $category->status == 1 ? 'btn-success' : 'btn-warning' }}" title="স্ট্যাটাস পরিবর্তন করুন">
                                                            {{ $category->status == 1 ? 'Active' : 'Inactive' }}
                                                        </button>
                                                    </form>
                                                </td>
                                                <td class="text-end pe-4">
                                                    <button type="button"
                                                        class="btn btn-sm btn-outline-primary rounded-pill px-2 me-1"
                                                        onclick="openEditCategoryModal({{ $category->id }}, @js($category->name), @js($category->description ?? ''), {{ $category->sort_order }}, {{ $category->status }})">
                                                        <i class="fa fa-edit"></i> এডিট
                                                    </button>
                                                    <a href="{{ route('admin.blog_categories.destroy', $category->id) }}"
                                                       onclick="return confirm('আপনি কি নিশ্চিতভাবে এই ক্যাটাগরিটি মুছে ফেলতে চান?')"
                                                       class="btn btn-sm btn-outline-danger rounded-pill px-2">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-5 text-muted">
                                                    <i class="fa fa-folder-open-o fa-3x mb-2 d-block opacity-50"></i>
                                                    এখনো কোনো ব্লগ ক্যাটাগরি যোগ করা হয়নি। বাম পাশের ফর্ম থেকে নতুন ক্যাটাগরি তৈরি করুন।
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @if($categories->hasPages())
                            <div class="box-footer bg-white px-4 py-3">
                                {{ $categories->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header" style="background: linear-gradient(135deg, #007e8a 0%, #004d53 100%); color: #fff;">
                <h5 class="modal-title fw-bold text-white"><i class="fa fa-edit me-2 text-warning"></i>ক্যাটাগরি এডিট করুন</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editCategoryForm" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">ক্যাটাগরির নাম <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="editCategoryName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">বিবরণ</label>
                        <textarea name="description" id="editCategoryDescription" rows="3" class="form-control"></textarea>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label fw-bold text-dark">ক্রম (Sort Order)</label>
                            <input type="number" name="sort_order" id="editCategorySortOrder" min="0" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold text-dark">স্ট্যাটাস</label>
                            <select name="status" id="editCategoryStatus" class="form-select">
                                <option value="1">Active (সক্রিয়)</option>
                                <option value="0">Inactive (নিষ্ক্রিয়)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">বাতিল</button>
                    <button type="submit" class="btn text-white rounded-pill px-4 fw-bold" style="background: #007e8a;">
                        <i class="fa fa-save me-1"></i> আপডেট করুন
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openEditCategoryModal(id, name, description, sortOrder, status) {
        const form = document.getElementById('editCategoryForm');
        form.action = "{{ url('admin/blog-categories/update') }}/" + id;
        document.getElementById('editCategoryName').value = name;
        document.getElementById('editCategoryDescription').value = description;
        document.getElementById('editCategorySortOrder').value = sortOrder;
        document.getElementById('editCategoryStatus').value = status;
        const modal = new bootstrap.Modal(document.getElementById('editCategoryModal'));
        modal.show();
    }
</script>
@endsection
