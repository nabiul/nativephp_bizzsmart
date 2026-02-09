<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - BizzSmart POS & HRM</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Instrument Sans', system-ui, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1a1a1a;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
            animation: slideUp 0.6s ease-out;
        }

        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px 30px;
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        }

        .logo-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 30px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        .title {
            font-size: 24px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 13px;
            color: #999;
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Instrument Sans', system-ui, sans-serif;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background-color: #f8f9ff;
        }

        .form-group input::placeholder {
            color: #ccc;
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 13px;
        }

        .remember-forgot label {
            margin: 0;
            display: flex;
            align-items: center;
            color: #666;
            cursor: pointer;
            font-weight: 500;
        }

        .remember-forgot input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-right: 8px;
            cursor: pointer;
            accent-color: #667eea;
        }

        .remember-forgot a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .remember-forgot a:hover {
            color: #764ba2;
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            font-family: 'Instrument Sans', system-ui, sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            margin-bottom: 15px;
            position: relative;
            overflow: hidden;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        .login-btn svg {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            display: none;
        }

        /* show spinner when not using the 'hidden' utility */
        .login-btn svg:not(.hidden) {
            display: inline-block;
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 25px 0;
            color: #ddd;
        }

        .divider span {
            flex: 1;
            height: 1px;
            background: #e0e0e0;
        }

        .divider p {
            margin: 0 10px;
            font-size: 12px;
            color: #999;
            font-weight: 500;
        }

        .social-login {
            display: flex;
            gap: 10px;
        }

        .social-btn {
            flex: 1;
            padding: 12px;
            border: 2px solid #e0e0e0;
            background: white;
            border-radius: 12px;
            cursor: pointer;
            font-size: 18px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .social-btn:hover {
            border-color: #667eea;
            background: #f8f9ff;
        }

        .signup-link {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
            color: #666;
        }

        .signup-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .signup-link a:hover {
            color: #764ba2;
        }

        .error-message {
            background: #fee;
            color: #c33;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            border-left: 4px solid #c33;
            display: none;
        }

        .error-message.show {
            display: block;
            animation: slideDown 0.3s ease;
        }

        .success-message {
            background: #efe;
            color: #3c3;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            border-left: 4px solid #3c3;
            display: none;
        }

        .success-message.show {
            display: block;
            animation: slideDown 0.3s ease;
        }

        .warning-message {
            background: #fff7e6;
            color: #8a4b00;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            border-left: 4px solid #e7a400;
            display: none;
        }

        .warning-message.show {
            display: block;
            animation: slideDown 0.3s ease;
        }

        .error-details { background: transparent; color: #333; }

        .loading {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.3);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            pointer-events: none;
            transition: opacity .15s ease;
        }

        .loading.visible {
            display: flex;
            opacity: 1;
            pointer-events: auto;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Responsive */
        @media (max-width: 480px) {
            .login-card {
                padding: 30px 20px;
            }

            .title {
                font-size: 20px;
            }

            .login-btn {
                padding: 12px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <!-- Logo & Title -->
            <div class="logo-section">
                <div class="logo">🏢</div>
                <h1 class="title">BizzSmart</h1>
                <p class="subtitle">POS & HRM Management System</p>
            </div>

            <!-- Messages -->
            <div id="errorMessage" class="error-message"></div>
            <div id="warningMessage" class="warning-message" style="display:none;"></div>
            <div id="successMessage" class="success-message"></div>
            <div id="errorDetails" class="error-details" style="display:none;margin-top:8px;">
                <strong style="display:block;margin-bottom:6px;color:#333">Details:</strong>
                <pre id="errorDetailsContent" style="white-space:pre-wrap;word-break:break-word;max-height:180px;overflow:auto;font-size:12px;background:#fff;padding:10px;border-radius:6px;border:1px solid #eee"></pre>
            </div>
             <div id="persist-actions" style="display:none;text-align:center;margin-top:10px;">
                 <a id="continueToLogin" href="{{ route('login') }}" class="signup-link">Continue to Login</a>
             </div>

            <!-- Login Form -->
            <!-- App Registration Form -->
            <form id="reg-form" method="POST" action="{{ route('register.app') }}">
                @csrf

                <!-- API_URL Input -->
                <div class="form-group">
                    <label for="app_api_url">API_URL</label>
                    <input
                        type="url"
                        id="app_api_url"
                        name="app_api_url"
                        placeholder="https://demo.bizzsmart.xyz"
                        value="https://demo.bizzsmart.xyz"
                        required
                        autocomplete="app_api_url"
                    >
                    <p id="error-app_api_url" class="field-error" role="alert" style="display:none;color:#c33;margin-top:8px;font-size:13px"></p>
                </div>

                <!-- API_KEY Input -->
                <div class="form-group">
                    <label for="app_api_key">API_KEY</label>
                    <input
                        type="password"
                        id="app_api_key"
                        name="app_api_key"
                        placeholder="Enter your API_KEY"
                        value="596468"
                        required
                        autocomplete="app_api_key"
                    >
                    <p id="error-app_api_key" class="field-error" role="alert" style="display:none;color:#c33;margin-top:8px;font-size:13px"></p>
                </div>

                <!-- Register Button -->
                <button id="reg-submit" type="submit" class="login-btn">
                    <svg id="reg-spinner" class="animate-spin mr-2 hidden w-4 h-4 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                    Register App
                </button>
            </form>
        </div>
    </div>

    <!-- Loading Spinner -->
    <div id="loading" class="loading" aria-hidden="true">
        <div class="spinner" role="status" aria-hidden="true"></div>
    </div>

    <script>
        // Registration form submission
        const regForm = document.getElementById('reg-form');
        if (regForm) {
            regForm.addEventListener('submit', async function (e) {
                e.preventDefault();

                const urlEl = document.getElementById('app_api_url');
                const keyEl = document.getElementById('app_api_key');
                const url = (urlEl?.value || '').trim();
                const key = (keyEl?.value || '').trim();

                // clear field errors
                ['error-app_api_url', 'error-app_api_key'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) { el.textContent = ''; el.style.display = 'none'; }
                });

                if (!url || !key) {
                    showError('Please fill in all fields');
                    return;
                }

                try { new URL(url); } catch (err) {
                    const el = document.getElementById('error-app_api_url');
                    if (el) { el.textContent = 'Please enter a valid API URL'; el.style.display = 'block'; }
                    return;
                }

                if (key.length < 6) {
                    const el = document.getElementById('error-app_api_key');
                    if (el) { el.textContent = 'API_KEY must be at least 6 characters'; el.style.display = 'block'; }
                    return;
                }

                const submitBtn = document.getElementById('reg-submit');
                if (submitBtn) submitBtn.setAttribute('disabled', 'disabled');
                showLoading(true);

                const tokenEl = document.querySelector('#reg-form input[name="_token"]');
                const token = tokenEl ? tokenEl.value : null;

                // clear previous details
                const detailsContainer = document.getElementById('errorDetails');
                const detailsContent = document.getElementById('errorDetailsContent');
                if (detailsContainer) detailsContainer.style.display = 'none';
                if (detailsContent) detailsContent.textContent = '';

                // Use FormData (multipart/form-data) so PHP/Laravel reliably parses fields
                const payload = new FormData();
                payload.append('app_api_url', url);
                payload.append('app_api_key', key);
                console.log('Register payload entries:', Object.fromEntries(payload.entries()), 'CSRF token:', token);

                try {
                    const res = await fetch(this.action || '{{ route('register.app') }}', {
                        method: 'POST',
                        // Do not set Content-Type for FormData - browser will set multipart/form-data including boundary
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                        credentials: 'same-origin',
                        body: payload,
                    });

                    const status = res.status;
                    const contentType = res.headers.get('content-type') || '';
                    let json = null;
                    let text = null;
                    if (contentType.includes('application/json')) {
                        json = await res.json().catch(() => null);
                    } else {
                        text = await res.text().catch(() => null);
                    }

                    console.log('Register response:', { status, json, text });

                    if (res.ok && json && json.success) {
                        // If API returned success but we couldn't persist to .env, do not auto-redirect.
                        const persisted = (typeof json.persisted === 'undefined') ? true : !!json.persisted;
                        if (!persisted) {
                            console.warn('Persist error:', json.persist_error || '(none provided)');
                            showWarning(json.message || 'App registered, but failed to persist settings to .env.');
                            // Show continue action so user can proceed to login manually if desired
                            const pa = document.getElementById('persist-actions'); if (pa) pa.style.display = 'block';
                            if (submitBtn) submitBtn.removeAttribute('disabled');
                            return;
                        }

                        showSuccess(json.message || 'App registered successfully! Redirecting...');
                        setTimeout(() => { window.location.href = '{{ route('login') }}'; }, 1200);
                        return;
                    }

                    if (status === 422 && json) {
                        // Display per-field errors and an aggregated summary message
                        const errs = json.errors || {};
                        const keys = Object.keys(errs);
                        const messages = [];
                        for (const k of keys) {
                            const el = document.getElementById('error-' + k);
                            const msg = [].concat(errs[k]).join(' ');
                            if (el) { el.textContent = msg; el.style.display = 'block'; }
                            messages.push(msg);
                        }

                        const summary = messages.length ? messages.join(' ') : (json.message || 'Validation failed. Please check the form.');
                        showError(summary);
                        showErrorDetails(json);

                        // Scroll to first field error if present
                        if (keys.length) {
                            const firstEl = document.getElementById('error-' + keys[0]);
                            if (firstEl && firstEl.scrollIntoView) firstEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }

                        return;
                    }

                    // Show informative message if present, otherwise show status/text
                    if (json && (json.message || (json.data && json.data.message))) {
                        showError(json.message || json.data.message);
                        showErrorDetails(json);
                        return;
                    }

                    if (text) {
                        // If server returned non-json body, show a snippet
                        showError('Registration failed: ' + text.toString().slice(0, 300));
                        showErrorDetails(text);
                        return;
                    }

                    showError('Registration failed. HTTP status: ' + status + (json ? ' - ' + JSON.stringify(json) : ''));
                    showErrorDetails(json || ('HTTP status: ' + status));
                } catch (err) {
                    showError('Request failed: ' + (err?.message || 'Unknown error'));
                    showErrorDetails(err.stack || err.toString());
                } finally {
                    showLoading(false);
                    if (submitBtn) submitBtn.removeAttribute('disabled');
                }
            });
        }

        // Show error message
        function showError(message) {
            const errorEl = document.getElementById('errorMessage');
            errorEl.textContent = message;
            errorEl.classList.add('show');

            // Show details container if it has content
            const details = document.getElementById('errorDetails');
            if (details) { details.style.display = (document.getElementById('errorDetailsContent').textContent.trim() ? 'block' : 'none'); }

            setTimeout(() => {
                errorEl.classList.remove('show');
            }, 5000);
        }

        function showErrorDetails(details) {
            const detailsEl = document.getElementById('errorDetails');
            const contentEl = document.getElementById('errorDetailsContent');
            if (!detailsEl || !contentEl) return;
            try {
                if (typeof details === 'string') contentEl.textContent = details;
                else contentEl.textContent = JSON.stringify(details, null, 2);
            } catch (e) {
                contentEl.textContent = String(details);
            }
            detailsEl.style.display = 'block';
        }

        // Show success message
        function showSuccess(message) {
            const successEl = document.getElementById('successMessage');
            successEl.textContent = message;
            successEl.classList.add('show');
            // hide warning if previously shown
            const warnEl = document.getElementById('warningMessage'); if (warnEl) { warnEl.classList.remove('show'); warnEl.style.display = 'none'; }
            const pa = document.getElementById('persist-actions'); if (pa) pa.style.display = 'none';
        }

        // Show warning message (non-fatal)
        function showWarning(message) {
            const warnEl = document.getElementById('warningMessage');
            warnEl.textContent = message;
            warnEl.classList.add('show');
            warnEl.style.display = 'block';
        }

        // Show/hide loading
        function showLoading(show) {
            const loader = document.getElementById('loading');
            if (!loader) return;
            const btnSpinner = document.getElementById('reg-spinner');
            if (show) {
                loader.classList.add('visible');
                loader.setAttribute('aria-hidden', 'false');
                loader.style.display = 'flex';
                // prevent scrolling while loading
                document.body.style.overflow = 'hidden';
                if (btnSpinner) {
                    btnSpinner.classList.remove('hidden');
                    btnSpinner.style.display = 'inline-block';
                }
            } else {
                loader.classList.remove('visible');
                loader.setAttribute('aria-hidden', 'true');
                loader.style.display = 'none';
                document.body.style.overflow = '';
                if (btnSpinner) {
                    btnSpinner.classList.add('hidden');
                    btnSpinner.style.display = 'none';
                }
            }
        }

        // Ensure loader is hidden on initial load and restore remembered email
        window.addEventListener('load', function() {
            showLoading(false);
            const rememberedEmail = localStorage.getItem('rememberedEmail');
            if (rememberedEmail) {
                const el = document.getElementById('email');
                if (el) el.value = rememberedEmail;
                const chk = document.querySelector('input[name="remember"]');
                if (chk) chk.checked = true;
            }
        });
    </script>
</body>
</html>
