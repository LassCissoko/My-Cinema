<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>My Cinema — Connexion</title>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-center">

    <div class="mb-8 text-center">
        <h1 class="text-3xl font-bold">
            <span class="text-blue-500">My</span>
            <span class="text-gray-800"> Cinema</span>
        </h1>
        <p class="text-gray-500 text-sm mt-1">Interface d'administration</p>
    </div>

    <div class="bg-white rounded-xl shadow-lg w-full max-w-sm p-8">
        <h2 class="text-xl font-bold text-gray-800 mb-6 text-center">Connexion</h2>

        <form id="login-form" class="space-y-4">
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Identifiant</label>
                <input id="username" type="text" name="username" required autocomplete="username"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500"
                    placeholder="admin">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500"
                    placeholder="••••••••">
            </div>

            <p id="login-error" class="text-red-600 text-sm hidden"></p>

            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded transition text-sm">
                Se connecter
            </button>
        </form>
    </div>

    <script>
        // Rediriger si déjà connecté
        if (sessionStorage.getItem('auth')) {
            window.location.href = 'dashboard.php';
        }

        document.getElementById('login-form').addEventListener('submit', async function (e) {
            e.preventDefault();
            const errEl = document.getElementById('login-error');
            errEl.classList.add('hidden');

            const body = {
                username: document.getElementById('username').value,
                password: document.getElementById('password').value,
            };

            try {
                const res = await fetch('../backend/index.php?request=login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(body),
                });
                const data = await res.json();

                if (data.success) {
                    sessionStorage.setItem('auth', '1');
                    window.location.href = 'dashboard.php';
                } else {
                    errEl.textContent = data.error ?? 'Identifiants incorrects.';
                    errEl.classList.remove('hidden');
                }
            } catch {
                errEl.textContent = 'Impossible de contacter le serveur.';
                errEl.classList.remove('hidden');
            }
        });
    </script>
</body>
</html>
