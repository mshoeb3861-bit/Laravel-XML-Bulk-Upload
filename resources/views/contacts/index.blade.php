<!-- resources/views/contacts/index.blade.php -->
@extends('layouts.app')

@section('content')

{{-- Upload XML Button --}}
    <a href="{{ route('contacts.import.form') }}"><button class="btn btn-primary mb-3" >
        Upload XML
    </button>
	</a>
<h2>All Contacts</h2>
<a href="{{ route('contacts.create') }}"><button class="btn btn-primary mb-3" >
        New Form
    </button></a>

<table>
  <tr>
    <th>Name</th><th>Email</th><th>Phone</th><th>Actions</th>
  </tr>
  @foreach($contacts as $c)
  <tr>
    <td><a href="{{ route('contacts.show', $c) }}">{{ $c->first_name }} {{ $c->last_name }}</a></td>
    <td>{{ $c->email }}</td>
    <td>{{ $c->phone }}</td>
    <td>
      <a href="{{ route('contacts.edit', $c) }}">Edit</a>
      <form method="POST" action="{{ route('contacts.destroy', $c) }}" style="display:inline">
        @csrf @method('DELETE')
        <button type="submit">Delete</button>
      </form>
    </td>
  </tr>
  @endforeach
</table>
@endsection