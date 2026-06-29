<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Task List</title>

    <style>
        :root {
            --bg: #0f172a;
            --bg-accent: #1e293b;
            --card: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --danger: #dc2626;
            --success: #16a34a;
            --ring: rgba(79, 70, 229, 0.25);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: linear-gradient(135deg, var(--bg) 0%, #312e81 100%);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 48px 16px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        .card {
            background: var(--card);
            width: 100%;
            max-width: 520px;
            border-radius: 16px;
            box-shadow: 0 20px 50px -12px rgba(0, 0, 0, 0.45);
            overflow: hidden;
        }

        .card__header {
            padding: 28px 28px 20px;
            border-bottom: 1px solid var(--border);
        }

        .card__title {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .card__subtitle {
            color: var(--muted);
            font-size: 14px;
            margin-top: 4px;
        }

        .card__body { padding: 24px 28px 28px; }

        .form { display: flex; gap: 10px; }

        .form__input {
            flex: 1;
            padding: 12px 14px;
            font-size: 15px;
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 10px;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form__input::placeholder { color: #94a3b8; }

        .form__input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--ring);
        }

        .form__button {
            padding: 12px 18px;
            font-size: 15px;
            font-weight: 600;
            color: #fff;
            background: var(--primary);
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.15s ease, transform 0.05s ease;
            white-space: nowrap;
        }

        .form__button:hover { background: var(--primary-hover); }
        .form__button:active { transform: translateY(1px); }

        .error {
            color: var(--danger);
            font-size: 13px;
            margin-top: 8px;
            font-weight: 500;
        }

        .list { list-style: none; margin-top: 22px; }

        .list__empty {
            text-align: center;
            color: var(--muted);
            font-size: 14px;
            padding: 28px 0;
            border: 1px dashed var(--border);
            border-radius: 12px;
        }

        .task {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 4px;
            border-bottom: 1px solid var(--border);
            transition: background 0.12s ease;
        }

        .task:last-child { border-bottom: none; }
        .task:hover { background: #f8fafc; }

        .task__checkbox {
            width: 20px;
            height: 20px;
            accent-color: var(--primary);
            cursor: pointer;
            flex-shrink: 0;
        }

        .task__title {
            font-size: 15px;
            color: var(--text);
            word-break: break-word;
        }

        .task--done .task__title {
            text-decoration: line-through;
            color: var(--muted);
        }

        .card__footer {
            padding: 16px 28px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 13px;
            display: flex;
            justify-content: space-between;
        }

        .badge {
            font-weight: 600;
            color: var(--success);
        }
    </style>
</head>
<body>
    {{ $slot }}
</body>
</html>
