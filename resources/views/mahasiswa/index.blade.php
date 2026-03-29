<h2> Nama: Faizza Kussetyo Utomo </h2>
<h2> NIM: 255150400111028 </h2>

<h1> Masukkan Data Mahasiswa </h1>
<form action="/mahasiswa" method="POST">
    @csrf

    <div style="margin-bottom:10px;">
        <input type="text" name="nama" placeholder="Nama">
    </div>

    <div style="margin-bottom:10px;">
        <input type="text" name="nim" placeholder="NIM">
    </div>

    <div style="margin-bottom:10px;">
        <input type="text" name="jurusan" placeholder="Jurusan">
    </div>

    <div style="margin-bottom:10px;">
        <button type="submit">Tambah</button>
    </div>
</form>

<hr>

<table border="1">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Jurusan</th>
    </tr>

    @foreach($data as $index => $d)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $d->nama }}</td>
        <td>{{ $d->nim }}</td>
        <td>{{ $d->jurusan }}</td>
    </tr>
    @endforeach
</table>