<!-- resources/views/contacts/create.blade.php -->
@extends('layouts.app')

@section('content')
<h2>Create Contact</h2>
<form method="POST" action="{{ route('contacts.store') }}">
  @csrf
  <input name="first_name" placeholder="First Name">
  <input name="last_name" placeholder="Last Name">
  <input name="email" placeholder="Email">
  <button type="submit">Save</button>
</form>

@endsection