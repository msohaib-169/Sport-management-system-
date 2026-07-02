@extends('layouts.student')

@section('title', 'AI Recommendations')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-robot me-2"></i>AI Recommendations
                    </h4>
                    <a href="{{ route('student.ai-recommendations.edit-preferences') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-cog"></i> Update Preferences
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(isset($message))
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>{{ $message }}
                        </div>
                    @else
                        <!-- Your Sport Preferences -->
                        <div class="mb-4">
                            <h5><i class="fas fa-heart me-2 text-danger"></i>Your Sport Preferences</h5>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($preferredSports as $sport)
                                    <span class="badge bg-primary fs-6">{{ $sport->name }}</span>
                                @endforeach
                            </div>
                        </div>

                        <!-- Recommended Events -->
                        <div class="mb-4">
                            <h5><i class="fas fa-calendar-alt me-2 text-success"></i>Recommended Events</h5>
                            @if($recommendedEvents->count() > 0)
                                <div class="row">
                                    @foreach($recommendedEvents as $event)
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="card h-100 border-success">
                                                <div class="card-body">
                                                    <h6 class="card-title">{{ $event->name }}</h6>
                                                    <p class="card-text">
                                                        <small class="text-muted">
                                                            <i class="fas fa-running me-1"></i>{{ $event->sport->name }}<br>
                                                            <i class="fas fa-map-marker-alt me-1"></i>{{ $event->venue->name }}<br>
                                                            <i class="fas fa-clock me-1"></i>Registration ends: {{ $event->registration_deadline->format('M d, Y') }}
                                                        </small>
                                                    </p>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span class="badge bg-success">Recommended</span>
                                                        <a href="{{ route('student.events.show', $event) }}" class="btn btn-sm btn-outline-primary">
                                                            View Details
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="alert alert-light">
                                    <i class="fas fa-info-circle me-2"></i>No recommended events found at the moment. Check back later!
                                </div>
                            @endif
                        </div>

                        <!-- Recommended Teams -->
                        <div class="mb-4">
                            <h5><i class="fas fa-users me-2 text-info"></i>Recommended Teams</h5>
                            @if($recommendedTeams->count() > 0)
                                <div class="row">
                                    @foreach($recommendedTeams as $team)
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="card h-100 border-info">
                                                <div class="card-body">
                                                    <h6 class="card-title">{{ $team->name }}</h6>
                                                    <p class="card-text">
                                                        <small class="text-muted">
                                                            <i class="fas fa-running me-1"></i>{{ $team->sport->name }}<br>
                                                            <i class="fas fa-user-tie me-1"></i>Captain: {{ $team->captain->name }}<br>
                                                            <i class="fas fa-users me-1"></i>Members: {{ $team->members_count }}/{{ $team->max_members }}
                                                        </small>
                                                    </p>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span class="badge bg-info">Recommended</span>
                                                        <a href="{{ route('student.teams.show', $team) }}" class="btn btn-sm btn-outline-primary">
                                                            View Team
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="alert alert-light">
                                    <i class="fas fa-info-circle me-2"></i>No recommended teams found at the moment. Check back later!
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection