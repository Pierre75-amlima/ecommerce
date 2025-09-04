@extends('layouts.app')
@section('content')


<!-- About Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="row align-items-center">
            <!-- Image -->
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img class="img-fluid rounded" src="img/Pierre.jpg" alt="Développeur e-commerce">
            </div>
            <!-- Texte -->
            <div class="col-lg-6">
                <h2 class="section-title position-relative text-uppercase mb-4">
                    <span class="bg-secondary pr-3">À propos de moi</span>
                </h2>
                <p class="mb-4">
                    Je suis <strong>Pierre Amlima</strong>, un développeur web passionné qui se forme et 
                    se perfectionne dans la création de sites modernes et dynamiques.
                    Avec ce projet e-commerce, je mets en pratique mes compétences en
                    <strong>HTML, CSS, JavaScript et Laravel</strong>, afin de créer une boutique
                    en ligne performante et intuitive.
                </p>
                <p class="mb-4">
                    Mon ambition est de concevoir des solutions digitales qui allient
                    design élégant, rapidité et simplicité d’utilisation.
                    Chaque projet est pour moi une opportunité d’apprendre et d’offrir
                    une meilleure expérience aux utilisateurs.
                </p>
                <a href="#shop" class="btn btn-dark rounded-pill py-2 px-4">Découvrir ma boutique</a>
            </div>
        </div>
    </div>
</div>
<!-- About End -->

@endsection