<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/') }}"><img src="{{ asset('assets/images/logo.png') }}" alt="" height="30">CARGO</a>

        <div class="quick-icons ms-auto d-block d-lg-none">
            <a class="text-white" href="flight-announcements-export"><img class="rotate mt-2" height="50"
                    src="{{ asset('assets/images/aircraft-icon.svg') }}" alt="Najave"></a>
            <a class="text-white" href="notes"><img height="25" src="{{ asset('assets/images/notes-icon.svg') }}" alt="Beleške"></a>
        </div>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText"
            aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarText">
            <ul class="navbar-nav me-auto mb-2 mb-sm-0">
                <li class="nav-item"> <a class="nav-link text-light" aria-current="page" href="{{ url('/') }}/">POČETNA</a> </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-light" href="javascript:;" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        DASHBOARDS
                    </a>
                    <ul class="dropdown-menu">
                        <li><a target="_blank" class="dropdown-item text-light" href="{{ url('dashboard/magacin') }}">MAGACIN</a>
                        </li>
                        <li><a target="_blank" class="dropdown-item text-light" href="{{ url('dashboard/spedicije') }}">ŠPEDICIJE</a>
                        </li>
                        <li><a target="_blank" class="dropdown-item text-light" href="{{ url('dashboard/avio-kompanije') }}">AVIO
                                KOMPANIJE</a></li>
                        <li><a target="_blank" class="dropdown-item text-light" href="{{ url('admin') }}">ADMIN</a></li>
                        <li><a target="_blank" class="dropdown-item text-light" href="{{ url('/') }}">SUPER ADMIN</a></li>
                        <li><a class="dropdown-item text-light" href="{{ url('stats') }}">STATISTIKA</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-light" href="javascript:;" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        PUNKTOVI
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item text-light" href="{{ url('export-foreign') }}">IZVOZ</a></li>
                        <li><a class="dropdown-item text-light" href="{{ url('export-airserbia') }}">IZVOZ AS</a></li>
                        <li><a class="dropdown-item text-light" href="{{ url('import') }}">UVOZ</a></li>
                        <li><a class="dropdown-item text-light" href="{{ url('billing-export') }}">BLAGAJNA(I)</a></li>
                        <li><a class="dropdown-item text-light" href="{{ url('billing-import') }}">BLAGAJNA(U)</a></li>
                        <li><a class="dropdown-item text-light" href="{{ url('gatepass') }}">GATEPASS</a></li>
                        <li><a class="dropdown-item text-light" href="{{ url('mail') }}">POŠTA</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item disabled text-light" aria-disabled="true">IZDAVANJE</a></li>
                        <li><a class="dropdown-item disabled text-light" aria-disabled="true">TRACING</a></li>
                        <li><a class="dropdown-item disabled text-light" aria-disabled="true">PIR</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li> <a class="dropdown-item" href="{{ url('documents') }}">PREUZIMANJA</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li> <a class="dropdown-item" href="{{ url('other') }}">OSTALO</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-light" href="javascript:;" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        ZAPOSLENI
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item text-light" href="{{ url('schedule') }}">RASPORED</a></li>
                        <li><a class="dropdown-item text-light" href="{{ url('salary') }}">PLATE</a></li>
                        <li><a class="dropdown-item text-light" href="{{ url('earnings') }}">ISPLATE</a></li>
                        <li><a class="dropdown-item text-light" href="{{ url('working-hours') }}">RADNI SATI</a></li>
                        <li><a class="dropdown-item text-light" href="{{ url('commute') }}">PREVOZ</a></li>
                        <li><a class="dropdown-item text-light" href="{{ url('notes') }}">BELEŠKE</a></li>
                        <li><a class="dropdown-item text-light" href="{{ url('parameters') }}">PARAMETRI</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-light" href="javascript:;" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        KOMPANIJA
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item text-light" href="{{ url('flight-announcements-export') }}">IZVOZ NAJAVE</a></li>
                        <li><a class="dropdown-item text-light" href="{{ url('flight-announcements-import') }}">UVOZ NAJAVE</a></li>
                        <li><a class="dropdown-item text-light" href="{{ url('flights') }}">LETOVI</a></li>
                        <li><a class="dropdown-item text-light" href="{{ url('paletes') }}">PALETE</a></li>
                        <li><a class="dropdown-item text-light" href="{{ url('uld') }}">ULD</a></li>
                        <li><a class="dropdown-item text-light" href="{{ url('declarations') }}">DEKLARACIJE</a></li>
                        <li><a class="dropdown-item text-light" href="{{ url('locations') }}">LOKACIJE</a></li>
                        <li><a class="dropdown-item text-light" href="{{ url('admin') }}">ADMIN</a></li>
                    </ul>
                </li>
            </ul>
            <div class="quick-icons ms-auto d-none d-lg-block">
                <a class="text-white" href="{{ url('flight-announcements-export') }}"><img class="rotate mt-2" height="50"
                        src="{{ asset('assets/images/aircraft-icon.svg') }}" alt="Najave"></a>
                <a class="text-white" href="{{ url('notes') }}"><img height="25" src="{{ asset('assets/images/notes-icon.svg') }}" alt="Beleške"></a>
            </div>
            <div class="nav-link text-warning logout-btn ms-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link btn btn-link p-0">
                        <svg fill="none" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M17 16L21 12M21 12L17 8M21 12L7 12M13 16V17C13 18.6569 11.6569 20 10 20H6C4.34315 20 3 18.6569 3 17V7C3 5.34315 4.34315 4 6 4H10C11.6569 4 13 5.34315 13 7V8"
                                stroke="#ffc107" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
<div class="marquee">
    <span>
        Ova web aplikacija razvijena je isključivo u edukativne svrhe, kao deo procesa učenja i usavršavanja njenog
        autora.
        Web aplikacija nije namenjena komercijalnoj upotrebi niti pružanju profesionalnih usluga.
        Zabranjeno je svako kopiranje, distribucija ili umnožavanje sadržaja web aplikacije,
        kako u digitalnom, tako i u štampanom obliku, bez izričite dozvole autora.
    </span>
</div>