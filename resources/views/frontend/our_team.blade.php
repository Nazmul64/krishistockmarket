@extends('layouts.frontend.app')

@section('content')
<div class="py-5" style="background: #f8fafc; min-height: 75vh;">
    <div class="container">
        <div class="text-center mb-4">
            <span class="badge rounded-pill px-3 py-2 mb-2" style="background: rgba(0,126,138,0.12); color: #007e8a; font-weight: 700;">
                <i class="fa fa-users me-1"></i> OUR TEAM MEMBER
            </span>
            <h2 class="fw-bold text-dark">আমাদের টিম মেম্বার (Our Team Members)</h2>
        </div>

        @if($members->isEmpty())
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                <i class="fa fa-users fa-3x text-muted mb-3"></i>
                <h5 class="fw-bold text-dark">এখনো কোনো টিম মেম্বার যুক্ত করা হয়নি</h5>
                <p class="text-muted mb-0">অ্যাডমিন প্যানেল থেকে টিম মেম্বার যুক্ত করলে এখানে স্বয়ংক্রিয়ভাবে প্রদর্শিত হবে।</p>
            </div>
        @else
            <div class="row g-3 g-md-4 justify-content-center">
                @foreach($members as $m)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white text-center">
                            <div style="height: 260px; background: #f8fafc; overflow: hidden; display: flex; align-items: center; justify-content: center; padding: 8px;">
                                @if($m->photo)
                                    <img src="{{ asset($m->photo) }}" alt="{{ $m->name }}" style="max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: contain; border-radius: 10px;">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #007e8a, #0f766e); color: #fff; font-size: 48px; font-weight: 700;">
                                        {{ mb_substr($m->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            <div class="card-body p-3">
                                <h6 class="fw-bold text-dark mb-1">{{ $m->name_bn ?: $m->name }}</h6>
                                <div class="fw-semibold" style="color: #007e8a; font-size: 13px;">{{ $m->designation }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
