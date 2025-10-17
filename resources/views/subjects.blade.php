<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
     <table>
        <thead>
            
            <th>id</th>
            <th>title</th>
            <th>created_at</th>
            <th>updated_at</th>
        </thead>
        <tbody>
          @foreach ($model as $item)
              <tr>
                  <td>{{ $item->id }}</td>
                  <td>{{ $item->title }}</td>
                  <td>{{ $item->created_at }}</td>
                  <td>{{ $item->updated_at }}</td>
              </tr>
          @endforeach
         </tbody>
    </table>
    
</body>
</html>
