@extends('layouts.app')
@section('title', 'Nov avtor')
@section('content')
<h1>Nov avtor</h1>
<form action="{{ route('authors.store') }}" method="POST">
    @csrf
    @include('authors._form')
</form>
@endsection
