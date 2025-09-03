<!-- resources/views/tasks/create.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>新規タスク作成</h1>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="title">タイトル</label>
            <input type="text" name="title" class="form-control">
        </div>

        <div class="mb-3">
            <label for="description">詳細</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">保存</button>
    </form>
</div>
@endsection
