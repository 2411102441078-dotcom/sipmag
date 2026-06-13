<!DOCTYPE html>
<html>
<head>
    <title>Data Grades</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            margin:40px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table, th, td{
            border:1px solid #ddd;
        }

        th{
            background:#2c3e50;
            color:white;
            padding:10px;
        }

        td{
            padding:10px;
        }

        a{
            text-decoration:none;
            background:#3498db;
            color:white;
            padding:10px 15px;
            border-radius:5px;
        }
    </style>
</head>
<body>

<h1>Data Grades</h1>

<a href="/dashboard">Dashboard</a>

<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Report ID</th>
        <th>Score</th>
        <th>Feedback</th>
    </tr>

    @foreach($grades as $grade)
    <tr>
        <td>{{ $grade->id }}</td>
        <td>{{ $grade->report_id }}</td>
        <td>{{ $grade->score }}</td>
        <td>{{ $grade->feedback }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>