<!DOCTYPE html>
<html>
<head>
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>
<body>
    @if (session('message'))
            <script>
        alert("{{ session('message') }}");
    </script>
        @endif
    <h1>Hello, This is records</h1>
  
      <table class="table table-bordered border-primary">
        
            <tr class="table">
            <th>id</th> <th>name</th>    <th>email</th> <th>age</th>
            </tr>
        
          @foreach ($students as $student)
              <tr class="table">
                  <td>{{$student->id}}</td>
                  <td>{{$student->name}}</td>
                  <td>{{$student->email}}</td>
                  <td>{{$student->age}}</td>
                  <td><a href="/display/{{ $student->id}}">
                  <button class="btn btn-warning">view</button></a></td>
                  <td><form action="display/{{$student->id}}" method="post"> @csrf @method('DELETE')
                  <button class="btn btn-danger">Delete</button></form></td>
              </tr>
          @endforeach
      </table>
  
    
    
</body>
</html>