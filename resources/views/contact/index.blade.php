@extends('layouts.app')

@section('title', 'Contact Us — Start Your Software Project | ProWave Technologies')
@section('meta_description', 'Get in touch with ProWave Technologies to discuss custom software development, ERP systems, web applications, or digital solutions for your business.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span>Contact</span>
            </nav>
            <span class="section-eyebrow">Contact ProWave Technologies</span>
            <h1 class="page-hero-title">Let's Build Something Great Together.</h1>
            <p class="page-hero-lead">
                Have an idea, need custom software or want to improve your business operations? Let's discuss your project.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container contact-grid">
            {{-- Left Column: Direct Contact Information & Social Links --}}
            <div>
                <span class="section-eyebrow">Get In Touch</span>
                <h2 class="section-heading">Speak With Our Engineering Team.</h2>
                <p style="margin-bottom: 1rem;">
                    Share your operational workflow, system goals, or existing bottlenecks. We review every inquiry personally and respond with practical next steps.
                </p>

                <div class="contact-info-list">
                    <div class="contact-info-item">
                        <span class="pillar-icon"><x-icon name="phone" size="18" /></span>
                        <div>
                            <div class="pillar-title">Phone</div>
                            <a href="tel:{{ preg_replace('/[^+\d]/', '', config('prowave.contact.phone')) }}" class="pillar-desc" style="color: var(--text-secondary);">
                                {{ config('prowave.contact.phone') }}
                            </a>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <span class="pillar-icon"><x-icon name="mail" size="18" /></span>
                        <div>
                            <div class="pillar-title">Email</div>
                            <a href="mailto:{{ config('prowave.contact.email') }}" class="pillar-desc" style="color: var(--text-secondary);">
                                {{ config('prowave.contact.email') }}
                            </a>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <span class="pillar-icon"><x-icon name="map-pin" size="18" /></span>
                        <div>
                            <div class="pillar-title">Office Address</div>
                            <div class="pillar-desc">{{ config('prowave.contact.address') }}</div>
                        </div>
                    </div>
                </div>

                <div>
                    <div style="font-family: var(--font-display); font-size: 0.92rem; font-weight: 700; margin-bottom: 0.75rem;">
                        Connect With ProWave
                    </div>
                    @php
                        $contactWaDigits = preg_replace('/\D+/', '', (string) config('prowave.contact.phone'));
                        if (str_starts_with($contactWaDigits, '0')) {
                            $contactWaDigits = '92' . substr($contactWaDigits, 1);
                        }
                    @endphp
                    <div class="social-row" style="margin-top: 0;">
                        <a href="https://web.whatsapp.com/send?phone={{ $contactWaDigits }}" class="social-btn" style="background-color: var(--navy-900);" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
                            <x-icon name="whatsapp" size="18" />
                        </a>
                        <a href="{{ config('prowave.social.instagram') }}" class="social-btn" style="background-color: var(--navy-900);" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                            <x-icon name="instagram" size="18" />
                        </a>
                        <a href="{{ config('prowave.social.facebook') }}" class="social-btn" style="background-color: var(--navy-900);" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                            <x-icon name="facebook" size="18" />
                        </a>
                        <a href="{{ config('prowave.social.linkedin') }}" class="social-btn" style="background-color: var(--navy-900);" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                            <x-icon name="linkedin" size="18" />
                        </a>
                    </div>
                </div>
            </div>

            {{-- Right Column: Database-Backed Validated Project Inquiry Form --}}
            <div class="form-card">
                <div class="form-card-head">
                    <span class="form-card-badge">
                        <span class="form-card-badge-dot" aria-hidden="true"></span>
                        Fast Response · Within 24h
                    </span>
                    <h2>Project Inquiry Form</h2>
                    <p>
                        Fill in your project details below. All inquiries are reviewed personally by our engineering team.
                    </p>
                </div>

                @if (session('inquiry_success'))
                    <div class="alert alert--success" role="status">
                        <span style="color: var(--lime-600); flex-shrink: 0; margin-top: 2px;">
                            <x-icon name="check-circle" size="19" />
                        </span>
                        <span>{{ session('inquiry_success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert--error" role="alert">
                        <span style="flex-shrink: 0; margin-top: 2px;">
                            <x-icon name="alert-circle" size="19" />
                        </span>
                        <div>
                            <div style="margin-bottom: 0.25rem;">Please review the highlighted fields before submitting:</div>
                            <ul style="margin: 0; padding-left: 1.1rem; font-weight: 500;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" novalidate>
                    @csrf

                    <div class="form-grid">
                        <div class="form-field">
                            <label for="full_name" class="form-label">
                                Full Name <span class="form-required">*</span>
                            </label>
                            <input
                                type="text"
                                id="full_name"
                                name="full_name"
                                value="{{ old('full_name') }}"
                                class="form-input @error('full_name') is-invalid @enderror"
                                placeholder="Your full name"
                                required
                            >
                            @error('full_name')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-field">
                            <label for="email" class="form-label">
                                Email Address <span class="form-required">*</span>
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-input @error('email') is-invalid @enderror"
                                placeholder="name@company.com"
                                required
                            >
                            @error('email')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-field">
                            <label for="phone" class="form-label">
                                Phone Number <span class="form-required">*</span>
                            </label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                class="form-input @error('phone') is-invalid @enderror"
                                placeholder="+92 300 0000000"
                                required
                            >
                            @error('phone')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-field">
                            <label for="company_name" class="form-label">
                                Company Name <span style="font-weight: 500; color: var(--text-muted);">(optional)</span>
                            </label>
                            <input
                                type="text"
                                id="company_name"
                                name="company_name"
                                value="{{ old('company_name') }}"
                                class="form-input @error('company_name') is-invalid @enderror"
                                placeholder="Your business or organization"
                            >
                            @error('company_name')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        @php
                            $selectedService = old('required_service', request()->query('service'));
                        @endphp
                        <div class="form-field">
                            <label for="required_service" class="form-label">
                                Service Required <span class="form-required">*</span>
                            </label>
                            <select
                                id="required_service"
                                name="required_service"
                                class="form-select @error('required_service') is-invalid @enderror"
                                required
                            >
                                <option value="">Select a service...</option>
                                @foreach ($services as $serviceTitle)
                                    <option value="{{ $serviceTitle }}" @selected($selectedService === $serviceTitle)>
                                        {{ $serviceTitle }}
                                    </option>
                                @endforeach
                                <option value="Other / Consultation" @selected($selectedService === 'Other / Consultation')>
                                    Other / Consultation
                                </option>
                            </select>
                            @error('required_service')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-field">
                            <label for="budget" class="form-label">
                                Project Budget <span style="font-weight: 500; color: var(--text-muted);">(optional)</span>
                            </label>
                            <select
                                id="budget"
                                name="budget"
                                class="form-select @error('budget') is-invalid @enderror"
                            >
                                <option value="">Prefer to discuss</option>
                                <option value="Starter Scope" @selected(old('budget') === 'Starter Scope')>Starter Scope</option>
                                <option value="Standard Business Solution" @selected(old('budget') === 'Standard Business Solution')>Standard Business Solution</option>
                                <option value="Custom ERP / Multi-Module" @selected(old('budget') === 'Custom ERP / Multi-Module')>Custom ERP / Multi-Module</option>
                                <option value="Enterprise / Long-Term" @selected(old('budget') === 'Enterprise / Long-Term')>Enterprise / Long-Term</option>
                            </select>
                            @error('budget')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-field form-field--full">
                            <label for="project_description" class="form-label">
                                Project Description <span class="form-required">*</span>
                            </label>
                            <textarea
                                id="project_description"
                                name="project_description"
                                rows="5"
                                class="form-textarea @error('project_description') is-invalid @enderror"
                                placeholder="Describe the software or digital solution you need, key workflows, user roles, or timeline..."
                                required
                            >{{ old('project_description') }}</textarea>
                            @error('project_description')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-field form-field--full" style="margin-top: 0.35rem;">
                            <button type="submit" class="btn btn--lg form-submit-btn">
                                <span>Send Inquiry</span>
                                <x-icon name="arrow-right" size="18" />
                            </button>
                            <p class="form-trust-note">
                                <x-icon name="shield-check" size="14" />
                                <span>Your project details are kept strictly confidential.</span>
                            </p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
