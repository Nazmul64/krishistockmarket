@extends('layouts.frontend.app')

@section('content')
<div class="py-5" style="background: #f8fafc; min-height: 75vh;">
    <div class="container">
        <div class="text-center mb-4">
            <span class="badge rounded-pill px-3 py-2 mb-2" style="background: rgba(0,126,138,0.12); color: #007e8a; font-weight: 700;">
                <i class="fa fa-users me-1"></i> OUR TEAM MEMBER
            </span>
            <h2 class="fw-bold text-dark">আমাদের টিম মেম্বার (Our Team Members)</h2>
            <p class="text-muted mx-auto" style="max-width: 650px;">
                ই-কৃষি সেবার সিইও, ম্যানেজার, সেলসম্যান ও দক্ষ কর্মকর্তাবৃন্দ যারা প্রতিনিয়ত আপনার সেবায় নিয়োজিত।
            </p>
        </div>

        <!-- Role Filter Tabs -->
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
            <a href="{{ route('our.team', ['role' => 'all']) }}"
               class="btn btn-sm rounded-pill px-3 fw-bold {{ ($role ?? 'all') === 'all' ? 'text-white' : 'btn-outline-secondary' }}"
               style="{{ ($role ?? 'all') === 'all' ? 'background:#007e8a; border-color:#007e8a;' : '' }}">
                সকল মেম্বার
            </a>
            @foreach($roleLabels as $rk => $rl)
                <a href="{{ route('our.team', ['role' => $rk]) }}"
                   class="btn btn-sm rounded-pill px-3 fw-bold {{ ($role ?? 'all') === $rk ? 'text-white' : 'btn-outline-secondary' }}"
                   style="{{ ($role ?? 'all') === $rk ? 'background:#007e8a; border-color:#007e8a;' : '' }}">
                    {{ $rl }}
                </a>
            @endforeach
        </div>

        @if($members->isEmpty())
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                <i class="fa fa-users fa-3x text-muted mb-3"></i>
                <h5 class="fw-bold text-dark">এই বিভাগে এখনো কোনো টিম মেম্বার যুক্ত করা হয়নি</h5>
                <p class="text-muted mb-0">অ্যাডমিন প্যানেল থেকে টিম মেম্বার যুক্ত করলে এখানে স্বয়ংক্রিয়ভাবে প্রদর্শিত হবে।</p>
            </div>
        @else
            <div class="row g-3 g-md-4">
                @foreach($members as $m)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white text-center">
                            <div class="position-relative" style="height: 220px; background: #e2e8f0; overflow: hidden;">
                                @if($m->photo)
                                    <img src="{{ asset($m->photo) }}" alt="{{ $m->name }}" class="w-100 h-100" style="object-fit: cover;">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #007e8a, #0f766e); color: #fff; font-size: 48px; font-weight: 700;">
                                        {{ mb_substr($m->name, 0, 1) }}
                                    </div>
                                @endif
                                <span class="badge position-absolute top-0 end-0 m-2 rounded-pill px-2 py-1" style="background: rgba(0,126,138,0.92); font-size: 11px;">
                                    {{ $m->role_label }}
                                </span>
                            </div>
                            <div class="card-body p-3">
                                <h6 class="fw-bold text-dark mb-1">{{ $m->name_bn ?: $m->name }}</h6>
                                <div class="fw-semibold mb-2" style="color: #007e8a; font-size: 13px;">{{ $m->designation }}</div>
                                @if($m->bio)
                                    <p class="text-muted small mb-2" style="font-size: 12px;">{{ \Illuminate\Support\Str::limit($m->bio, 80) }}</p>
                                @endif
                                @if($m->phone)
                                    <div class="small text-secondary"><i class="fa fa-phone me-1" style="color: #007e8a;"></i> {{ $m->phone }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
