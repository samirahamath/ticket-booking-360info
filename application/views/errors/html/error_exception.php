<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Application Exception</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f6f7fb; color: #1f2937; margin: 0; padding: 40px; }
        .wrap { max-width: 900px; margin: 0 auto; background: #fff; border: 1px solid #e5e7eb; border-radius: 16px; padding: 24px; box-shadow: 0 12px 36px rgba(0,0,0,.08); }
        h1 { margin-top: 0; color: #b91c1c; }
        p { line-height: 1.6; }
    </style>
</head>
<body>
<div class="wrap">
    <h1><?php echo isset($heading) ? $heading : 'Application Exception'; ?></h1>
    <p><?php echo isset($message) ? $message : 'An unexpected exception occurred.'; ?></p>
</div>
</body>
</html>
