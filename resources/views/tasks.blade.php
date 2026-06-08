<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
</head>
<body>

<h1>Task Manager</h1>

<form action="/tasks" method="POST">
    @csrf
    <input type="text" name="title" placeholder="Task Name" required>
    <button type="submit">Add Task</button>
</form>

<hr>

@foreach($tasks as $task)

<p>
    {{ $task->title }}

    @if(!$task->completed)
    <form action="/tasks/{{ $task->id }}" method="POST" style="display:inline;">
        @csrf
        @method('PUT')
        <button type="submit">Complete</button>
    </form>
    @endif

    <form action="/tasks/{{ $task->id }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit">Delete</button>
    </form>
</p>

@endforeach

</body>
</html>
