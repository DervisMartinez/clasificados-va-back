<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? 'Radio América' }}</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f9fafb; color: #111827; padding: 2rem;">
    <div style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 8px; padding: 2rem; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
        <h1 style="font-size: 1.5rem; font-weight: bold; margin-bottom: 1rem; color: #1f2937;">
            {{ $subject }}
        </h1>

        <p style="line-height: 1.6; color: #374151;">
            {!! nl2br(e($messageContent)) !!}
        </p>

        <hr style="margin: 2rem 0; border-color: #e5e7eb;">

        <p style="font-size: 0.875rem; color: #6b7280; text-align: center;">
            Radio América, la onda de la alegría <br>
            <em>Más que una emisora, una experiencia compartida.</em>
        </p>
    </div>
</body>
</html>
