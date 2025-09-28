<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Book Lists</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 5px;
        }
    </style>
</head>
<body>
    <nav>
        <a href="{{ url('/') }}">Home</a> |
        <a href="{{ url('/about') }}">About</a> |
        <a href="{{ url('/book') }}">Book Lists</a>
    </nav>

    <h2>รายชื่อหนังสือ</h2>
    <table>
        <thead>
            <tr>
                <th>ลำดับ</th>
                <th>ชื่อหนังสือ</th>
                <th>ผู้แต่ง</th>
                <th>ปีที่พิมพ์</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>The Hobbit</td>
                <td>J.R.R.Tolkien</td>
                <td>1937</td>
            </tr>

            <tr>
                <td>2</td>
                <td>1984</td>
                <td>George Orwell</td>
                <td>1949</td>
            </tr>

             <tr>
                <td>3</td>
                <td>To Kill a Mockingbird</td>
                <td>Harper Lee</td>
                <td>1960</td>
            </tr>
            
        </tbody>
    </table>
</body>
</html>

</body>
</html>