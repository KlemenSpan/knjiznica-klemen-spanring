@extends('layouts.app')
@section('title', 'Avtorji')
@section('content')
<h1>Avtorji</h1>
<p><a href="{{ route('authors.create') }}" role="button">Nov avtor</a></p>
<div class="overflow-auto">
    <table>
        <thead><tr><th>Avtor</th><th>Leto rojstva</th><th>Število knjig</th><th>Aktiven</th><th>Dejanja</th></tr></thead>
        <tbody>
            @forelse ($authors as $author)
                <tr>
                    <th scope="row"><a href="{{ route('authors.show', $author) }}">{{ $author->first_name }} {{ $author->last_name }}</a></th>
                    <td>{{ $author->birth_year ?? '—' }}</td>
                    <td>{{ $author->books_count }}</td>
                    <td>{{ $author->is_active ? 'Da' : 'Ne' }}</td>
                    <td><a href="{{ route('authors.edit', $author) }}">Uredi</a></td>
                </tr>
            @empty
                <tr><td colspan="5">Avtorjev še ni.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
