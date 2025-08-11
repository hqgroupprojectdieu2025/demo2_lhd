@extends('layouts.master')

@section('title', 'Quên mật khẩu')

@section('content')
    <h1 class="page-title">QUÊN MẬT KHẨU?</h1>
    <p class="page-subtitle">Đừng lo lắng! Điều đó vẫn xảy ra. Vui lòng nhập email chúng tôi sẽ gửi mã OTP trong email này.</p>

    <form method="POST" action="#" class="auth-form">
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" class="form-control" placeholder="Nhập email của bạn" required>
        </div>
        <button type="submit" class="btn-primary">Tiếp tục</button>
    </form>
@endsection

@push('styles')
<style>
    .auth-form { display: grid; gap: 14px; }
    .form-group { display: grid; gap: 8px; }
    label { font-weight: 600; }
    .form-control { width: 100%; padding: 12px 14px; border-radius: 10px; border: 1px solid #e5e7eb; background: #fff; outline: none; }
    .form-control:focus { border-color: #6a11cb; box-shadow: 0 0 0 3px rgba(106,17,203,.08); }
</style>
@endpush
