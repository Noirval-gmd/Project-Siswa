@extends('layout')
@section('content')
    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf
        @include('siswa._form')
    </form>
@endsection
