@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('content')
    <div class="card card-form">
        <div class="page-header">
            <div>
                <h1 class="page-title">Edit Tugas</h1>
                <p class="page-subtitle">Perbarui informasi tugas sesuai kebutuhan Anda.</p>
            </div>
        </div>

        <form action="{{ route('tugas.update', $task) }}" method="POST">
            @csrf
            @method('PUT')
            @include('tugas._form', ['task' => $task])
        </form>
    </div>
@endsection
