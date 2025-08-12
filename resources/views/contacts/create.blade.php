@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Add Contact</h2>
        <form action="{{ route('contacts.store') }}" method="POST">
            @csrf
            <label>Name</label>
            <input type="text" name="name" required>
            <label>Phone</label>
            <input type="text" name="phone">
            <button type="submit">Save</button>
        </form>
    </div>
@endsection
