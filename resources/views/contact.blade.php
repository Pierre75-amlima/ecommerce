@extends('layouts.app')
@section('content')


<!-- Breadcrumb Start -->
<div class="container-fluid">
    <div class="row px-xl-5">
        <div class="col-12">
            <nav class="breadcrumb bg-light mb-30">
                <a class="breadcrumb-item text-dark" href="#">Accueil</a>
                <span class="breadcrumb-item active">Contact</span>
            </nav>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->


<!-- Contact Start -->
<div class="container-fluid">
    <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4">
        <span class="bg-secondary pr-3">Contactez-nous</span>
    </h2>
    <div class="row px-xl-5">
        <!-- Formulaire de contact -->
        <div class="col-lg-7 mb-5">
            <div class="contact-form bg-light p-30">
                <div id="success"></div>
                <form name="sentMessage" id="contactForm" novalidate="novalidate">
                    <div class="control-group">
                        <input type="text" class="form-control" id="name" placeholder="Votre nom"
                            required="required" data-validation-required-message="Veuillez entrer votre nom" />
                        <p class="help-block text-danger"></p>
                    </div>
                    <div class="control-group">
                        <input type="email" class="form-control" id="email" placeholder="Votre email"
                            required="required" data-validation-required-message="Veuillez entrer votre email" />
                        <p class="help-block text-danger"></p>
                    </div>
                    <div class="control-group">
                        <input type="text" class="form-control" id="subject" placeholder="Sujet"
                            required="required" data-validation-required-message="Veuillez entrer un sujet" />
                        <p class="help-block text-danger"></p>
                    </div>
                    <div class="control-group">
                        <textarea class="form-control" rows="8" id="message" placeholder="Message"
                            required="required" data-validation-required-message="Veuillez entrer votre message"></textarea>
                        <p class="help-block text-danger"></p>
                    </div>
                    <div>
                        <button class="btn btn-primary py-2 px-4" type="submit" id="sendMessageButton">
                            Envoyer le message
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Informations de contact -->
        <div class="col-lg-5 mb-5">
            <div class="bg-light p-30 mb-3">
                <p class="mb-5"><i class="fa fa-map-marker-alt text-primary mr-3"></i>Rue Office Notarial, Bénin, Calavi</p>
                <p class="mb-5"><i class="fa fa-envelope text-primary mr-3"></i>pierreamlima040@gmail.com</p>
                <p class="mb-5"><i class="fa fa-phone-alt text-primary mr-3"></i>+229 016 747 5433 | +229 019 457 9975</p>
            </div>
        </div>
    </div>
</div>

<!-- Contact End -->

@endsection