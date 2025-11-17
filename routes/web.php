<?php

use App\Models\Registration;
use App\Models\Event;
use Illuminate\Http\Request;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\Admin\AdminResourceController;
use App\Http\Controllers\Admin\AdminEventController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AttendanceController as AdminAttendanceController;
use App\Http\Controllers\OpenRouterCoachController;
use App\Http\Controllers\API\AttendanceAPIController;


use App\Http\Controllers\AttendancePredictionController;
use App\Http\Controllers\FeedbackAnalysisController;
use App\Http\Controllers\EventRecommendationController;


// Admin Routes - ONLY accessible by admins
Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified'])->group(function () {
    // Manual admin check for all routes
    Route::get('/dashboard', function () {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Admin access required');
        }
        return app()->make(App\Http\Controllers\Admin\DashboardController::class)->index();
    })->name('dashboard');

    Route::resource('resources', AdminResourceController::class);
    Route::resource('registrations', AdminRegistrationController::class);
    
    Route::resource('users', UserController::class);
    Route::get('/users/{user}/events', [UserController::class, 'events'])->name('users.events');
    Route::get('/users/{user}/registrations', [UserController::class, 'registrations'])->name('users.registrations');
    Route::get('/users/{user}/articles', [UserController::class, 'articles'])->name('users.articles');
    Route::get('/users/search', [UserController::class, 'search'])->name('users.search');
    
    Route::resource('events', AdminEventController::class);
    Route::patch('/events/{event}/approve', [AdminEventController::class, 'approve'])->name('events.approve');
    Route::post('/events/{event}/reject', [AdminEventController::class, 'reject'])->name('events.reject');
    Route::patch('/events/{event}/status', [AdminEventController::class, 'updateStatus'])->name('events.update-status');

    Route::prefix('attendances')->name('attendances.')->group(function () {
        Route::get('/', [AdminAttendanceController::class, 'index'])->name('index');
        Route::post('/bulk-checkin', [AdminAttendanceController::class, 'bulkCheckIn'])->name('bulk-checkin');
        Route::get('/statistics', [AdminAttendanceController::class, 'statistics'])->name('statistics');
    });

    Route::put('registrations/{registration}/status', [AdminRegistrationController::class, 'updateStatus'])->name('admin.registrations.update-status');
    Route::put('registrations/{registration}/payment-status', [AdminRegistrationController::class, 'updatePaymentStatus'])->name('admin.registrations.update-payment-status');
    
    Route::post('/registrations/{registration}/check-in', [AdminAttendanceController::class, 'checkIn'])->name('registrations.check-in');
    Route::post('/registrations/{registration}/check-out', [AdminAttendanceController::class, 'checkOut'])->name('registrations.check-out');
    Route::post('/registrations/{registration}/feedback', [AdminAttendanceController::class, 'updateFeedback'])->name('registrations.feedback');
});

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('welcome');


// routes/web.php - Add this anywhere in the file

// Dans routes/web.php - Ajouter cette route
// routes/web.php
Route::middleware(['auth'])->prefix('ai')->group(function () {
    Route::get('/coach', [OpenRouterCoachController::class, 'dashboard'])->name('ai.coach');
    Route::get('/coach/insights', [OpenRouterCoachController::class, 'getCoachInsights']);
    Route::get('/coach/ideas', [OpenRouterCoachController::class, 'generateEventIdeas']);
    Route::post('/coach/predict', [OpenRouterCoachController::class, 'predictEventSuccess']);
    Route::get('/coach/stats', [OpenRouterCoachController::class, 'getStats']);

    // Test OpenRouter
    Route::get('/openrouter/test', [OpenRouterCoachController::class, 'testOpenRouterConnection']);
    // Dans routes/web.php

});


Route::middleware(['auth'])->prefix('api')->group(function () {
    
    Route::get('/my-events', [AttendanceAPIController::class, 'getMyEvents']);
    Route::get('/events/{event}', [AttendanceAPIController::class, 'getEventDetails']);
    Route::get('/events/{event}/search-registrations', [AttendanceAPIController::class, 'searchRegistrations']);
    Route::get('/organizer-stats', [AttendanceAPIController::class, 'getOrganizerStats']);
    
    Route::get('/my-registrations', [AttendanceAPIController::class, 'getMyRegistrations']);
    Route::get('/my-attendance', [AttendanceAPIController::class, 'getMyAttendance']);
});

Route::middleware(['auth'])->prefix('ai')->group(function () {

    // ========== ATTENDANCE PREDICTION ==========
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/predict-no-shows/{event}', [AttendancePredictionController::class, 'predictNoShows'])
            ->name('predict-no-shows');

        
        Route::get('/optimization-tips', [AttendancePredictionController::class, 'getOptimizationTips'])
            ->name('optimization-tips');
        
        Route::get('/trends', [AttendancePredictionController::class, 'analyzeTrends'])
            ->name('trends');
        
        Route::get('/reminder/{registration}', [AttendancePredictionController::class, 'generateReminder'])
            ->name('reminder');
        
        Route::post('/bulk-reminders/{event}', [AttendancePredictionController::class, 'sendBulkReminders'])
            ->name('bulk-reminders');
    });

    // ========== FEEDBACK ANALYSIS ==========
    Route::prefix('feedback')->name('feedback.')->group(function () {
        Route::get('/analyze/{event}', [FeedbackAnalysisController::class, 'analyzeFeedback'])
            ->name('analyze');
        
        Route::get('/summary/{event}', [FeedbackAnalysisController::class, 'getFeedbackSummary'])
            ->name('summary');
    });

    // ========== EVENT RECOMMENDATIONS ==========
    Route::prefix('recommendations')->name('recommendations.')->group(function () {
        Route::get('/events', [EventRecommendationController::class, 'getRecommendations'])
            ->name('events');
        
        Route::get('/dashboard', [EventRecommendationController::class, 'getRecommendationsView'])
            ->name('dashboard');
    });

    
});


// User routes (participants and organizers) - Accessible by all authenticated users
Route::middleware(['auth', 'verified'])->group(function () {
     // ========== NOUVELLES ROUTES POUR LES VUES ATTENDANCE ==========
    Route::prefix('attendance')->name('attendance.')->group(function () {
        // Dashboard organisateur
        Route::get('/organizer-dashboard', function () {
            if (!auth()->user()->isOrganizer() && !auth()->user()->isAdmin()) {
                abort(403, 'Accès organisateur requis');
            }
            return view('attendances.organizer-dashboard');
        })->name('organizer-dashboard');

        // Dashboard participant
        Route::get('/participant-dashboard', function () {
            return view('attendances.participant-dashboard');
        })->name('participant-dashboard');

        // Check-in rapide
        Route::get('/quick-checkin', function () {
            if (!auth()->user()->isOrganizer() && !auth()->user()->isAdmin()) {
                abort(403, 'Accès organisateur requis');
            }
            return view('attendances.quick-checkin');
        })->name('quick-checkin');
    
    // Dans routes/web.php - Route temporaire
Route::get('/debug-event-data/{eventId?}', function($eventId = null) {
    $user = Auth::user();
    
    echo "<h1>Debug Données Événement</h1>";
    echo "<p>Utilisateur: {$user->name} (ID: {$user->id})</p>";
    echo "<p>Rôle: " . ($user->isOrganizer() ? 'Organisateur' : ($user->isAdmin() ? 'Admin' : 'Participant')) . "</p>";
    
    // Événements de l'utilisateur
    $events = App\Models\Event::where('user_id', $user->id)->get();
    echo "<h2>Événements de l'organisateur ({$events->count()})</h2>";
    
    foreach ($events as $event) {
        echo "<div style='border:1px solid blue; padding:10px; margin:5px;'>";
        echo "<h3>{$event->title} (ID: {$event->id})</h3>";
        echo "<p>Date: {$event->date}</p>";
        
        $registrations = $event->registrations()->with('user')->get();
        echo "<p>Inscriptions totales: {$registrations->count()}</p>";
        
        foreach ($registrations as $reg) {
            $statusColor = $reg->status === 'confirmed' ? 'green' : 'orange';
            echo "<div style='border:1px solid {$statusColor}; padding:5px; margin:2px;'>";
            echo "ID: {$reg->id} - {$reg->user->name} - <strong style='color:{$statusColor}'>{$reg->status}</strong>";
            echo "</div>";
        }
        
        echo "</div>";
    }
    
    // Si un eventId est spécifié, montrer les détails
    if ($eventId) {
        $specificEvent = App\Models\Event::with(['registrations.user'])->find($eventId);
        if ($specificEvent) {
            echo "<h2>Détails de l'événement {$eventId}</h2>";
            echo "<pre>" . json_encode($specificEvent->toArray(), JSON_PRETTY_PRINT) . "</pre>";
        }
    }
});
    
    });


    // Redirect admins to admin area
    Route::get('/home', function () {
        if (auth()->user()->isAdmin()) {
            return redirect('/admin/dashboard');
        }
        return view('home');
    })->name('home');

    Route::get('/dashboard', function () {
        if (auth()->user()->isAdmin()) {
            return redirect('/admin/dashboard');
        }
        return view('dashboard');
    })->name('dashboard');

    Route::resource('resources', ResourceController::class);

    // Events - accessible by all
    Route::resource('events', EventController::class);
    Route::get('/events/pending', [EventController::class, 'pending'])->name('events.pending');

    // Articles
    Route::resource('articles', ArticleController::class);
    Route::resource('partners', PartnerController::class);

    // ========== REGISTRATION MODULE ==========
 
    
    Route::get('/registrations/create/{event}', [RegistrationController::class, 'create'])
        ->name('registrations.create');
    
    Route::post('/registrations', [RegistrationController::class, 'store'])
        ->name('registrations.store');

    // Organizer routes - protected with manual checks
    Route::get('/registrations', function () {
        if (!auth()->user()->isOrganizer() && !auth()->user()->isAdmin()) {
            abort(403, 'Organizer access required');
        }
        return app()->make(RegistrationController::class)->index();
    })->name('registrations.index');
    
    Route::get('/registrations/{registration}/edit', function (Registration $registration) {
        if (!auth()->user()->isOrganizer() && !auth()->user()->isAdmin()) {
            abort(403, 'Organizer access required');
        }
        return app()->make(RegistrationController::class)->edit($registration);
    })->name('registrations.edit');
    
    Route::put('/registrations/{registration}', function (Request $request, Registration $registration) {
        if (!auth()->user()->isOrganizer() && !auth()->user()->isAdmin()) {
            abort(403, 'Organizer access required');
        }
        return app()->make(RegistrationController::class)->update($request, $registration);
    })->name('registrations.update');
    
    Route::post('/registrations/{registration}/status', function (Request $request, Registration $registration) {
        if (!auth()->user()->isOrganizer() && !auth()->user()->isAdmin()) {
            abort(403, 'Organizer access required');
        }
        return app()->make(RegistrationController::class)->updateStatus($request, $registration);
    })->name('registrations.update-status');
    
    Route::post('/registrations/{registration}/payment-status', function (Request $request, Registration $registration) {
        if (!auth()->user()->isOrganizer() && !auth()->user()->isAdmin()) {
            abort(403, 'Organizer access required');
        }
        return app()->make(RegistrationController::class)->updatePaymentStatus($request, $registration);
    })->name('registrations.update-payment-status');

    // Organizer attendances
    Route::prefix('attendances')->name('attendances.')->group(function () {
        Route::get('/', function () {
            if (!auth()->user()->isOrganizer() && !auth()->user()->isAdmin()) {
                abort(403, 'Organizer access required');
            }
            return app()->make(AttendanceController::class)->index();
        })->name('index');
        
        Route::get('/events/{event}', function (Event $event) {
            if (!auth()->user()->isOrganizer() && !auth()->user()->isAdmin()) {
                abort(403, 'Organizer access required');
            }
            return app()->make(AttendanceController::class)->eventAttendances($event);
        })->name('event');
        
        Route::post('/{registration}/check-in', function (Registration $registration) {
            if (!auth()->user()->isOrganizer() && !auth()->user()->isAdmin()) {
                abort(403, 'Organizer access required');
            }
            return app()->make(AttendanceController::class)->checkIn($registration);
        })->name('check-in');
        
        Route::post('/{registration}/check-out', function (Registration $registration) {
            if (!auth()->user()->isOrganizer() && !auth()->user()->isAdmin()) {
                abort(403, 'Organizer access required');
            }
            return app()->make(AttendanceController::class)->checkOut($registration);
        })->name('check-out');
    });

    // Shared registration routes (protected in controller)
    Route::get('/registrations/{registration}', [RegistrationController::class, 'show'])
        ->name('registrations.show');
    
    Route::delete('/registrations/{registration}', [RegistrationController::class, 'destroy'])
        ->name('registrations.destroy');

    // ========== END REGISTRATION MODULE ==========

    // Comments
    Route::post('articles/{article}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::patch('comments/{comment}/approve', [CommentController::class, 'approve'])->name('comments.approve');
    Route::delete('comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::post('comments/{comment}/toggle-like', [CommentController::class, 'toggleLike'])->name('comments.toggle-like');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Event participants
    Route::get('/events/{event}/participants', [EventController::class, 'participants'])
        ->name('events.participants');

    // Participant attendance
    Route::post('/registrations/{registration}/submit-feedback', [AttendanceController::class, 'submitFeedback'])->name('registrations.submit-feedback');
});


Route::middleware(['can:participant-access'])->group(function () {
    // Participant routes - accessible by all authenticated users
    Route::get('/my-registrations', [RegistrationController::class, 'myRegistrations'])
        ->name('registrations.my-registrations');
    Route::get('/my-attendance', [AttendanceController::class, 'myAttendance'])->name('my-attendance');
});
// Organizer routes
Route::middleware(['can:organizer-access'])->group(function () {


    // Registrations
    Route::get('/registrations', [RegistrationController::class, 'index'])->name('registrations.index');
    Route::get('/registrations/{registration}/edit', [RegistrationController::class, 'edit'])->name('registrations.edit');
    Route::put('/registrations/{registration}', [RegistrationController::class, 'update'])->name('registrations.update');
    Route::post('/registrations/{registration}/status', [RegistrationController::class, 'updateStatus'])->name('registrations.update-status');
    Route::post('/registrations/{registration}/payment-status', [RegistrationController::class, 'updatePaymentStatus'])->name('registrations.update-payment-status');

    // Attendances
    Route::prefix('attendances')->name('attendances.')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('index');
        Route::get('/{registration}', [AttendanceController::class, 'show'])->name('show'); // Add this line
        Route::get('/events/{event}', [AttendanceController::class, 'eventAttendances'])->name('event');
        Route::post('/{registration}/check-in', [AttendanceController::class, 'checkIn'])->name('check-in');
        Route::post('/{registration}/check-out', [AttendanceController::class, 'checkOut'])->name('check-out');
        Route::post('/bulk-checkin', [AttendanceController::class, 'bulkCheckIn'])->name('bulk-checkin');
    });
});

require __DIR__.'/auth.php';