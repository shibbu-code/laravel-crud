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
     <div class="vh-100 d-flex flex-column align-items-center justify-content-center text-bg-primary">
        <h3>Hello, {{$student->name}}</h3>
        <br>
        <h4>Registered with : {{$student->email}}</h4>
        <h4> Age is : {{ $student->age }}</h4>
        <a href="{{url()->current()}}/edit_form">
        <button class="btn btn-outline-warning">Edit</button></a>
     </div>
    </body>    
    </html>