@extends('layouts.app')
@section('title', 'Uredi knjigo')
@section('content')
<h1>Uredi knjigo</h1>
<form action="{{ route('books.update', $book) }}" method="POST">
    @csrf
    @method('PUT')
    @include('books._form')
</form>
@endsection
