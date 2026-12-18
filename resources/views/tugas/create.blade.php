@extends('layouts.app')

@section('title', 'Tambah Tugas')

@section('content')
    <div class="card card-form">
        <div class="page-header">
            <div>
                <h1 class="page-title">Tambah Tugas Baru</h1>
                <p class="page-subtitle">Isi detail tugas yang ingin Anda kerjakan.</p>
            </div>
        </div>

        <form action="{{ route('tugas.store') }}" method="POST">
            @csrf
            @include('tugas._form')
        </form>
    </div>
@endsection
