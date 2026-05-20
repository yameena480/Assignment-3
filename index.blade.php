<!DOCTYPE html>
<html>
<head>
    <title>Task List</title>

    <style>

        body{
            font-family: Arial;
            background-color: #f4f4f4;
            padding: 40px;
        }

        .container{
            width: 70%;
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

        .add-btn{
            background-color: blue;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th{
            background-color: #333;
            color: white;
            padding: 12px;
        }

        table td{
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        .edit-btn{
            background-color: green;
            color: white;
            padding: 7px 12px;
            text-decoration: none;
            border-radius: 5px;
        }

        .delete-btn{
            background-color: red;
            color: white;
            padding: 7px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .success{
            color: green;
            font-weight: bold;
        }

    </style>

</head>
<body>

<div class="container">

    <h1>To-Do List Application</h1>

    @if(session('success'))

        <p class="success">
            {{ session('success') }}
        </p>

    @endif

    <a href="/tasks/create" class="add-btn">
        Add New Task
    </a>

    <table>

        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>

        @foreach($tasks as $task)

        <tr>

            <td>{{ $task->id }}</td>

            <td>{{ $task->title }}</td>

            <td>{{ $task->description }}</td>

            <td>

                <a href="/tasks/{{ $task->id }}/edit"
                   class="edit-btn">
                    Edit
                </a>

                <br><br>

                <form action="/tasks/{{ $task->id }}"
                      method="POST">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="delete-btn">
                        Delete
                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </table>

</div>

</body>
</html>