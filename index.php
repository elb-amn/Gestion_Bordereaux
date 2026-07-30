<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Gestion BAF</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: #edf3f8;
            font-family: Arial, Helvetica, sans-serif;
            color: #172033;
        }

        .page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 18px;
}

        .login-card {
            width: min(1180px, 100%);
            background: white;
            border-radius: 28px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 28px 65px rgba(15, 23, 42, 0.16);
            border: 1px solid #dbe4ef;
        }

        .blue-panel {
            background: #2454dc;
            color: white;
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 520px;;
        }

        .institution-blue {
            display: grid;
            grid-template-columns: 1fr 130px 1fr;
            align-items: center;
            gap: 18px;
            margin-bottom: 54px;
        }

        .institution-text {
            font-size: 13px;
            line-height: 1.5;
            text-align: center;
            color: #eaf1ff;
        }

        .institution-text strong {
            font-size: 15px;
            color: white;
        }

        .arabic {
            direction: rtl;
        }

        .logo-center {
            width: 110px;
            height: 110px;
            background: white;
            border-radius: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 18px 34px rgba(15, 23, 42, 0.20);
        }

        .logo-center img {
            width: 78px;
            height: 78px;
            object-fit: contain;
        }

        .service-block {
            text-align: center;
        }

        .service-label {
            font-size: 15px;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            font-weight: 900;
            color: #dbeafe;
            margin-bottom: 18px;
        }

        .service-title {
            font-size: 56px;
            line-height: 1;
            font-weight: 900;
            margin-bottom: 18px;
        }

        .service-subtitle {
            font-size: 22px;
            font-weight: 700;
            color: #eff6ff;
        }

        .form-panel {
            padding: 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-small {
            color: #2563eb;
            font-weight: 900;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.08em;
            margin-bottom: 8px;
        }

        .login-title {
            font-size: 42px;
            font-weight: 900;
            color: #172033;
            margin-bottom: 8px;
        }

        .login-subtitle {
            color: #64748b;
            font-size: 16px;
            margin-bottom: 34px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 900;
            color: #1e293b;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .input-control {
            width: 100%;
            height: 58px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            border-radius: 14px;
            padding: 0 18px;
            font-size: 16px;
            outline: none;
            transition: 0.2s ease;
        }

        .input-control:focus {
            background: white;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .toggle-btn {
            color: #2563eb;
            font-weight: 900;
            font-size: 14px;
        }

        .submit-btn {
            width: 100%;
            height: 58px;
            border: none;
            border-radius: 14px;
            background: #2563eb;
            color: white;
            font-size: 17px;
            font-weight: 900;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .submit-btn:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(37, 99, 235, 0.24);
        }

        .footer-note {
            margin-top: 26px;
            padding: 14px 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.5;
        }

        @media (max-width: 950px) {
            .login-card {
                grid-template-columns: 1fr;
            }

            .blue-panel {
                min-height: auto;
                padding: 34px;
            }

            .institution-blue {
                grid-template-columns: 1fr;
            }

            .logo-center {
                margin: 0 auto;
                order: -1;
            }

            .service-title {
                font-size: 42px;
            }

            .form-panel {
                padding: 34px;
            }
        }
    </style>
</head>

<body>
    <main class="page">
        <section class="login-card">

            <aside class="blue-panel">
                <div class="institution-blue">
                    <div class="institution-text">
                        <strong>Royaume du Maroc</strong><br>
                        Ministère de la Santé et de la Protection Sociale<br>
                        Centre Hospitalier Universitaire Mohammed VI<br>
                        Hôpital d'Oncologie Hassan II
                    </div>

                    <div class="logo-center">
                        <img src="assets/logo.png" alt="Logo CHU">
                    </div>

                    <div class="institution-text arabic">
                        <strong>المملكة المغربية</strong><br>
                        وزارة الصحة والحماية الاجتماعية<br>
                        المركز الاستشفائي الجامعي محمد السادس<br>
                        مستشفى الأنكولوجيا الحسن الثاني
                    </div>
                </div>

                <div class="service-block">
                    <div class="service-label">
                        Service
                    </div>

    

                    <p class="service-subtitle">
                        Bureau d'Admission et de Facturation
                    </p>
                </div>
            </aside>

            <section class="form-panel">
                <div>
                    <div class="login-small">Accès sécurisé</div>
                    <h2 class="login-title">Connexion</h2>
                    <p class="login-subtitle">
                        Accédez à votre espace utilisateur.
                    </p>
                </div>

                <form id="loginForm">
                    <div class="form-group">
                        <label class="form-label" for="email">
                            Email
                        </label>
                        <input type="email"
                               id="email"
                               required
                               autocomplete="email"
                               class="input-control"
                               placeholder="exemple@chu.ma">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">
                            <span>Mot de passe</span>
                            <button type="button" id="togglePassword" class="toggle-btn">
                                Afficher
                            </button>
                        </label>

                        <input type="password"
                               id="password"
                               required
                               autocomplete="current-password"
                               class="input-control"
                               placeholder="Votre mot de passe">
                    </div>

                    <button type="submit" class="submit-btn">
                        Se connecter
                    </button>
                </form>

                
            </section>

        </section>
    </main>

    <script src="script/auth.js"></script>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('password');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                this.textContent = 'Masquer';
            } else {
                passwordInput.type = 'password';
                this.textContent = 'Afficher';
            }
        });
    </script>
</body>
</html>