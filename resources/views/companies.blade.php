<!DOCTYPE html>
<html>
<head>
    <title>Data Companies</title>

    <style>
        body{
            font-family: Arial;
            padding:20px;
        }

        table{
            width:100%;
            border-collapse: collapse;
        }

        th,td{
            border:1px solid #ddd;
            padding:10px;
        }

        th{
            background:#2c3e50;
            color:white;
        }

        h1{
            color:#2c3e50;
        }

        .btn{
            background:#3498db;
            color:white;
            padding:10px 15px;
            text-decoration:none;
            border-radius:5px;
            margin-right:5px;
        }

        .edit{
            background:orange;
        }

        .delete{
            background:red;
        }
    </style>
</head>
<body>

<h1>Data Companies</h1>

<a href="/dashboard" class="btn">Dashboard</a>
<a href="/companies/create" class="btn">+ Tambah Company</a>

<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Aksi</th>
    </tr>

    @foreach($companies as $company)
    <tr>
        <td>{{ $company->id }}</td>
        <td>{{ $company->name }}</td>
        <td>{{ $company->address }}</td>
        <td>{{ $company->email }}</td>
        <td>{{ $company->phone }}</td>
        <td>
            <a href="/companies/edit/{{ $company->id }}" class="btn edit">Edit</a>

            <a href="/companies/delete/{{ $company->id }}"
               class="btn delete"
               onclick="return confirm('Yakin hapus data?')">
               Hapus
            </a>
        </td>
    </tr>
    @endforeach

</table>

</body>
</html>