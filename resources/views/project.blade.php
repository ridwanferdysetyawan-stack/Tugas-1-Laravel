@extends('layouts.app')

@section('title', 'Project')

@section('content')

<style>
    /* =========================
        PROJECT SECTION
    ==========================*/
    .project-section{
        padding: 80px 0;
        background: #f5f5f5;
        min-height: 100vh;
    }

    /* =========================
        CONTAINER
    ==========================*/
    .project-container{
        width: 90%;
        max-width: 1200px;
        margin: auto;
    }

    /* =========================
        SECTION HEADER
    ==========================*/
    .section-header{
        text-align: center;
        margin-bottom: 60px;
    }

    .section-header h2{
        font-size: 40px;
        font-weight: bold;
        color: #2c3e50;
    }

    .section-divider{
        width: 80px;
        height: 4px;
        background: #42b9df;
        margin: 15px auto;
        border-radius: 10px;
    }

    /* =========================
        GRID LAYOUT
    ==========================*/
    .project-grid{
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 40px;
    }

    /* =========================
        PROJECT CARD
    ==========================*/
    .project-card{
        background: #fff;
        border-radius: 20px;
        overflow: hidden;

        box-shadow: 0 5px 15px rgba(0,0,0,0.1);

        transition: all 0.3s ease;
    }

    .project-card:hover{
        transform: translateY(-10px);

        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }

    /* =========================
        IMAGE
    ==========================*/
    .project-image img{
        width: 100%;
        height: 230px;

        object-fit: cover;
        display: block;
    }

    /* =========================
        CONTENT
    ==========================*/
    .project-content{
        padding: 25px;
        text-align: center;
    }

    .project-content h3{
        font-size: 22px;
        font-weight: 700;
        color: #2f3e52;
        margin-bottom: 15px;
    }

    .project-content p{
        font-size: 16px;
        line-height: 1.7;
        color: #555;
    }

    /* =========================
        RESPONSIVE TABLET
    ==========================*/
    @media(max-width: 992px){

        .project-grid{
            grid-template-columns: repeat(2, 1fr);
        }

    }

    /* =========================
        RESPONSIVE MOBILE
    ==========================*/
    @media(max-width: 768px){

        .project-grid{
            grid-template-columns: 1fr;
        }

        .section-header h2{
            font-size: 30px;
        }

    }

</style>

<section class="project-section">

    <div class="project-container">

        <!-- SECTION HEADER -->
        <div class="section-header">
            <h2>My Projects</h2>
            <div class="section-divider"></div>
        </div>

        <!-- PROJECT GRID -->
        <div class="project-grid">

            <!-- PROJECT CARD -->
            <div class="project-card">

                <div class="project-image">
                    <img 
                        src="{{ asset('img/Ui Ux Project Protokol rev 1 [Recovered]-01.png') }}" 
                        alt="UI UX HMI Nextion"
                    >
                </div>

                <div class="project-content">

                    <h3>UI/UX HMI Nextion</h3>

                    <p>
                        Desain UI/UX HMI Nextion Project
                        Safe Koin Treasury & Investment
                    </p>

                </div>

            </div>

            <!-- PROJECT CARD -->
            <div class="project-card">

                <div class="project-image">
                    <img 
                        src="{{ asset('img/koinsafe.jpg') }}" 
                        alt="Safe Koin Treasury"
                    >
                </div>

                <div class="project-content">

                    <h3>Safe Koin Treasury</h3>

                    <p>
                        Project Safe Koin Treasury
                        & Investment
                    </p>

                </div>

            </div>

            <!-- PROJECT CARD -->
            <div class="project-card">

                <div class="project-image">
                    <img 
                        src="{{ asset('img/rotibrownis.jpg') }}" 
                        alt="Otomasi Roti Brownis"
                    >
                </div>

                <div class="project-content">

                    <h3>Otomasi Roti Brownis</h3>

                    <p>
                        Project Merancang Otomasi
                        Pembuatan Roti Brownis
                    </p>

                </div>

            </div>

            <!-- PROJECT CARD -->
            <div class="project-card">

                <div class="project-image">
                    <img 
                        src="{{ asset('img/amrjosjis.jpeg') }}" 
                        alt="Auto Mobile Robot"
                    >
                </div>

                <div class="project-content">

                    <h3>Auto Mobile Robot</h3>

                    <p>
                        Project Auto Mobile Robot
                        Human Following
                    </p>

                </div>

            </div>

            <!-- PROJECT CARD -->
            <div class="project-card">

                <div class="project-image">
                    <img 
                        src="{{ asset('img/magicmushroom.png') }}" 
                        alt="Magic Mushroom"
                    >
                </div>

                <div class="project-content">

                    <h3>Magic Mushroom</h3>

                    <p>
                        Project Sistem Budidaya Jamur
                        Berbasis PLC-SCADA
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection