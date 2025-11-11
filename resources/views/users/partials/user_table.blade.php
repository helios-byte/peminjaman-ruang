@forelse ($users as $user)
<tr class="text-center">
    <td>{{ $loop->iteration }}</td>
    <td>{{ $user->name }}</td>
    <td>{{ $user->email }}</td>
    <td>{{ ucfirst($user->role) }}</td>
    <td>
        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning">
            <i class="bi bi-pencil-square"></i>
        </a>
        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus user ini?')">
                <i class="bi bi-trash"></i>
            </button>
        </form>
    </td>
</tr>
@empty
<tr>
    <td colspan="5" class="text-center text-muted">Tidak ada data ditemukan.</td>
</tr>
@endforelse
