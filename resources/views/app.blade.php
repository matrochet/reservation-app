<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Application de Réservation</title>
    <style>
        :root {
            --bg: #0b1021;
            --bg-soft: #0f172a;
            --panel: #11182d;
            --panel-2: #0f1627;
            --text: #e9edf5;
            --muted: #97a4c0;
            --accent: #7dd3fc;
            --accent-2: #a78bfa;
            --danger: #f87171;
            --border: #1f2a44;
            --radius: 14px;
            --shadow: 0 18px 50px rgba(0, 0, 0, 0.32);
            color-scheme: dark;
        }

        @media (prefers-color-scheme: light) {
            :root {
                color-scheme: light dark;
            }
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Inter", "Segoe UI", system-ui, -apple-system, sans-serif;
            background: radial-gradient(circle at 10% 20%, rgba(124, 58, 237, 0.14), transparent 22%),
                radial-gradient(circle at 80% 0%, rgba(56, 189, 248, 0.14), transparent 26%),
                var(--bg);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.45;
        }

        header {
            padding: 1rem 0 0.7rem;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
            align-items: center;
            margin-bottom: 1rem;
        }

        main {
            margin: 0 auto;
            width: min(1100px, 95vw);
        }

        .title-row {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            flex-wrap: wrap;
        }

        h1 {
            margin: 0;
            font-size: 1.6rem;
            letter-spacing: -0.02em;
        }

        .pill {
            padding: 0.35rem 0.65rem;
            border-radius: 999px;
            background: rgba(125, 211, 252, 0.15);
            color: var(--accent);
            border: 1px solid rgba(125, 211, 252, 0.3);
            font-weight: 600;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 0.75rem;
            align-items: stretch;
            margin-bottom: 1.5Srem;
        }

        .card {
            background: linear-gradient(135deg, rgba(17, 24, 45, 0.94), rgba(15, 22, 39, 0.94));
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 0.5rem;
            box-shadow: 0 14px 40px rgba(0, 0, 0, 0.28);
            display: flex;
            flex-direction: column;
        }

        .card h2 {
            margin: 0 0 0.4rem;
            font-size: 1.05rem;
            letter-spacing: -0.01em;
        }

        .card form {
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
            flex: 1;
        }

        .card form button {
            margin-top: auto;
            align-self: stretch;
        }

        label {
            display: block;
            font-weight: 600;
            margin: 0.45rem 0 0.25rem;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 0.62rem 0.75rem;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--panel-2);
            color: var(--text);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(125, 211, 252, 0.2);
        }

        button {
            margin-top: 1rem;
            padding: 0.68rem 0.9rem;
            border-radius: 10px;
            border: 1px solid transparent;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            color: #0b1021;
            font-weight: 760;
            cursor: pointer;
            letter-spacing: -0.01em;
            transition: transform 0.08s ease, box-shadow 0.15s ease, opacity 0.15s ease;
        }

        button:hover {
            opacity: 0.95;
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.35);
        }

        button:active {
            transform: translateY(1px);
        }

        ul {
            padding-left: 1.2rem;
            margin: 0;
        }

        li+li {
            margin-top: 0.35rem;
        }

        .muted {
            color: var(--muted);
        }

        .error {
            color: var(--danger);
            margin-top: 0.5rem;
        }
    </style>
</head>

<body>
    <main>
        <header class="title-row">
            <h1>Application de Réservation</h1>
            <span class="pill">Interface Live</span>
        </header>
        <div class="grid">
            <section class="card">
                <h2>Créer une ressource</h2>
                <form id="resource-form">
                    <label for="res-name">Nom</label>
                    <input id="res-name" name="name" required />

                    <label for="res-desc">Description</label>
                    <textarea id="res-desc" name="description" rows="2"></textarea>

                    <label for="res-capacity">Capacité</label>
                    <input id="res-capacity" name="capacity" type="number" min="0" />

                    <label for="res-active">Active</label>
                    <select id="res-active" name="is_active">
                        <option value="true" selected>Oui</option>
                        <option value="false">Non</option>
                    </select>

                    <button type="submit">Enregistrer la ressource</button>
                    <div class="error" id="res-error"></div>
                </form>
            </section>

            <section class="card">
                <h2>Créer une réservation</h2>
                <form id="reservation-form">
                    <label for="reservation-resource">Ressource</label>
                    <select id="reservation-resource" name="resource_id" required></select>

                    <label for="reservation-name">Nom</label>
                    <input id="reservation-name" name="name" required />

                    <label for="reservation-email">Email</label>
                    <input id="reservation-email" name="email" type="email" required />

                    <label for="reservation-start">Début</label>
                    <input id="reservation-start" name="starts_at" type="datetime-local" required />

                    <label for="reservation-end">Fin</label>
                    <input id="reservation-end" name="ends_at" type="datetime-local" required />

                    <!-- <label for="reservation-notes">Notes</label>
                    <textarea id="reservation-notes" name="notes" rows="2"></textarea> -->

                    <button type="submit">Enregistrer la réservation</button>
                    <div class="error" id="reservation-error"></div>
                </form>
            </section>

            <section class="card">
                <h2>Ressources</h2>
                <div class="muted" id="resources-empty" hidden>Aucune ressource pour le moment.</div>
                <ul id="resources-list"></ul>
            </section>

            <section class="card">
                <h2>Réservations</h2>
                <div class="muted" id="reservations-empty" hidden>Aucune réservation pour le moment.</div>
                <ul id="reservations-list"></ul>
            </section>
        </div>
    </main>

    <script>
        const apiBase = '/api';
        const resList = document.getElementById('resources-list');
        const resEmpty = document.getElementById('resources-empty');
        const reservationsList = document.getElementById('reservations-list');
        const reservationsEmpty = document.getElementById('reservations-empty');
        const resSelect = document.getElementById('reservation-resource');
        const resError = document.getElementById('res-error');
        const reservationError = document.getElementById('reservation-error');

        function toJson(response) {
            if (!response.ok) throw new Error('HTTP ' + response.status);
            return response.json();
        }

        async function loadResources() {
            const data = await fetch(`${apiBase}/resources`).then(toJson);
            resList.innerHTML = '';
            resSelect.innerHTML = '';
            if (!data.length) {
                resEmpty.hidden = false;
            } else {
                resEmpty.hidden = true;
                data.forEach(r => {
                    const li = document.createElement('li');
                    li.textContent = `${r.name} ${r.capacity ? '(' + r.capacity + ')' : ''} ${r.is_active ? '' : '(inactive)'}`;
                    resList.appendChild(li);
                    const opt = document.createElement('option');
                    opt.value = r.id;
                    opt.textContent = r.name;
                    resSelect.appendChild(opt);
                });
            }
        }

        async function loadReservations() {
            const data = await fetch(`${apiBase}/reservations`).then(toJson);
            reservationsList.innerHTML = '';
            if (!data.length) {
                reservationsEmpty.hidden = false;
            } else {
                reservationsEmpty.hidden = true;
                data.forEach(r => {
                    const li = document.createElement('li');
                    const start = new Date(r.starts_at).toLocaleString();
                    const end = new Date(r.ends_at).toLocaleString();
                    li.textContent = `${r.name} @ ${r.resource?.name || 'resource'} — ${start} → ${end}`;
                    reservationsList.appendChild(li);
                });
            }
        }

        function dtValue(val) {
            if (!val) return '';
            return val.includes('T') ? val.replace('T', ' ') + ':00' : val;
        }

        document.getElementById('resource-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            resError.textContent = '';
            const payload = {
                name: document.getElementById('res-name').value,
                description: document.getElementById('res-desc').value,
                capacity: document.getElementById('res-capacity').value || null,
                is_active: document.getElementById('res-active').value === 'true',
            };
            try {
                await fetch(`${apiBase}/resources`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload),
                }).then(toJson);
                e.target.reset();
                await loadResources();
            } catch (err) {
                resError.textContent = 'Échec de l’enregistrement de la ressource : ' + err.message;
            }
        });

        document.getElementById('reservation-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            reservationError.textContent = '';
            const payload = {
                resource_id: document.getElementById('reservation-resource').value,
                name: document.getElementById('reservation-name').value,
                email: document.getElementById('reservation-email').value,
                starts_at: dtValue(document.getElementById('reservation-start').value),
                ends_at: dtValue(document.getElementById('reservation-end').value),
                notes: document.getElementById('reservation-notes')?.value,
            };
            try {
                await fetch(`${apiBase}/reservations`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload),
                }).then(toJson);
                e.target.reset();
                await loadReservations();
            } catch (err) {
                reservationError.textContent = 'Échec de l’enregistrement de la réservation : ' + err.message;
            }
        });

        (async () => {
            await loadResources();
            await loadReservations();
        })();
    </script>
</body>

</html>