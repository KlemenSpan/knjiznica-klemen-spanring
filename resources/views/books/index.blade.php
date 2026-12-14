@extends('layouts.app')
@section('title', 'Knjige')
@section('content')
<h1>Knjige</h1>
<p><a href="{{ route('books.create') }}" role="button">Nova knjiga</a></p>
<div class="overflow-auto">
    <table>
        <thead><tr><th>Naslov</th><th>Avtor</th><th>Jezik</th><th>Strani</th><th>Izvodi</th><th>Na voljo</th><th>Dejanja</th></tr></thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <th scope="row"><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></th>
                    <td>{{ $book->author ? $book->author->first_name . ' ' . $book->author->last_name : '—' }}</td>
                    <td>{{ ['sl' => 'slovenščina', 'hr' => 'hrvaščina', 'en' => 'angleščina', 'de' => 'nemščina', 'it' => 'italijanščina'][$book->language] ?? $book->language }}</td>
                    <td>{{ $book->pages }}</td>
                    <td>{{ $book->copies }}</td>
                    <td>{{ $book->is_available ? 'Da' : 'Ne' }}</td>
                    <td><a href="{{ route('books.edit', $book) }}">Uredi</a></td>
                </tr>
            @empty
                <tr><td colspan="7">Knjig še ni.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
