<!DOCTYPE html>
<html>
<head>
    <title>SIPMAG Dashboard</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family: Arial, sans-serif;
            background:#f4f6f9;
        }

        .header{
            background:#2c3e50;
            color:white;
            padding:20px;
        }

        .container{
            width:90%;
            margin:auto;
            margin-top:30px;
        }

        .cards{
            display:flex;
            flex-wrap:wrap;
            gap:20px;
        }

        .card{
            background:white;
            width:220px;
            padding:20px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,.1);
            text-align:center;
            transition:.3s;
        }

        .card:hover{
            transform:translateY(-5px);
        }

        .card a{
            text-decoration:none;
            color:#2c3e50;
        }

        .card h2{
            margin-top:10px;
            color:#3498db;
        }

        .menu{
            margin-top:40px;
        }

        .menu a{
            display:inline-block;
            padding:12px 20px;
            margin:5px;
            background:#3498db;
            color:white;
            text-decoration:none;
            border-radius:5px;
        }

        .menu a:hover{
            background:#2980b9;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>SIPMAG Dashboard</h1>
</div>

<div class="container">

    <div class="cards">

        <div class="card">
            <a href="/companies">
                <h3>Companies</h3>
                <h2>{{ $companies }}</h2>
            </a>
        </div>

        <div class="card">
            <a href="/internships">
                <h3>Internships</h3>
                <h2>{{ $internships }}</h2>
            </a>
        </div>

        <div class="card">
            <a href="/applications">
                <h3>Applications</h3>
                <h2>{{ $applications }}</h2>
            </a>
        </div>

        <div class="card">
            <a href="/reports">
                <h3>Reports</h3>
                <h2>{{ $reports }}</h2>
            </a>
        </div>

        <div class="card">
            <a href="/grades">
                <h3>Grades</h3>
                <h2>{{ $grades }}</h2>
            </a>
        </div>

    </div>

    <div class="menu">
        <h2>Menu SIPMAG</h2>
        <br>

        <a href="/companies">Data Companies</a>
        <a href="/internships">Data Internships</a>
        <a href="/applications">Data Applications</a>
        <a href="/reports">Data Reports</a>
        <a href="/grades">Data Grades</a>

    </div>

</div>

</body>
</html>