<section>
    <header class="mb-3">
        <h5 class="fw-bold text-danger">Hapus Akun</h5>
        <p class="text-muted small">Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen.</p>
        <link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
    </header>

    <button type="button" class="btn btn-outline-danger rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#confirmUserDeletionModal">
        <i class="bi bi-trash me-1"></i> Hapus Akun Ini
    </button>

    <div class="modal fade" id="confirmUserDeletionModal" tabindex="-1" aria-labelledby="confirmUserDeletionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <form method="post" action="{{ route('profile.destroy') }}" class="p-3">
                    @csrf
                    @method('delete')

                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold text-dark" id="confirmUserDeletionModalLabel">Apakah Anda yakin ingin menghapus akun?</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <p class="text-muted small">
                            Setelah akun Anda dihapus, semua data akan hilang secara permanen. Silakan masukkan kata sandi Anda untuk mengonfirmasi.
                        </p>

                        <div class="mt-3">
                            <label for="password" class="form-label fw-semibold text-secondary small">Password Konfirmasi</label>
                            <input type="password" id="password" name="password" class="form-control rounded-3" placeholder="Masukkan Password Anda">
                            @if($errors->userDeletion->has('password'))
                                <div class="text-danger small mt-1">{{ $errors->userDeletion->first('password') }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="modal-footer border-0 d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger rounded-pill px-4">Hapus Permanen</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>