@extends('layouts.app')

@section('title', 'All Notes')

@section('content')
    <h2>My Notes</h2>

    <a href="{{ route('notes.create') }}" class="button">➕ Add New Note</a>

    @if($notes->count() > 0)
        @foreach($notes as $note)
            <div class="note">
                <h3>{{ $note->title }}</h3>
                <p>{{ Str::limit($note->content, 100) }}</p>

                <a href="{{ route('notes.show', $note->id) }}" class="button">👁️ View</a>
                <a href="{{ route('notes.edit', $note->id) }}" class="button">✏️ Edit</a>
                <form action="{{ route('notes.destroy', $note->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">🗑️ Delete</button>
                </form>
            </div>
        @endforeach
    @else
        <p>No notes yet. Start by adding one!</p>
    @endif
@endsection
