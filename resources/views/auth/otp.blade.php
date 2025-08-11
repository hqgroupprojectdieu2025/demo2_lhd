@extends('layouts.master')

@section('title', 'Xác minh OTP')

@section('content')
    <div class="otp-wrap">
        <div class="otp-illustration"></div>
        <h1 class="page-title center">XÁC MINH OTP</h1>
        <p class="page-subtitle center">Nhập mã OTP được gửi đến email: <b></b></p>

        <form method="POST" action="#" class="otp-form">
            @csrf
            <div class="otp-inputs" data-length="6">
                <input type="text" inputmode="numeric" maxlength="1" class="otp-box" />
                <input type="text" inputmode="numeric" maxlength="1" class="otp-box" />
                <input type="text" inputmode="numeric" maxlength="1" class="otp-box" />
                <input type="text" inputmode="numeric" maxlength="1" class="otp-box" />
                <input type="text" inputmode="numeric" maxlength="1" class="otp-box" />
                <input type="text" inputmode="numeric" maxlength="1" class="otp-box" />
            </div>

            <div class="center muted">
                <span id="timer">00:60s</span>
            </div>

            <p class="center muted">Không nhận được mã? <a class="link" href="#" id="resend">Gửi lại</a></p>

            <div class="submit-area">
                <button type="submit" class="btn-primary">Xác nhận</button>
            </div>
        </form>
    </div>
@endsection

@push('styles')
<style>
    .otp-wrap { display: grid; justify-items: center; gap: 10px; }
    .otp-illustration { width: 220px; height: 160px; border-radius: 12px; background: #f3f4f6; border: 1px dashed #e5e7eb; }
    .otp-form { display: grid; gap: 14px; width: 100%; }
    .otp-inputs { display: flex; justify-content: center; gap: 16px; }
    .otp-box { width: 54px; height: 54px; text-align: center; font-size: 22px; border-radius: 12px; border: 1px solid #e5e7eb; background: #fff; }
    .otp-box:focus { border-color: #6a11cb; box-shadow: 0 0 0 3px rgba(106,17,203,.08); outline: none; }
    .submit-area { display: grid; justify-items: center; }
    .muted { color: #6b7280; }
    .center { text-align: center; }
</style>
@endpush

@push('scripts')
<script>
    (function() {
        const inputs = Array.from(document.querySelectorAll('.otp-box'));
        const timerEl = document.getElementById('timer');
        const resendEl = document.getElementById('resend');

        // Auto-advance and backspace behavior
        inputs.forEach((input, idx) => {
            input.addEventListener('input', (e) => {
                input.value = input.value.replace(/\D/g, '').slice(0,1);
                if (input.value && inputs[idx + 1]) inputs[idx + 1].focus();
            });
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !input.value && inputs[idx - 1]) {
                    inputs[idx - 1].focus();
                }
            });
        });
        if (inputs.length) inputs[0].focus();

        // Countdown 60s
        let remaining = 60;
        const tick = () => {
            const s = String(remaining).padStart(2, '0');
            timerEl.textContent = `00:${s}s`;
            if (remaining > 0) remaining -= 1; else clearInterval(interval);
        };
        const interval = setInterval(tick, 1000); tick();

        // Resend mock
        resendEl.addEventListener('click', (e) => {
            e.preventDefault();
            remaining = 60;
        });
    })();
</script>
@endpush
