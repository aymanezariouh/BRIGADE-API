<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <title>{{ config('app.name', 'Projet API') }}</title>
        <meta
            name="description"
            content="API Laravel (Sanctum) avec documentation Swagger/OpenAPI pour gérer vos plats et catégories."
        />

        <link rel="preconnect" href="https://fonts.bunny.net" />
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                {!! file_get_contents(resource_path('css/landing.css')) !!}
            </style>
            <script>
                {!! file_get_contents(resource_path('js/landing.js')) !!}
            </script>
        @endif
    </head>
    <body class="landing">
        @php
            $documentation = config('l5-swagger.default', 'default');
            $swaggerUiPath = config("l5-swagger.documentations.$documentation.routes.api", 'api/documentation');
            $swaggerUiUrl = url($swaggerUiPath);

            $docsPath = config('l5-swagger.defaults.routes.docs', 'docs');
            $openApiJsonUrl = url(trim($docsPath, '/'));

            $apiBaseUrl = url('/api');
            $bearerHeader = 'Authorization: Bearer <token>';
            $exampleLoginCurl =
                'curl -X POST ' .
                $apiBaseUrl .
                '/login -H "Content-Type: application/json" -d "{\\"email\\":\\"ahmed@example.com\\",\\"password\\":\\"password123\\"}"';
        @endphp

        <header class="landing__topbar">
            <div class="landing__container landing__topbar-inner">
                <div class="landing__brand">
                    <div class="landing__logo" aria-hidden="true"></div>
                    <div class="landing__brand-text">
                        <div class="landing__brand-name">{{ config('app.name', 'Projet API') }}</div>
                        <div class="landing__brand-sub">Laravel • Sanctum • OpenAPI/Swagger</div>
                    </div>
                </div>

                <div class="landing__actions">
                    <a class="l-btn l-btn--ghost" href="{{ $openApiJsonUrl }}" target="_blank" rel="noreferrer">
                        <svg class="l-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path
                                d="M8 3h10a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3H8a3 3 0 0 1-3-3V6a3 3 0 0 1 3-3Z"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />
                            <path
                                d="M9 8h8M9 12h8M9 16h5"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />
                        </svg>
                        <span>OpenAPI JSON</span>
                    </a>

                    <a class="l-btn l-btn--primary" href="{{ $swaggerUiUrl }}">
                        <svg class="l-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path
                                d="M12 3a9 9 0 1 0 9 9"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />
                            <path
                                d="M21 3v6h-6"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                        <span>Swagger UI</span>
                    </a>

                    <button class="l-btn l-btn--ghost" type="button" data-theme-toggle>
                        <svg class="l-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path
                                d="M21 14.5A8.5 8.5 0 0 1 9.5 3a7 7 0 1 0 11.5 11.5Z"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linejoin="round"
                            />
                        </svg>
                        <span>Thème</span>
                    </button>
                </div>
            </div>
        </header>

        <main class="landing__main">
            <section class="landing__hero">
                <div class="landing__container landing__hero-grid">
                    <div>
                        <div class="landing__kicker">
                            <span class="landing__kicker-dot" aria-hidden="true"></span>
                            <span>API prête à l'emploi</span>
                            <span class="l-codecard__pill">/api</span>
                        </div>

                        <h1 class="landing__title">Plats & catégories, version API.</h1>
                        <p class="landing__subtitle">
                            Authentification par tokens (Laravel Sanctum), endpoints REST, et documentation interactive avec
                            Swagger UI — sans toucher à ta logique métier.
                        </p>

                        <div class="landing__cta">
                            <a class="l-btn l-btn--primary" href="{{ $swaggerUiUrl }}">
                                <span>Ouvrir Swagger UI</span>
                            </a>
                            <a class="l-btn" href="#quickstart">
                                <span>Démarrage rapide</span>
                            </a>
                        </div>

                        <div class="landing__meta">
                            <div class="l-chip">
                                <div class="l-chip__left">
                                    <div class="l-chip__label">Base URL</div>
                                    <div class="l-chip__value">
                                        <span class="l-path">{{ $apiBaseUrl }}</span>
                                    </div>
                                </div>
                                <button class="l-btn l-btn--ghost" type="button" data-copy="{{ $apiBaseUrl }}">
                                    <svg class="l-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path
                                            d="M9 9h10v12H9V9Z"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linejoin="round"
                                        />
                                        <path
                                            d="M5 15H4a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v1"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                        />
                                    </svg>
                                    <span>Copier</span>
                                </button>
                            </div>

                            <div class="l-chip">
                                <div class="l-chip__left">
                                    <div class="l-chip__label">Header</div>
                                    <div class="l-chip__value">
                                        <span class="l-path">{{ $bearerHeader }}</span>
                                    </div>
                                </div>
                                <button class="l-btn l-btn--ghost" type="button" data-copy="{{ $bearerHeader }}">
                                    <svg class="l-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path
                                            d="M9 9h10v12H9V9Z"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linejoin="round"
                                        />
                                        <path
                                            d="M5 15H4a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v1"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                        />
                                    </svg>
                                    <span>Copier</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="l-codecard" aria-label="Exemple curl">
                        <div class="l-codecard__top">
                            <div class="l-codecard__title">
                                <span>Exemple</span>
                                <span class="l-codecard__pill">curl</span>
                            </div>
                            <button class="l-btn l-btn--ghost" type="button" data-copy="{{ $exampleLoginCurl }}">
                                <svg class="l-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path
                                        d="M9 9h10v12H9V9Z"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linejoin="round"
                                    />
                                    <path
                                        d="M5 15H4a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v1"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                    />
                                </svg>
                                <span>Copier</span>
                            </button>
                        </div>
                        <pre><code>curl -X POST {{ $apiBaseUrl }}/login \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"ahmed@example.com\",\"password\":\"password123\"}"</code></pre>
                    </div>
                </div>
            </section>

            <section id="quickstart" class="landing__section">
                <div class="landing__container">
                    <h2 class="landing__section-title">Démarrage rapide</h2>
                    <p class="landing__section-subtitle">
                        1) <strong>Register</strong> → 2) <strong>Login</strong> (récupère le token) → 3) Appelle les routes
                        protégées avec <code>Bearer</code>.
                    </p>

                    <div class="landing__grid">
                        <a class="l-card" href="{{ $swaggerUiUrl }}">
                            <div class="l-card__top">
                                <span class="l-method l-method--post">POST</span>
                                <span class="l-path">/api/register</span>
                            </div>
                            <div class="l-card__title">Créer un compte</div>
                            <div class="l-card__desc">Retourne un token (Sanctum) utilisable immédiatement.</div>
                        </a>

                        <a class="l-card" href="{{ $swaggerUiUrl }}">
                            <div class="l-card__top">
                                <span class="l-method l-method--post">POST</span>
                                <span class="l-path">/api/login</span>
                            </div>
                            <div class="l-card__title">Se connecter</div>
                            <div class="l-card__desc">Retourne un token à mettre dans le header Authorization.</div>
                        </a>

                        <a class="l-card" href="{{ $swaggerUiUrl }}">
                            <div class="l-card__top">
                                <span class="l-method l-method--get">GET</span>
                                <span class="l-path">/api/plats</span>
                            </div>
                            <div class="l-card__title">Lister tes plats</div>
                            <div class="l-card__desc">Route protégée: nécessite un token valide.</div>
                        </a>
                    </div>
                </div>
            </section>

            <section class="landing__section">
                <div class="landing__container">
                    <h2 class="landing__section-title">Endpoints principaux</h2>
                    <p class="landing__section-subtitle">
                        CRUD sur <strong>plats</strong> et <strong>catégories</strong>, plus l’affectation d’un plat à une
                        catégorie.
                    </p>

                    <div class="landing__grid">
                        <a class="l-card" href="{{ $swaggerUiUrl }}">
                            <div class="l-card__top">
                                <span class="l-method l-method--post">POST</span>
                                <span class="l-path">/api/plats</span>
                            </div>
                            <div class="l-card__title">Créer un plat</div>
                            <div class="l-card__desc">name, description, price • Protégée (Sanctum).</div>
                        </a>

                        <a class="l-card" href="{{ $swaggerUiUrl }}">
                            <div class="l-card__top">
                                <span class="l-method l-method--put">PUT</span>
                                <span class="l-path">/api/plats/{id}</span>
                            </div>
                            <div class="l-card__title">Modifier un plat</div>
                            <div class="l-card__desc">Mise à jour (Gate) • Protégée (Sanctum).</div>
                        </a>

                        <a class="l-card" href="{{ $swaggerUiUrl }}">
                            <div class="l-card__top">
                                <span class="l-method l-method--delete">DELETE</span>
                                <span class="l-path">/api/plats/{id}</span>
                            </div>
                            <div class="l-card__title">Supprimer un plat</div>
                            <div class="l-card__desc">Suppression (Gate) • Protégée (Sanctum).</div>
                        </a>

                        <a class="l-card" href="{{ $swaggerUiUrl }}">
                            <div class="l-card__top">
                                <span class="l-method l-method--post">POST</span>
                                <span class="l-path">/api/categories</span>
                            </div>
                            <div class="l-card__title">Créer une catégorie</div>
                            <div class="l-card__desc">name • Protégée (Sanctum).</div>
                        </a>

                        <a class="l-card" href="{{ $swaggerUiUrl }}">
                            <div class="l-card__top">
                                <span class="l-method l-method--get">GET</span>
                                <span class="l-path">/api/categories</span>
                            </div>
                            <div class="l-card__title">Lister tes catégories</div>
                            <div class="l-card__desc">Seulement celles de l’utilisateur connecté.</div>
                        </a>

                        <a class="l-card" href="{{ $swaggerUiUrl }}">
                            <div class="l-card__top">
                                <span class="l-method l-method--post">POST</span>
                                <span class="l-path">/api/categories/{id}/plats</span>
                            </div>
                            <div class="l-card__title">Affecter un plat</div>
                            <div class="l-card__desc">Envoie plat_id pour rattacher le plat à la catégorie.</div>
                        </a>
                    </div>
                </div>
            </section>
        </main>

        <footer class="landing__footer">
            <div class="landing__container landing__footer-inner">
                <div>
                    <span>UI</span> • <a href="{{ $swaggerUiUrl }}">Docs Swagger</a> • <a href="{{ $openApiJsonUrl }}">OpenAPI JSON</a>
                </div>
                <div>Laravel {{ app()->version() }} • PHP {{ PHP_VERSION }}</div>
            </div>
        </footer>

        <div class="landing__toast" id="landing-toast" role="status" aria-live="polite"></div>
    </body>
</html>
