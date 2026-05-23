<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Laravel Auth')</title>
    <style>
        :root {
            color: #172033;
            background: #eef2f7;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            background: #eef2f7;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input {
            font: inherit;
        }

        .app-shell {
            min-height: 100vh;
        }

        .auth-page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 0.95fr) minmax(360px, 480px);
            background: #eef2f7;
        }

        .auth-panel {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 32px;
            padding: 42px;
            color: #fff;
            background: linear-gradient(135deg, rgba(23, 32, 51, 0.96), rgba(37, 99, 235, 0.92)), url("https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1400&q=80") center / cover;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            background: #ffffff;
            color: #1d4ed8;
        }

        .auth-copy {
            max-width: 620px;
        }

        .auth-copy p {
            margin: 0 0 10px;
            color: #bfdbfe;
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .auth-copy h1 {
            max-width: 680px;
            margin: 0;
            font-size: clamp(36px, 6vw, 64px);
            line-height: 1.02;
        }

        .auth-copy span {
            display: block;
            max-width: 560px;
            margin-top: 18px;
            color: #dbeafe;
            font-size: 16px;
            line-height: 1.7;
        }

        .auth-card-wrap {
            display: grid;
            align-items: center;
            padding: 36px;
        }

        .auth-card,
        .dashboard-card,
        .metric-card {
            background: #fff;
            border: 1px solid #dde5ef;
            border-radius: 8px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.06);
        }

        .auth-card {
            padding: 28px;
        }

        .auth-card h2 {
            margin: 0;
            color: #0f172a;
            font-size: 28px;
        }

        .muted {
            color: #64748b;
        }

        .form-stack {
            display: grid;
            gap: 16px;
            margin-top: 24px;
        }

        .form-field {
            display: grid;
            gap: 7px;
        }

        .form-field label {
            color: #334155;
            font-size: 13px;
            font-weight: 800;
        }

        .form-field input {
            width: 100%;
            min-height: 46px;
            padding: 0 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #fff;
            color: #0f172a;
            outline: none;
        }

        .checkbox-field {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #475569;
            font-size: 14px;
        }

        .checkbox-field input {
            width: 16px;
            height: 16px;
            accent-color: #1d4ed8;
        }

        .field-error {
            color: #b91c1c;
            font-size: 13px;
        }

        .form-field input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }

        .primary-button,
        .ghost-button {
            min-height: 46px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px solid #1d4ed8;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 800;
        }

        .primary-button {
            background: #1d4ed8;
            color: #fff;
        }

        .ghost-button {
            background: #fff;
            color: #172033;
            border-color: #d7dee8;
        }

        .form-footer {
            margin-top: 18px;
            color: #64748b;
            font-size: 14px;
            text-align: center;
        }

        .form-footer a {
            color: #1d4ed8;
            font-weight: 800;
        }

        .message {
            display: none;
            margin-top: 16px;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.5;
        }

        .message.is-visible {
            display: block;
        }

        .message.is-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .message.is-success {
            background: #dcfce7;
            color: #166534;
        }

        .dashboard-shell {
            width: min(1280px, 100%);
            margin: 0 auto;
            padding: 28px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 24px;
        }

        .topbar h1 {
            margin: 0;
            color: #0f172a;
            font-size: clamp(28px, 4vw, 42px);
            line-height: 1.05;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .dashboard-card,
        .metric-card {
            padding: 20px;
        }

        .dashboard-card {
            margin-top: 18px;
        }

        .metric-card span,
        .dashboard-card p {
            color: #64748b;
        }

        .metric-card span {
            display: block;
            margin-bottom: 12px;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .metric-card strong {
            color: #0f172a;
            font-size: 28px;
        }

        .dashboard-card h2 {
            margin: 0 0 8px;
            color: #0f172a;
            font-size: 20px;
        }

        .dashboard-card p {
            margin: 0;
            line-height: 1.6;
        }

        @media (max-width: 900px) {
            .auth-page {
                grid-template-columns: 1fr;
            }

            .auth-panel {
                min-height: 360px;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {

            .auth-panel,
            .auth-card-wrap,
            .dashboard-shell {
                padding: 20px;
            }

            .topbar {
                align-items: stretch;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <div class="app-shell">
        @yield('content')
    </div>

    @yield('scripts')

    @if (auth()->check())
        <script src="https://www.gstatic.com/firebasejs/9.6.10/firebase-app-compat.js"></script>
        <script src="https://www.gstatic.com/firebasejs/9.6.10/firebase-messaging-compat.js"></script>
        <script>
            const firebaseConfig = {
                apiKey: "{{ env('FB_API_KEY') }}",
                authDomain: "{{ env('FB_AUTH_DOMAIN') }}",
                projectId: "{{ env('FB_PROJECT_ID') }}",
                storageBucket: "{{ env('FB_STORAGE_BUCKET') }}",
                messagingSenderId: "{{ env('FB_MESSAGE_SENDER_ID') }}",
                appId: "{{ env('FB_APP_ID') }}",
                measurementId: "{{ env('FB_MEASUREMENT_ID') }}"
            };

            firebase.initializeApp(firebaseConfig);

            const messaging = firebase.messaging();

            Notification.requestPermission().then((permission) => {
                if (permission == "granted") {
                    console.log("Notification permission granted.");

                    messaging.getToken({
                        vapidKey: "{{ env('FB_VAPID_KEY') }}"
                    }).then((token) => {
                        console.log("FCM Token: ", token);
                        fetch("{{ route('save.token') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type":"apllication/json",
                                "X-CSRF-TOKEN":"{{ csrf_token() }}"
                            },
                            body: JSON.stringify({
                                fcm_token: token
                            }),
                        })
                    });
                } else {
                    console.log("Notification permission denied.");
                }

            });

            messaging.onMessage((payload) => {
                console.log("Message received:", payload);
                alert(payload.notification.title+ " - "+payload.notification.body);
            });

            if('serviceWorker' in navigator){
                navigator.serviceWorker.register('/firebase-messaging-sw.js')
                    .then(function(registration){
                        console.log("Service Worker Registered with scope", registration.scope);
                    }).catch(function(err){
                        console.log('Service Worker Registration Failed', err);
                    })
            }
        </script>
    @endif
</body>

</html>
