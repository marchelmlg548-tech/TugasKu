@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Kelola Pengguna</h1>
            <p class="page-subtitle">Daftar pengguna terdaftar beserta jumlah tugas masing-masing.</p>
        </div>
    </div>

    <div class="card">
        @if($users->isEmpty())
            <div class="empty-state">
                <p>Belum ada pengguna terdaftar.</p>
            </div>
        @else
            <div tabindex="0" role="region" aria-label="Tabel daftar pengguna" class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Nama</th>
                            <th scope="col">Email</th>
                            <th scope="col">Role</th>
                            <th scope="col">Jumlah Tugas</th>
                            <th scope="col">Tanggal Daftar</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            @php
                                $roleLower = strtolower((string) $user->role);
                            @endphp
                            <tr>
                                <td><strong>{{ $user->name }}</strong></td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge {{ $roleLower === 'admin' ? 'badge-role-admin' : 'badge-role-user' }}">
                                        {{ ucfirst($roleLower) }}
                                    </span>
                                </td>
                                <td>{{ $user->tasks_count }}</td>
                                <td>{{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</td>
                                <td>
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.pengguna.destroy', $user) }}"
                                              method="POST"
                                              class="inline-form"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini beserta seluruh tugasnya?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger-soft btn-sm">Hapus</button>
                                        </form>
                                    @else
                                        <span class="badge badge-role-user">Akun Anda</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="pagination-wrapper">
                    {{ $users->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
