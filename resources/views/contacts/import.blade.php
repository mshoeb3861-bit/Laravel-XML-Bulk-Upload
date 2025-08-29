@extends('layouts.app')

@section('content')
    <h2>Import Contacts from XML</h2>

    @if(session('status'))
        <p style="color: green;">{{ session('status') }}</p>
    @endif

    <form action="{{ route('contacts.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label for="xml_file">Choose XML File:</label>
        <input type="file" name="xml_file" required>
        <button type="submit">Upload</button>
    </form>
@endsection
