{{-- resources/views/attendance/organizer-dashboard.blade.php --}}
<x-registrations-layout>
    <x-slot name="title">
        Dashboard Organisateur - EcoEvents
    </x-slot>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    📊 Tableau de Bord Organisateur
                </h2>
                <p class="text-sm text-gray-600 mt-1">Optimisez vos événements avec l'IA</p>
            </div>
            <div class="flex items-center space-x-3">
                <div class="text-sm text-gray-500">
                    <span class="inline-block w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                    IA Active
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Quick Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Événements Ce Mois -->
                <div class="bg-white overflow-hidden shadow-lg rounded-2xl border border-gray-100 hover:shadow-xl transition-all duration-300">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-semibold uppercase tracking-wide">Événements</p>
                                <p class="text-3xl font-bold text-gray-900 mt-2" id="events-this-month">-</p>
                                <p class="text-green-600 text-sm font-medium mt-1">
                                    <span class="inline-flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"/>
                                        </svg>
                                        Ce mois
                                    </span>
                                </p>
                            </div>
                            <div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center">
                                <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Taux de Présence -->
                <div class="bg-white overflow-hidden shadow-lg rounded-2xl border border-gray-100 hover:shadow-xl transition-all duration-300">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-semibold uppercase tracking-wide">Taux de Présence</p>
                                <p class="text-3xl font-bold text-gray-900 mt-2" id="attendance-rate">-</p>
                                <div class="w-full bg-gray-200 rounded-full h-2 mt-3">
                                    <div id="attendance-bar" class="bg-gradient-to-r from-green-400 to-emerald-500 h-2 rounded-full transition-all duration-1000" style="width: 0%"></div>
                                </div>
                            </div>
                            <div class="w-14 h-14 bg-green-50 rounded-xl flex items-center justify-center">
                                <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-emerald-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Participants Totaux -->
                <div class="bg-white overflow-hidden shadow-lg rounded-2xl border border-gray-100 hover:shadow-xl transition-all duration-300">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-semibold uppercase tracking-wide">Participants</p>
                                <p class="text-3xl font-bold text-gray-900 mt-2" id="total-participants">-</p>
                                <p class="text-blue-600 text-sm font-medium mt-1">
                                    <span class="inline-flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"/>
                                        </svg>
                                        Engagés
                                    </span>
                                </p>
                            </div>
                            <div class="w-14 h-14 bg-purple-50 rounded-xl flex items-center justify-center">
                                <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-indigo-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-2a6 6 0 0112 0v2zm0 0h6v-2a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Satisfaction -->
                <div class="bg-white overflow-hidden shadow-lg rounded-2xl border border-gray-100 hover:shadow-xl transition-all duration-300">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-semibold uppercase tracking-wide">Satisfaction</p>
                                <p class="text-3xl font-bold text-gray-900 mt-2" id="avg-feedback">-</p>
                                <div class="flex items-center mt-1">
                                    <div class="flex text-yellow-400" id="feedback-stars">
                                        <!-- Stars will be populated by JavaScript -->
                                    </div>
                                </div>
                            </div>
                            <div class="w-14 h-14 bg-orange-50 rounded-xl flex items-center justify-center">
                                <div class="w-10 h-10 bg-gradient-to-r from-orange-500 to-amber-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                
                <!-- AI Insights Panel -->
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-lg rounded-2xl border border-gray-100">
                        <div class="bg-gradient-to-r from-purple-600 to-indigo-600 px-6 py-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-white">Assistant IA Événementiel</h3>
                                        <p class="text-purple-200 text-sm">Recommandations personnalisées en temps réel</p>
                                    </div>
                                </div>
                                <div class="w-8 h-8 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-white animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="p-6">
                            <div id="ai-insights" class="space-y-4">
                                <!-- Loading State -->
                                <div class="flex items-center justify-center py-12">
                                    <div class="text-center">
                                        <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-purple-100 to-indigo-100 rounded-2xl mb-4">
                                            <svg class="w-8 h-8 text-purple-600 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                            </svg>
                                        </div>
                                        <h4 class="text-lg font-semibold text-gray-900 mb-2">Analyse en cours</h4>
                                        <p class="text-gray-600">Notre IA analyse vos données pour des recommandations optimisées</p>
                                    </div>
                                </div>
                            </div>

                            <button onclick="loadOptimizationTips()" 
                                    class="w-full mt-6 px-6 py-3 bg-gradient-to-r from-purple-500 to-indigo-500 text-white rounded-xl hover:shadow-lg transition-all duration-300 font-semibold flex items-center justify-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                <span>Actualiser l'analyse IA</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions Sidebar -->
                <div class="space-y-6">
                    <!-- No-Show Prediction Card -->
                    <div class="bg-white overflow-hidden shadow-lg rounded-2xl border border-gray-100">
                        <div class="p-6">
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="w-10 h-10 bg-red-50 rounded-xl flex items-center justify-center">
                                    <div class="w-8 h-8 bg-gradient-to-r from-red-500 to-pink-500 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900">Prédiction No-Shows</h3>
                                    <p class="text-gray-600 text-sm">Identifiez les risques d'absence</p>
                                </div>
                            </div>

                            <select id="event-select" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent text-sm mb-4">
                                <option value="">Sélectionner un événement</option>
                            </select>

                            <button onclick="predictNoShows()" 
                                    class="w-full px-4 py-3 bg-gradient-to-r from-red-500 to-pink-500 text-white rounded-xl hover:shadow-lg transition-all duration-300 font-semibold text-sm flex items-center justify-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                <span>Analyser les risques</span>
                            </button>

                            <div id="no-show-results" class="hidden mt-4 p-4 bg-red-50 border border-red-200 rounded-xl">
                                <div class="flex items-center space-x-2 mb-3">
                                    <div class="w-6 h-6 bg-red-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                        </svg>
                                    </div>
                                    <h4 class="font-semibold text-red-800">Rapport d'analyse</h4>
                                </div>
                                <p id="no-show-content" class="text-red-700 text-sm whitespace-pre-line"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Trends Analysis Card -->
                    <div class="bg-white overflow-hidden shadow-lg rounded-2xl border border-gray-100">
                        <div class="p-6">
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                                    <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900">Tendances</h3>
                                    <p class="text-gray-600 text-sm">Évolution de votre performance</p>
                                </div>
                            </div>

                            <button onclick="loadTrends()" 
                                    class="w-full px-4 py-3 bg-gradient-to-r from-blue-500 to-cyan-500 text-white rounded-xl hover:shadow-lg transition-all duration-300 font-semibold text-sm flex items-center justify-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                                </svg>
                                <span>Voir les tendances</span>
                            </button>

                            <div id="trends-results" class="hidden mt-4 p-4 bg-blue-50 border border-blue-200 rounded-xl">
                                <div class="flex items-center space-x-2 mb-3">
                                    <div class="w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                    </div>
                                    <h4 class="font-semibold text-blue-800">Analyse des tendances</h4>
                                </div>
                                <p id="trends-content" class="text-blue-700 text-sm whitespace-pre-line"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Feedback Analysis Section -->
            <div class="bg-white overflow-hidden shadow-lg rounded-2xl border border-gray-100 mb-8">
                <div class="bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white">Analyse des Feedbacks</h3>
                            <p class="text-green-200 text-sm">Insights basés sur les retours participants</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Sélectionner un événement</label>
                            <select id="feedback-event-select" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="">Choisir un événement</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button onclick="analyzeFeedback()" 
                                    class="w-full px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-xl hover:shadow-lg transition-all duration-300 font-semibold flex items-center justify-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Analyser les feedbacks</span>
                            </button>
                        </div>
                    </div>

                    <div id="feedback-analysis" class="hidden mt-6 p-6 bg-green-50 border border-green-200 rounded-xl">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h4 class="text-lg font-semibold text-green-800">Rapport d'analyse</h4>
                        </div>
                        <p id="feedback-content" class="text-green-700 whitespace-pre-line"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Load events on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadEvents();
            loadOptimizationTips();
            loadStats();
        });

        function loadEvents() {
            fetch('/api/my-events')
                .then(r => r.json())
                .then(data => {
                    const selects = ['event-select', 'feedback-event-select'];
                    selects.forEach(selectId => {
                        const select = document.getElementById(selectId);
                        select.innerHTML = '<option value="">Choisir un événement...</option>';
                        data.events.forEach(event => {
                            const option = document.createElement('option');
                            option.value = event.id;
                            option.textContent = event.title;
                            select.appendChild(option);
                        });
                    });
                });
        }

       function loadOptimizationTips() {
    const container = document.getElementById('ai-insights');
    
    container.innerHTML = `
        <div class="flex items-center justify-center py-8">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-gradient-to-r from-purple-100 to-indigo-100 rounded-xl mb-3">
                    <svg class="w-6 h-6 text-purple-600 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </div>
                <p class="text-gray-600 text-sm">L'IA analyse vos données...</p>
            </div>
        </div>
    `;
    
    // RETOURNER la promesse pour pouvoir l'utiliser ailleurs
    return fetch('/ai/attendance/optimization-tips')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                const formattedTips = data.tips
                    .replace(/\*\*(.*?)\*\*/g, '<strong class="font-bold text-gray-900">$1</strong>')
                    .replace(/\n/g, '<br>');
                
                container.innerHTML = `
                    <div class="space-y-4">
                        <div class="bg-gradient-to-r from-purple-50 to-indigo-50 border-l-4 border-purple-500 rounded-xl p-5">
                            <div class="flex items-start space-x-3">
                                <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center flex-shrink-0 shadow-sm">
                                    <span class="text-lg">🎯</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="prose prose-sm max-w-none text-gray-700 leading-relaxed">
                                        <div class="text-sm space-y-2">
                                            ${formattedTips}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                // Retourner les données pour utilisation externe
                return { success: true, tips: data.tips, formattedTips: formattedTips };
            } else {
                throw new Error('API returned unsuccessful response');
            }
        })
        .catch(error => {
            console.error('Error loading optimization tips:', error);
            container.innerHTML = `
                <div class="text-center py-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-gray-100 to-gray-200 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <span class="text-xl">🤖</span>
                    </div>
                    <p class="text-gray-600 text-sm">Service IA temporairement indisponible</p>
                </div>
            `;
            
            // Retourner l'erreur pour traitement externe
            return { success: false, error: error.message };
        });
}

       function loadStats() {
    fetch('/api/organizer-stats')
        .then(r => {
            if (!r.ok) {
                throw new Error('Network response was not ok');
            }
            return r.json();
        })
        .then(data => {
            console.log('Stats data:', data); // Debug log
            
            // Update stats with fallback values
            const eventsThisMonth = data.events_this_month || 0;
            const attendanceRate = data.attendance_rate || 0;
            const totalParticipants = data.total_participants || 0;
            const avgFeedback = data.avg_feedback || 0;

            document.getElementById('events-this-month').textContent = eventsThisMonth;
            document.getElementById('attendance-rate').textContent = attendanceRate + '%';
            document.getElementById('total-participants').textContent = totalParticipants;
            document.getElementById('avg-feedback').textContent = avgFeedback.toFixed(1) + '/5';
            
            // Animate attendance bar
            const attendanceBar = document.getElementById('attendance-bar');
            setTimeout(() => {
                attendanceBar.style.width = attendanceRate + '%';
            }, 500);
            
            // Update stars
            const starsContainer = document.getElementById('feedback-stars');
            starsContainer.innerHTML = '';
            for (let i = 1; i <= 5; i++) {
                const star = document.createElement('span');
                if (i <= Math.floor(avgFeedback)) {
                    star.innerHTML = '★';
                } else if (i - 0.5 <= avgFeedback) {
                    star.innerHTML = '⯨';
                } else {
                    star.innerHTML = '☆';
                }
                starsContainer.appendChild(star);
            }
        })
        .catch(error => {
            console.error('Error loading stats:', error);
            // Set fallback values
            document.getElementById('events-this-month').textContent = '0';
            document.getElementById('attendance-rate').textContent = '0%';
            document.getElementById('total-participants').textContent = '0';
            document.getElementById('avg-feedback').textContent = '0.0/5';
            document.getElementById('attendance-bar').style.width = '0%';
        });
}

        function predictNoShows() {
            const eventId = document.getElementById('event-select').value;
            if (!eventId) {
                alert('Veuillez sélectionner un événement');
                return;
            }

            const container = document.getElementById('no-show-results');
            const content = document.getElementById('no-show-content');
            
            content.innerHTML = '<div class="flex items-center space-x-2 text-red-600"><div class="animate-spin rounded-full h-4 w-4 border-b-2 border-red-500"></div>Analyse en cours...</div>';
            container.classList.remove('hidden');

            fetch(`/ai/attendance/predict-no-shows/${eventId}`)
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        content.innerHTML = data.prediction.replace(/\n/g, '<br>');
                    }
                });
        }

        function loadTrends() {
            const container = document.getElementById('trends-results');
            const content = document.getElementById('trends-content');
            
            content.innerHTML = '<div class="flex items-center space-x-2 text-blue-600"><div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-500"></div>Analyse en cours...</div>';
            container.classList.remove('hidden');

            fetch('/ai/attendance/trends')
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        content.innerHTML = data.trends.replace(/\n/g, '<br>');
                    }
                });
        }

        function analyzeFeedback() {
            const eventId = document.getElementById('feedback-event-select').value;
            if (!eventId) {
                alert('Veuillez sélectionner un événement');
                return;
            }

            const container = document.getElementById('feedback-analysis');
            const content = document.getElementById('feedback-content');
            
            content.innerHTML = '<div class="flex items-center space-x-2 text-green-600"><div class="animate-spin rounded-full h-4 w-4 border-b-2 border-green-500"></div>Analyse en cours...</div>';
            container.classList.remove('hidden');

            fetch(`/ai/feedback/analyze/${eventId}`)
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        content.innerHTML = data.analysis.replace(/\n/g, '<br>');
                    }
                });
        }
    </script>
</x-registrations-layout>