<!-- resources/views/pasien/table.blade.php -->
<table class="table table-bordered">
    <tr><th>ID</th><th>Nama</th><th>Alamat</th><th>Telepon</th><th>Rumah Sakit</th><th>Aksi</th></tr>
    @foreach($data as $d)
    <tr id="pasien{{ $d->id }}">
        <td>{{ $d->id }}</td><td>{{ $d->nama }}</td><td>{{ $d->alamat }}</td><td>{{ $d->telepon }}</td><td>{{ $d->rumahSakit->nama }}</td>
        <td><button class="btn btn-danger btn-sm delete-pasien" data-id="{{ $d->id }}">Hapus</button></td>
    </tr>
    @endforeach
</table>
<script>
$('.delete-pasien').click(function(){
    let id = $(this).data('id');
    if(confirm("Hapus pasien?")){
        $.ajax({
            url: '/pasien/'+id,
            type: 'DELETE',
            data: {_token:"{{ csrf_token() }}"},
            success: function(){
                $('#pasien'+id).remove();
            }
        });
    }
});
</script>
