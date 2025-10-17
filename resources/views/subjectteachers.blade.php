 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
     <link rel="stylesheet" href="asset/style.css">
</head>
<body>
     <table>
        <thead>
            
            <th>id</th>
            <th>subject</th>
            <th>teacher</th>
            <th>group</th>
            <th>created_at</th>
            <th>updated_at</th>
        </thead>
        <tbody>
          @foreach ($model as $item)
              <tr>
                  <td>{{ $item->id }}</td>
                  <td>{{ $item->subjects->title }}</td>
                  <td>{{ $item->teacher->first_name }}</td>
                  <td>{{ $item->group->name }}</td>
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
                
            </tbody>
        </table>
    </div>
</body>
</html>
