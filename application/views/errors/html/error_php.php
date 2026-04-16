<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Application Error</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f6f7fb; color: #1f2937; margin: 0; padding: 40px; }
        .wrap { max-width: 900px; margin: 0 auto; background: #fff; border: 1px solid #e5e7eb; border-radius: 16px; padding: 24px; box-shadow: 0 12px 36px rgba(0,0,0,.08); }
        h1 { margin-top: 0; color: #b91c1c; }
        .file { margin: 14px 0; padding: 12px 14px; background: #f9fafb; border-radius: 12px; border: 1px solid #e5e7eb; }
        pre { white-space: pre-wrap; word-break: break-word; }
    </style>
</head>
<body>
<div class="wrap">
    <h1><?php echo isset($heading) ? $heading : 'PHP Error'; ?></h1>
    <p><?php echo isset($message) ? $message : 'An unexpected error occurred.'; ?></p>
    <?php if (!empty($filepath)): ?>
        <div class="file">
            <strong><?php echo html_escape($filepath); ?></strong>
            <?php if (!empty($line)): ?><div>Line: <?php echo (int) $line; ?></div><?php endif; ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($backtrace)): ?>
        <pre><?php echo html_escape($backtrace); ?></pre>
    <?php endif; ?>
</div>
</body>
</html>
