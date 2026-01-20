<!DOCTYPE html>
<html>
<head>
    <title>Employee Database</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff0f5; /* light pink */
            color: #d63384;
            margin: 0;
            padding: 20px;
        }

        header h1 {
            color: hotpink;
        }

        a {
            color: deeppink;
            font-weight: bold;
            text-decoration: none;
        }

        a:hover {
            color: #ff69b4;
            text-decoration: underline;
        }

        ul {
            padding-left: 20px;
        }

        li {
            margin-bottom: 15px;
        }

        footer {
            margin-top: 40px;
            padding-top: 10px;
            border-top: 1px solid pink;
            color: hotpink;
        }
    </style>
</head>

<body>

<header>
    <h1>Employee Database</h1>
</header>

<main>
    @yield('content')
</main>

<footer>
    © 2026 Employee App
</footer>

</body>
</html>
