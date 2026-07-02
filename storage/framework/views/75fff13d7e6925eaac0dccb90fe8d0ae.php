

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Register for Sports</h1>
                    <p class="mt-2 text-sm text-gray-600">Select sports you want to register for</p>
                </div>
                <a href="<?php echo e(route('student.sport-registrations.index')); ?>" 
                   class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back
                </a>
            </div>
        </div>

        <!-- Registration Form -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <form action="<?php echo e(route('student.sport-registrations.store')); ?>" method="POST" id="registrationForm">
                <?php echo csrf_field(); ?>

                <div class="p-6 space-y-8">
                    <!-- Step 1: Choose Registration Type -->
                    <div>
                        <label class="block text-lg font-semibold text-gray-900 mb-4">
                            Step 1: Select Registration Type <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-purple-500 hover:bg-purple-50 transition-all <?php echo e(old('sport_type') == 'individual' ? 'border-purple-500 bg-purple-50' : ''); ?>">
                                <input type="radio" name="sport_type" value="individual" class="w-5 h-5 text-purple-600 mr-4" id="type_individual" required <?php echo e(old('sport_type') == 'individual' ? 'checked' : ''); ?>>
                                <div>
                                    <span class="text-base font-semibold text-gray-900">Individual Sports</span>
                                    <p class="text-sm text-gray-600">Athletics, Tennis, Badminton, etc.</p>
                                </div>
                            </label>
                            <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-purple-500 hover:bg-purple-50 transition-all <?php echo e(old('sport_type') == 'team' ? 'border-purple-500 bg-purple-50' : ''); ?>">
                                <input type="radio" name="sport_type" value="team" class="w-5 h-5 text-purple-600 mr-4" id="type_team" required <?php echo e(old('sport_type') == 'team' ? 'checked' : ''); ?>>
                                <div>
                                    <span class="text-base font-semibold text-gray-900">Team Sports</span>
                                    <p class="text-sm text-gray-600">Cricket, Football, Hockey, etc.</p>
                                </div>
                            </label>
                        </div>
                        <?php $__errorArgs = ['sport_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Step 2: Select Sports -->
                    <div id="sportsSection" style="display: none;">
                        <label class="block text-lg font-semibold text-gray-900 mb-4">
                            Step 2: Select Sports <span class="text-red-500">*</span>
                        </label>
                        <div id="sportsContainer" class="space-y-3 bg-purple-50 border-2 border-purple-200 p-6 rounded-lg">
                            <!-- Sports checkboxes will be populated here -->
                        </div>
                        <?php $__errorArgs = ['sports'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="bg-gray-50 px-6 py-4 flex items-center justify-end gap-3 border-t border-gray-200">
                    <a href="<?php echo e(route('student.sport-registrations.index')); ?>"
                       class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition-colors duration-200">
                        Cancel
                    </a>
                    <button type="submit" id="submitBtn" disabled class="px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                    Submit Registration 
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div id="toast" class="fixed top-4 right-4 hidden">
    <div class="bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center gap-3">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
        </svg>
        <span id="toastMessage">Sport registered successfully!</span>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sports data from server
    const sportsData = <?php echo json_encode($sports->map(function($sport) { 
        return [
            'id' => $sport->id,
            'name' => $sport->name,
            'type' => $sport->type,
            'category' => $sport->category,
        ];
    })); ?>;
    const registeredSportIds = <?php echo json_encode($registeredSportIds ?? []); ?>;

    const typeRadios = document.querySelectorAll('input[name="sport_type"]');
    const sportsSection = document.getElementById('sportsSection');
    const sportsContainer = document.getElementById('sportsContainer');
    const registrationForm = document.getElementById('registrationForm');
    const submitBtn = document.getElementById('submitBtn');
    const toast = document.getElementById('toast');

    // Handle sport type selection
    typeRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            sportsSection.style.display = 'block';
            populateSports(this.value);
        });
    });

    // Populate sports based on selected type
    function populateSports(selectedType) {
        sportsContainer.innerHTML = '';
        
        const sportsList = sportsData.filter(sport => sport.type === selectedType);
        
        if (sportsList.length === 0) {
            sportsContainer.innerHTML = '<p class="text-sm text-gray-600">No sports available for this type</p>';
            return;
        }

        // Separate athletics from others
        const athleticsSports = sportsList.filter(s => s.category === 'Athletics');
        const otherSports = sportsList.filter(s => s.category !== 'Athletics');

        // Add non-athletics sports
        otherSports.forEach(sport => {
            const label = createSportCheckbox(sport);
            sportsContainer.appendChild(label);
        });

        // Add athletics group if there are athletics sports
        if (athleticsSports.length > 0) {
            const athleticsDiv = createAthleticsGroup(athleticsSports);
            sportsContainer.appendChild(athleticsDiv);
        }
    }

    function createSportCheckbox(sport) {
        const isRegistered = registeredSportIds.includes(sport.id);
        
        const label = document.createElement('label');
        label.className = 'flex items-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-purple-500 hover:bg-white transition-all ' + 
                        (isRegistered ? 'opacity-50 cursor-not-allowed' : '');
        
        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.name = 'sports[]';
        checkbox.value = sport.id;
        checkbox.className = 'w-5 h-5 text-purple-600 rounded';
        checkbox.disabled = isRegistered;
        checkbox.addEventListener('change', updateSubmitBtn);
        
        const div = document.createElement('div');
        div.className = 'ml-3';
        
        const sportName = document.createElement('div');
        sportName.className = 'font-semibold text-gray-900';
        sportName.textContent = sport.name;
        
        const status = document.createElement('div');
        status.className = 'text-xs mt-1 ' + (isRegistered ? 'text-red-600' : 'text-gray-500');
        status.textContent = isRegistered ? 'Already Registered' : 'Available';
        
        div.appendChild(sportName);
        div.appendChild(status);
        
        label.appendChild(checkbox);
        label.appendChild(div);
        
        return label;
    }

    function createAthleticsGroup(athleticsSports) {
        const wrapper = document.createElement('div');
        wrapper.className = 'border-2 border-gray-300 rounded-lg overflow-hidden';

        // Header
        const header = document.createElement('button');
        header.type = 'button';
        header.className = 'w-full px-4 py-3 bg-amber-50 hover:bg-amber-100 flex items-center justify-between font-semibold text-gray-900 transition';
        header.innerHTML = `
            <span>🏃 Athletics Events</span>
            <span class="toggle-icon">▼</span>
        `;

        // Content
        const content = document.createElement('div');
        content.className = 'athletics-content p-4 bg-white hidden space-y-3';

        athleticsSports.forEach(sport => {
            const label = createSportCheckbox(sport);
            label.classList.remove('mb-2');
            content.appendChild(label);
        });

        // Toggle
        header.addEventListener('click', (e) => {
            e.preventDefault();
            content.classList.toggle('hidden');
            header.querySelector('.toggle-icon').textContent = content.classList.contains('hidden') ? '▼' : '▲';
        });

        wrapper.appendChild(header);
        wrapper.appendChild(content);

        return wrapper;
    }

    // Update submit button state
    function updateSubmitBtn() {
        const checkedSports = document.querySelectorAll('input[name="sports[]"]:checked');
        submitBtn.disabled = checkedSports.length === 0;
    }

    // Handle form submission
    registrationForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Show toast
        const toastMsg = document.getElementById('toastMessage');
        toastMsg.textContent = 'Submitting your registration...';
        toast.classList.remove('hidden');
        
        // Submit form after brief delay
        setTimeout(() => {
            registrationForm.submit();
        }, 800);
    });

    // Initialize
    const checkedRadio = document.querySelector('input[name="sport_type"]:checked');
    if (checkedRadio) {
        sportsSection.style.display = 'block';
        populateSports(checkedRadio.value);
        updateSubmitBtn();
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\university-sports\resources\views/student/sport-registrations/create.blade.php ENDPATH**/ ?>