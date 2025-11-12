<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Add Data</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
  <h2>Add teacher,student and book</h2>


 <form action="{{url('store')}}" method="post">
  @csrf
 
  <div class="form-group">
    <select name="teacher_id" class="form-group">
     <option value="">--Select Teacher--</option>
     @foreach ($teachers as $teacher)
      <option value="{{$teacher->id}}">{{$teacher->name}}</option>
     @endforeach

     <label for="mt-2">Or add new teacher</label>
     <input type="text" name="teacher_name" class="form-control" placeholder="Name">
    </select>
  </div>
 
  <div class="form-group">
    <select name="student_id" class="form-group">
     <option value="">--Select Student--</option>
     @foreach ($students as $student)
      <option value="{{$student->id}}">{{$student->name}}</option>
     @endforeach

     <label for="mt-2">Or add new student</label>
     <input type="text" name="student_name" class="form-control" placeholder="Name">
    </select>
  </div>
 
  <div class="form-group">
    <select name="book_id" class="form-group">
     <option value="">--Select Book--</option>
     @foreach ($books as $book)
      <option value="{{$book->id}}">{{$book->name}}</option>
     @endforeach

     <label for="mt-2">Or add new book</label>
     <input type="text" name="book_name" class="form-control" placeholder="Name">
    </select>
  </div>

  <button style="border: 1px solid black" type="submit" class="btn btn-primary">Add</button>

</form>
<br><br>

<a href="/" class="btn btn-info">View Data</a>

</div>
</body>
</html>