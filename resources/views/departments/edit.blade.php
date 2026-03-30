@extends('layouts.app')

@section('content')
<h2>Edit Department</h2>
<form action="{{ route('departments.update', $department->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ $department->name }}" required>
    </div>
    <div class="mb-3">
        <label>Code</label>
        <input type="text" name="code" class="form-control" value="{{ $department->code }}" required>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
</form>
@endsection
