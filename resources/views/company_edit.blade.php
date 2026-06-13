<!DOCTYPE html>
<html>
<head>
    <title>Edit Company</title>

    <style>
        body{
            font-family: Arial;
            padding:20px;
        }

        input{
            width:300px;
            padding:10px;
            margin-bottom:10px;
        }

        button{
            padding:10px 20px;
            background:#f39c12;
            color:white;
            border:none;
            border-radius:5px;
        }

        a{
            text-decoration:none;
        }
    </style>
</head>
<body>

<h1>Edit Company</h1>

<form action="/companies/update/{{ $company->id }}" method="POST">
    @csrf

    <p>Nama</p>
    <input type="text" name="name" value="{{ $company->name }}">

    <p>Alamat</p>
    <input type="text" name="address" value="{{ $company->address }}">

    <p>Email</p>
    <input type="email" name="email" value="{{ $company->email }}">

    <p>Phone</p>
    <input type="text" name="phone" value="{{ $company->phone }}">

    <br><br>

    <button type="submit">
        Update Company
    </button>

</form>

</body>
</html>