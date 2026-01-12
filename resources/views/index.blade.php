@extends('layout')

@section('content')
<h1>All Posts</h1>

<a href="{{ route('create') }}" class="btn btn-primary mb-3">
    + Create New Post
</a>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($posts->count())
    @foreach ($posts as $post)
        <div class="card mb-3">
            <div class="card-body">
                <h3>{{ $post->title }}</h3>
                <p>{{ $post->content }}</p>

                {{-- View --}}
                <a href="{{ route('show', $post->id) }}" class="btn btn-secondary">
                    View
                </a>

                {{-- Edit --}}
                <a href="{{ route('edit', $post->id) }}" class="btn btn-warning">
                    Edit
                </a>

                {{-- Delete --}}
               <form action="{{ route('destroy', $post) }}"  method="POST" style="display:inline">
                     @csrf
                     @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('ยืนยันการลบโพสต์นี้?')">
                        Delete
                        </button>
                </form>
            </div>
        </div>
    @endforeach
@else
    <div class="alert alert-info">
        ยังไม่มีโพสต์ในระบบ
    </div>
@endif

@endsection
