<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application de Réservations</title>
    <style>
        :root {
            --bg: #0b1021;
            --panel: #11182d;
            --panel-2: #0f1627;
            --text: #e9edf5;
            --muted: #97a4c0;
            --accent: #7dd3fc;
            --accent-2: #a78bfa;
            --border: #1f2a44;
            --radius: 14px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Inter", "Segoe UI", system-ui, -apple-system, sans-serif;
            background: radial-gradient(circle at 15% 20%, rgba(124, 58, 237, 0.16), transparent 25%),
                radial-gradient(circle at 75% 5%, rgba(56, 189, 248, 0.16), transparent 28%),
                var(--bg);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.45;
        }

        header {
            padding: 1.2rem 0 1rem;
        }

        main {
            width: min(1100px, 94vw);
            margin: 0 auto 2rem;
        }

        h1 {
            margin: 0;
            font-size: 1.8rem;
            letter-spacing: -0.02em;
        }

        p.lead {
            margin: 0.4rem 0 0;
            color: var(--muted);
        }

        .grid {
            display: grid;
            grid-template-columns: 2fr 1.2fr;
            gap: 1rem;
        }

        @media(max-width: 960px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }

        .card {
            background: linear-gradient(135deg, rgba(17, 24, 45, .94), rgba(15, 22, 39, .94));
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1rem;
            box-shadow: 0 14px 40px rgba(0, 0, 0, 0.28);
        }

        .card h2 {
            margin: 0 0 0.6rem;
            font-size: 1.2rem;
        }

        label {
            display: block;
            font-weight: 600;
            margin: 0.5rem 0 0.2rem;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 0.7rem 0.8rem;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--panel-2);
            color: var(--text);
        }

        button {
            margin-top: 0.8rem;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            border: 1px solid transparent;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            color: #0b1021;
            font-weight: 760;
            cursor: pointer;
            letter-spacing: -0.01em;
        }

        .muted {
            color: var(--muted);
        }

        .list li+li {
            margin-top: 0.3rem;
        }

        .alert {
            margin: 0.8rem 0;
            padding: 0.75rem 0.9rem;
            border-radius: 10px;
        }

        .alert.success {
            background: rgba(125, 211, 252, 0.12);
            border: 1px solid rgba(125, 211, 252, 0.35);
        }

        .alert.error {
            background: rgba(248, 113, 113, 0.12);
            border: 1px solid rgba(248, 113, 113, 0.35);
        }
    </style>
</head>

<body>
    <main>
        <header>
            <h1>Bienvenue sur notre site</h1>
            <p class="lead">Découvrez nos services et prenez rendez-vous en ligne.</p>
        </header>

        <div class="grid">
            <section class="card">
                <h2>Prendre rendez-vous</h2>
                @if(session('success'))
                <div class="alert success">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                <div class="alert error">
                    @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                    @endforeach
                </div>
                @endif
                <form method="POST" action="{{ route('site.reserve') }}">
                    @csrf
                    <label for="resource_id">Ressource</label>
                    <select id="resource_id" name="resource_id" required>
                        <option value="">Choisir...</option>
                        @foreach($resources as $resource)
                        <option value="{{ $resource->id }}">{{ $resource->name }}</option>
                        @endforeach
                    </select>

                    <label for="name">Nom</label>
                    <input id="name" name="name" value="{{ old('name') }}" required>

                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required>

                    <label for="starts_at">Début</label>
                    <input id="starts_at" type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" required>

                    <label for="ends_at">Fin</label>
                    <input id="ends_at" type="datetime-local" name="ends_at" value="{{ old('ends_at') }}" required>

                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>

                    <button type="submit">Confirmer la réservation</button>
                </form>
            </section>

            <section class="card">
                <h2>Nos ressources</h2>
                @if($resources->isEmpty())
                <p class="muted">Aucune ressource disponible pour le moment.</p>
                @else
                <ul class="list">
                    @foreach($resources as $resource)
                    <li>
                        <strong>{{ $resource->name }}</strong>
                        @if($resource->capacity)
                        — {{ $resource->capacity }} places
                        @endif
                        @if($resource->description)
                        <div class="muted">{{ $resource->description }}</div>
                        @endif
                    </li>
                    @endforeach
                </ul>
                @endif
            </section>
        </div>
    </main>
</body>

</html>