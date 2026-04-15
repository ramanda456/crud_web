<h1>Edit Mahasiswa</h1>

<form action="/mahasiswa/{{ $data->id }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nama" value="{{ $data->nama }}"><br><br>
    <input type="text" name="nim" value="{{ $data->nim }}"><br><br>
    <input type="text" name="jurusan" value="{{ $data->jurusan }}"><br><br>

    <button type="submit">Update</button>
</form>

<a href="/mahasiswa">Kembali</a>