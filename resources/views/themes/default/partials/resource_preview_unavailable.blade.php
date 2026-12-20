<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PDF preview unavailable</title>
    <style>
        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 24px;
            background: #252b33;
            color: #f8fafc;
            font: 15px/1.6 Arial, sans-serif;
            text-align: center;
        }
        main {
            width: min(100%, 440px);
            padding: 32px 24px;
            border: 1px solid #3d4652;
            border-radius: 14px;
            background: #303741;
        }
        .icon {
            width: 48px;
            height: 48px;
            margin: 0 auto 16px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #424c59;
            color: #cbd5e1;
            font-size: 24px;
        }
        h1 { margin: 0 0 8px; font-size: 20px; }
        p { margin: 0; color: #cbd5e1; }
    </style>
</head>
<body>
    <main role="status">
        <div class="icon" aria-hidden="true">!</div>
        <h1>PDF preview unavailable</h1>
        <p>{{ $message }}</p>
    </main>
</body>
</html>
