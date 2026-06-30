<!DOCTYPE html>
<html>
<head>
    <tittle> Hello Page </tittle>
</head>
<body>
    <h1>Hello, This is form</h1>
  @if ($errors->any())
      <ul>
          @foreach ($errors->all() as $err)
              <li>{{ $err }} </li>
          @endforeach
      </ul>
  @endif
    <form action="/submit" method="get">
       
        <label>username</label>
        <input type="text" name="username" placeholder="enter name">
        <br>
        <label>email</label>
        <input type="email" name="email" placeholder="enter emial">
        <br>
        <label>age</label>
        <input type="number" name="age" placeholder="enter age">
        <br>
        <input type="submit">
    </form>
    
</body>
</html>