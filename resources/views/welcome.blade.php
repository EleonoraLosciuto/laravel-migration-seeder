@extends('layouts.master')

@section("page-title", "Orari dei Treni")


@section("content")
    <div class="container">
        ORARIO TRENI

        
    @dd($trains);
    
    </div>
@endsection