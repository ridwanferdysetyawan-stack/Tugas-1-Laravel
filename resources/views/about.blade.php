@extends('layouts.app')

@section('title', 'About')

@section('content')

<!-- ABOUT CONTENT -->
<div class="about" id="about">

    <div class="about-content">

        <!-- HEADER -->
        <div class="section-header">

            <h2 class="section-title">About Me</h2>

            <div class="section-divider"></div>

        </div>

        <!-- GRID -->
        <div class="about-grid">

            <!-- PHOTO -->
            <div class="profile-photo">

                <img src="{{ asset('img/WhatsApp Image 2025-08-14 at 11.22.33_55c6cade.jpg') }}"
                     class="img-fluid rounded"
                     alt="Profile">

            </div>

            <!-- CHART -->
            <div class="chart-container">

                <h3>Skills Overview</h3>

                <canvas id="skillsChart"></canvas>

            </div>

            <!-- TEXT -->
            <div class="about-text">

                <p>
                    <strong>
                        Hi, I'm Ridwan Ferdy Setyawan.
                    </strong>
                </p>

                <p>
                    I am a Mechatronics Engineering Technology student
                    with interests in industrial automation,
                    control systems, and intelligent technology development.
                </p>

                <h4>Keahlian Utama:</h4>

                <ul>

                    <li>Automation</li>

                    <li>UI/UX Design</li>

                    <li>Programming</li>

                    <li>Project Management</li>

                </ul>

            </div>

        </div>

    </div>

</div>

<!-- CHART SCRIPT -->
<script>

const skillLabels = [
    'Automation',
    'UI/UX Design',
    'Programming',
    'Project Management'
];

const skillData = [90, 80, 85, 70];

const ctx = document.getElementById('skillsChart').getContext('2d');

new Chart(ctx, {

    type: 'doughnut',

    data: {

        labels: skillLabels,

        datasets: [{

            data: skillData,

            backgroundColor: [
                '#4a90e2',
                '#63b3ed',
                '#38bfe1',
                '#aed8f5'
            ],

            borderColor: '#ffffff',
            borderWidth: 2

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        plugins: {

            legend: {

                position: 'top'

            }

        }

    }

});

</script>

@endsection