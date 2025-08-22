@extends('layouts.app')

@section('content')
    <div class="w-full max-w-lg mx-auto">
        <h1 class="text-2xl font-bold mb-4">{{ $task->title }}</h1>

        <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
            <div class="mb-4">
                <strong class="block text-gray-700 text-sm font-bold mb-2">Description:</strong>
                <p>{{ $task->description }}</p>
            </div>
            <div class="mb-4">
                <strong class="block text-gray-700 text-sm font-bold mb-2">Completed:</strong>
                <p>{{ $task->completed ? 'Yes' : 'No' }}</p>
            </div>
            <div class="flex items-center justify-between">
                <a href="{{ route('tasks.index') }}" class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                    Back to tasks
                </a>
            </div>
        </div>
    </div>
@endsection
