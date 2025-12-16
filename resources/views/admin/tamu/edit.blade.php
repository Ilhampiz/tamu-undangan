@extends('layouts.admin')

@section('content')
<h4>Edit Data Tamu</h4>

<form method="POST" action="{{ route('admin.tamu.update', $tamu->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control"
               value="{{ $tamu->nama }}" required>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" required>{{ $tamu->alamat }}</textarea>
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status_hadir" class="form-select">
            <option value="Hadir" {{ $tamu->status_hadir=='Hadir'?'selected':'' }}>Hadir</option>
            <option value="Tidak Hadir" {{ $tamu->status_hadir=='Tidak Hadir'?'selected':'' }}>Tidak Hadir</option>
        </select>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.tamu.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
