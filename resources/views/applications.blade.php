<!DOCTYPE html>
<html>
<head>
    <title>Data Applications</title>

    <style>
        body{
            font-family:Arial;
            padding:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th,td{
            border:1px solid #ddd;
            padding:10px;
        }

        th{
            background:#2c3e50;
            color:white;
        }

        .btn{
            background:#3498db;
            color:white;
            padding:10px 15px;
            text-decoration:none;
            border-radius:5px;
        }
    </style>
</head>
<body>

<h1>Data Applications</h1>

<a href="/dashboard" class="btn">Dashboard</a>

<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>User ID</th>
        <th>Internship ID</th>
        <th>CV</th>
        <th>Status</th>
    </tr>

    @foreach($applications as $application)
    <tr>
        <td>{{ $application->id }}</td>
        <td>{{ $application->user_id }}</td>
        <td>{{ $application->internship_id }}</td>
        <td>{{ $application->cv }}</td>
        <td>{{ $application->status }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>