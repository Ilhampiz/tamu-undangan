@extends('layouts.guest-public')


@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h4 class="text-center mb-4">Buku Tamu Undangan</h4>

                @if(session('success'))
                    <div class="alert alert-success text-center">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="/kirim">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama Anda" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap" required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Konfirmasi Kehadiran</label>
                        <select name="status_hadir" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <option value="Hadir">Hadir</option>
                            <option value="Tidak Hadir">Tidak Hadir</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Kirim Konfirmasi
                    </button>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection
