{{-- resources/views/attendance/quick-checkin.blade.php --}}
<x-registrations-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="text-center mb-12">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-500 rounded-2xl mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h1 class="text-4xl font-bold text-slate-900 mb-2">Check-in Rapide</h1>
                <p class="text-lg text-slate-600">Enregistrez les participants en quelques secondes</p>
            </div>

            <!-- Event Selection -->
            <div class="bg-white rounded-xl shadow-sm p-8 border border-slate-200 mb-8">
                <h2 class="text-2xl font-bold text-slate-900 mb-6">Sélectionner un Événement</h2>
                
                <select id="event-select" class="w-full px-4 py-3 border border-slate-300 rounded-lg text-lg mb-6">
                    <option value="">Choisir un événement...</option>
                </select>

                <div id="event-info" class="hidden p-6 bg-blue-50 rounded-lg border border-blue-200">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-slate-600 text-sm">Date et heure</p>
                            <p class="text-lg font-semibold text-slate-900" id="event-date">-</p>
                        </div>
                        <div>
                            <p class="text-slate-600 text-sm">Lieu</p>
                            <p class="text-lg font-semibold text-slate-900" id="event-location">-</p>
                        </div>
                        <div>
                            <p class="text-slate-600 text-sm">Inscriptions</p>
                            <p class="text-lg font-semibold text-slate-900" id="event-registrations">-</p>
                        </div>
                        <div>
                            <p class="text-slate-600 text-sm">Présents</p>
                            <p class="text-lg font-semibold text-slate-900" id="event-checked-in">-</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Check-in Interface -->
            <div id="checkin-interface" class="hidden">
                <!-- Search Bar -->
                <div class="bg-white rounded-xl shadow-sm p-8 border border-slate-200 mb-8">
                    <h2 class="text-2xl font-bold text-slate-900 mb-6">Rechercher un Participant</h2>
                    
                    <div class="flex gap-4">
                        <input type="text" id="search-input" placeholder="Nom, email ou numéro d'inscription..." 
                               class="flex-1 px-4 py-3 border border-slate-300 rounded-lg text-lg focus:ring-2 focus:ring-green-500">
                        <button onclick="searchParticipant()" class="px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition font-semibold">
                            Rechercher
                        </button>
                    </div>

                    <div id="search-results" class="hidden mt-6 space-y-3">
                        <!-- Results will be populated here -->
                    </div>
                </div>

                <!-- Bulk Check-in -->
                <div class="bg-white rounded-xl shadow-sm p-8 border border-slate-200 mb-8">
                    <h2 class="text-2xl font-bold text-slate-900 mb-6">Import en Masse</h2>
                    
                    <div class="border-2 border-dashed border-slate-300 rounded-lg p-8 text-center">
                        <input type="file" id="csv-upload" accept=".csv" class="hidden">
                        <button onclick="document.getElementById('csv-upload').click()" class="px-6 py-3 bg-slate-500 text-white rounded-lg hover:bg-slate-600 transition font-semibold">
                            Importer CSV
                        </button>
                        <p class="text-slate-600 text-sm mt-2">Format: email, nom, statut</p>
                    </div>
                </div>

                <!-- Recent Check-ins -->
                <div class="bg-white rounded-xl shadow-sm p-8 border border-slate-200">
                    <h2 class="text-2xl font-bold text-slate-900 mb-6">Derniers Check-ins</h2>
                    
                    <div id="recent-checkins" class="space-y-3">
                        <p class="text-slate-600 text-center py-8">Aucun check-in pour le moment</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadEvents();
        });

        function loadEvents() {
            fetch('/api/my-events')
                .then(r => r.json())
                .then(data => {
                    const select = document.getElementById('event-select');
                    data.events.forEach(event => {
                        const option = document.createElement('option');
                        option.value = event.id;
                        option.textContent = event.title;
                        select.appendChild(option);
                    });
                });
        }

        document.getElementById('event-select').addEventListener('change', function() {
            if (this.value) {
                loadEventDetails(this.value);
            }
        });

        function loadEventDetails(eventId) {
            fetch(`/api/events/${eventId}`)
                .then(r => r.json())
                .then(data => {
                    document.getElementById('event-date').textContent = new Date(data.event.date).toLocaleDateString('fr-FR', { 
                        weekday: 'long', 
                        year: 'numeric', 
                        month: 'long', 
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                    document.getElementById('event-location').textContent = data.event.location || 'Non spécifié';
                    document.getElementById('event-registrations').textContent = data.event.registrations_count || 0;
                    document.getElementById('event-checked-in').textContent = data.event.checked_in_count || 0;
                    
                    document.getElementById('event-info').classList.remove('hidden');
                    document.getElementById('checkin-interface').classList.remove('hidden');
                });
        }

      // Dans quick-checkin.blade.php - remplacer la fonction searchParticipant
async function searchParticipant() {
    const eventId = document.getElementById('event-select').value;
    const query = document.getElementById('search-input').value.trim();

    if (!eventId) {
        alert('Veuillez d\'abord sélectionner un événement');
        return;
    }

    if (!query) {
        alert('Veuillez entrer un nom, email ou numéro d\'inscription');
        return;
    }

    const resultsContainer = document.getElementById('search-results');
    resultsContainer.innerHTML = '<div class="text-center py-4 text-slate-600">Recherche en cours...</div>';
    resultsContainer.classList.remove('hidden');

    try {
        console.log(`Searching event ${eventId} for: ${query}`);
        
        const response = await fetch(`/api/events/${eventId}/search-registrations?q=${encodeURIComponent(query)}`);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        console.log('Search response:', data);

        if (data.registrations && data.registrations.length === 0) {
            resultsContainer.innerHTML = `
                <div class="text-center py-4">
                    <p class="text-slate-600">Aucun participant trouvé</p>
                    <p class="text-sm text-slate-500 mt-2">Essayez avec un autre terme de recherche</p>
                </div>`;
            return;
        }

        if (data.registrations && data.registrations.length > 0) {
            resultsContainer.innerHTML = data.registrations.map(reg => `
                <div class="border border-slate-200 rounded-lg p-4 flex items-center justify-between">
                    <div>
                        <h4 class="font-semibold text-slate-900">${reg.user.name}</h4>
                        <p class="text-slate-600 text-sm">${reg.user.email}</p>
                        <p class="text-slate-500 text-xs">Inscription #${reg.id} - ${reg.status}</p>
                    </div>
                    <button onclick="checkInParticipant(${reg.id})" 
                            class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition font-semibold ${reg.has_attended ? 'opacity-50 cursor-not-allowed' : ''}"
                            ${reg.has_attended ? 'disabled' : ''}>
                        ${reg.has_attended ? '✓ Déjà check-in' : 'Check-in'}
                    </button>
                </div>
            `).join('');
        } else {
            resultsContainer.innerHTML = '<p class="text-slate-600 text-center py-4">Format de réponse inattendu</p>';
        }

    } catch (error) {
        console.error('Search error:', error);
        resultsContainer.innerHTML = `
            <div class="text-center py-4">
                <p class="text-red-600">Erreur lors de la recherche</p>
                <p class="text-sm text-slate-500 mt-2">${error.message}</p>
            </div>`;
    }
}

        function checkInParticipant(registrationId) {
            fetch(`/attendances/${registrationId}/check-in`, { method: 'POST' })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        addRecentCheckIn(data.registration);
                        document.getElementById('search-input').value = '';
                        document.getElementById('search-results').classList.add('hidden');
                    }
                });
        }

        function addRecentCheckIn(registration) {
            const container = document.getElementById('recent-checkins');
            const item = document.createElement('div');
            item.className = 'border border-green-200 bg-green-50 rounded-lg p-4 flex items-center justify-between';
            item.innerHTML = `
                <div>
                    <h4 class="font-semibold text-slate-900">${registration.user.name}</h4>
                    <p class="text-slate-600 text-sm">${new Date().toLocaleTimeString('fr-FR')}</p>
                </div>
                <span class="text-green-600 font-semibold">✓ Check-in</span>
            `;
            container.insertBefore(item, container.firstChild);
        }
    </script>
</x-registrations-layout>
