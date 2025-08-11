@extends('layouts.master')

@section('title', 'Đăng nhập')

@section('content')
    <h1 class="page-title">Đăng nhập</h1>
    <p class="page-subtitle">Nhập thông tin để truy cập tài khoản của bạn.</p>

    <form method="POST" action="#" class="auth-form">
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" class="form-control" placeholder="Email" required>
        </div>

        <div class="form-group">
            <div class="row-between">
                <label for="password">Mật khẩu</label>
                <a class="link small" href="#">Quên mật khẩu?</a>
            </div>
            <input id="password" name="password" type="password" class="form-control" placeholder="Password" required>
        </div>

        <label class="checkbox">
            <input type="checkbox" name="remember"> Ghi nhớ đăng nhập
        </label>

        <button type="submit" class="btn-primary">Đăng nhập</button>

        <div class="or">
            <span>hoặc</span>
        </div>

        <p class="muted center">
            Bạn chưa có tài khoản?
            <a class="link" href="#">Đăng ký</a>
        </p>
    </form>
@endsection

@push('styles')
<style>
    .auth-form { display: grid; gap: 14px; }
    .form-group { display: grid; gap: 8px; }
    .row-between { display: flex; align-items: center; justify-content: space-between; }
    label { font-weight: 600; }
    .form-control { width: 100%; padding: 12px 14px; border-radius: 10px; border: 1px solid #e5e7eb; background: #fff; outline: none; }
    .form-control:focus { border-color: #6a11cb; box-shadow: 0 0 0 3px rgba(106,17,203,.08); }
    .checkbox { display: flex; align-items: center; gap: 8px; font-size: 14px; color: #374151; }
    .or { display: flex; align-items: center; margin: 8px 0; color: #6b7280; }
    .or::before, .or::after { content: ""; height: 1px; background: #e5e7eb; flex: 1; }
    .or span { padding: 0 10px; text-transform: lowercase; }
    .muted { color: #6b7280; }
    .center { text-align: center; }
    .small { font-size: 13px; }
</style>
@endpush
