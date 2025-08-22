@extends('layouts.app')

@section('content')
    <div class="w-full max-w-lg mx-auto">
        <h1 class="text-2xl font-bold mb-4">Edit Task</h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
            @csrf
            @method('PUT')
            @include('tasks._form')
        </form>
    </div>
@endsection
