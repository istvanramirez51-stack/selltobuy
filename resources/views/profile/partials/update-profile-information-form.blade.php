<section>
    <header class="mb-3">
        <h5 class="fw-bold text-dark">Informasi Profil</h5>
        <p class="text-muted small">Perbarui informasi profil dan alamat email akun Anda.</p>
        <link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-3">
        @csrf
        @method('patch')

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold text-secondary small">Nama Lengkap</label>
            <input type="text" id="name" name="name" class="form-control rounded-3" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @if($errors->updateProfileInformation->has('name'))
                <div class="text-danger small mt-1">{{ $errors->updateProfileInformation->first('name') }}</div>
            @endif
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold text-secondary small">Alamat Email</label>
            <input type="email" id="email" name="email" class="form-control rounded-3" value="{{ old('email', $user->email) }}" required autocomplete="username">
            @if($errors->updateProfileInformation->has('email'))
                <div class="text-danger small mt-1">{{ $errors->updateProfileInformation->first('email') }}</div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <span class="text-success small fw-semibold">
                    <i class="bi bi-check-circle me-1"></i> Berhasil disimpan!
                </span>
            @endif
        </div>
    </form>
</section>