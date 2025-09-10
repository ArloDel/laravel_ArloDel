<!-- resources/views/rumahsakit/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Rumah Sakit</h3>
    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalAdd">+ Tambah</button>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th><th>Nama</th><th>Alamat</th><th>Email</th><th>Telepon</th><th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $d)
        <tr id="rs{{ $d->id }}">
            <td>{{ $d->id }}</td>
            <td>{{ $d->nama }}</td>
            <td>{{ $d->alamat }}</td>
            <td>{{ $d->email }}</td>
            <td>{{ $d->telepon }}</td>
            <td>
                <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $d->id }}">Hapus</button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Modal Tambah -->
<div class="modal fade" id="modalAdd" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('rumahsakit.store') }}" class="modal-content">
        @csrf
        <div class="modal-header"><h5 class="modal-title">Tambah Rumah Sakit</h5></div>
        <div class="modal-body">
            <div class="mb-2"><label>Nama</label><input type="text" name="nama" class="form-control" required></div>
            <div class="mb-2"><label>Alamat</label><input type="text" name="alamat" class="form-control" required></div>
            <div class="mb-2"><label>Email</label><input type="email" name="email" class="form-control" required></div>
            <div class="mb-2"><label>Telepon</label><input type="text" name="telepon" class="form-control" required></div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
  </div>
</div>

<script>
$('.delete-btn').click(function(){
    let id = $(this).data('id');
    if(confirm("Hapus data rumah sakit ini?")){
        $.ajax({
            url: '/rumahsakit/'+id,
            type: 'DELETE',
            data: {_token:"{{ csrf_token() }}"},
            success: function(){
                $('#rs'+id).remove();
            }
        });
    }
});
</script>
@endsection
