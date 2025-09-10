<!-- resources/views/pasien/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Pasien</h3>
    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalAdd">+ Tambah</button>
</div>

<div class="mb-3">
    <label>Filter Rumah Sakit:</label>
    <select id="filter-rs" class="form-select w-auto d-inline-block">
        <option value="">-- Semua --</option>
        @foreach($rumahSakit as $rs)
            <option value="{{ $rs->id }}">{{ $rs->nama }}</option>
        @endforeach
    </select>
</div>

<div id="pasien-table">
    @include('pasien.table',['data'=>$data])
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalAdd" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('pasien.store') }}" class="modal-content">
        @csrf
        <div class="modal-header"><h5 class="modal-title">Tambah Pasien</h5></div>
        <div class="modal-body">
            <div class="mb-2"><label>Nama</label><input type="text" name="nama" class="form-control" required></div>
            <div class="mb-2"><label>Alamat</label><input type="text" name="alamat" class="form-control" required></div>
            <div class="mb-2"><label>Telepon</label><input type="text" name="telepon" class="form-control" required></div>
            <div class="mb-2">
                <label>Rumah Sakit</label>
                <select name="rumah_sakit_id" class="form-select" required>
                    @foreach($rumahSakit as $rs)
                        <option value="{{ $rs->id }}">{{ $rs->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
  </div>
</div>

<script>
$('#filter-rs').change(function(){
    let id = $(this).val();
    $.get("{{ route('pasien.index') }}",{rumah_sakit_id:id}, function(data){
        $('#pasien-table').html(data);
    });
});
</script>
@endsection
