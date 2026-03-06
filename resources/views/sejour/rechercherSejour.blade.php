@extends('layouts/master')
@section('content')
    <form method="POST" action="{{ route('validerRecherche') }}">
        @csrf
            <div class="col-md-6 well well-md">
                <div class="form-group">
                    <label>Recherche de séjours :</label>
                    <input type="text" class="form-control" name="recherchesejour" value="">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-default btn-primary">
                        <span class="glyphicon glyphicon-ok"></span>
                        Valider
                    </button>
                    <button type="button" class="btn btn-default btn-primary"
                            onclick="{ window.location = '/home'; }">
                        <span class="glyphicon glyphicon-remove"></span> Annuler
                    </button>
                </div>
            </div>
    </form>
@endsection

