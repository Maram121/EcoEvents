{{-- resources/views/attendance/participant-dashboard.blade.php --}}
<x-registrations-layout>
    <x-slot name="title">
        Mes Événements - EcoEvents
    </x-slot>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    🎯 Mes Événements
                </h2>
                <p class="text-sm text-gray-600 mt-1">Découvrez des événements qui vous correspondent</p>
            </div>
            <div class="flex items-center space-x-3">
                <div class="text-sm text-gray-500">
                    <span class="inline-block w-2 h-2 bg-blue-400 rounded-full animate-pulse"></span>
                    Recommandations actives
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            
            <!-- AI Recommendations Section -->
            <div class="bg-white overflow-hidden shadow-lg rounded-2xl border border-gray-100 mb-8">
                <div class="bg-gradient-to-r from-blue-600 to-cyan-600 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-white">Recommandations Personnalisées</h3>
                                <p class="text-blue-200 text-sm">Basées sur vos préférences et historique</p>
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
                    <div id="recommendations-container" class="space-y-4">
                        <!-- Loading State -->
                        <div class="flex items-center justify-center py-12">
                            <div class="text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-blue-100 to-cyan-100 rounded-2xl mb-4">
                                    <svg class="w-8 h-8 text-blue-600 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">Analyse en cours</h4>
                                <p class="text-gray-600">Notre IA sélectionne les meilleurs événements pour vous</p>
                            </div>
                        </div>
                    </div>

                    <button onclick="loadRecommendations()" 
                            class="w-full mt-6 px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-500 text-white rounded-xl hover:shadow-lg transition-all duration-300 font-semibold flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span>Actualiser les recommandations</span>
                    </button>
                </div>
            </div>

            <!-- My Registrations Section -->
            <div class="bg-white overflow-hidden shadow-lg rounded-2xl border border-gray-100 mb-8">
                <div class="bg-gradient-to-r from-purple-600 to-indigo-600 px-6 py-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white">Mes Inscriptions</h3>
                            <p class="text-purple-200 text-sm">Vos événements à venir et passés</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6" id="registrations-container">
                        <!-- Loading State -->
                        <div class="col-span-2 flex items-center justify-center py-12">
                            <div class="text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-gray-100 to-gray-200 rounded-2xl mb-4">
                                    <svg class="w-8 h-8 text-gray-400 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">Chargement en cours</h4>
                                <p class="text-gray-600">Récupération de vos inscriptions...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attendance History Section -->
            <div class="bg-white overflow-hidden shadow-lg rounded-2xl border border-gray-100">
                <div class="bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white">Historique de Présence</h3>
                            <p class="text-green-200 text-sm">Votre participation aux événements</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="space-y-4" id="attendance-history">
                        <!-- Loading State -->
                        <div class="flex items-center justify-center py-12">
                            <div class="text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-gray-100 to-gray-200 rounded-2xl mb-4">
                                    <svg class="w-8 h-8 text-gray-400 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">Chargement en cours</h4>
                                <p class="text-gray-600">Récupération de votre historique...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadRecommendations();
            loadRegistrations();
            loadAttendanceHistory();
        });

       function loadRecommendations() {
    const container = document.getElementById('recommendations-container');
    
    container.innerHTML = `
        <div class="flex items-center justify-center py-8">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-gradient-to-r from-blue-100 to-cyan-100 rounded-xl mb-3">
                    <svg class="w-6 h-6 text-blue-600 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </div>
                <p class="text-gray-600 text-sm">L'IA sélectionne pour vous...</p>
            </div>
        </div>
    `;
    
    fetch('/ai/recommendations/events')
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const formattedRecos = data.recommendations
                    .replace(/\*\*(.*?)\*\*/g, '<strong class="font-bold text-gray-900">$1</strong>')
                    .replace(/\n/g, '<br>');
                
                container.innerHTML = `
                    <div class="bg-gradient-to-r from-blue-50 to-cyan-50 border-l-4 border-blue-500 rounded-xl p-5">
                        <div class="flex items-start space-x-3">
                            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center flex-shrink-0 shadow-sm">
                                <span class="text-lg">🎯</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="prose prose-sm max-w-none text-gray-700 leading-relaxed">
                                    <div class="text-sm space-y-2">
                                        ${formattedRecos}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }
        })
        .catch(() => {
            container.innerHTML = `
                <div class="text-center py-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-gray-100 to-gray-200 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <span class="text-xl">🤖</span>
                    </div>
                    <p class="text-gray-600 text-sm">Recommandations temporairement indisponibles</p>
                </div>
            `;
        });
}

        function loadRegistrations() {
            fetch('/api/my-registrations')
                .then(r => r.json())
                .then(data => {
                    const container = document.getElementById('registrations-container');
                    
                    if (data.registrations.length === 0) {
                        container.innerHTML = `
                            <div class="col-span-2 text-center py-12">
                                <div class="w-24 h-24 bg-gradient-to-r from-gray-100 to-gray-200 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <h4 class="text-xl font-semibold text-gray-900 mb-2">Aucune inscription</h4>
                                <p class="text-gray-600 mb-4">Vous n'êtes pas encore inscrit à des événements</p>
                                <a href="/events" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-500 to-indigo-500 text-white rounded-xl hover:shadow-lg transition-all duration-300 font-semibold">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    Découvrir les événements
                                </a>
                            </div>`;
                        return;
                    }

                    container.innerHTML = data.registrations.map(reg => `
                        <div class="border border-gray-200 rounded-xl p-6 hover:shadow-lg transition-all duration-300 bg-white">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h3 class="font-bold text-gray-900 text-lg mb-2">${reg.event.title}</h3>
                                    <div class="flex items-center text-sm text-gray-600 mb-3">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        ${new Date(reg.event.date).toLocaleDateString('fr-FR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}
                                    </div>
                                    <div class="flex items-center text-sm text-gray-600">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        ${reg.event.location || 'Lieu non spécifié'}
                                    </div>
                                </div>
                                <div class="flex flex-col items-end space-y-2">
                                    <span class="px-3 py-1 ${reg.status === 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'} rounded-full text-xs font-semibold">
                                        ${reg.status === 'confirmed' ? '✓ Confirmé' : '⏳ En attente'}
                                    </span>
                                    <span class="px-3 py-1 ${reg.payment_status === 'paid' ? 'bg-blue-100 text-blue-800' : 'bg-orange-100 text-orange-800'} rounded-full text-xs font-semibold">
                                        ${reg.payment_status === 'paid' ? '💳 Payé' : '💰 En attente'}
                                    </span>
                                </div>
                            </div>
                            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                <span class="text-sm text-gray-500">
                                    Inscrit le ${new Date(reg.registration_date).toLocaleDateString('fr-FR')}
                                </span>
                                <a href="/registrations/${reg.id}" class="text-blue-600 hover:text-blue-700 text-sm font-semibold flex items-center">
                                    Voir détails
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    `).join('');
                });
        }

        function loadAttendanceHistory() {
            fetch('/api/my-attendance')
                .then(r => r.json())
                .then(data => {
                    const container = document.getElementById('attendance-history');
                    
                    if (data.attendance.length === 0) {
                        container.innerHTML = `
                            <div class="text-center py-12">
                                <div class="w-24 h-24 bg-gradient-to-r from-gray-100 to-gray-200 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <h4 class="text-xl font-semibold text-gray-900 mb-2">Aucun historique</h4>
                                <p class="text-gray-600">Votre historique de présence apparaîtra ici</p>
                            </div>`;
                        return;
                    }

                    container.innerHTML = data.attendance.map(att => `
                        <div class="border border-gray-200 rounded-xl p-6 hover:shadow-md transition-all duration-300 bg-white">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-900 text-lg mb-2">${att.event.title}</h4>
                                    <div class="flex items-center text-sm text-gray-600 mb-3">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        ${new Date(att.event.date).toLocaleDateString('fr-FR')}
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="flex items-center gap-3">
                                        ${att.attended ? 
                                            '<span class="inline-flex items-center px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Présent</span>' : 
                                            '<span class="inline-flex items-center px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-semibold"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>Absent</span>'
                                        }
                                        ${att.feedback_rating ? 
                                            `<span class="inline-flex items-center px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-semibold">
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                                ${att.feedback_rating}/5
                                            </span>` : 
                                            ''
                                        }
                                    </div>
                                    ${att.check_in_time ? 
                                        `<p class="text-xs text-gray-500 mt-2">Check-in: ${new Date(att.check_in_time).toLocaleTimeString('fr-FR')}</p>` : 
                                        ''
                                    }
                                </div>
                            </div>
                        </div>
                    `).join('');
                });
        }
    </script>
</x-registrations-layout>