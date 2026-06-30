<!DOCTYPE html>
<html>
<head>
    <tittle> Hello Page </tittle>
</head>
<body>
    <h1>Hello, This is programmer</h1>
    <h3> Proud to learn Laravel <h3>
        
            <table style="border 2px">
                <tr> <th> Students </th> </tr>
           @foreach ($students as $student)
               <tr><td>{{$student}}</td></tr>
           @endforeach
            </table>
</body>
</html>