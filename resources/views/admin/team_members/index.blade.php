@extends('layouts.backend.app')

@section('content')
<div class="content-wrapper">
    <div class="container-full">
        <section class="content">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1">
                        <i class="fa fa-users text-primary me-2"></i> আওয়ার টিম মেম্বার (Our Team Members)
                    </h4>
                    <p class="text-muted small mb-0">সিইও, ম্যানেজার, সেলসম্যান ও সকল টিম মেম্বারের ছবি ও পদবি ব্যবস্থাপনা</p>
                </div>
                <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#addTeamMemberModal">
                    <i class="fa fa-plus-circle me-1"></i> নতুন টিম মেম্বার যোগ করুন
                </button>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                    <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger rounded-3">
                    <ul class="mb-0">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Role Filter Pills -->
            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="{{ route('admin.team_members.index', ['role' => 'all']) }}"
                   class="btn btn-sm rounded-pill px-3 {{ ($role ?? 'all') === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    সকল ({{ $members->count() }})
                </a>
                @foreach($roleLabels as $key => $label)
                    <a href="{{ route('admin.team_members.index', ['role' => $key]) }}"
                       class="btn btn-sm rounded-pill px-3 {{ ($role ?? 'all') === $key ? 'btn-primary' : 'btn-outline-secondary' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <!-- Team Members Table -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ক্রম</th>
                                    <th>ছবি ও নাম</th>
                                    <th>পদবি (Designation)</th>
                                    <th>ক্যাটাগরি (Role)</th>
                                    <th>যোগাযোগ</th>
                                    <th>স্ট্যাটাস</th>
                                    <th class="text-end">অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($members as $m)
                                    <tr>
                                        <td><span class="badge bg-light text-dark border">#{{ $m->order_num }}</span></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                @if($m->photo)
                                                    <img src="{{ asset($m->photo) }}" alt="{{ $m->name }}" class="rounded-circle object-fit-cover border" style="width: 48px; height: 48px;">
                                                @else
                                                    <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center text-primary fw-bold" style="width: 48px; height: 48px;">
                                                        {{ mb_substr($m->name, 0, 1) }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-bold text-dark">{{ $m->name }}</div>
                                                    @if($m->name_bn)
                                                        <small class="text-muted">{{ $m->name_bn }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="fw-semibold text-primary">{{ $m->designation }}</td>
                                        <td><span class="badge bg-info bg-opacity-10 text-info border border-info-subtle rounded-pill px-3">{{ $m->role_label }}</span></td>
                                        <td>
                                            <small class="d-block text-dark">{{ $m->phone ?: '-' }}</small>
                                            <small class="text-muted">{{ $m->email ?: '' }}</small>
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.team_members.toggle', $m->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm rounded-pill {{ $m->is_active ? 'btn-success' : 'btn-secondary' }}">
                                                    {{ $m->is_active ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}
                                                </button>
                                            </form>
                                        </td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill me-1"
                                                    data-bs-toggle="modal" data-bs-target="#editTeamModal{{ $m->id }}">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.team_members.destroy', $m->id) }}" method="POST" class="d-inline" onsubmit="return confirm('আপনি কি এই টিম মেম্বার মুছে ফেলতে চান?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editTeamModal{{ $m->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content rounded-4 border-0">
                                                <form action="{{ route('admin.team_members.update', $m->id) }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header border-bottom">
                                                        <h5 class="modal-title fw-bold">টিম মেম্বার আপডেট করুন</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">নাম (English / মূল নাম) *</label>
                                                            <input type="text" name="name" class="form-control" value="{{ $m->name }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">বাংলা নাম (ঐচ্ছিক)</label>
                                                            <input type="text" name="name_bn" class="form-control" value="{{ $m->name_bn }}">
                                                        </div>
                                                        <div class="row g-2 mb-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold">পদবি (Designation) *</label>
                                                                <input type="text" name="designation" class="form-control" value="{{ $m->designation }}" required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold">ক্যাটাগরি (Role) *</label>
                                                                <select name="role_type" class="form-select" required>
                                                                    @foreach($roleLabels as $rk => $rl)
                                                                        <option value="{{ $rk }}" {{ $m->role_type === $rk ? 'selected' : '' }}>{{ $rl }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="row g-2 mb-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold">মোবাইল</label>
                                                                <input type="text" name="phone" class="form-control" value="{{ $m->phone }}">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold">ক্রম (Order)</label>
                                                                <input type="number" name="order_num" class="form-control" value="{{ $m->order_num }}">
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">নতুন ছবি আপলোড (ঐচ্ছিক)</label>
                                                            <input type="file" name="photo" class="form-control" accept="image/*">
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="form-label fw-semibold">সংক্ষিপ্ত বিবরণ</label>
                                                            <textarea name="bio" class="form-control" rows="2">{{ $m->bio }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-top">
                                                        <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">বাতিল</button>
                                                        <button type="submit" class="btn btn-primary rounded-pill px-4">আপডেট করুন</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            কোনো টিম মেম্বার এখনো যুক্ত করা হয়নি। উপরের বাটনে ক্লিক করে সিইও, ম্যানেজার বা সেলসম্যান যুক্ত করুন।
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Add Team Member Modal -->
<div class="modal fade" id="addTeamMemberModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <form action="{{ route('admin.team_members.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold">নতুন টিম মেম্বার যোগ করুন</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">নাম (English / মূল নাম) *</label>
                        <input type="text" name="name" class="form-control" placeholder="যেমন: Md. Rahim Uddin" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">বাংলা নাম (ঐচ্ছিক)</label>
                        <input type="text" name="name_bn" class="form-control" placeholder="যেমন: মোঃ রহিম উদ্দিন">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">পদবি (Designation) *</label>
                            <input type="text" name="designation" class="form-control" placeholder="যেমন: CEO / Manager / Salesman" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">ক্যাটাগরি (Role) *</label>
                            <select name="role_type" class="form-select" required>
                                @foreach($roleLabels as $rk => $rl)
                                    <option value="{{ $rk }}">{{ $rl }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">মোবাইল</label>
                            <input type="text" name="phone" class="form-control" placeholder="01XXXXXXXXX">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">ক্রম (Order)</label>
                            <input type="number" name="order_num" class="form-control" value="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">ছবি (Picture)</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">সংক্ষিপ্ত বিবরণ</label>
                        <textarea name="bio" class="form-control" rows="2" placeholder="দায়িত্ব ও অভিজ্ঞতা..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">বাতিল</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">সংরক্ষণ করুন</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
