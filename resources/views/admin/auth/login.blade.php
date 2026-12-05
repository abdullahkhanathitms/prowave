<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login — ProWave Technologies</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('assets/images/prowave-logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('prowave-theme');
                if (saved === 'dark' || saved === 'light') {
                    document.documentElement.setAttribute('data-theme', saved);
                }
            } catch (e) {}
        })();
    </script>
</head>
<body>
    <div class="adm-login-page">
        <aside class="adm-login-aside">
            <div style="display: flex; align-items: center; gap: 0.85rem;">
                <img src="{{ asset('assets/images/prowave-logo.jpg') }}" alt="ProWave Logo" style="width: 44px; height: 44px; border-radius: 10px; object-fit: cover;">
                <div>
                    <span style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 1.15rem; display: block;">ProWave Technologies</span>
                    <span style="font-size: 0.75rem; color: #38bdf8; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em;">Admin Console</span>
                </div>
            </div>

            <div style="max-width: 420px; position: relative; z-index: 1;">
                <h2 style="font-size: 2rem; line-height: 1.2; color: #fff; margin-bottom: 0.9rem;">
                    Manage your entire digital presence from one place.
                </h2>
                <p style="color: #cbd5e1; font-size: 0.95rem; margin: 0 0 1.5rem;">
                    Publish services, showcase portfolio case studies, update company settings, and respond to incoming client inquiries in real time.
                </p>
                <div style="display: flex; flex-direction: column; gap: 0.6rem; font-size: 0.88rem; color: #e2e8f0;">
                    <div style="display: flex; align-items: center; gap: 0.55rem;"><x-icon name="check-circle" size="16" /> Full dynamic Services, Projects &amp; Clients CRUD</div>
                    <div style="display: flex; align-items: center; gap: 0.55rem;"><x-icon name="check-circle" size="16" /> Real-time Contact Inquiry tracking &amp; status pipeline</div>
                    <div style="display: flex; align-items: center; gap: 0.55rem;"><x-icon name="check-circle" size="16" /> Instant homepage Testimonials, FAQs &amp; Settings sync</div>
                </div>
            </div>

            <div style="font-size: 0.8rem; color: #94a3b8;">
                &copy; {{ date('Y') }} ProWave Technologies
            </div>
        </aside>

        <main class="adm-login-main">
            <div style="width: 100%; max-width: 410px;">
                <div class="adm-card" style="padding: 2.15rem;">
                    <div style="margin-bottom: 1.5rem;">
                        <h1 style="font-size: 1.45rem;">Welcome back</h1>
                        <p style="margin: 0.3rem 0 0; font-size: 0.88rem; color: var(--adm-muted);">Sign in with your administrator account to continue.</p>
                    </div>

                    @if ($errors->any())
                        <div class="adm-alert adm-alert-danger">
                            <x-icon name="alert-circle" size="18" />
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.submit') }}" style="display: flex; flex-direction: column; gap: 1.05rem;">
                        @csrf
                        <div class="adm-field">
                            <label for="email" class="adm-label">Email Address</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" class="adm-input" required autofocus placeholder="admin@prowavetechnologies.com">
                        </div>

                        <div class="adm-field">
                            <label for="password" class="adm-label">Password</label>
                            <input id="password" type="password" name="password" class="adm-input" required placeholder="••••••••">
                        </div>

                        <label class="adm-checkbox">
                            <input type="checkbox" name="remember" value="1">
                            <span>Keep me signed in</span>
                        </label>

                        <button type="submit" class="adm-btn adm-btn-primary" style="width: 100%; padding: 0.74rem 1rem;">
                            Sign In to Dashboard
                        </button>
                    </form>

                    <div style="margin-top: 1.35rem; text-align: center; font-size: 0.84rem; color: var(--adm-muted);">
                        <a href="{{ route('home') }}" style="color: var(--adm-primary); font-weight: 600;">← Back to Public Website</a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
