<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Students</title>
    <link rel="stylesheet" href="asset/style.css">
    </head>

</head>
<body>
    {{-- @dd($model) --}}
    <table>
        <thead>
            <th>Firstname</th>
            <th>Lastname</th>
            <th>Created At</th>
            <th>Updated At</th>
        </thead>
        <tbody>
            @foreach($model as $item)
                <tr>
                    <td>{{$item->first_name}}</td>
                    <td>{{$item->last_name}}</td>
                    <td>{{$item->created_at}}</td>
                    <td>{{$item->updated_at}}</td>
                </tr>
            @endforeach
        </tbody>

    </table>
</body>
</html>
