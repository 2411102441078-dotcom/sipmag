<!DOCTYPE html>
<html>
<head>
    <title>Tambah Company</title>

    <style>
        body{
            font-family:Arial;
            padding:20px;
        }

        input{
            width:100%;
            padding:10px;
            margin-top:5px;
            margin-bottom:15px;
        }

        button{
            background:#3498db;
            color:white;
            border:none;
            padding:10px 20px;
            cursor:pointer;
        }

        a{
            text-decoration:none;
            background:gray;
            color:white;
            padding:10px 20px;
        }

        .container{
            width:500px;
        }
    </style>
</head>
<body>

<div class="container">

<h1>Tambah Company</h1>

<form action="/companies/store" method="POST">
    @csrf

    <label>Nama Company</label>
    <input type="text" name="name" required>

    <label>Alamat</label>
    <input type="text" name="address" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Phone</label>
    <input type="text" name="phone" required>

    <button type="submit">Simpan</button>

    <a href="/companies">Kembali</a>

</form>

</div>

</body>
</html>