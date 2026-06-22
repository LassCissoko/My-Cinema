<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>My Cinema — Admin</title>
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Header -->
    <header class="bg-gray-900 shadow">
        <nav class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold">
                <span class="text-blue-400">My</span>
                <span class="text-white"> Cinema</span>
                <span class="text-blue-400 font-light italic text-lg ml-2">Admin</span>
            </h1>
            <button id="btn-logout" class="bg-gray-600 hover:bg-gray-500 text-white px-4 py-2 rounded text-sm transition">
                Déconnexion
            </button>
        </nav>
    </header>

    <!-- Navigation par onglets -->
    <div class="max-w-7xl mx-auto px-6 mt-8">
        <nav class="flex space-x-1 border-b border-gray-200 mb-6">
            <button data-tab="movies"    class="tab-btn active-tab px-6 py-3 font-semibold text-sm rounded-t">Films</button>
            <button data-tab="rooms"     class="tab-btn px-6 py-3 font-semibold text-sm rounded-t text-gray-500 hover:text-gray-700">Salles</button>
            <button data-tab="screenings" class="tab-btn px-6 py-3 font-semibold text-sm rounded-t text-gray-500 hover:text-gray-700">Séances</button>
        </nav>

        <!-- ===== SECTION FILMS ===== -->
        <section id="section-movies" class="tab-content">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-800">Gestion des films</h2>
                <button onclick="openModal('modal-movie')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm transition">
                    + Ajouter un film
                </button>
            </div>
            <div class="bg-white rounded shadow overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-900 text-white">
                        <tr>
                            <th class="px-4 py-3">Titre</th>
                            <th class="px-4 py-3">Genre</th>
                            <th class="px-4 py-3">Réalisateur</th>
                            <th class="px-4 py-3">Durée</th>
                            <th class="px-4 py-3">Année</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="movie-list" class="divide-y divide-gray-100"></tbody>
                </table>
            </div>
            <!-- Pagination films -->
            <div id="movie-pagination" class="flex justify-center items-center gap-3 mt-4"></div>
        </section>

        <!-- ===== SECTION SALLES ===== -->
        <section id="section-rooms" class="tab-content hidden">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-800">Gestion des salles</h2>
                <button onclick="openModal('modal-room')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm transition">
                    + Ajouter une salle
                </button>
            </div>
            <div class="bg-white rounded shadow overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-900 text-white">
                        <tr>
                            <th class="px-4 py-3">Nom</th>
                            <th class="px-4 py-3">Capacité</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Statut</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="room-list" class="divide-y divide-gray-100"></tbody>
                </table>
            </div>
        </section>

        <!-- ===== SECTION SÉANCES ===== -->
        <section id="section-screenings" class="tab-content hidden">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-800">Gestion des séances</h2>
                <button onclick="openModal('modal-screening')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm transition">
                    + Ajouter une séance
                </button>
            </div>
            <div class="bg-white rounded shadow overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-900 text-white">
                        <tr>
                            <th class="px-4 py-3">Film</th>
                            <th class="px-4 py-3">Salle</th>
                            <th class="px-4 py-3">Date et heure</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="screening-list" class="divide-y divide-gray-100"></tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- ===== MODAL FILM ===== -->
    <div id="modal-movie" class="modal-overlay fixed inset-0 bg-black/50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-lg mx-4">
            <div class="flex justify-between items-center px-6 py-4 border-b">
                <h3 id="modal-movie-title" class="text-lg font-bold text-gray-800">Ajouter un film</h3>
                <button onclick="closeModal('modal-movie')" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>
            </div>
            <form id="form-movie" class="px-6 py-4 space-y-4">
                <input type="hidden" id="movie-id">
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Titre <span class="text-red-500">*</span></label>
                        <input id="movie-title" type="text" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea id="movie-description" rows="3" class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Durée (min) <span class="text-red-500">*</span></label>
                        <input id="movie-duration" type="number" min="1" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Année <span class="text-red-500">*</span></label>
                        <input id="movie-year" type="number" min="1888" max="2100" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Genre</label>
                        <input id="movie-genre" type="text" class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Réalisateur</label>
                        <input id="movie-director" type="text" class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                </div>
                <div id="movie-error" class="text-red-600 text-sm hidden"></div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeModal('modal-movie')" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800">Annuler</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ===== MODAL SALLE ===== -->
    <div id="modal-room" class="modal-overlay fixed inset-0 bg-black/50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
            <div class="flex justify-between items-center px-6 py-4 border-b">
                <h3 id="modal-room-title" class="text-lg font-bold text-gray-800">Ajouter une salle</h3>
                <button onclick="closeModal('modal-room')" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>
            </div>
            <form id="form-room" class="px-6 py-4 space-y-4">
                <input type="hidden" id="room-id">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom <span class="text-red-500">*</span></label>
                    <input id="room-name" type="text" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Capacité <span class="text-red-500">*</span></label>
                    <input id="room-capacity" type="number" min="1" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type <span class="text-red-500">*</span></label>
                    <select id="room-type" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                        <option value="">-- Choisir un type --</option>
                        <option value="Standard">Standard</option>
                        <option value="3D">3D</option>
                        <option value="IMAX">IMAX</option>
                        <option value="4DX">4DX</option>
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <input id="room-active" type="checkbox" checked class="w-4 h-4">
                    <label for="room-active" class="text-sm text-gray-700">Salle active</label>
                </div>
                <div id="room-error" class="text-red-600 text-sm hidden"></div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeModal('modal-room')" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800">Annuler</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ===== MODAL SÉANCE ===== -->
    <div id="modal-screening" class="modal-overlay fixed inset-0 bg-black/50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
            <div class="flex justify-between items-center px-6 py-4 border-b">
                <h3 id="modal-screening-title" class="text-lg font-bold text-gray-800">Ajouter une séance</h3>
                <button onclick="closeModal('modal-screening')" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>
            </div>
            <form id="form-screening" class="px-6 py-4 space-y-4">
                <input type="hidden" id="screening-id">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Film <span class="text-red-500">*</span></label>
                    <select id="screening-movie" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                        <option value="">-- Choisir un film --</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Salle <span class="text-red-500">*</span></label>
                    <select id="screening-room" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                        <option value="">-- Choisir une salle --</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date et heure <span class="text-red-500">*</span></label>
                    <input id="screening-time" type="datetime-local" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div id="screening-error" class="text-red-600 text-sm hidden"></div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeModal('modal-screening')" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800">Annuler</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <script src="dashboard.js"></script>
</body>
</html>
