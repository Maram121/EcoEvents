@extends('admin.layouts.app')

@section('title', 'Statistiques de Présence')
@section('page-title', 'Statistiques de Présence')
@section('page-description', 'Analytiques et rapports de présence détaillés')

@section('content')
<div class="space-y-6">
    <!-- Enhanced Header -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
        <div class="space-y-2">
            <div class="flex items-center space-x-3">
                <div class="p-2 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Statistiques de Présence</h1>
            </div>
            <p class="text-gray-600 flex items-center space-x-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
                <span>Analyses détaillées et rapports de participation</span>
            </p>
        </div>
        
        <div class="flex items-center space-x-3">
            @if($eventId)
            <div class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                Événement #{{ $eventId }}
            </div>
            @endif
            <a href="{{ route('admin.attendances.index', ['event_id' => $eventId]) }}" 
               class="flex items-center space-x-2 px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all duration-200 shadow-sm hover:shadow-md">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span class="font-medium">Retour aux présences</span>
            </a>
        </div>
    </div>

    <!-- Enhanced Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Registrations -->
        <div class="glass-effect rounded-xl p-6 border-l-4 border-blue-500 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <span class="text-sm font-medium text-blue-600 bg-blue-100 px-2 py-1 rounded-full">Total</span>
            </div>
            <div class="text-3xl font-bold text-gray-900 mb-1">{{ $totalRegistrations }}</div>
            <div class="text-sm text-gray-600">Inscriptions totales</div>
            <div class="mt-2 text-xs text-gray-500">Tous les participants inscrits</div>
        </div>

        <!-- Checked In -->
        <div class="glass-effect rounded-xl p-6 border-l-4 border-green-500 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-sm font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full">Présent</span>
            </div>
            <div class="text-3xl font-bold text-gray-900 mb-1">{{ $checkedIn }}</div>
            <div class="text-sm text-gray-600">Participants présents</div>
            <div class="mt-2 text-xs text-gray-500">Check-in effectué</div>
        </div>

        <!-- Absent -->
        <div class="glass-effect rounded-xl p-6 border-l-4 border-red-500 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-red-100 rounded-lg">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <span class="text-sm font-medium text-red-600 bg-red-100 px-2 py-1 rounded-full">Absent</span>
            </div>
            <div class="text-3xl font-bold text-gray-900 mb-1">{{ $totalRegistrations - $checkedIn }}</div>
            <div class="text-sm text-gray-600">Participants absents</div>
            <div class="mt-2 text-xs text-gray-500">En attente de check-in</div>
        </div>

        <!-- Attendance Rate -->
        <div class="glass-effect rounded-xl p-6 border-l-4 border-purple-500 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-purple-100 rounded-lg">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                    </svg>
                </div>
                <span class="text-sm font-medium text-purple-600 bg-purple-100 px-2 py-1 rounded-full">Taux</span>
            </div>
            <div class="text-3xl font-bold text-gray-900 mb-1">{{ number_format($attendanceRate, 1) }}%</div>
            <div class="text-sm text-gray-600">Taux de présence</div>
            <div class="mt-2 text-xs text-gray-500">Performance globale</div>
        </div>
    </div>

    <!-- Enhanced Progress and Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Progress Bar -->
        <div class="glass-effect rounded-xl p-6 lg:col-span-2">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">Progression de la présence</h3>
                <div class="flex items-center space-x-2 text-sm">
                    <div class="flex items-center space-x-1">
                        <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                        <span class="text-gray-600">Présent</span>
                    </div>
                    <div class="flex items-center space-x-1">
                        <div class="w-3 h-3 bg-gray-300 rounded-full"></div>
                        <span class="text-gray-600">Absent</span>
                    </div>
                </div>
            </div>
            
            <div class="space-y-4">
                <div class="flex justify-between text-sm text-gray-600">
                    <span>0%</span>
                    <span class="font-semibold text-green-600">{{ number_format($attendanceRate, 1) }}% atteint</span>
                    <span>100%</span>
                </div>
                
                <div class="w-full bg-gray-200 rounded-full h-6 overflow-hidden">
                    <div class="bg-gradient-to-r from-green-500 to-emerald-600 h-6 rounded-full transition-all duration-1000 ease-out flex items-center justify-end pr-2" 
                         style="width: {{ $attendanceRate }}%">
                        @if($attendanceRate > 15)
                        <span class="text-xs font-bold text-white">{{ number_format($attendanceRate, 1) }}%</span>
                        @endif
                    </div>
                </div>
                
                <div class="grid grid-cols-4 gap-2 text-center text-xs text-gray-600">
                    <div>25%</div>
                    <div>50%</div>
                    <div>75%</div>
                    <div>100%</div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="glass-effect rounded-xl p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Résumé rapide</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                    <span class="text-sm font-medium text-blue-700">Inscriptions</span>
                    <span class="font-bold text-blue-700">{{ $totalRegistrations }}</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                    <span class="text-sm font-medium text-green-700">Présents</span>
                    <span class="font-bold text-green-700">{{ $checkedIn }}</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-red-50 rounded-lg">
                    <span class="text-sm font-medium text-red-700">Absents</span>
                    <span class="font-bold text-red-700">{{ $totalRegistrations - $checkedIn }}</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-purple-50 rounded-lg">
                    <span class="text-sm font-medium text-purple-700">Taux</span>
                    <span class="font-bold text-purple-700">{{ number_format($attendanceRate, 1) }}%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Distribution and Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Distribution Chart -->
        <div class="glass-effect rounded-xl p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Répartition des participants</h3>
            <div class="space-y-4">
                <!-- Present Bar -->
                <div class="space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="font-medium text-green-600">Présents</span>
                        <span class="text-gray-600">{{ $checkedIn }} ({{ number_format($checkedIn/$totalRegistrations*100, 1) }}%)</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-green-500 h-3 rounded-full transition-all duration-700" 
                             style="width: {{ $checkedIn/$totalRegistrations*100 }}%"></div>
                    </div>
                </div>
                
                <!-- Absent Bar -->
                <div class="space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="font-medium text-red-600">Absents</span>
                        <span class="text-gray-600">{{ $totalRegistrations - $checkedIn }} ({{ number_format(($totalRegistrations - $checkedIn)/$totalRegistrations*100, 1) }}%)</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-red-500 h-3 rounded-full transition-all duration-700" 
                             style="width: {{ ($totalRegistrations - $checkedIn)/$totalRegistrations*100 }}%"></div>
                    </div>
                </div>
            </div>
            
            <!-- Summary -->
            <div class="mt-6 p-4 bg-gradient-to-r from-gray-50 to-blue-50 rounded-lg border">
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-900">{{ $totalRegistrations }}</div>
                    <div class="text-sm text-gray-600">Participants au total</div>
                </div>
            </div>
        </div>

        <!-- Enhanced Quick Actions -->
        <div class="glass-effect rounded-xl p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Actions rapides</h3>
            <div class="space-y-3">
                <a href="{{ route('admin.attendances.index', ['event_id' => $eventId]) }}" 
                   class="flex items-center justify-between p-4 bg-white border border-gray-300 rounded-lg hover:border-blue-500 hover:shadow-md transition-all duration-200 group">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-blue-100 rounded-lg group-hover:bg-blue-500 transition-colors">
                            <svg class="w-5 h-5 text-blue-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <div>
                            <div class="font-medium text-gray-900">Gérer les présences</div>
                            <div class="text-sm text-gray-600">Voir et modifier les check-ins</div>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                <button onclick="exportStatistics()" 
                        class="flex items-center justify-between w-full p-4 bg-white border border-gray-300 rounded-lg hover:border-green-500 hover:shadow-md transition-all duration-200 group">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-green-100 rounded-lg group-hover:bg-green-500 transition-colors">
                            <svg class="w-5 h-5 text-green-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="font-medium text-gray-900">Exporter les stats</div>
                            <div class="text-sm text-gray-600">Télécharger en PDF/Excel</div>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>

                <a href="#" 
                   class="flex items-center justify-between p-4 bg-white border border-gray-300 rounded-lg hover:border-purple-500 hover:shadow-md transition-all duration-200 group">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-purple-100 rounded-lg group-hover:bg-purple-500 transition-colors">
                            <svg class="w-5 h-5 text-purple-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="font-medium text-gray-900">Détails de l'événement</div>
                            <div class="text-sm text-gray-600">Voir les informations</div>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Performance Indicators -->
    <div class="glass-effect rounded-xl p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-6">Indicateurs de performance</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="text-center p-4 bg-gradient-to-br from-green-50 to-emerald-100 rounded-lg border border-green-200">
                <div class="text-2xl font-bold text-green-700">{{ number_format($attendanceRate, 1) }}%</div>
                <div class="text-sm text-green-600 font-medium">Taux de présence</div>
                <div class="text-xs text-green-500 mt-1">Objectif atteint</div>
            </div>
            <div class="text-center p-4 bg-gradient-to-br from-blue-50 to-cyan-100 rounded-lg border border-blue-200">
                <div class="text-2xl font-bold text-blue-700">{{ $checkedIn }}</div>
                <div class="text-sm text-blue-600 font-medium">Participations</div>
                <div class="text-xs text-blue-500 mt-1">Engagement réel</div>
            </div>
            <div class="text-center p-4 bg-gradient-to-br from-purple-50 to-indigo-100 rounded-lg border border-purple-200">
                <div class="text-2xl font-bold text-purple-700">{{ $totalRegistrations }}</div>
                <div class="text-sm text-purple-600 font-medium">Potentiel total</div>
                <div class="text-xs text-purple-500 mt-1">Audience cible</div>
            </div>
        </div>
    </div>
</div>

<script>
function exportStatistics() {
    // Simple alert for now - you can implement actual export functionality
    alert('Fonctionnalité d\'export à implémenter!');
    
    // For future implementation:
}

// Add some interactive animations
document.addEventListener('DOMContentLoaded', function() {
    // Animate progress bars on load
    const progressBars = document.querySelectorAll('.bg-green-500, .bg-red-500');
    progressBars.forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0%';
        setTimeout(() => {
            bar.style.width = width;
        }, 300);
    });
});
</script>

<style>
.glass-effect {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

.glass-effect:hover {
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}
</style>
@endsection