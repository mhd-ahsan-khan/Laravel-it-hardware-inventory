{{-- resources/views/product_types/index.blade.php --}}
@extends('layouts.app')

@section('content')
<h1>Product Types</h1>
<a href="{{ route('customers.index') }}"><button type="button">← Back</button></a>
@if(session('success')) <article class="success">{{ session('success') }}</article> @endif

<form method="POST" action="{{ route('product_types.store') }}" class="grid">
  @csrf
  <label>Name <input type="text" name="name" required></label>
  <div style="align-self:end"><button type="submit">Add</button></div>
</form>

<table>
  <thead><tr><th>#</th><th>Name</th><th></th></tr></thead>
  <tbody>
    @foreach($types as $t)
      <tr>
        <td>{{ $t->id }}</td>
        <td>{{ $t->name }}</td>

<td>
  @if($t->is_active)
    <form method="POST" action="{{ route('product_types.archive',$t) }}" onsubmit="return confirm('Hide this type?')">
      @csrf @method('PATCH')
      <button type="submit" class="contrast">Archive</button>
    </form>
  @else
    <form method="POST" action="{{ route('product_types.restore',$t) }}">
      @csrf @method('PATCH')
      <button type="submit">Restore</button>
    </form>
  @endif

        </td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
