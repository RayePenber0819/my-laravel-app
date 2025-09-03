@extends('layouts.app')

@section('content')
<div class="container">
    <h1>タスク編集</h1>

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title">タイトル</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $task->title) }}">
        </div>

        <div class="mb-3">
            <label for="description">詳細</label>
            <textarea name="description" class="form-control">{{ old('description', $task->description) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">更新</button>
    </form>
</div>
@endsection
