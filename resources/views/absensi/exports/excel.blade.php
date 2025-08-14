<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama</th>
            <th>NIP</th>
            <th>Jabatan</th>
            <th>Waktu Masuk</th>
            <th>Waktu Keluar</th>
            <th>Status</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($absensiAll as $index => $absensi)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $absensi->tanggal->format('d-m-Y') }}</td>
            <td>{{ $absensi->user->name }}</td>
            <td>{{ $absensi->user->nip }}</td>
            <td>{{ $absensi->user->jabatan ?? '-' }}</td>
            <td>{{ $absensi->waktu_masuk ? $absensi->waktu_masuk->format('H:i:s') : '-' }}</td>
            <td>{{ $absensi->waktu_keluar ? $absensi->waktu_keluar->format('H:i:s') : '-' }}</td>
            <td>{{ ucfirst($absensi->status) }}</td>
            <td>{{ $absensi->keterangan ?? '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
