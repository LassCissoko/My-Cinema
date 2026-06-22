const API = '../backend/index.php';
let currentMoviePage = 1;

// ─── Utilitaires ───────────────────────────────────────────────────────────────

async function apiFetch(params, method = 'GET', data = null) {
    const url = API + '?' + new URLSearchParams(params).toString();
    const opts = { method };
    if (data !== null) {
        opts.headers = { 'Content-Type': 'application/json' };
        opts.body = JSON.stringify(data);
    }
    const res = await fetch(url, opts);
    return res.json();
}

function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
}

function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
    const err = document.getElementById(id.replace('modal-', '') + '-error');
    if (err) { err.classList.add('hidden'); err.textContent = ''; }
}

function showError(prefix, message) {
    const el = document.getElementById(prefix + '-error');
    if (!el) return;
    el.textContent = message;
    el.classList.remove('hidden');
}

function escHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

// ─── Navigation par onglets ────────────────────────────────────────────────────

document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const target = btn.dataset.tab;

        document.querySelectorAll('.tab-content').forEach(s => s.classList.add('hidden'));
        document.getElementById('section-' + target).classList.remove('hidden');

        document.querySelectorAll('.tab-btn').forEach(b => {
            b.classList.remove('active-tab', 'text-blue-600', 'border-b-2', 'border-blue-500');
            b.classList.add('text-gray-500');
        });
        btn.classList.add('active-tab', 'text-blue-600', 'border-b-2', 'border-blue-500');
        btn.classList.remove('text-gray-500');
    });
});

// Appliquer le style actif au premier onglet au chargement
(function initTabs() {
    const first = document.querySelector('.tab-btn');
    if (first) {
        first.classList.add('text-blue-600', 'border-b-2', 'border-blue-500');
        first.classList.remove('text-gray-500');
    }
})();

// ─── Déconnexion ──────────────────────────────────────────────────────────────

document.getElementById('btn-logout').addEventListener('click', async () => {
    await apiFetch({ request: 'logout' });
    sessionStorage.removeItem('auth');
    window.location.href = 'login.php';
});

// ─── FILMS ────────────────────────────────────────────────────────────────────

async function loadMovies(page = 1) {
    currentMoviePage = page;
    const res = await apiFetch({ request: 'movies', page });
    const tbody = document.getElementById('movie-list');
    tbody.innerHTML = '';

    if (!res.data || res.data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="px-4 py-6 text-center text-gray-400">Aucun film enregistré.</td></tr>';
    } else {
        res.data.forEach(m => {
            const tr = document.createElement('tr');
            tr.className = 'hover:bg-gray-50 transition';
            tr.innerHTML = `
                <td class="px-4 py-3 font-medium text-gray-800">${escHtml(m.title)}</td>
                <td class="px-4 py-3 text-gray-600">${escHtml(m.genre)}</td>
                <td class="px-4 py-3 text-gray-600">${escHtml(m.director)}</td>
                <td class="px-4 py-3 text-gray-600">${m.duration} min</td>
                <td class="px-4 py-3 text-gray-600">${m.release_year}</td>
                <td class="px-4 py-3 flex gap-2">
                    <button class="text-blue-600 hover:underline text-xs" onclick="editMovie(${m.id})">Modifier</button>
                    <button class="text-red-500 hover:underline text-xs" onclick="deleteMovie(${m.id}, '${escHtml(m.title)}')">Supprimer</button>
                </td>`;
            tbody.appendChild(tr);
        });
    }

    renderMoviePagination(res.page, res.totalPages);
}

function renderMoviePagination(page, total) {
    const container = document.getElementById('movie-pagination');
    container.innerHTML = '';
    if (total <= 1) return;

    const prev = document.createElement('button');
    prev.textContent = '← Précédent';
    prev.disabled = page <= 1;
    prev.className = 'px-3 py-1 rounded border text-sm disabled:opacity-40 hover:bg-gray-200';
    prev.onclick = () => loadMovies(page - 1);
    container.appendChild(prev);

    const info = document.createElement('span');
    info.textContent = `Page ${page} / ${total}`;
    info.className = 'text-sm text-gray-600';
    container.appendChild(info);

    const next = document.createElement('button');
    next.textContent = 'Suivant →';
    next.disabled = page >= total;
    next.className = 'px-3 py-1 rounded border text-sm disabled:opacity-40 hover:bg-gray-200';
    next.onclick = () => loadMovies(page + 1);
    container.appendChild(next);
}

async function editMovie(id) {
    const m = await apiFetch({ request: 'movies', action: 'get', id });
    if (m.error) return alert(m.error);

    document.getElementById('movie-id').value          = m.id;
    document.getElementById('movie-title').value       = m.title;
    document.getElementById('movie-description').value = m.description;
    document.getElementById('movie-duration').value    = m.duration;
    document.getElementById('movie-year').value        = m.release_year;
    document.getElementById('movie-genre').value       = m.genre;
    document.getElementById('movie-director').value    = m.director;
    document.getElementById('modal-movie-title').textContent = 'Modifier le film';

    openModal('modal-movie');
}

async function deleteMovie(id, title) {
    if (!confirm(`Supprimer le film "${title}" ?`)) return;
    const res = await apiFetch({ request: 'movies', action: 'delete', id });
    if (res.error) {
        alert(res.error);
    } else {
        loadMovies(currentMoviePage);
    }
}

document.getElementById('form-movie').addEventListener('submit', async e => {
    e.preventDefault();
    const id = document.getElementById('movie-id').value;
    const data = {
        title:        document.getElementById('movie-title').value.trim(),
        description:  document.getElementById('movie-description').value.trim(),
        duration:     parseInt(document.getElementById('movie-duration').value),
        release_year: parseInt(document.getElementById('movie-year').value),
        genre:        document.getElementById('movie-genre').value.trim(),
        director:     document.getElementById('movie-director').value.trim(),
    };

    const params = id
        ? { request: 'movies', action: 'update', id }
        : { request: 'movies', action: 'add' };

    const res = await apiFetch(params, 'POST', data);

    if (res.error) {
        showError('movie', res.error);
    } else {
        closeModal('modal-movie');
        resetMovieForm();
        loadMovies(currentMoviePage);
    }
});

function resetMovieForm() {
    document.getElementById('movie-id').value = '';
    document.getElementById('form-movie').reset();
    document.getElementById('modal-movie-title').textContent = 'Ajouter un film';
}

document.getElementById('modal-movie').querySelector('[onclick="closeModal(\'modal-movie\')"]');
// Fermer en cliquant sur l'overlay
document.getElementById('modal-movie').addEventListener('click', e => {
    if (e.target === e.currentTarget) { closeModal('modal-movie'); resetMovieForm(); }
});

// ─── SALLES ───────────────────────────────────────────────────────────────────

async function loadRooms() {
    const rooms = await apiFetch({ request: 'rooms' });
    const tbody = document.getElementById('room-list');
    tbody.innerHTML = '';

    if (!Array.isArray(rooms) || rooms.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-400">Aucune salle enregistrée.</td></tr>';
        return;
    }

    rooms.forEach(r => {
        const tr = document.createElement('tr');
        tr.className = 'hover:bg-gray-50 transition';
        tr.innerHTML = `
            <td class="px-4 py-3 font-medium text-gray-800">${escHtml(r.name)}</td>
            <td class="px-4 py-3 text-gray-600">${r.capacity} places</td>
            <td class="px-4 py-3 text-gray-600">${escHtml(r.type)}</td>
            <td class="px-4 py-3">
                <span class="px-2 py-1 rounded-full text-xs font-medium ${r.active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600'}">
                    ${r.active ? 'Active' : 'Inactive'}
                </span>
            </td>
            <td class="px-4 py-3 flex gap-2">
                <button class="text-blue-600 hover:underline text-xs" onclick="editRoom(${r.id})">Modifier</button>
                <button class="text-red-500 hover:underline text-xs" onclick="deleteRoom(${r.id}, '${escHtml(r.name)}')">Désactiver</button>
            </td>`;
        tbody.appendChild(tr);
    });

    // Met à jour les <select> de séances
    refreshRoomOptions(rooms);
}

async function editRoom(id) {
    const r = await apiFetch({ request: 'rooms', action: 'get', id });
    if (r.error) return alert(r.error);

    document.getElementById('room-id').value       = r.id;
    document.getElementById('room-name').value     = r.name;
    document.getElementById('room-capacity').value = r.capacity;
    document.getElementById('room-type').value     = r.type;
    document.getElementById('room-active').checked = r.active;
    document.getElementById('modal-room-title').textContent = 'Modifier la salle';

    openModal('modal-room');
}

async function deleteRoom(id, name) {
    if (!confirm(`Désactiver la salle "${name}" ? Les séances associées ne seront pas supprimées.`)) return;
    const res = await apiFetch({ request: 'rooms', action: 'delete', id });
    if (res.error) alert(res.error);
    else loadRooms();
}

document.getElementById('form-room').addEventListener('submit', async e => {
    e.preventDefault();
    const id = document.getElementById('room-id').value;
    const data = {
        name:     document.getElementById('room-name').value.trim(),
        capacity: parseInt(document.getElementById('room-capacity').value),
        type:     document.getElementById('room-type').value,
        active:   document.getElementById('room-active').checked,
    };

    const params = id
        ? { request: 'rooms', action: 'update', id }
        : { request: 'rooms', action: 'add' };

    const res = await apiFetch(params, 'POST', data);

    if (res.error) {
        showError('room', res.error);
    } else {
        closeModal('modal-room');
        resetRoomForm();
        loadRooms();
    }
});

function resetRoomForm() {
    document.getElementById('room-id').value = '';
    document.getElementById('form-room').reset();
    document.getElementById('room-active').checked = true;
    document.getElementById('modal-room-title').textContent = 'Ajouter une salle';
}

document.getElementById('modal-room').addEventListener('click', e => {
    if (e.target === e.currentTarget) { closeModal('modal-room'); resetRoomForm(); }
});

// ─── SÉANCES ──────────────────────────────────────────────────────────────────

async function loadScreenings() {
    const screenings = await apiFetch({ request: 'screenings' });
    const tbody = document.getElementById('screening-list');
    tbody.innerHTML = '';

    if (!Array.isArray(screenings) || screenings.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" class="px-4 py-6 text-center text-gray-400">Aucune séance programmée.</td></tr>';
        return;
    }

    screenings.forEach(s => {
        const dt = new Date(s.start_time.replace(' ', 'T'));
        const formatted = dt.toLocaleString('fr-FR', { dateStyle: 'medium', timeStyle: 'short' });
        const tr = document.createElement('tr');
        tr.className = 'hover:bg-gray-50 transition';
        tr.innerHTML = `
            <td class="px-4 py-3 font-medium text-gray-800">${escHtml(s.movie_title)}</td>
            <td class="px-4 py-3 text-gray-600">${escHtml(s.room_name)}</td>
            <td class="px-4 py-3 text-gray-600">${formatted}</td>
            <td class="px-4 py-3 flex gap-2">
                <button class="text-blue-600 hover:underline text-xs" onclick="editScreening(${s.id})">Modifier</button>
                <button class="text-red-500 hover:underline text-xs" onclick="deleteScreening(${s.id})">Supprimer</button>
            </td>`;
        tbody.appendChild(tr);
    });
}

async function editScreening(id) {
    const s = await apiFetch({ request: 'screenings', action: 'get', id });
    if (s.error) return alert(s.error);

    document.getElementById('screening-id').value    = s.id;
    document.getElementById('screening-movie').value = s.movie_id;
    document.getElementById('screening-room').value  = s.room_id;
    // Convertit "2026-06-25 14:00:00" en "2026-06-25T14:00"
    document.getElementById('screening-time').value  = s.start_time.replace(' ', 'T').substring(0, 16);
    document.getElementById('modal-screening-title').textContent = 'Modifier la séance';

    openModal('modal-screening');
}

async function deleteScreening(id) {
    if (!confirm('Supprimer cette séance ?')) return;
    const res = await apiFetch({ request: 'screenings', action: 'delete', id });
    if (res.error) alert(res.error);
    else loadScreenings();
}

document.getElementById('form-screening').addEventListener('submit', async e => {
    e.preventDefault();
    const id = document.getElementById('screening-id').value;
    const rawTime = document.getElementById('screening-time').value; // "2026-06-25T14:00"
    const data = {
        movie_id:   parseInt(document.getElementById('screening-movie').value),
        room_id:    parseInt(document.getElementById('screening-room').value),
        start_time: rawTime.replace('T', ' ') + ':00',
    };

    const params = id
        ? { request: 'screenings', action: 'update', id }
        : { request: 'screenings', action: 'add' };

    const res = await apiFetch(params, 'POST', data);

    if (res.error) {
        showError('screening', res.error);
    } else {
        closeModal('modal-screening');
        resetScreeningForm();
        loadScreenings();
    }
});

function resetScreeningForm() {
    document.getElementById('screening-id').value = '';
    document.getElementById('form-screening').reset();
    document.getElementById('modal-screening-title').textContent = 'Ajouter une séance';
}

document.getElementById('modal-screening').addEventListener('click', e => {
    if (e.target === e.currentTarget) { closeModal('modal-screening'); resetScreeningForm(); }
});

// ─── Populer les <select> film/salle dans le modal séance ─────────────────────

async function refreshMovieOptions() {
    const res = await apiFetch({ request: 'movies', page: 1, limit: 1000 });
    const select = document.getElementById('screening-movie');
    const current = select.value;
    select.innerHTML = '<option value="">-- Choisir un film --</option>';
    (res.data ?? []).forEach(m => {
        const opt = document.createElement('option');
        opt.value = m.id;
        opt.textContent = `${m.title} (${m.duration} min)`;
        select.appendChild(opt);
    });
    if (current) select.value = current;
}

function refreshRoomOptions(rooms) {
    const select = document.getElementById('screening-room');
    const current = select.value;
    select.innerHTML = '<option value="">-- Choisir une salle --</option>';
    rooms.forEach(r => {
        const opt = document.createElement('option');
        opt.value = r.id;
        opt.textContent = `${r.name} (${r.type}, ${r.capacity} places)`;
        select.appendChild(opt);
    });
    if (current) select.value = current;
}

// ─── Initialisation ───────────────────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', () => {
    if (!sessionStorage.getItem('auth')) {
        window.location.href = 'login.php';
        return;
    }
    loadMovies();
    loadRooms();
    loadScreenings();
    refreshMovieOptions();
});
