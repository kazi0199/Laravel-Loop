<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Nested Loop</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
  <h2 class="mt-4">Teacher, Student and Book</h2>
  <a href="/create" style="border: 1px solid black" class="btn btn-primary">Add Data</a>
</div>
<br>

<table class="table table-bordered table-striped">
      <thead style="background-color: aquamarine">
        <tr>
          <th>Teacher</th>
          <th>Student</th>
          <th>Book</th>
        </tr>
      </thead>
      <tbody>

        @foreach ($teachers as $teacher)
        @foreach ($teacher->students as $student)
          <tr>

            @if ($loop->first)
            <td rowspan="{{count($teacher->students)}}">
              {{$teacher->name}}
            </td>
            @endif

            <td>{{$student->name}}</td>

            <td class="mb-0">
              @foreach ($student->books as $book)
              <li>{{$book->name}}</li>
              @endforeach
            </td>

          </tr>
        @endforeach       
        @endforeach

      </tbody>
    </table>





</body>
</html>  