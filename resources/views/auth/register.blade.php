@extends('layouts.master')

@section('title', 'Đăng ký tài khoản')

@section('content')
    <h1 class="page-title">Đăng Ký Tài Khoản</h1>

    <form method="POST" action="#" class="auth-form">
        @csrf
        <div class="form-group">
            <label for="name">Họ và tên<span class="req">*</span></label>
            <input id="name" name="name" type="text" class="form-control" placeholder="Họ và tên" required>
        </div>

        <div class="form-group">
            <label for="email">Email<span class="req">*</span></label>
            <input id="email" name="email" type="email" class="form-control" placeholder="Email" required>
        </div>

        <div class="form-group">
            <label for="phone">Số điện thoại</label>
            <input id="phone" name="phone" type="text" class="form-control" placeholder="Số điện thoại" required>
        </div>

        <div class="form-group password-group">
            <div class="row-between">
                <label for="password">Mật khẩu<span class="req">*</span></label>
                <button type="button" class="plain" id="toggle-password">Hiện</button>
            </div>
            <input id="password" name="password" type="password" class="form-control" placeholder="Mật khẩu" required>
        </div>

        <div class="form-group password-group">
            <div class="row-between">
                <label for="password">Nhập lại mật khẩu<span class="req">*</span></label>
                <button type="button" class="plain" id="toggle-password">Hiện</button>
            </div>
            <input id="confirm-password" name="confirm-password" type="password" class="form-control" placeholder="Nhập lại mật khẩu" required>
        </div>

        <ul class="rules">
            <li>Mật khẩu sử dụng trên 8 ký tự</li>
        </ul>

        <p class="terms">Bằng cách nhấp vào Đăng ký, bạn đồng ý với <a href="#" class="link">Điều khoản</a>, <a href="#" class="link">Chính sách quyền riêng tư</a> và <a href="#" class="link">Chính sách cookie</a> của chúng tôi. Bạn có thể nhận được thông báo của chúng tôi qua SMS và hủy nhận bất kỳ lúc nào.</p>

        <button type="submit" class="btn-primary">Đăng ký</button>

        <p class="muted center">Đã có tài khoản? <a class="link" href="#">Đăng nhập ngay</a></p>
    </form>
@endsection

@push('styles')
<style>
    .auth-form { display: grid; gap: 14px; }
    .form-group { display: grid; gap: 8px; }
    .row-between { display: flex; align-items: center; justify-content: space-between; }
    .form-control { width: 100%; padding: 12px 14px; border-radius: 10px; border: 1px solid #e5e7eb; background: #fff; outline: none; }
    .form-control:focus { border-color: #6a11cb; box-shadow: 0 0 0 3px rgba(106,17,203,.08); }
    .req { color: #ef4444; margin-left: 4px; }
    .rules { margin: 0; padding-left: 18px; color: #6b7280; display: grid; gap: 4px; }
    .terms { color: #6b7280; font-size: 14px; }
    .muted { color: #6b7280; }
    .center { text-align: center; }
    .plain { background: none; border: none; color: #6b7280; cursor: pointer; }
</style>
@endpush

@push('scripts')
<script>
    (function() {
        const input = document.getElementById('password');
        const btn = document.getElementById('toggle-password');
        if (!input || !btn) return;
        btn.addEventListener('click', function() {
            const isHidden = input.getAttribute('type') === 'password';
            input.setAttribute('type', isHidden ? 'text' : 'password');
            btn.textContent = isHidden ? 'Ẩn' : 'Hiện';
        });
    })();
</script>
@endpush
