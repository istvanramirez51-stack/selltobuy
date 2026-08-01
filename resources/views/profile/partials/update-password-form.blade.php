<section>
    <header class="mb-3">
        <h5 class="fw-bold text-dark">Perbarui Kata Sandi</h5>
        <p class="text-muted small">Pastikan akun Anda menggunakan kata sandi yang panjang dan acak agar tetap aman.</p>
        <link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-3">
        @csrf
        @method('put')

        <div class="mb-3">
            <label for="update_password_current_password" class="form-label fw-semibold text-secondary small">Kata Sandi Saat Ini</label>
            <input type="password" id="update_password_current_password" name="current_password" class="form-control rounded-3" autocomplete="current-password">
            @if($errors->updatePassword->has('current_password'))
                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('current_password') }}</div>
            @endif
        </div>

        <div class="mb-3">
            <label for="update_password_password" class="form-label fw-semibold text-secondary small">Kata Sandi Baru</label>
            <input type="password" id="update_password_password" name="password" class="form-control rounded-3" autocomplete="new-password">
            @if($errors->updatePassword->has('password'))
                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('password') }}</div>
            @endif
        </div>

        <div class="mb-3">
            <label for="update_password_password_confirmation" class="form-label fw-semibold text-secondary small">Konfirmasi Kata Sandi Baru</label>
            <input type="password" id="update_password_password_confirmation" name="password_confirmation" class="form-control rounded-3" autocomplete="new-password">
            @if($errors->updatePassword->has('password_confirmation'))
                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('password_confirmation') }}</div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="bi bi-shield-lock me-1"></i> Ubah Password
            </button>

            @if (session('status') === 'password-updated')
                <span class="text-success small fw-semibold">
                    <i class="bi bi-check-circle me-1"></i> Password berhasil diubah!
                </span>
            @endif
        </div>
    </form>
</section>