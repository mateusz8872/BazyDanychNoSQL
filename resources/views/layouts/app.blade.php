<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produkty CRUD</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; color: #333; }
        .container { max-width: 900px; margin: 30px auto; padding: 0 20px; }
        h1 { margin-bottom: 20px; font-size: 1.6rem; }
        h2 { margin-bottom: 16px; font-size: 1.3rem; }
        a { color: #3490dc; text-decoration: none; }
        a:hover { text-decoration: underline; }

        .btn { display: inline-block; padding: 7px 16px; border-radius: 4px; border: none; cursor: pointer; font-size: 0.9rem; }
        .btn-primary { background: #3490dc; color: #fff; }
        .btn-primary:hover { background: #2779bd; }
        .btn-danger { background: #e3342f; color: #fff; }
        .btn-danger:hover { background: #cc1f1a; }
        .btn-secondary { background: #aaa; color: #fff; }
        .btn-secondary:hover { background: #888; }
        .btn-sm { padding: 4px 10px; font-size: 0.8rem; }

        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 6px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,.1); }
        th, td { padding: 10px 14px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #3490dc; color: #fff; font-weight: 600; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f9f9f9; }

        .form-group { margin-bottom: 14px; }
        label { display: block; margin-bottom: 4px; font-weight: 600; font-size: 0.9rem; }
        input[type=text], input[type=number], textarea { width: 100%; padding: 8px 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 0.95rem; }
        input:focus, textarea:focus { outline: none; border-color: #3490dc; }
        textarea { resize: vertical; min-height: 80px; }

        .card { background: #fff; padding: 24px; border-radius: 6px; box-shadow: 0 1px 4px rgba(0,0,0,.1); max-width: 500px; }
        .alert { padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { color: #e3342f; font-size: 0.82rem; margin-top: 3px; }
        .actions { display: flex; gap: 6px; }
    </style>
</head>
<body>
<div class="container">
    @yield('content')
</div>
</body>
</html>
