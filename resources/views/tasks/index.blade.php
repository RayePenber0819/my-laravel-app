<!-- resources/views/tasks/index.blade.php -->

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>タスク一覧</h1>

    <a href="{{ route('tasks.create') }}" class="btn btn-primary">新規タスク作成</a>

    <ul class="list-group mt-3">
        @foreach ($tasks as $task)
        <li class="list-group-item py-2 px-3">
            <div class="row align-items-center">
                <!-- 左：チェック + タイトル -->
                <div class="col d-flex align-items-center gap-2">
                    <form action="{{ route('tasks.toggle', $task->id) }}" method="POST" class="m-0">
                        @csrf
                        @method('PATCH')
                        <input type="checkbox" onChange="this.form.submit()" {{ $task->completed ? 'checked' : '' }}>
                    </form>

                    <span class="{{ $task->completed ? 'text-decoration-line-through text-muted' : '' }} mb-0">
                        {{ $task->title }}
                    </span>
                </div>

                <!-- 右：編集・削除ボタン -->
                <div class="col-auto d-flex align-items-center gap-2">
                    <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
                        <i class="bi bi-pencil"></i> 編集
                    </a>

                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('本当に削除しますか？')" class="m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1">
                            <i class="bi bi-trash"></i> 削除
                        </button>
                    </form>
                </div>
            </div>
        </li>
        @endforeach
    </ul>
</div>
@endsection
