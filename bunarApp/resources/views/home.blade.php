@extends('layouts.app')

@section('title', 'Početna')

@section('content')

<div class="home-page">

    {{-- HERO --}}
    <div class="home-hero">

        <div>

            <div class="hero-eyebrow">
                <span class="hero-dot"></span>
                Sistem za monitoring bunara
            </div>

            <h1>
                Dobrodošli u
                <span>Bunar Monitoring</span>
            </h1>

            <p>
                Centralno mesto za praćenje bunara,
                frekvencija merenja i mesečnih podataka o protoku.
            </p>

            <div class="hero-actions">

                <a href="{{ route('bunari.index') }}"
                   class="btn btn-primary hero-button">

                    <i class="bi bi-droplet me-2"></i>
                    Pregled bunara

                </a>

                <a href="{{ route('bunari.create') }}"
                   class="btn btn-light border hero-button-secondary">

                    <i class="bi bi-plus-lg me-2"></i>
                    Dodaj bunar

                </a>

            </div>

        </div>


        <div class="hero-illustration">

            <div class="water-circle circle-large"></div>
            <div class="water-circle circle-medium"></div>

            <i class="bi bi-droplet-fill"></i>

        </div>

    </div>


    {{-- QUICK ACTIONS --}}
    <div class="section-heading">

        <div>
            <h2>Brzi pristup</h2>
            <p>Najčešće korišćene opcije</p>
        </div>

    </div>


    <div class="row g-3 mb-4">


        <div class="col-md-4">

            <a href="{{ route('bunari.index') }}"
               class="quick-card">

                <div class="quick-icon blue">
                    <i class="bi bi-droplet"></i>
                </div>

                <div class="quick-content">

                    <strong>Pregled bunara</strong>

                    <span>
                        Pregledajte sve bunare i njihove podatke.
                    </span>

                </div>

                <i class="bi bi-arrow-right quick-arrow"></i>

            </a>

        </div>


        <div class="col-md-4">

            <a href="{{ route('bunari.create') }}"
               class="quick-card">

                <div class="quick-icon green">
                    <i class="bi bi-plus-lg"></i>
                </div>

                <div class="quick-content">

                    <strong>Dodaj bunar</strong>

                    <span>
                        Dodajte novi bunar u sistem.
                    </span>

                </div>

                <i class="bi bi-arrow-right quick-arrow"></i>

            </a>

        </div>


        <div class="col-md-4">

            <a href="{{ route('metrike.index') }}"
               class="quick-card">

                <div class="quick-icon purple">
                    <i class="bi bi-bar-chart"></i>
                </div>

                <div class="quick-content">

                    <strong>Podaci o protoku</strong>

                    <span>
                        Pregledajte mesečne podatke o protoku.
                    </span>

                </div>

                <i class="bi bi-arrow-right quick-arrow"></i>

            </a>

        </div>

    </div>


    {{-- INFO --}}
    <div class="info-card">

        <div class="info-icon">
            <i class="bi bi-info-circle"></i>
        </div>

        <div>

            <strong>Kako koristiti sistem?</strong>

            <p>
                Izaberite <b>Bunari</b> iz navigacije da biste
                pregledali postojeće bunare. Na stranici svakog
                bunara možete pratiti frekvencije merenja i
                mesečne podatke o protoku.
            </p>

        </div>

    </div>

</div>


<style>

    .home-page {
        max-width: 1200px;
        margin: 0 auto;
    }


    /* HERO */

    .home-hero {
        min-height: 290px;

        padding: 42px 48px;

        border-radius: 20px;

        background:
            linear-gradient(
                135deg,
                #f8fbff 0%,
                #eff6ff 100%
            );

        border: 1px solid #dbeafe;

        display: flex;
        align-items: center;
        justify-content: space-between;

        overflow: hidden;

        position: relative;

        margin-bottom: 38px;
    }


    .hero-eyebrow {
        display: flex;
        align-items: center;
        gap: 8px;

        color: #2563eb;

        font-size: 12px;
        font-weight: 700;

        text-transform: uppercase;
        letter-spacing: .05em;

        margin-bottom: 12px;
    }


    .hero-dot {
        width: 7px;
        height: 7px;

        background: #22c55e;

        border-radius: 50%;
    }


    .home-hero h1 {
        margin: 0;

        font-size: 34px;
        line-height: 1.15;

        letter-spacing: -.8px;

        font-weight: 750;

        color: #111827;
    }


    .home-hero h1 span {
        color: #2563eb;
    }


    .home-hero p {
        max-width: 580px;

        margin: 13px 0 22px;

        color: #6b7280;

        font-size: 14px;
        line-height: 1.7;
    }


    .hero-actions {
        display: flex;
        gap: 9px;
    }


    .hero-button,
    .hero-button-secondary {
        border-radius: 9px;

        padding: 9px 15px;

        font-size: 13px;
        font-weight: 600;
    }


    /* HERO GRAPHIC */

    .hero-illustration {
        width: 220px;
        height: 220px;

        position: relative;

        display: flex;
        align-items: center;
        justify-content: center;

        margin-right: 35px;
    }


    .hero-illustration > i {
        position: relative;
        z-index: 3;

        font-size: 72px;

        color: #2563eb;
    }


    .water-circle {
        position: absolute;

        border-radius: 50%;

        background: rgba(37, 99, 235, .08);
    }


    .circle-large {
        width: 210px;
        height: 210px;
    }


    .circle-medium {
        width: 145px;
        height: 145px;

        background: rgba(37, 99, 235, .07);
    }


    /* SECTION */

    .section-heading {
        margin-bottom: 16px;
    }


    .section-heading h2 {
        margin: 0;

        font-size: 18px;
        font-weight: 700;

        color: #111827;
    }


    .section-heading p {
        margin: 3px 0 0;

        color: #9ca3af;

        font-size: 12px;
    }


    /* QUICK CARDS */

    .quick-card {
        height: 100%;

        min-height: 105px;

        padding: 19px;

        background: #fff;

        border: 1px solid #e5e7eb;

        border-radius: 14px;

        display: flex;
        align-items: center;

        gap: 14px;

        text-decoration: none;

        transition:
            transform .15s ease,
            box-shadow .15s ease,
            border-color .15s ease;

        position: relative;
    }


    .quick-card:hover {
        transform: translateY(-2px);

        border-color: #d1d5db;

        box-shadow: 0 8px 25px rgba(0,0,0,.05);
    }


    .quick-icon {
        width: 44px;
        height: 44px;

        flex-shrink: 0;

        border-radius: 11px;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 18px;
    }


    .quick-icon.blue {
        background: #eff6ff;
        color: #2563eb;
    }


    .quick-icon.green {
        background: #f0fdf4;
        color: #16a34a;
    }


    .quick-icon.purple {
        background: #faf5ff;
        color: #9333ea;
    }


    .quick-content {
        display: flex;
        flex-direction: column;

        min-width: 0;
    }


    .quick-content strong {
        color: #111827;

        font-size: 14px;
        font-weight: 700;
    }


    .quick-content span {
        margin-top: 3px;

        color: #9ca3af;

        font-size: 12px;
        line-height: 1.4;
    }


    .quick-arrow {
        margin-left: auto;

        color: #d1d5db;

        transition: transform .15s ease;
    }


    .quick-card:hover .quick-arrow {
        transform: translateX(3px);

        color: #2563eb;
    }


    /* INFO */

    .info-card {
        display: flex;
        align-items: flex-start;

        gap: 14px;

        padding: 18px 20px;

        border: 1px solid #e5e7eb;

        background: #fafafa;

        border-radius: 14px;
    }


    .info-icon {
        width: 38px;
        height: 38px;

        flex-shrink: 0;

        border-radius: 10px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #eff6ff;
        color: #2563eb;
    }


    .info-card strong {
        display: block;

        color: #374151;

        font-size: 13px;
    }


    .info-card p {
        margin: 4px 0 0;

        color: #6b7280;

        font-size: 12px;

        line-height: 1.6;
    }


    @media (max-width: 768px) {

        .home-hero {
            padding: 30px 25px;
        }


        .home-hero h1 {
            font-size: 27px;
        }


        .hero-illustration {
            display: none;
        }

    }

</style>

@endsection
