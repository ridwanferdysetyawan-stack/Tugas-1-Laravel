@extends('layouts.app')

@section('title', 'Contact')

@section('content')

<!-- CONTACT SECTION -->
<div class="contact" id="contact">

    <div class="contact-content">

        <!-- HEADER -->
        <div class="section-header">

            <h2 class="section-title">
                Contact Me
            </h2>

            <div class="section-divider"></div>

        </div>

        <!-- CONTACT FORM -->
        <div class="contact-form">

            <!-- SUCCESS ALERT -->
            @if(session('success'))

                <div class="alert alert-success success-popup">

                    {{ session('success') }}

                </div>

            @endif

            <!-- FORM -->
            <form action="/contact/store" method="POST">

                @csrf

                <!-- NAME -->
                <div class="form-row">

                    <input type="text"
                           name="first_name"
                           class="form-input"
                           placeholder="First Name"
                           required>

                    <input type="text"
                           name="last_name"
                           class="form-input"
                           placeholder="Last Name"
                           required>

                </div>

                <!-- EMAIL -->
                <div class="form-group">

                    <input type="email"
                           name="email"
                           class="form-input"
                           placeholder="Your Email"
                           required>

                </div>

                <!-- MESSAGE -->
                <div class="form-group">

                    <textarea name="message"
                              class="form-textarea"
                              placeholder="Your Message"
                              required></textarea>

                </div>

                <!-- BUTTON -->
                <button type="submit"
                        class="submit-btn">

                    Send Message

                </button>

            </form>

        </div>

    </div>

</div>

@endsection