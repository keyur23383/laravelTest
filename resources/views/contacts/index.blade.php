@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">📇 Contacts</h2>
            <a href="{{ route('contacts.create') }}" class="btn btn-primary">➕ Add Contact</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form action="{{ route('contacts.contactimportXml') }}" method="POST" enctype="multipart/form-data" class="d-flex align-items-center gap-3">
                    @csrf
                    <input type="file" name="xml_file" accept=".xml" class="form-control" required>
                    <button type="submit" class="btn btn-success">📤 Import XML</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th style="width: 180px;">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($contacts as $contact)
                        <tr>
                            <td>{{ $contact->id }}</td>
                            <td>{{ $contact->name }}</td>
                            <td>{{ $contact->phone }}</td>
                            <td>
                                <form action="{{ route('contacts.destroy', ['contact_id'=>$contact->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this contact?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">🗑 Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No contacts found</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">
            {{ $contacts->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
