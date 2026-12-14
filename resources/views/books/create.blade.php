@extends('layouts.app')
@section('title', 'Nova knjiga')
@section('content')
<h1>Nova knjiga</h1>
<form action="{{ route('books.store') }}" method="POST">
    @csrf
    @include('books._form')
</form>
@endsection
