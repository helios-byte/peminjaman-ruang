@foreach($history as $peminjaman)
<tr class="text-center">
    <td>{{ $loop->iteration }}</td>
    <td>{{ $peminjaman->user->name ?? '-' }}</td>
    <td>{{ $peminjaman->ruang->nama_ruang ?? '-' }}</td>
    <td>{{ $peminjaman->tanggal }}</td>
    <td>{{ \Carbon\Carbon::parse($peminjaman->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($peminjaman->jam_selesai)->format('H:i') }}</td>
    <td>{{ $peminjaman->keperluan }}</td>
    <td><span class="badge bg-{{ $peminjaman->status == 'disetujui' ? 'success' : 'danger' }}">{{ ucfirst($peminjaman->status) }}</span></td>
    <td>{{ $peminjaman->processedBy->name ?? '-' }}</td>
    <td>{{ $peminjaman->updated_at->format('d/m/Y H:i') }}</td>
</tr>
@endforeach
