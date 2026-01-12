@extends('layout')

@section('content')
<form action="{{ route('store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control">
    </div>

    <div class="mb-3">
        <label>Content</label>
        <textarea name="content" class="form-control" rows="5"></textarea>
    </div>

    <button class="btn btn-success">Create</button>
    <a href="{{ route('index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
