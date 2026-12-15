@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
        <section class="content">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h4 class="fw-bold text-dark mb-0"><i class="fa fa-star text-warning me-2"></i> Product Reviews (রিভিউ ব্যবস্থাপনা)</h4>
                    <small class="text-muted">কাস্টমারদের রিভিউ অ্যাপ্রুভ, এডিট/মডিফাই ও রিপ্লাই দিন</small>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.ecommerce.reviews', ['status' => 'all']) }}" class="btn btn-sm rounded-pill {{ $status === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">সকল</a>
                    <a href="{{ route('admin.ecommerce.reviews', ['status' => 'pending']) }}" class="btn btn-sm rounded-pill {{ $status === 'pending' ? 'btn-warning' : 'btn-outline-warning' }}">পেন্ডিং ({{ $pendingCount }})</a>
                    <a href="{{ route('admin.ecommerce.reviews', ['status' => 'approved']) }}" class="btn btn-sm rounded-pill {{ $status === 'approved' ? 'btn-success' : 'btn-outline-success' }}">অ্যাপ্রুভড ({{ $approvedCount }})</a>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success rounded-3">{{ session('success') }}</div>
            @endif

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>প্রোডাক্ট</th>
                                    <th>কাস্টমার</th>
                                    <th>রেটিং</th>
                                    <th>রিভিউ ও রিপ্লাই</th>
                                    <th>স্ট্যাটাস</th>
                                    <th class="text-end">অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reviews as $rev)
                                    <tr>
                                        <td class="fw-semibold">{{ $rev->product->name ?? 'Deleted Product' }}</td>
                                        <td>
                                            <div class="fw-bold">{{ $rev->customer_name }}</div>
                                            <small class="text-muted">{{ $rev->customer_phone ?: '' }}</small>
                                        </td>
                                        <td>
                                            <span class="text-warning fw-bold">{{ str_repeat('★', (int)$rev->rating) }}</span>
                                            <small class="text-muted">({{ $rev->rating }}/5)</small>
                                        </td>
                                        <td style="max-width: 300px;">
                                            <div class="small text-dark">{{ $rev->review }}</div>
                                            @if($rev->admin_reply)
                                                <div class="small text-success mt-1"><strong>Admin Reply:</strong> {{ $rev->admin_reply }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.ecommerce.reviews.toggle', $rev->id) }}" method="POST">
                                                @csrf
                                                <button class="btn btn-sm rounded-pill {{ $rev->is_approved ? 'btn-success' : 'btn-warning' }}">
                                                    {{ $rev->is_approved ? 'Approved' : 'Pending (Approve)' }}
                                                </button>
                                            </form>
                                        </td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-outline-primary rounded-pill me-1" data-bs-toggle="modal" data-bs-target="#editRev{{ $rev->id }}">
                                                <i class="fa fa-edit"></i> Edit
                                            </button>
                                            <form action="{{ route('admin.ecommerce.reviews.destroy', $rev->id) }}" method="POST" class="d-inline" onsubmit="return confirm('রিভিউ মুছে ফেলবেন?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger rounded-pill"><i class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Edit / Modify Review Modal -->
                                    <div class="modal fade" id="editRev{{ $rev->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content rounded-4 border-0">
                                                <form action="{{ route('admin.ecommerce.reviews.update', $rev->id) }}" method="POST">
                                                    @csrf @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fw-bold">রিভিউ এডিট / মডিফাই করুন</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">কাস্টমারের নাম</label>
                                                            <input type="text" name="customer_name" class="form-control" value="{{ $rev->customer_name }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">রেটিং (১-৫)</label>
                                                            <select name="rating" class="form-select">
                                                                @for($r = 5; $r >= 1; $r--)
                                                                    <option value="{{ $r }}" {{ (int)$rev->rating === $r ? 'selected' : '' }}>{{ $r }} Star</option>
                                                                @endfor
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">রিভিউ টেক্সট</label>
                                                            <textarea name="review" class="form-control" rows="3" required>{{ $rev->review }}</textarea>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">অ্যাডমিন রিপ্লাই (ঐচ্ছিক)</label>
                                                            <textarea name="admin_reply" class="form-control" rows="2">{{ $rev->admin_reply }}</textarea>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" name="is_approved" id="apr{{ $rev->id }}" value="1" {{ $rev->is_approved ? 'checked' : '' }}>
                                                            <label class="form-check-label fw-semibold" for="apr{{ $rev->id }}">অ্যাপ্রুভ করে ওয়েবসাইটে প্রকাশ করুন</label>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">বাতিল</button>
                                                        <button type="submit" class="btn btn-primary rounded-pill px-4">আপডেট করুন</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr><td colspan="6" class="text-center py-5 text-muted">এখনো কোনো প্রোডাক্ট রিভিউ জমা পড়েনি।</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="mt-3">{{ $reviews->links() }}</div>
        </section>
    </div>
</div>
@endsection
