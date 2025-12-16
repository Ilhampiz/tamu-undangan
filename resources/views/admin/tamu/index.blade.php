@extends('layouts.admin')

@section('content')

<h4>Daftar Tamu</h4>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif



<table class="table table-bordered mt-3">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($tamus as $tamu)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $tamu->nama }}</td>
            <td>{{ $tamu->alamat }}</td>
            <td>{{ $tamu->status_hadir }}</td>
            <td>
                <a href="{{ route('admin.tamu.edit', $tamu->id) }}" class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('admin.tamu.destroy', $tamu->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger"
                        onclick="return confirm('Hapus data?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
