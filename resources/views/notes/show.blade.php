@extends('layouts.app')

@section('title', 'View Note')

@section('content')
    <h2>{{ $note->title }}</h2>

    <div class="note">
        <p>{{ $note->content }}</p>
    </div>

    <a href="{{ route('notes.edit', $note->id) }}" class="button">✏️ Edit</a>
    <a href="{{ route('notes.create') }}" class="button">➕ Add New</a>
    <form action="{{ route('notes.destroy', $note->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit">🗑️ Delete</button>
    </form>
@endsection
