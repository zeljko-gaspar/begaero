<?php
$today = date("d.m.Y");
?>

<main class="home-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="mb-5" id="importantNotes"></div>
                <div class="text-center">
                    <h2 class="mb-3 text-background text-shadow">IZVOZ NAJAVE - <?= $today ?></h2>
                </div>

                <div class="mb-5 announcements" id="exportFlights"></div>
            </div>
            <div class="col-12">
                <div class="text-center">
                    <h2 class="mb-3 text-background text-shadow">UVOZ NAJAVE - <?= $today ?></h2>
                </div>
                <div class="mb-5 announcements" id="importFlights"></div>
            </div>
        </div>
    </div>
</main>
<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h2 class="text-center">PUNKTOVI</h2>
        </div>
    </div>
    <div class="row row-cols-1 row-cols-lg-2 g-4">
        <div class="col">
            <a href="export-foreign" class="card text-decoration-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="180" role="img"
                    aria-label="Placeholder: IZVOZ stranci">
                    <title>IZVOZ stranci</title>
                    <!-- definicija gradijenta -->
                    <defs>
                        <linearGradient id="bg-gradient" x1="1" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#481780" />
                            <stop offset="100%" stop-color="#00a0fe" />
                        </linearGradient>
                    </defs>
                    <!-- pozadina sa gradijentom -->
                    <rect width="100%" height="100%" fill="url(#bg-gradient)" />
                    <!-- centrirani tekst -->
                    <text x="50%" y="50%" text-anchor="middle" dominant-baseline="middle" font-size="45"
                        fill="#dee2e6">IZVOZ stranci</text>
                </svg>
                <div class="card-body text-center">
                    <span class="btn btn-primary">Detaljnije</span>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="export-airserbia" class="card text-decoration-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="180" role="img"
                    aria-label="Placeholder: IZVOZ AirSerbia">
                    <title>IZVOZ</title>
                    <!-- definicija gradijenta -->
                    <defs>
                        <linearGradient id="bg-gradient" x1="1" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#481780" />
                            <stop offset="100%" stop-color="#00a0fe" />
                        </linearGradient>
                    </defs>
                    <!-- pozadina sa gradijentom -->
                    <rect width="100%" height="100%" fill="url(#bg-gradient)" />
                    <!-- centrirani tekst -->
                    <text x="50%" y="50%" text-anchor="middle" dominant-baseline="middle" font-size="45"
                        fill="#dee2e6">IZVOZ AirSerbia</text>
                </svg>
                <div class="card-body text-center">
                    <span class="btn btn-primary">Detaljnije</span>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="import" class="card text-decoration-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="180" role="img"
                    aria-label="Placeholder: UVOZ">
                    <title>UVOZ</title>
                    <!-- definicija gradijenta -->
                    <defs>
                        <linearGradient id="bg-gradient" x1="1" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#481780" />
                            <stop offset="100%" stop-color="#00a0fe" />
                        </linearGradient>
                    </defs>
                    <!-- pozadina sa gradijentom -->
                    <rect width="100%" height="100%" fill="url(#bg-gradient)" />
                    <!-- centrirani tekst -->
                    <text x="50%" y="50%" text-anchor="middle" dominant-baseline="middle" font-size="45"
                        fill="#dee2e6">UVOZ</text>
                </svg>
                <div class="card-body text-center">
                    <span class="btn btn-primary">Detaljnije</span>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="billing-export" class="card text-decoration-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="180" role="img"
                    aria-label="Placeholder: BLAGAJNA izvoz">
                    <title>BLAGAJNA izvoz</title>
                    <!-- definicija gradijenta -->
                    <defs>
                        <linearGradient id="bg-gradient" x1="1" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#481780" />
                            <stop offset="100%" stop-color="#00a0fe" />
                        </linearGradient>
                    </defs>
                    <!-- pozadina sa gradijentom -->
                    <rect width="100%" height="100%" fill="url(#bg-gradient)" />
                    <!-- centrirani tekst -->
                    <text x="50%" y="50%" text-anchor="middle" dominant-baseline="middle" font-size="45"
                        fill="#dee2e6">BLAGAJNA izvoz</text>
                </svg>
                <div class="card-body text-center">
                    <span class="btn btn-primary">Detaljnije</span>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="billing-import" class="card text-decoration-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="180" role="img"
                    aria-label="Placeholder: BLAGAJNA uvoz">
                    <title>BLAGAJNA uvoz</title>
                    <!-- definicija gradijenta -->
                    <defs>
                        <linearGradient id="bg-gradient" x1="1" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#481780" />
                            <stop offset="100%" stop-color="#00a0fe" />
                        </linearGradient>
                    </defs>
                    <!-- pozadina sa gradijentom -->
                    <rect width="100%" height="100%" fill="url(#bg-gradient)" />
                    <!-- centrirani tekst -->
                    <text x="50%" y="50%" text-anchor="middle" dominant-baseline="middle" font-size="45"
                        fill="#dee2e6">BLAGAJNA uvoz</text>
                </svg>
                <div class="card-body text-center">
                    <span class="btn btn-primary">Detaljnije</span>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="gatepass" class="card text-decoration-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="180" role="img"
                    aria-label="Placeholder: GATEPASS">
                    <title>GATEPASS</title>
                    <!-- definicija gradijenta -->
                    <defs>
                        <linearGradient id="bg-gradient" x1="1" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#481780" />
                            <stop offset="100%" stop-color="#00a0fe" />
                        </linearGradient>
                    </defs>
                    <!-- pozadina sa gradijentom -->
                    <rect width="100%" height="100%" fill="url(#bg-gradient)" />
                    <!-- centrirani tekst -->
                    <text x="50%" y="50%" text-anchor="middle" dominant-baseline="middle" font-size="45"
                        fill="#dee2e6">GATEPASS</text>
                </svg>
                <div class="card-body text-center">
                    <span class="btn btn-primary">Detaljnije</span>
                </div>
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <hr class="divider">
        </div>
    </div>
    <div class="row row-cols-1 row-cols-lg-2 g-4">
        <div class="col">
            <a class="card text-decoration-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="180" role="img"
                    aria-label="Placeholder: IZDAVANJE">
                    <title>IZDAVANJE</title>
                    <!-- definicija gradijenta -->
                    <defs>
                        <linearGradient id="bg-gradient" x1="1" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#481780" />
                            <stop offset="100%" stop-color="#00a0fe" />
                        </linearGradient>
                    </defs>
                    <!-- pozadina sa gradijentom -->
                    <rect width="100%" height="100%" fill="url(#bg-gradient)" />
                    <!-- centrirani tekst -->
                    <text x="50%" y="50%" text-anchor="middle" dominant-baseline="middle" font-size="45"
                        fill="#dee2e6">IZDAVANJE</text>
                </svg>
                <div class="card-body text-center">
                    <span class="btn btn-primary disabled">Detaljnije</span>
                </div>
            </a>
        </div>
        <div class="col">
            <a class="card text-decoration-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="180" role="img"
                    aria-label="Placeholder: POŠTA">
                    <title>POŠTA</title>
                    <!-- definicija gradijenta -->
                    <defs>
                        <linearGradient id="bg-gradient" x1="1" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#481780" />
                            <stop offset="100%" stop-color="#00a0fe" />
                        </linearGradient>
                    </defs>
                    <!-- pozadina sa gradijentom -->
                    <rect width="100%" height="100%" fill="url(#bg-gradient)" />
                    <!-- centrirani tekst -->
                    <text x="50%" y="50%" text-anchor="middle" dominant-baseline="middle" font-size="45"
                        fill="#dee2e6">POŠTA</text>
                </svg>
                <div class="card-body text-center">
                    <span class="btn btn-primary disabled">Detaljnije</span>
                </div>
            </a>
        </div>
        <div class="col">
            <a class="card text-decoration-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="180" role="img"
                    aria-label="Placeholder: TRACING">
                    <title>TRACING</title>
                    <!-- definicija gradijenta -->
                    <defs>
                        <linearGradient id="bg-gradient" x1="1" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#481780" />
                            <stop offset="100%" stop-color="#00a0fe" />
                        </linearGradient>
                    </defs>
                    <!-- pozadina sa gradijentom -->
                    <rect width="100%" height="100%" fill="url(#bg-gradient)" />
                    <!-- centrirani tekst -->
                    <text x="50%" y="50%" text-anchor="middle" dominant-baseline="middle" font-size="45"
                        fill="#dee2e6">TRACING</text>
                </svg>
                <div class="card-body text-center">
                    <span class="btn btn-primary disabled">Detaljnije</span>
                </div>
            </a>
        </div>
        <div class="col">
            <a class="card text-decoration-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="180" role="img"
                    aria-label="Placeholder: PIR">
                    <title>PIR</title>
                    <!-- definicija gradijenta -->
                    <defs>
                        <linearGradient id="bg-gradient" x1="1" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#481780" />
                            <stop offset="100%" stop-color="#00a0fe" />
                        </linearGradient>
                    </defs>
                    <!-- pozadina sa gradijentom -->
                    <rect width="100%" height="100%" fill="url(#bg-gradient)" />
                    <!-- centrirani tekst -->
                    <text x="50%" y="50%" text-anchor="middle" dominant-baseline="middle" font-size="45"
                        fill="#dee2e6">PIR</text>
                </svg>
                <div class="card-body text-center">
                    <span class="btn btn-primary disabled">Detaljnije</span>
                </div>
            </a>
        </div>
    </div>
</div>
<script src="/js/home-flight-announcements-export-both.js"></script>
<script src="/js/home-export-doc-procedures.js"></script>
<script src="/js/home-notes.js"></script>