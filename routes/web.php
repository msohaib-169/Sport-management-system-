<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VenueController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\FeedbackController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\SportController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\PerformanceController;
use App\Http\Controllers\Student\LeagueController;
use App\Models\Event;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});



Route::get('/events', function () {
    $events = Event::with(['sport', 'schedule.venue'])->latest()->get();
    return view('events', compact('events'));
})->name('public.events');

Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif (auth()->user()->isStudent()) {
        return redirect()->route('student.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth:admin,web', 'admin'])->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.alt');
    Route::get('/dashboard/data', [DashboardController::class, 'data'])->name('dashboard.data');
    
    // Admin Profile Management
    Route::get('profile', [App\Http\Controllers\Admin\AdminController::class, 'showProfile'])->name('profile.show');
    Route::get('profile/edit', [App\Http\Controllers\Admin\AdminController::class, 'editProfile'])->name('profile.edit');
    Route::patch('profile', [App\Http\Controllers\Admin\AdminController::class, 'updateProfile'])->name('profile.update');
    Route::get('profile/password', [App\Http\Controllers\Admin\AdminController::class, 'editPassword'])->name('profile.edit-password');
    Route::patch('profile/password', [App\Http\Controllers\Admin\AdminController::class, 'updatePassword'])->name('profile.update-password');
    
    // User Management
    Route::resource('users', UserController::class);
    Route::get('users/verification/pending', [UserController::class, 'pendingVerification'])->name('users.pending-verification');
    Route::get('users/verification/verified', [UserController::class, 'verifiedStudents'])->name('users.verified-students');
    Route::post('users/{student}/verify', [UserController::class, 'verifyStudent'])->name('users.verify-student');
    Route::post('users/{student}/unverify', [UserController::class, 'unverifyStudent'])->name('users.unverify-student');
    
    // Department Management
    Route::resource('departments', DepartmentController::class);
    Route::patch('departments/{department}/update-status', [DepartmentController::class, 'updateStatus'])->name('departments.update-status');
    Route::get('departments/{department}/students', [DepartmentController::class, 'departmentStudents'])->name('departments.students');
    
    
    // Venue Management
    Route::resource('venues', VenueController::class);
    Route::patch('venues/{venue}/update-availability', [VenueController::class, 'updateAvailability'])->name('venues.update-availability');
    
    
    // Event Management
    Route::resource('events', EventController::class);
    Route::patch('events/{event}/update-status', [EventController::class, 'updateStatus'])->name('events.update-status');
    Route::post('events/{event}/predict-winner', [EventController::class, 'predictWinner'])->name('events.predict-winner');
    Route::post('events/train', [EventController::class, 'trainModel'])->name('events.train');
    
    // Schedule Management - available-slots must come BEFORE resource route
    Route::get('schedules/available-slots', [ScheduleController::class, 'getAvailableSlots'])->name('schedules.availableSlots');
    Route::post('event-schedules', [ScheduleController::class, 'storeWithEvent'])->name('event-schedules.store');
    Route::resource('schedules', ScheduleController::class);
    Route::post('schedules/{schedule}/confirm', [ScheduleController::class, 'confirm'])->name('schedules.confirm');
    Route::post('schedules/{schedule}/cancel', [ScheduleController::class, 'cancel'])->name('schedules.cancel');
    Route::patch('schedules/{schedule}/update-status', [ScheduleController::class, 'updateStatus'])->name('schedules.update-status');
    Route::get('schedules/{schedule}/result-form', [ScheduleController::class, 'showResultForm'])->name('schedules.showResultForm');
    Route::post('schedules/{schedule}/result', [ScheduleController::class, 'storeResult'])->name('schedules.storeResult');
    Route::post('schedules/{schedule}/collect-completed-data', [ScheduleController::class, 'collectCompletedMatchData'])->name('schedules.collectCompletedData');
    
    // Team Management
    Route::get('teams/eligible-students/{sport}', [TeamController::class, 'getEligibleStudents'])->name('teams.eligible-students');
    Route::resource('teams', TeamController::class);
    Route::patch('teams/{team}/approve', [TeamController::class, 'approve'])->name('teams.approve');
    Route::patch('teams/{team}/reject', [TeamController::class, 'reject'])->name('teams.reject');
    Route::delete('teams/{team}/remove-player/{student}', [TeamController::class, 'removePlayer'])->name('teams.remove-player');
    Route::delete('teams/{team}/remove-member/{student}', [TeamController::class, 'removeMember'])->name('teams.remove-member');
    Route::patch('teams/{team}/make-captain/{student}', [TeamController::class, 'makeCaptain'])->name('teams.make-captain');
    Route::patch('teams/{team}/make-vice-captain/{student}', [TeamController::class, 'makeViceCaptain'])->name('teams.make-vice-captain');
    
    // Captain Selection Routes
    Route::get('teams/{team}/select-captain', [TeamController::class, 'selectCaptain'])->name('teams.select-captain');
    Route::post('teams/{team}/assign-captain', [TeamController::class, 'assignCaptain'])->name('teams.assign-captain');
    Route::delete('teams/{team}/remove-captain', [TeamController::class, 'removeCaptain'])->name('teams.remove-captain');
    
    // Team Status and Vice Captain Management
    Route::post('teams/{team}/update-status', [TeamController::class, 'updateStatus'])->name('teams.update-status');
    Route::post('teams/{team}/assign-vice-captain', [TeamController::class, 'assignViceCaptain'])->name('teams.assign-vice-captain');
    Route::delete('teams/{team}/remove-vice-captain', [TeamController::class, 'removeViceCaptain'])->name('teams.remove-vice-captain');
    
    // Team Join Requests Management
    Route::get('team-join-requests', [TeamController::class, 'joinRequests'])->name('teams.join-requests');
    Route::post('team-join-requests/{joinRequest}/approve', [TeamController::class, 'approveJoinRequest'])->name('teams.approve-join-request');
    Route::post('team-join-requests/{joinRequest}/reject', [TeamController::class, 'rejectJoinRequest'])->name('teams.reject-join-request');
      
    
    // Notification Management
    Route::resource('notifications', NotificationController::class);
    Route::post('notifications/{notification}/broadcast', [NotificationController::class, 'broadcast'])->name('notifications.broadcast');
    Route::patch('notifications/{notification}/update-status', [NotificationController::class, 'updateStatus'])->name('notifications.update-status');
    Route::post('notifications/{notification}/send-test', [NotificationController::class, 'sendTestNotification'])->name('notifications.send-test');
    Route::get('notifications/{notification}/preview', [NotificationController::class, 'preview'])->name('notifications.preview');
    Route::get('notifications/{notification}/read-by-students', [NotificationController::class, 'readByStudents'])->name('notifications.read-by-students');

    // Feedback Management
    Route::resource('feedbacks', FeedbackController::class)->only(['index', 'show']);
    
    // Sport Registration Management
    Route::get('sport-registrations', [App\Http\Controllers\Admin\SportRegistrationController::class, 'index'])->name('sport-registrations.index');
    Route::get('sport-registrations/{sportRegistration}', [App\Http\Controllers\Admin\SportRegistrationController::class, 'show'])->name('sport-registrations.show');
    Route::post('sport-registrations/{sportRegistration}/approve', [App\Http\Controllers\Admin\SportRegistrationController::class, 'approve'])->name('sport-registrations.approve');
    Route::post('sport-registrations/{sportRegistration}/reject', [App\Http\Controllers\Admin\SportRegistrationController::class, 'reject'])->name('sport-registrations.reject');
    Route::post('sport-registrations/bulk-approve', [App\Http\Controllers\Admin\SportRegistrationController::class, 'bulkApprove'])->name('sport-registrations.bulk-approve');
    Route::post('sport-registrations/bulk-reject', [App\Http\Controllers\Admin\SportRegistrationController::class, 'bulkReject'])->name('sport-registrations.bulk-reject');
    Route::delete('sport-registrations/{sportRegistration}', [App\Http\Controllers\Admin\SportRegistrationController::class, 'destroy'])->name('sport-registrations.destroy');
    
    //Sport Management
    Route::resource('sports', SportController::class);

    //League Managemnt
    Route::get('leagues/teams-by-sport/{sport}', [App\Http\Controllers\Admin\LeagueController::class, 'getTeamsBySport'])->name('leagues.teams-by-sport');
    Route::resource('leagues', App\Http\Controllers\Admin\LeagueController::class);
    
    // Performance/Model Management (GPT-5)
    Route::get('performance/leaderboard', [PerformanceController::class, 'leaderboard'])->name('performance.leaderboard');
    Route::get('performance/compare', [PerformanceController::class, 'compare'])->name('performance.compare');
    Route::get('performance', [PerformanceController::class, 'index'])->name('performance.index');
    Route::get('performance/{student}', [PerformanceController::class, 'show'])->name('performance.show');
    
    // Data Collection
    Route::get('data-collection', [App\Http\Controllers\Admin\DataCollectionController::class, 'index'])->name('data-collection.index');
    Route::get('data-collection/event/{event}', [App\Http\Controllers\Admin\DataCollectionController::class, 'getEventDetails'])->name('data-collection.event-details');
    Route::get('data-collection/best-players/{event}', [App\Http\Controllers\Admin\DataCollectionController::class, 'getBestPlayers'])->name('data-collection.best-players');
    Route::post('data-collection/match', [App\Http\Controllers\Admin\DataCollectionController::class, 'storeMatch'])->name('data-collection.store-match');
    Route::post('data-collection/players', [App\Http\Controllers\Admin\DataCollectionController::class, 'storePlayers'])->name('data-collection.store-players');
    Route::post('data-collection/save-all', [App\Http\Controllers\Admin\DataCollectionController::class, 'storeAll'])->name('data-collection.store-all');
    Route::get('data-collection/download/{type}', [App\Http\Controllers\Admin\DataCollectionController::class, 'download'])->name('data-collection.download');
    Route::get('data-collection/download-db/{type}', [App\Http\Controllers\Admin\DataCollectionController::class, 'downloadFromDb'])->name('data-collection.download-db');
    Route::get('data-collection/export/all', [App\Http\Controllers\Admin\DataCollectionController::class, 'exportAllData'])->name('data-collection.export-all');
    
});;
  
// Student Routes
Route::prefix('student')->name('student.')->middleware(['auth', 'student'])->group(function () {
    // Dashboard
    Route::get('/', [App\Http\Controllers\Student\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [App\Http\Controllers\Student\DashboardController::class, 'index'])->name('dashboard.alt');
    
    // Profile Management
    Route::get('profile', [App\Http\Controllers\Student\ProfileController::class, 'show'])->name('profile.show');
    Route::get('profile/edit', [App\Http\Controllers\Student\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [App\Http\Controllers\Student\ProfileController::class, 'update'])->name('profile.update');
    Route::get('profile/password', [App\Http\Controllers\Student\ProfileController::class, 'editPassword'])->name('profile.edit-password');
    Route::patch('profile/password', [App\Http\Controllers\Student\ProfileController::class, 'updatePassword'])->name('profile.update-password');
    
    // Performance/Index Management
    Route::get('performance', [App\Http\Controllers\Student\PerformanceController::class, 'index'])->name('performance.index');
    
    // Event Management
    Route::get('events', [App\Http\Controllers\Student\EventController::class, 'allEvents'])->name('events.index');
    Route::get('events/list', [App\Http\Controllers\Student\EventController::class, 'index'])->name('events.list');
    Route::get('events/{event}', [App\Http\Controllers\Student\EventController::class, 'show'])->name('events.show');
    
    // Schedule Management
    Route::redirect('schedules', 'events')->name('schedules.index');
    Route::redirect('schedules/{schedule}', 'events')->name('schedules.show');
    
    
    // Team Management
    Route::get('teams', [App\Http\Controllers\Student\TeamController::class, 'index'])->name('teams.index');
    Route::get('teams/create', [App\Http\Controllers\Student\TeamController::class, 'create'])->name('teams.create');
    Route::get('api/teams/eligible-students', [App\Http\Controllers\Student\TeamController::class, 'getEligibleStudentsForSport'])->name('api.teams.eligible-students');
    Route::post('teams', [App\Http\Controllers\Student\TeamController::class, 'store'])->name('teams.store');
    Route::get('teams/{team}', [App\Http\Controllers\Student\TeamController::class, 'show'])->name('teams.show');
    Route::get('teams/{team}/edit', [App\Http\Controllers\Student\TeamController::class, 'edit'])->name('teams.edit');
    Route::patch('teams/{team}', [App\Http\Controllers\Student\TeamController::class, 'update'])->name('teams.update');
    Route::delete('teams/{team}', [App\Http\Controllers\Student\TeamController::class, 'destroy'])->name('teams.destroy');
    Route::post('teams/{team}/add-player', [App\Http\Controllers\Student\TeamController::class, 'addPlayer'])->name('teams.add-player');
    Route::delete('teams/{team}/remove-player/{student}', [App\Http\Controllers\Student\TeamController::class, 'removePlayer'])->name('teams.remove-player');
    Route::post('teams/{team}/assign-captain', [App\Http\Controllers\Student\TeamController::class, 'assignCaptain'])->name('teams.assign-captain');
    Route::post('teams/{team}/assign-vice-captain', [App\Http\Controllers\Student\TeamController::class, 'assignViceCaptain'])->name('teams.assign-vice-captain');
    
    // Team Join Requests
    Route::get('teams/{team}/join', [App\Http\Controllers\Student\TeamController::class, 'showJoinForm'])->name('teams.join-form');
    Route::post('teams/{team}/join', [App\Http\Controllers\Student\TeamController::class, 'requestJoin'])->name('teams.request-join');
    
    // League Management
    Route::get('leagues', [App\Http\Controllers\Student\LeagueController::class, 'index'])->name('leagues.index');
    Route::get('leagues/{league}', [App\Http\Controllers\Student\LeagueController::class, 'show'])->name('leagues.show');
    
    
    // AI Recommendations - Temporarily disabled
    // Route::get('ai-recommendations', [App\Http\Controllers\Student\AIRecommendationController::class, 'index'])->name('ai-recommendations.index');
    // Route::get('ai-recommendations/preferences', [App\Http\Controllers\Student\AIRecommendationController::class, 'editPreferences'])->name('ai-recommendations.edit-preferences');
    // Route::patch('ai-recommendations/preferences', [App\Http\Controllers\Student\AIRecommendationController::class, 'updatePreferences'])->name('ai-recommendations.update-preferences');
    
    // Notification Management
    Route::get('notifications', [App\Http\Controllers\Student\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('notifications/{notification}', [App\Http\Controllers\Student\NotificationController::class, 'show'])->name('notifications.show');
    Route::patch('notifications/{notification}/mark-as-read', [App\Http\Controllers\Student\NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::post('notifications/mark-all-read', [App\Http\Controllers\Student\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::delete('notifications/{notification}', [App\Http\Controllers\Student\NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::get('announcements', [App\Http\Controllers\Student\NotificationController::class, 'announcements'])->name('notifications.announcements');
    Route::get('announcements/{announcement}', [App\Http\Controllers\Student\NotificationController::class, 'showAnnouncement'])->name('notifications.show-announcement');
    
    // Feedback Management
    Route::get('feedbacks', [App\Http\Controllers\Student\FeedbackController::class, 'index'])->name('feedbacks.index');
    Route::get('feedbacks/create', [App\Http\Controllers\Student\FeedbackController::class, 'create'])->name('feedbacks.create');
    Route::post('feedbacks', [App\Http\Controllers\Student\FeedbackController::class, 'store'])->name('feedbacks.store');
    Route::get('feedbacks/{feedback}', [App\Http\Controllers\Student\FeedbackController::class, 'show'])->name('feedbacks.show');
    
    // Sport Registration Management
    Route::get('sport-registrations', [App\Http\Controllers\Student\SportRegistrationController::class, 'index'])->name('sport-registrations.index');
    Route::get('sport-registrations/create', [App\Http\Controllers\Student\SportRegistrationController::class, 'create'])->name('sport-registrations.create');
    Route::post('sport-registrations', [App\Http\Controllers\Student\SportRegistrationController::class, 'store'])->name('sport-registrations.store');
    Route::get('sport-registrations/{sportRegistration}', [App\Http\Controllers\Student\SportRegistrationController::class, 'show'])->name('sport-registrations.show');
    Route::delete('sport-registrations/{sportRegistration}', [App\Http\Controllers\Student\SportRegistrationController::class, 'destroy'])->name('sport-registrations.destroy');
    Route::get('sports/{sport}/details', [App\Http\Controllers\Student\SportRegistrationController::class, 'getSportDetails'])->name('sports.details');
    
    
});

require __DIR__.'/auth.php';
require __DIR__.'/admin-auth.php';
