@extends('layouts.app')

@section('title', 'Edit Note')

@section('content')
    <h2>Edit Note</h2>

    <form action="{{ route('notes.update', $note->id) }}" method="POST">
        @csrf
        <label>Title:</label>
        <input type="text" name="title" value="{{ $note->title }}" required>

        <label>Content:</label>
        <textarea name="content" rows="5" required>{{ $note->content }}</textarea>

        <button type="submit">Update Note</button>
    </form>
@endsection
