@extends('layouts.master')

@section('title', 'Chào mừng')

@section('content')
    <h1 class="page-title">Chào mừng đến với HQ Group</h1>
    <p class="page-subtitle">Đăng nhập hoặc tạo tài khoản để bắt đầu trải nghiệm.</p>

    <div class="welcome-actions">
        <a class="btn-primary" href="/login">Đăng nhập</a>
        @if (Route::has('register'))
            <a class="btn-secondary" href="/register">Đăng ký</a>
        @endif
    </div>

    <div class="helper-links">
        <span>Quên mật khẩu? <a class="link" href="/forgot-password">Khôi phục tại đây</a></span>
    </div>
@endsection
    
@push('styles')
<style>
    .welcome-actions { display: flex; gap: 12px; margin-top: 12px; }
    .btn-secondary { background: #0f172a; color: #fff; border: 0; border-radius: 10px; padding: 12px 16px; font-weight: 600; display: inline-block; text-align: center; }
    .helper-links { margin-top: 18px; color: #64748b; }
    @media (max-width: 480px) { .welcome-actions { flex-direction: column; } }
  </style>
@endpush

