@extends('admin._layout')
@section('title', 'Kelola User')

@section('admin-content')
<h1 class="h3 fw-bold mb-3">Kelola User</h1>

<div class="table-responsive">
    <table class="table table-sm align-middle bg-white rounded shadow-sm">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $u)
            <tr>
                <td class="small">{{ $u['id'] }}</td>
                <td>{{ $u['name'] }}</td>
                <td class="small">{{ $u['email'] }}</td>
                <td><span class="badge bg-secondary">{{ $u['role'] }}</span></td>
                <td>
                    @if($u['is_active'])
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-danger">Nonaktif</span>
                    @endif
                </td>
                <td>
                    <form method="post" action="{{ route('admin.users.toggle', $u['id']) }}" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-outline-secondary">Toggle</button>
                    </form>
                    <form method="post" action="{{ route('admin.users.delete', $u['id']) }}" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-3">Belum ada user.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection