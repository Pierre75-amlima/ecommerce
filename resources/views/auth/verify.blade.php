@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm text-center p-4">
                <h2 class="mb-4">Vérifiez votre e-mail</h2>

                @if (session('status') == 'verification-link-sent')
                    <div class="alert alert-success" role="alert">
                        Un nouveau lien de vérification a été envoyé à votre adresse e-mail.
                    </div>
                @endif

                <p>Avant de continuer, veuillez vérifier votre e-mail pour le lien de vérification.</p>
                <p>Si vous n’avez pas reçu l’e-mail, nous pouvons vous en envoyer un autre.</p>

                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn btn-dark rounded-pill mb-3">Renvoyer le lien</button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary rounded-pill">Se déconnecter</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

