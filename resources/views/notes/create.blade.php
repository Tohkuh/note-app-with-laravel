@extends('layouts.app')

@section('title', 'Add Note')

@section('content')
    <h2>Add a New Note</h2>

    <form action="{{ route('notes.store') }}" method="POST">
        @csrf
        <label>Title:</label>
        <input type="text" name="title" placeholder="Enter note title" required>

        <label>Content:</label>
        <textarea name="content" rows="5" placeholder="Write your note here..." required></textarea>

        <button type="submit">Add Note</button>
    </form>
@endsection
