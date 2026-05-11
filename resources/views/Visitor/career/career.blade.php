@extends('Visitor.layouts.app')
@section('title', 'Careers | Mobile App, Web App & CRM Software Jobs at FlipCode')
@section('meta_description', 'Join FlipCode Solutions and work on mobile applications, web applications, CRM portals, custom software development, and ecommerce site projects with a growing engineering team.')
@section('meta_keywords', 'IT jobs Gujarat, mobile app developer jobs, web application developer jobs, CRM developer jobs, custom software developer careers, ecommerce developer jobs')
@section('content')
    <style>
        #careerApplyModal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 99999;
            overflow-y: auto;
            padding: 1rem;
            background: rgba(0, 0, 0, 0.55);
            align-items: center;
            justify-content: center;
        }

        #careerApplyModal.career-modal-open {
            display: flex !important;
        }

        #careerApplyModal .career-modal-panel {
            position: relative;
            width: 100%;
            max-width: 32rem;
            margin: auto;
            max-height: calc(100vh - 2rem);
            overflow-y: auto;
        }
    </style>
    <section class="page-banner section"
        style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('images/career-banner.jpg') center/cover no-repeat; padding: 100px 0;">
        <div class="container text-center">
            <h1 style="color: white; font-size: 3rem; margin-bottom: 1rem;">Careers</h1>
            <p style="color: white; max-width: 650px; margin: 0 auto;">
                Join our team of innovators and problem-solvers. Build your career with us and contribute to shaping the
                future of technology.
            </p>
        </div>
    </section>
    <main>
        @if (session('success'))
            <div class="container pt-8">
                <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800" role="status">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <section class="container py-12">
            <h2 class="text-3xl font-bold text-center mb-10">Open Positions</h2>
            <div class="grid md:grid-cols-2 gap-8">
                @foreach ($careers as $career)
                    <div
                        class="border-2 border-primary rounded-lg p-6 transition transform hover:scale-105 hover:border-primary/80">
                        <h3 class="text-xl font-semibold mb-2">{{ $career->title }}</h3>
                        <p class="text-gray-600 mb-5">{!! $career->detail !!}</p>
                        <p> &nbsp;</p>
                        <button type="button"
                            class="inline-block bg-primary text-white px-5 py-2 rounded-lg hover:bg-primary/90 transition"
                            data-career-apply data-position="{{ $career->title }}" data-lock-position="1">
                            Apply Now
                        </button>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="bg-gray-50 py-16">
            <div class="container text-center">
                <h2 class="text-3xl font-bold mb-6">Why Join FlipCode?</h2>
                <p class="max-w-2xl mx-auto text-gray-600 mb-10">
                    At FlipCode, we believe in empowering our employees with opportunities to grow, learn, and make an
                    impact.
                </p>
                <div class="grid md:grid-cols-3 gap-8">
                    <div
                        class="p-6 border-2 border-primary rounded-lg bg-white transition transform hover:scale-105 hover:border-primary/80">
                        <i class="fas fa-laptop-code text-primary text-3xl mb-4"></i>
                        <h3 class="font-semibold mb-2">Cutting-edge Projects</h3>
                        <p class="text-gray-600 text-sm">Work on exciting projects using the latest technologies.</p>
                    </div>
                    <div
                        class="p-6 border-2 border-primary rounded-lg bg-white transition transform hover:scale-105 hover:border-primary/80">
                        <i class="fas fa-users text-primary text-3xl mb-4"></i>
                        <h3 class="font-semibold mb-2">Collaborative Culture</h3>
                        <p class="text-gray-600 text-sm">Be part of a team that values creativity and teamwork.</p>
                    </div>
                    <div
                        class="p-6 border-2 border-primary rounded-lg bg-white transition transform hover:scale-105 hover:border-primary/80">
                        <i class="fas fa-graduation-cap text-primary text-3xl mb-4"></i>
                        <h3 class="font-semibold mb-2">Growth Opportunities</h3>
                        <p class="text-gray-600 text-sm">We invest in your personal and professional growth.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="container py-16 text-center">
            <h2 class="text-2xl font-bold mb-4">Ready to Start Your Journey?</h2>
            <p class="text-gray-600 mb-6">We’re always looking for talented individuals to join our team. Send us your
                CV today.</p>
            <button type="button"
                class="bg-primary text-white px-6 py-3 rounded-lg hover:bg-primary/90 transition"
                data-career-apply data-position="" data-lock-position="0">
                Apply Now
            </button>
        </section>
    </main>

    {{-- Apply modal (visibility controlled via .career-modal-open + #careerApplyModal styles; avoids missing Tailwind z-[100]) --}}
    <div id="careerApplyModal" aria-labelledby="careerApplyTitle" role="dialog" aria-modal="true">
        <div class="career-modal-panel rounded-lg bg-white text-left shadow-xl">
            <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    <div class="flex items-start justify-between gap-4 mb-4">
                        <h3 id="careerApplyTitle" class="text-xl font-semibold text-gray-900">Apply for a position</h3>
                        <button type="button" class="career-modal-close text-gray-400 hover:text-gray-600 rounded p-1"
                            aria-label="Close">
                            <i class="fas fa-times text-xl" aria-hidden="true"></i>
                        </button>
                    </div>

                    <form action="{{ route('visitor.careerApply') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-4 text-left" id="careerApplyForm">
                        @csrf
                        <input type="hidden" name="_form" value="career">
                        <input type="hidden" name="position_locked" id="position_locked_input"
                            value="{{ old('position_locked', '0') }}">

                        <div>
                            <label for="career_fullname" class="block mb-1 text-sm font-medium text-gray-700">Full name
                                *</label>
                            <input type="text" id="career_fullname" name="fullname" value="{{ old('fullname') }}"
                                class="w-full px-4 py-2 border rounded-md @error('fullname') border-red-500 @enderror"
                                style="border-color: #ddd;" required autocomplete="name">
                            @error('fullname')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="career_email" class="block mb-1 text-sm font-medium text-gray-700">Email *</label>
                            <input type="email" id="career_email" name="email" value="{{ old('email') }}"
                                class="w-full px-4 py-2 border rounded-md @error('email') border-red-500 @enderror"
                                style="border-color: #ddd;" required autocomplete="email">
                            @error('email')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="career_phone" class="block mb-1 text-sm font-medium text-gray-700">Phone *</label>
                            <input type="tel" id="career_phone" name="phone" value="{{ old('phone') }}"
                                class="w-full px-4 py-2 border rounded-md @error('phone') border-red-500 @enderror"
                                style="border-color: #ddd;" required autocomplete="tel">
                            @error('phone')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="career_city" class="block mb-1 text-sm font-medium text-gray-700">City *</label>
                            <input type="text" id="career_city" name="city" value="{{ old('city') }}"
                                class="w-full px-4 py-2 border rounded-md @error('city') border-red-500 @enderror"
                                style="border-color: #ddd;" required autocomplete="address-level2">
                            @error('city')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="career_position" class="block mb-1 text-sm font-medium text-gray-700">Position
                                *</label>
                            <input type="text" id="career_position" name="position" value="{{ old('position') }}"
                                class="w-full px-4 py-2 border rounded-md @error('position') border-red-500 @enderror"
                                style="border-color: #ddd;" required
                                placeholder="Role you are applying for">
                            @error('position')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="career_cv" class="block mb-1 text-sm font-medium text-gray-700">CV (PDF, DOC,
                                DOCX) *</label>
                            <input type="file" id="career_cv" name="cv" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                class="w-full text-sm @error('cv') text-red-600 @enderror">
                            @error('cv')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex flex-wrap gap-3 pt-2">
                            <button type="submit" class="btn btn-primary">Submit application</button>
                            <button type="button"
                                class="career-modal-close px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                                Cancel
                            </button>
                        </div>
                    </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var modal = document.getElementById('careerApplyModal');
            var positionInput = document.getElementById('career_position');
            var positionLockedInput = document.getElementById('position_locked_input');
            if (!modal || !positionInput || !positionLockedInput) {
                return;
            }

            function setPositionLock(locked) {
                var on = locked === true || locked === '1' || locked === 1;
                positionInput.readOnly = on;
                positionLockedInput.value = on ? '1' : '0';
                positionInput.classList.toggle('bg-gray-100', on);
            }

            function openCareerModal(position, lockPosition) {
                positionInput.value = position || '';
                setPositionLock(!!lockPosition && !!position);
                modal.classList.add('career-modal-open');
                document.body.classList.add('overflow-hidden');
                setTimeout(function() {
                    var fn = document.getElementById('career_fullname');
                    if (fn) {
                        fn.focus();
                    }
                }, 50);
            }

            function closeCareerModal() {
                modal.classList.remove('career-modal-open');
                document.body.classList.remove('overflow-hidden');
            }

            document.addEventListener('click', function(ev) {
                var t = ev.target;
                if (!(t instanceof Element)) {
                    return;
                }
                var trigger = t.closest('[data-career-apply]');
                if (trigger) {
                    var title = trigger.getAttribute('data-position') || '';
                    var lock = trigger.getAttribute('data-lock-position') === '1';
                    openCareerModal(title, lock);
                    return;
                }
                if (t.classList.contains('career-modal-close') || t.closest('.career-modal-close')) {
                    if (modal.contains(t)) {
                        closeCareerModal();
                    }
                    return;
                }
                if (t === modal) {
                    closeCareerModal();
                }
            });

            @if ($errors->any() && old('_form') === 'career')
                modal.classList.add('career-modal-open');
                document.body.classList.add('overflow-hidden');
                setPositionLock(positionLockedInput.value === '1');
            @endif
        });
    </script>
@endsection
