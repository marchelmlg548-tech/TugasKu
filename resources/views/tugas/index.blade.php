@extends('layouts.app')

@section('title', 'Daftar Tugas')

@section('content')
    @php
        $isAdmin = strtolower((string) auth()->user()->role) === 'admin';
    @endphp

    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $isAdmin ? 'Semua Tugas' : 'Tugas Saya' }}</h1>
            <p class="page-subtitle">Pantau progres, prioritas, dan tenggat waktu setiap tugas.</p>
        </div>

        <a href="{{ route('tugas.create') }}" class="btn btn-primary">+ Tambah Tugas</a>
    </div>

    <section class="summary-grid" aria-label="Ringkasan tugas">
        <div class="summary-card">
            <span class="summary-label">Total Tugas</span>
            <span class="summary-value">{{ $total }}</span>
        </div>
        <div class="summary-card summary-card--amber">
            <span class="summary-label">Belum Selesai</span>
            <span class="summary-value">{{ $belum }}</span>
        </div>
        <div class="summary-card summary-card--success">
            <span class="summary-label">Selesai</span>
            <span class="summary-value">{{ $selesai }}</span>
        </div>
    </section>

    <div class="card">
        <div class="toolbar">
            <div class="filter-group" role="navigation" aria-label="Filter status tugas">
                <a href="{{ route('tugas.index') }}"
                   class="filter-tab {{ !in_array($status, ['belum', 'selesai'], true) ? 'active' : '' }}"
                   @if(!in_array($status, ['belum', 'selesai'], true)) aria-current="page" @endif>
                    Semua
                </a>
                <a href="{{ route('tugas.index', ['status' => 'belum']) }}"
                   class="filter-tab {{ $status === 'belum' ? 'active' : '' }}"
                   @if($status === 'belum') aria-current="page" @endif>
                    Belum Selesai
                </a>
                <a href="{{ route('tugas.index', ['status' => 'selesai']) }}"
                   class="filter-tab {{ $status === 'selesai' ? 'active' : '' }}"
                   @if($status === 'selesai') aria-current="page" @endif>
                    Selesai
                </a>
            </div>
        </div>

        @if($tasks->isEmpty())
            <div class="empty-state">
                <p>Belum ada tugas.</p>
                <a href="{{ route('tugas.create') }}" class="btn btn-outline">+ Tambah Tugas</a>
            </div>
        @else
            <div tabindex="0" role="region" aria-label="Tabel daftar tugas" class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Judul</th>
                            <th scope="col">Prioritas</th>
                            <th scope="col">Tenggat</th>
                            <th scope="col">Status</th>
                            @if($isAdmin)
                                <th scope="col">Pemilik</th>
                            @endif
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tasks as $task)
                            @php
                                $prioritas = strtolower((string) $task->prioritas);
                                $isOverdue = $task->tenggat && $task->tenggat->lt(today()) && ! $task->selesai;
                            @endphp
                            <tr>
                                <td>
                                    <span class="task-title {{ $task->selesai ? 'task-done' : '' }}">
                                        {{ $task->judul }}
                                    </span>
                                    @if($task->deskripsi)
                                        <p class="task-desc">{{ $task->deskripsi }}</p>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-prioritas-{{ in_array($prioritas, ['rendah', 'sedang', 'tinggi'], true) ? $prioritas : 'sedang' }}">
                                        {{ ucfirst($prioritas) }}
                                    </span>
                                </td>
                                <td>
                                    @if($task->tenggat)
                                        <span class="{{ $isOverdue ? 'due-overdue' : '' }}">
                                            {{ $task->tenggat->format('d M Y') }}
                                        </span>
                                    @else
                                        <span>-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $task->selesai ? 'badge-status-selesai' : 'badge-status-belum' }}">
                                        {{ $task->selesai ? 'Selesai' : 'Belum' }}
                                    </span>
                                </td>
                                @if($isAdmin)
                                    <td>{{ $task->user?->name ?? '-' }}</td>
                                @endif
                                <td>
                                    <div class="action-group">
                                        <form action="{{ route('tugas.selesai', $task) }}" method="POST" class="inline-form">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $task->selesai ? 'btn-amber-soft' : 'btn-success-soft' }}">
                                                {{ $task->selesai ? 'Batal' : 'Selesai' }}
                                            </button>
                                        </form>

                                        <a href="{{ route('tugas.edit', $task) }}" class="btn btn-outline btn-sm">Edit</a>

                                        <form action="{{ route('tugas.destroy', $task) }}"
                                              method="POST"
                                              class="inline-form"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger-soft btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($tasks->hasPages())
                <div class="pagination-wrapper">
                    {{ $tasks->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
