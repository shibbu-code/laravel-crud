<!DOCTYPE html>
    <html> 
    <head> 
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>
    <body> 
        <div class="vh-100 d-flex align-items-center justify-content-center">

        <div class="card shadow-sm p-5" style=" width:100%; max-width: 450px; height:100%; max-height:600px ">
        <h3 class="card-tittle   ">Student Registration Form</h3>
        <form class="mt-3" action="/register" method="post"> 
            <label class="form-label">username</label>
            <input class="form-control mt-2" type="text" value="{{ old('username') }}" placeholder="enter your name" name="username">
            <br>
            <label class="form-label ">email</label>
            <input class="form-control mt-2" value="{{ old('email') }}" type="email" placeholder="enter your email" name="email">
            <br>
            <label class="form-label ">age</label>
            <input class="form-control mt-2" value="{{ old('age') }}" type="number" placeholder="enter your age" name="age">
            <br>
            <input class="btn btn-success form-controll" type="submit" value="Register">
        </form>
            @if ($errors->any())
    <ul>
        @foreach ($errors->all() as $err)
            <li style="color:red;">{{ $err }}</li>
        @endforeach
    </ul>   
    @endif
    </div>
    
</div>
    </body>    
    </html>