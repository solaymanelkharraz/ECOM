@extends('Master_page')

@section('title', 'Nos Produits')

@section('content')
    <h2>Liste des produits : {{ ucfirst($categorie ?? 'Divers') }}</h2>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prix</th>
                <th>Image</th>
            </tr>
        </thead>
        <tbody>
            @if(isset($products) && count($products) > 0)
                @foreach ($products as $item)
                <tr>
                    <td>{{ $item['nom'] }}</td> 
                    
                    <td>{{ $item['prix'] }} DH</td> 
                    
                    <td>
                        <img src="{{ asset('imgs/'.$item['image']) }}" 
                             alt="{{ $item['nom'] }}" 
                             width="100" 
                             class="img-thumbnail">
                    </td>
                </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="3">Aucun produit trouvé dans cette catégorie.</td>
                </tr>
            @endif
        </tbody>
    </table>
@endsection