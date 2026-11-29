<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Código fuente — {{ $exercise->exercise_title }}</title>
    <link rel="stylesheet" href="/vendor/highlight/atom-one-dark.min.css">
    <style>
        body {
            margin: 0;
            background: #f8fafc;
            color: #111827;
            font-family: system-ui, sans-serif;
        }
        main {
            max-width: 980px;
            margin: 0 auto;
            padding: 2rem 1.25rem 3rem;
        }
        .count {
            margin: 0 0 0.5rem;
            font-size: 1.35rem;
            font-weight: 650;
        }
        .exercise {
            margin: 0 0 2rem;
            color: #4b5563;
            font-size: 1.05rem;
        }
        article {
            margin-bottom: 2.5rem;
        }
        h1 {
            margin: 0 0 0.35rem;
            font-size: 1.8rem;
        }
        hr {
            margin: 0 0 1rem;
            border: 0;
            border-top: 2px solid #cbd5e1;
        }
        .editor {
            overflow: hidden;
            border: 1px solid #181a1f;
            border-radius: 8px;
            background: #282c34;
        }
        .editor pre {
            margin: 0;
        }
        .editor code.hljs {
            padding: 0.75rem 0;
            background: #282c34;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 0.92rem;
            line-height: 1.6;
        }
        .hljs-ln {
            width: 100%;
            border-collapse: collapse;
        }
        .hljs-ln td {
            padding: 0;
        }
        .hljs-ln td.hljs-ln-numbers {
            user-select: none;
            text-align: right;
            vertical-align: top;
            color: #636d83;
            width: 1%;
            white-space: nowrap;
            padding: 0 0.9rem 0 1rem;
            border-right: 1px solid #3e4451;
        }
        .hljs-ln td.hljs-ln-code {
            padding-left: 1rem;
        }
    </style>
</head>
<body>
<main>
    <p class="count">
        @if ($count === 1)
            Este proyecto tiene 1 fichero para visualizar.
        @else
            Este proyecto tiene {{ $count }} ficheros para visualizar.
        @endif
    </p>
    <p class="exercise">{{ $exercise->exercise_title }}</p>

    @forelse ($files as $file)
        <article>
            <h1>{{ $file['name'] }}</h1>
            <hr>
            <div class="editor">
                <pre><code class="language-{{ $file['language'] }}">{{ $file['text'] }}</code></pre>
            </div>
        </article>
    @empty
        <p>No hay ficheros PHP ni HTML en esta carpeta.</p>
    @endforelse
</main>
<script src="/vendor/highlight/highlight.min.js"></script>
<script src="/vendor/highlight/highlightjs-line-numbers.min.js"></script>
<script>
    hljs.highlightAll();
    hljs.initLineNumbersOnLoad({ singleLine: true });
</script>
</body>
</html>
