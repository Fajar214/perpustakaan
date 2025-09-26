@extends('template')
@section('content')
    <div class="col-lg-12">
        <div class="card">
            <h1 class="mt-5 mb-5">
                <marquee behavior="alternate" direction="left" class="text-primary">SELAMAT DATANG DI WEBSITE SUMBER ILMU
                </marquee>
            </h1>
        </div>
    </div>
    <div class="row g-4 mt-3">
        <!-- Chart Start -->
        <div class="col-sm-8 col-xl-4 ">
            <div class="h-100 bg-light rounded p-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="mb-0">Calender</h6>
                    <a href="">Show All</a>
                </div>
                <div id="calender"></div>
            </div>
        </div>
        <div class="col-sm-8 col-xl-8">
            <div class="bg-light rounded h-100 p-4">
                <h2>kalender buat kamu yang suka lupa ngembaliin buku</h2>
                {{-- <iframe class="position-relative rounded w-100 h-100"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3001156.4288297426!2d-78.01371936852176!3d42.72876761954724!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4ccc4bf0f123a5a9%3A0xddcfc6c1de189567!2sNew%20York%2C%20USA!5e0!3m2!1sen!2sbd!4v1603794290143!5m2!1sen!2sbd"
                    frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false"
                    tabindex="0"></iframe> --}}
            </div>
        </div>
    </div>
@endsection
