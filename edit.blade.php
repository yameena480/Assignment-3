<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>

    <style>

        body{
            font-family: Arial;
            background-color: #f4f4f4;
            padding: 40px;
        }

        .container{
            width: 50%;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px gray;
        }

        h1{
            text-align: center;
            color: #333;
        }

        input, textarea{
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button{
            background-color: green;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .error{
            color: red;
        }

    </style>

</head>
<body>

<div class="container">

    <h1>Edit Task</h1>

    @if ($errors->any())

        <div class="error">

            <ul>

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form action="/tasks/{{ $task->id }}" method="POST">

        @csrf
        @method('PUT')

        <label>Title</label>

        <input type="text"
               name="title"
               value="{{ $task->title }}">

        <br><br>

        <label>Description</label>

        <textarea name="description">{{ $task->description }}</textarea>

        <br><br>

        <button type="submit">
            Update Task
        </button>

    </form>

</div>

</body>
</html>