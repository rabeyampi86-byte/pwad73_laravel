<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$title}}</title>
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
    <!-- <title><?php //echo $title; ?></title> -->
</head>
<body>
    <main class="student-page">
        @if(session('success'))
            <p class="success-message" role="status">{{ session('success') }}</p>
        @endif

        <header class="page-header">
            <div>
                <p class="eyebrow">Records</p>
                <h1>Student List</h1>
            </div>
            <a class="create-link" href="{{ route('students.create') }}">+ New Student</a>
        </header>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Gender</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td class="student-name">{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->gender }}</td>
                            <td>
                                <a href="{{route('students.edit', $student->id)}}">Edit |</a>
                                <form action="{{route('students.delete', $student->id)}}" method="POST">
                                    @csrf
                                    <button type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>