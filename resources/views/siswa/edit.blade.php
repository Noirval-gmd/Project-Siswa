@extends('layout')
@section('content')
    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
        @csrf @method('PUT')
        @include('siswa._form')
    </form>
@endsection
