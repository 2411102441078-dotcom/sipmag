<!DOCTYPE html>
<html>
<head>
    <title>Data Reports</title>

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

<h1>Data Reports</h1>

<a href="/dashboard" class="btn">Dashboard</a>

<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Application ID</th>
        <th>Title</th>
        <th>Content</th>
        <th>File</th>
    </tr>

    @foreach($reports as $report)
    <tr>
        <td>{{ $report->id }}</td>
        <td>{{ $report->application_id }}</td>
        <td>{{ $report->title }}</td>
        <td>{{ $report->content }}</td>
        <td>{{ $report->file }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>