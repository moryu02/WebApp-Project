<!DOCTYPE html>
<html>
<head>
    <title>Exhibition</title>
</head>
<body>
    <h1>Exhibition Management</h1>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Exhibition name</th>
            <th>Start date</th>
            <th>End date</th>
            <th>Location</th>
        </tr>
        @foreach ($exhibitions as $ex)
        <tr>
            <td>{{ $ex->id }}</td>
            <td>{{ $ex->exhibition_name }}</td>
            <td>{{ $ex->start_date }}</td>
            <td>{{ $ex->end_date }}</td>
            <td>{{ $ex->location }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
