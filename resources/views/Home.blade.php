@extends('Master_page')

@section('title', 'Accueil')

@section('content')
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold">Bienvenue sur E-Shop</h1>
            <p class="col-md-8 fs-4">Découvrez nos meilleurs produits pour la randonnée et l'électroménager.</p>
            <a class="btn btn-primary btn-lg" href="{{ url('/produits/hicking') }}" role="button">Voir les produits</a>
        </div>
    </div>
@endsection