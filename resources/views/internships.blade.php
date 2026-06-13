<!DOCTYPE html>
<html>
<head>
    <title>Data Internships</title>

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

<h1>Data Internships</h1>

<a href="/dashboard" class="btn">Dashboard</a>

<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Company ID</th>
        <th>Title</th>
        <th>Description</th>
        <th>Location</th>
        <th>Deadline</th>
        <th>Status</th>
    </tr>

    @foreach($internships as $internship)
    <tr>
        <td>{{ $internship->id }}</td>
        <td>{{ $internship->company_id }}</td>
        <td>{{ $internship->title }}</td>
        <td>{{ $internship->description }}</td>
        <td>{{ $internship->location }}</td>
        <td>{{ $internship->deadline }}</td>
        <td>{{ $internship->status }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>