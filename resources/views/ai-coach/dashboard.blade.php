{{-- resources/views/ai-coach/dashboard.blade.php --}}
<x-registrations-layout>
    <div class="min-h-screen py-12 bg-gradient-to-br from-purple-50 to-blue-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
       <div class="text-center mb-12">
    <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-3xl mb-6">
        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
        </svg>
    </div>
    <h1 class="text-4xl font-bold bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent mb-4">
        🤖 Coach IA Mistral
    </h1>
    <p class="text-xl text-gray-600 max-w-2xl mx-auto">
        Intelligence artificielle avancée pour optimiser vos événements
    </p>
    <div class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-purple-100 text-purple-700 rounded-full text-sm">
        <div class="w-2 h-2 bg-purple-500 rounded-full animate-pulse"></div>
        🔒 API sécurisée - Réponses intelligentes
    </div>
</div>

{{-- Ajouter un indicateur de statut OpenRouter --}}
<div id="ollama-status" class="mb-6 text-center">
    <div class="inline-flex items-center gap-2 px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-sm">
        <div class="animate-spin rounded-full h-3 w-3 border-b-2 border-blue-500"></div>
        Vérification de la connexion openrouter...
    </div>
</div>

<script>
// Remplacer dans votre dashboard.blade.php
async function checkOpenRouterStatus() {
    try {
        const response = await fetch('/ai/openrouter/test');
        const data = await response.json();
        
        const statusElement = document.getElementById('ollama-status');
        
        if (data.status === 'success') {
            statusElement.innerHTML = `
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-green-100 text-green-700 rounded-full text-sm">
                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                    ✅ OpenRouter connecté (${data.model})
                </div>
            `;
        } else {
            statusElement.innerHTML = `
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-yellow-100 text-yellow-700 rounded-full text-sm">
                    <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
                    ⚠️ Mode local - ${data.message || 'OpenRouter non disponible'}
                </div>
            `;
        }
    } catch (error) {
        document.getElementById('ollama-status').innerHTML = `
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-yellow-100 text-yellow-700 rounded-full text-sm">
                <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
                ⚠️ Mode local - Erreur de connexion
            </div>
        `;
    }
}

// Mettre à jour l'initialisation
document.addEventListener('DOMContentLoaded', function() {
    checkOpenRouterStatus();
    loadCoachInsights();
    loadQuickStats();
});


// Les autres fonctions JavaScript restent les mêmes...
</script>


            <!-- Main Dashboard -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
                <!-- Coach Insights -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-xl p-8 border border-purple-100">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-indigo-500 rounded-2xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">🎯 Votre Coach Personnel</h2>
                                <p class="text-gray-600">Analyse intelligente de votre performance</p>
                            </div>
                        </div>

                        <div id="coach-insights" class="min-h-[300px]">
                            <div class="flex items-center justify-center h-64">
                                <div class="text-center">
                                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-600 mx-auto mb-4"></div>
                                    <p class="text-gray-600">Votre coach analyse vos données...</p>
                                </div>
                            </div>
                        </div>

                        <button onclick="loadCoachInsights()" 
                                class="w-full mt-6 px-6 py-3 bg-gradient-to-r from-purple-500 to-indigo-500 text-white rounded-xl hover:shadow-lg transition-all duration-300 font-semibold">
                            🔄 Actualiser l'analyse
                        </button>
                    </div>
                </div>

                <!-- Sidebar Tools -->
                <div class="space-y-8">
                    <!-- Event Ideas Generator -->
                    <div class="bg-white rounded-2xl shadow-xl p-6 border border-green-100">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">💡 Générateur d'Idées</h3>
                        <p class="text-gray-600 text-sm mb-4">Inspirez-vous de vos succès passés</p>
                        
                        <div class="space-y-4">
                            <input type="text" id="idea-theme" placeholder="Thème (optionnel)" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            
                            <button onclick="generateEventIdeas()" 
                                    class="w-full px-4 py-3 bg-green-500 text-white rounded-xl hover:bg-green-600 transition font-semibold">
                                🚀 Générer des idées
                            </button>
                            
                            <div id="event-ideas" class="hidden mt-4 p-4 bg-green-50 rounded-xl">
                                <p id="ideas-content" class="text-green-800 whitespace-pre-line text-sm"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Success Predictor -->
                    <div class="bg-white rounded-2xl shadow-xl p-6 border border-blue-100">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">📊 Prédicteur de Succès</h3>
                        <p class="text-gray-600 text-sm mb-4">Testez votre prochain événement</p>
                        
                        <div class="space-y-3">
                            <input type="text" id="event-title" placeholder="Titre de l'événement" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm">
                            
                            <select id="event-type" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm">
                                <option value="">Type d'événement</option>
                                <option value="workshop">Workshop</option>
                                <option value="conference">Conférence</option>
                                <option value="networking">Networking</option>
                                <option value="formation">Formation</option>
                            </select>
                            
                            <input type="number" id="event-price" placeholder="Prix (€)" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm">
                            
                            <input type="text" id="event-audience" placeholder="Audience cible" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm">

                            <button onclick="predictEventSuccess()" 
                                    class="w-full px-4 py-3 bg-blue-500 text-white rounded-xl hover:bg-blue-600 transition font-semibold text-sm">
                                🔮 Prédire le succès
                            </button>
                            
                            <div id="success-prediction" class="hidden mt-4 p-4 bg-blue-50 rounded-xl">
                                <p id="prediction-content" class="text-blue-800 whitespace-pre-line text-sm"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white rounded-2xl shadow-xl p-8 border border-purple-100">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">📈 Votre Performance en un Coup d'Œil</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center p-6 bg-purple-50 rounded-2xl">
                        <div class="text-3xl font-bold text-purple-600 mb-2" id="total-events">-</div>
                        <div class="text-purple-700 font-semibold">Événements</div>
                    </div>
                    <div class="text-center p-6 bg-green-50 rounded-2xl">
                        <div class="text-3xl font-bold text-green-600 mb-2" id="total-participants">-</div>
                        <div class="text-green-700 font-semibold">Participants</div>
                    </div>
                    <div class="text-center p-6 bg-blue-50 rounded-2xl">
                        <div class="text-3xl font-bold text-blue-600 mb-2" id="avg-participation">-</div>
                        <div class="text-blue-700 font-semibold">Moyenne/Événement</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Charger les insights au démarrage
        document.addEventListener('DOMContentLoaded', function() {
            loadCoachInsights();
            loadQuickStats();
        });

        // 1. Insights du Coach
        async function loadCoachInsights() {
            const container = document.getElementById('coach-insights');
            
            try {
                const response = await fetch('/ai/coach/insights');
                const data = await response.json();
                
                if (data.success) {
                    const formattedInsights = data.insights.replace(/\n/g, '<br>');
                    container.innerHTML = `
                        <div class="prose prose-lg max-w-none">
                            <div class="text-gray-700 leading-relaxed">
                                ${formattedInsights}
                            </div>
                        </div>
                    `;
                } else {
                    container.innerHTML = '<div class="text-red-600 text-center p-8">Erreur lors du chargement des insights</div>';
                }
            } catch (error) {
                container.innerHTML = '<div class="text-red-600 text-center p-8">Erreur de connexion</div>';
            }
        }

        // 2. Générer des idées d'événements
        async function generateEventIdeas() {
            const theme = document.getElementById('idea-theme').value;
            const container = document.getElementById('event-ideas');
            const content = document.getElementById('ideas-content');
            
            content.innerHTML = '<div class="flex items-center gap-2 text-green-600"><div class="animate-spin rounded-full h-4 w-4 border-b-2 border-green-500"></div>Génération en cours...</div>';
            container.classList.remove('hidden');

            try {
                const url = theme ? `/ai/coach/ideas?theme=${encodeURIComponent(theme)}` : '/ai/coach/ideas';
                const response = await fetch(url);
                const data = await response.json();
                
                if (data.success) {
                    content.innerHTML = data.ideas.replace(/\n/g, '<br>');
                } else {
                    content.innerHTML = 'Erreur lors de la génération des idées.';
                }
            } catch (error) {
                content.innerHTML = 'Erreur de connexion.';
            }
        }

        // 3. Prédire le succès d'un événement
        async function predictEventSuccess() {
            const eventData = {
                title: document.getElementById('event-title').value,
                type: document.getElementById('event-type').value,
                price: document.getElementById('event-price').value,
                audience: document.getElementById('event-audience').value
            };

            if (!eventData.title || !eventData.type || !eventData.price || !eventData.audience) {
                alert('Veuillez remplir tous les champs');
                return;
            }

            const container = document.getElementById('success-prediction');
            const content = document.getElementById('prediction-content');
            
            content.innerHTML = '<div class="flex items-center gap-2 text-blue-600"><div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-500"></div>Analyse en cours...</div>';
            container.classList.remove('hidden');

            try {
                const response = await fetch('/ai/coach/predict', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(eventData)
                });
                
                const data = await response.json();
                
                if (data.success) {
                    content.innerHTML = data.prediction.replace(/\n/g, '<br>');
                } else {
                    content.innerHTML = 'Erreur lors de la prédiction.';
                }
            } catch (error) {
                content.innerHTML = 'Erreur de connexion.';
            }
        }

        // 4. Stats rapides
        async function loadQuickStats() {
            // Cette fonction peut être enrichie avec des appels API supplémentaires
            // Pour l'instant, on laisse les valeurs par défaut
        }
    </script>

    <style>
        .prose {
            max-width: none;
        }
        .prose p {
            margin-bottom: 1em;
        }
        .prose br {
            content: "";
            display: block;
            margin-bottom: 0.5em;
        }
    </style>

    // Remplacer le script dans resources/views/ai-coach/dashboard.blade.php
<script>
    // Charger les insights au démarrage
    document.addEventListener('DOMContentLoaded', function() {
        loadCoachInsights();
        loadQuickStats();
    });

    // 1. Insights du Coach
    async function loadCoachInsights() {
        const container = document.getElementById('coach-insights');
        
        try {
            const response = await fetch('/ai/coach/insights');
            const data = await response.json();
            
            if (data.success && data.insights) {
                const formattedInsights = data.insights.replace(/\n/g, '<br>');
                container.innerHTML = `
                    <div class="prose prose-lg max-w-none">
                        <div class="text-gray-700 leading-relaxed">
                            ${formattedInsights}
                        </div>
                    </div>
                `;
            } else {
                // Fallback manuel si l'API échoue
                container.innerHTML = `
                    <div class="prose prose-lg max-w-none">
                        <div class="text-gray-700 leading-relaxed">
                            🎯 <strong>VOTRE COACH IA EST EN MAINTENANCE</strong><br><br>
                            📊 <strong>En attendant, voici nos conseils généraux :</strong><br>
                            • Créez des événements pratiques et interactifs<br>
                            • Communiquez régulièrement avec vos participants<br>
                            • Demandez toujours des feedbacks pour vous améliorer<br><br>
                            💡 <strong>Conseil du jour :</strong> Testez un nouveau format d'événement cette semaine !
                        </div>
                    </div>
                `;
            }
        } catch (error) {
            container.innerHTML = `
                <div class="text-center p-8">
                    <div class="text-yellow-600 text-lg mb-4">⚠️ Service temporairement indisponible</div>
                    <p class="text-gray-600">Veuillez réessayer dans quelques minutes.</p>
                </div>
            `;
        }
    }

    // 2. Stats rapides
    async function loadQuickStats() {
        try {
            const response = await fetch('/ai/coach/stats');
            const data = await response.json();
            
            if (data.success) {
                document.getElementById('total-events').textContent = data.stats.total_events;
                document.getElementById('total-participants').textContent = data.stats.total_participants;
                document.getElementById('avg-participation').textContent = data.stats.avg_participation;
            } else {
                // Valeurs par défaut
                document.getElementById('total-events').textContent = '0';
                document.getElementById('total-participants').textContent = '0';
                document.getElementById('avg-participation').textContent = '0';
            }
        } catch (error) {
            document.getElementById('total-events').textContent = '0';
            document.getElementById('total-participants').textContent = '0';
            document.getElementById('avg-participation').textContent = '0';
        }
    }

    // 3. Générer des idées d'événements
    async function generateEventIdeas() {
        const theme = document.getElementById('idea-theme').value;
        const container = document.getElementById('event-ideas');
        const content = document.getElementById('ideas-content');
        
        content.innerHTML = '<div class="flex items-center gap-2 text-green-600"><div class="animate-spin rounded-full h-4 w-4 border-b-2 border-green-500"></div>Génération en cours...</div>';
        container.classList.remove('hidden');

        try {
            const url = theme ? `/ai/coach/ideas?theme=${encodeURIComponent(theme)}` : '/ai/coach/ideas';
            const response = await fetch(url);
            const data = await response.json();
            
            if (data.success && data.ideas) {
                content.innerHTML = data.ideas.replace(/\n/g, '<br>');
            } else {
                content.innerHTML = '💡 <strong>IDÉES POUR VOUS :</strong><br>• Workshop pratique<br>• Session networking<br>• Conférence interactive';
            }
        } catch (error) {
            content.innerHTML = '💡 <strong>IDÉES INSPIRANTES :</strong><br>• Atelier découverte<br>• Masterclass spécialisée<br>• Événement communautaire';
        }
    }

    // 4. Prédire le succès d'un événement
    async function predictEventSuccess() {
        const eventData = {
            title: document.getElementById('event-title').value,
            type: document.getElementById('event-type').value,
            price: document.getElementById('event-price').value,
            audience: document.getElementById('event-audience').value
        };

        if (!eventData.title || !eventData.type || !eventData.price || !eventData.audience) {
            alert('Veuillez remplir tous les champs');
            return;
        }

        const container = document.getElementById('success-prediction');
        const content = document.getElementById('prediction-content');
        
        content.innerHTML = '<div class="flex items-center gap-2 text-blue-600"><div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-500"></div>Analyse en cours...</div>';
        container.classList.remove('hidden');

        try {
            const response = await fetch('/ai/coach/predict', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(eventData)
            });
            
            const data = await response.json();
            
            if (data.success && data.prediction) {
                content.innerHTML = data.prediction.replace(/\n/g, '<br>');
            } else {
                content.innerHTML = '🔮 <strong>PRÉDICTION :</strong><br>Votre événement a un bon potentiel !<br>Concentrez-vous sur la communication préalable.';
            }
        } catch (error) {
            content.innerHTML = '🔮 <strong>CONSEIL :</strong><br>Votre événement semble prometteur.<br>Misez sur le bouche-à-oreille !';
        }
    }
</script>
</x-registrations-layout>