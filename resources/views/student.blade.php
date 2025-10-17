<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Student List</title>
    <link rel="stylesheet" href="asset/style.css">
       
    
</head>
<body>
    <div class="table-container">
        <div class="table-title">Student List</div>
        <table>
            <thead>
                <tr>
                    <th>id</th>
                    <th>Firstname</th>
                    <th>Lastname</th>
                    <th>Groupid</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($model as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->first_name }}</td>
                    <td>{{ $item->last_name }}</td>
                    <td>{{ $item->group->name }}</td>
                    <td>{{ $item->created_at }}</td>
                    <td>{{ $item->updated_at }}</td>
                </tr>
                @endforeach
                @if($model->isEmpty())
                <tr>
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
          <td colspan="5" style="text-align:center; color:#888;">No students found.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</body>
</html>
