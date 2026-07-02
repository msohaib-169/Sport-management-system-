@extends('layouts.student')

@section('title', 'Update Sport Preferences')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Update Sport Preferences</h4>
                    <a href="{{ route('student.ai-recommendations.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Back to Recommendations
                    </a>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('student.ai-recommendations.update-preferences') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        <div class="mb-4">
                            <label class="form-label">
                                <strong>Select Your Sport Preferences (Minimum 3 required)</strong>
                            </label>
                            <p class="text-muted small">Choose the sports you are most interested in. This will help us provide better recommendations for events and teams.</p>
                            
                            <div class="row">
                                @foreach($sports as $sport)
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <div class="card h-100 {{ in_array($sport->id, $selectedSports) ? 'border-primary bg-light' : '' }}">
                                            <div class="card-body">
                                                <div class="form-check">
                                                    <input type="checkbox" 
                                                           class="form-check-input" 
                                                           id="sport_{{ $sport->id }}" 
                                                           name="sport_preferences[]" 
                                                           value="{{ $sport->id }}"
                                                           {{ in_array($sport->id, $selectedSports) ? 'checked' : '' }}>
                                                    <label class="form-check-label w-100" for="sport_{{ $sport->id }}">
                                                        <strong>{{ $sport->name }}</strong>
                                                        @if($sport->description)
                                                            <br><small class="text-muted">{{ $sport->description }}</small>
                                                        @endif
                                                        @if($sport->max_players)
                                                            <br><small class="text-info">
                                                                <i class="fas fa-users"></i> Max {{ $sport->max_players }} players
                                                            </small>
                                                        @endif
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('student.ai-recommendations.index') }}" class="btn btn-secondary">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Preferences
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('input[name="sport_preferences[]"]');
    const cards = document.querySelectorAll('.card');
    
    checkboxes.forEach((checkbox, index) => {
        checkbox.addEventListener('change', function() {
            const card = cards[index + 1]; // Skip the first card which is the main card
            if (this.checked) {
                card.classList.add('border-primary', 'bg-light');
            } else {
                card.classList.remove('border-primary', 'bg-light');
            }
        });
    });
});
</script>
@endsection