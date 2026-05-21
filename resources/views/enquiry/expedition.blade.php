@extends('layouts.app')

@section('title', 'Expedition Enquiry — Himalayan Explore Line')
@section('meta_description', 'Submit a detailed expedition enquiry. Tell us about your climbing experience and goals, and we\'ll create a personalised expedition plan.')

@section('content')

<section class="relative h-[40vh] min-h-[300px] flex items-center bg-gradient-to-br from-hel-dark via-blue-950 to-indigo-950">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full">
        <span class="inline-block px-4 py-1.5 border border-hel-secondary/50 text-hel-secondary text-xs font-bold tracking-[0.2em] uppercase rounded-full mb-6">Expedition Enquiry</span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-heading font-black text-white leading-tight mb-4">Plan Your Expedition</h1>
        <p class="text-white/70 text-lg max-w-xl">Tell us about your goals and we'll create a personalised expedition plan just for you.</p>
    </div>
</section>

<section class="py-10 sm:py-16 bg-gray-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl p-8 sm:p-10 border border-gray-100 shadow-sm" x-data="{
            step: 1,
            submitted: false,
            submitting: false,
            error: '',
            form: { name: '', email: '', phone: '', nationality: '', expedition: '', year: '', groupSize: '', experience: '', fitness: '', previousClimbs: '', requirements: '', message: '' },
            nextStep() { if (this.validateStep()) this.step++; },
            prevStep() { this.step--; },
            validateStep() {
                if (this.step === 1) return this.form.name && this.form.email;
                if (this.step === 2) return this.form.expedition;
                return true;
            },
            submitForm() {
                this.submitting = true;
                this.error = '';
                fetch('{{ route('enquiry.submit') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        type: 'expedition',
                        name: this.form.name,
                        email: this.form.email,
                        phone: this.form.phone,
                        expedition_slug: this.form.expedition,
                        experience_level: this.form.experience,
                        preferred_date: this.form.year,
                        group_size: this.form.groupSize,
                        message: [this.form.previousClimbs, this.form.message].filter(Boolean).join('\n\n')
                    })
                })
                .then(response => {
                    if (response.ok || response.redirected) {
                        this.submitted = true;
                    } else {
                        return response.json().then(data => { throw data; });
                    }
                })
                .catch(err => {
                    this.error = err.message || 'Something went wrong. Please try again.';
                })
                .finally(() => { this.submitting = false; });
            }
        }">
            {{-- Progress Bar --}}
            <div x-show="!submitted" class="mb-10">
                <div class="flex items-center justify-between mb-3">
                    @for($s = 1; $s <= 3; $s++)
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold transition-all" :class="step >= {{ $s }} ? 'bg-hel-secondary text-hel-dark' : 'bg-gray-100 text-hel-muted'">{{ $s }}</div>
                            <span class="text-sm font-medium hidden sm:inline" :class="step >= {{ $s }} ? 'text-hel-dark' : 'text-hel-muted'">{{ ['Personal Info', 'Expedition Interest', 'Additional Info'][$s-1] }}</span>
                        </div>
                        @if($s < 3)
                            <div class="flex-1 h-0.5 mx-4 rounded" :class="step > {{ $s }} ? 'bg-hel-secondary' : 'bg-gray-200'"></div>
                        @endif
                    @endfor
                </div>
            </div>

            {{-- Success State --}}
            <div x-show="submitted" x-transition class="text-center py-12" style="display: none;">
                <div class="w-20 h-20 rounded-full bg-hel-success/10 flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-hel-success" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h3 class="text-2xl font-heading font-bold text-hel-dark mb-3">Enquiry Submitted!</h3>
                <p class="text-hel-muted max-w-md mx-auto">Thank you for your interest. Our expedition directors will review your enquiry and contact you within 24 hours with a personalised plan.</p>
                <a href="{{ route('home') }}" class="inline-flex items-center mt-8 px-8 py-3 bg-hel-secondary text-hel-dark font-bold rounded-full hover:bg-yellow-500 transition-colors">Return Home</a>
            </div>

            {{-- Step 1: Personal Info --}}
            <div x-show="step === 1 && !submitted" x-transition>
                <h2 class="text-2xl font-heading font-bold text-hel-dark mb-6">Personal Information</h2>
                <div class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-hel-dark mb-2">Full Name <span class="text-hel-danger">*</span></label>
                            <input type="text" x-model="form.name" required class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-hel-secondary focus:ring-2 focus:ring-hel-secondary/20" placeholder="Your full name">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-hel-dark mb-2">Email <span class="text-hel-danger">*</span></label>
                            <input type="email" x-model="form.email" required class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-hel-secondary focus:ring-2 focus:ring-hel-secondary/20" placeholder="your@email.com">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-hel-dark mb-2">Phone</label>
                            <input type="tel" x-model="form.phone" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-hel-secondary focus:ring-2 focus:ring-hel-secondary/20" placeholder="+44 7XXX XXX XXX">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-hel-dark mb-2">Nationality</label>
                            <input type="text" x-model="form.nationality" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-hel-secondary focus:ring-2 focus:ring-hel-secondary/20" placeholder="e.g. British">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Step 2: Expedition Interest --}}
            <div x-show="step === 2 && !submitted" x-transition style="display: none;">
                <h2 class="text-2xl font-heading font-bold text-hel-dark mb-6">Expedition Interest</h2>
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-hel-dark mb-2">Select Expedition <span class="text-hel-danger">*</span></label>
                        <select x-model="form.expedition" required class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-hel-secondary focus:ring-2 focus:ring-hel-secondary/20 bg-white">
                            <option value="">Choose an expedition...</option>
                            <optgroup label="8000m Peaks"><option>Mt. Everest</option><option>K2</option><option>Manaslu</option><option>Annapurna I</option></optgroup>
                            <optgroup label="Seven Summits"><option>Kilimanjaro</option><option>Aconcagua</option><option>Elbrus</option></optgroup>
                            <optgroup label="6000m+ Peaks"><option>Ama Dablam</option><option>Island Peak</option></optgroup>
                            <optgroup label="Trekking"><option>Everest Base Camp</option><option>Annapurna Circuit</option></optgroup>
                            <option>Other / Custom Expedition</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-hel-dark mb-2">Preferred Year</label>
                            <select x-model="form.year" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-hel-secondary focus:ring-2 focus:ring-hel-secondary/20 bg-white">
                                <option value="">Select year...</option>
                                <option>2026</option><option>2027</option><option>2028</option><option>Flexible</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-hel-dark mb-2">Group Size</label>
                            <select x-model="form.groupSize" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-hel-secondary focus:ring-2 focus:ring-hel-secondary/20 bg-white">
                                <option value="">Select...</option>
                                <option>Solo</option><option>2 People</option><option>3-5 People</option><option>6+ People</option><option>Private/Custom</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-hel-dark mb-2">Experience Level</label>
                        <select x-model="form.experience" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-hel-secondary focus:ring-2 focus:ring-hel-secondary/20 bg-white">
                            <option value="">Select your experience...</option>
                            <option>Beginner — No mountaineering experience</option>
                            <option>Intermediate — Trekked above 5000m</option>
                            <option>Advanced — Climbed above 6000m</option>
                            <option>Expert — Previous 8000m experience</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Step 3: Additional Info --}}
            <div x-show="step === 3 && !submitted" x-transition style="display: none;">
                <h2 class="text-2xl font-heading font-bold text-hel-dark mb-6">Additional Information</h2>
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-hel-dark mb-2">Current Fitness Level</label>
                        <select x-model="form.fitness" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-hel-secondary focus:ring-2 focus:ring-hel-secondary/20 bg-white">
                            <option value="">Select...</option>
                            <option>Average — Regular exercise 2-3x/week</option>
                            <option>Good — Active lifestyle, 4-5x/week</option>
                            <option>Excellent — Competitive athlete/daily training</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-hel-dark mb-2">Previous Climbs & Altitude Experience</label>
                        <textarea x-model="form.previousClimbs" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-hel-secondary focus:ring-2 focus:ring-hel-secondary/20" placeholder="List your previous climbs, treks, and highest altitude reached..."></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-hel-dark mb-2">Specific Requirements or Questions</label>
                        <textarea x-model="form.message" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-hel-secondary focus:ring-2 focus:ring-hel-secondary/20" placeholder="Any dietary requirements, medical conditions, or specific questions..."></textarea>
                    </div>
                </div>
            </div>

            {{-- Navigation Buttons --}}
            <div x-show="!submitted" class="flex items-center justify-between mt-8 pt-6 border-t border-gray-100">
                <button x-show="step > 1" @click="prevStep()" class="px-6 py-3 border-2 border-gray-200 text-hel-dark font-semibold rounded-full hover:bg-gray-50 transition-colors text-sm" style="display: none;">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg> Back
                </button>
                <div x-show="step === 1" class="w-1"></div>

                <button x-show="step < 3" @click="nextStep()" class="px-8 py-3 bg-hel-secondary text-hel-dark font-bold rounded-full hover:bg-yellow-500 transition-colors text-sm">
                    Next Step <svg class="w-4 h-4 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>

                <button x-show="step === 3" @click="submitForm()" :disabled="submitting" class="px-8 py-3 bg-hel-secondary text-hel-dark font-bold rounded-full hover:bg-yellow-500 transition-colors text-sm disabled:opacity-50" style="display: none;">
                    <span x-show="!submitting">Submit Enquiry</span>
                    <span x-show="submitting" style="display:none"><i class="fas fa-spinner fa-spin mr-2"></i>Submitting...</span>
                </button>
            </div>
        </div>
    </div>
</section>

@endsection
