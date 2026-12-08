@extends('layouts.master')

@section("page-title", "Orari dei Treni")


@section("content")
    <div class="container">
        <h1 class="mt-4 py-2 text-center">TABELLONE DEI TRENI</h1>
        
        <table class="table table-dark table-striped">
            <thead>
                <tr>
                    <th scope="col">Codice</th>
                    <th scope="col">Operatore</th>
                    <th scope="col">Data</th>
                    <th scope="col">Orario di Partenza</th>
                    <th scope="col">Stazione di Partenza</th>
                    <th scope="col">Destinazione</th>
                    <th scope="col">Ritardo</th>
                </tr>
            </thead>
            <tbody>
                @foreach($trains as $train)
                <tr>
                    <th scope="row">{{$train['train_num']}}</th>
                    <td>{{$train['company']}}</td>
                    <td>{{$train['departure_date']}}</td>
                    <td>{{$train['departure_time']}}</td>
                    <td>{{$train['departure_station']}}</td>
                    <td>{{$train['arrival_station']}}</td>
                     <!-- colonna ritardo -->
                        @if ($train['is_cancelled'] ) 
                            <td>CANC</td>
                        @elseif (!($train['is_on_time']))
                            <td>RIT</td>
                        @else <td>-</td>
                        @endif
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="text-center my-3">

            @if (!($isToday)) 
                <a class="btn btn-secondary" href="{{route('futuri')}}">Vedi i treni di oggi o futuri</a>
            @else <a class="btn btn-secondary" href="{{route('index')}}">Vedi tutti i treni</a>
            @endif
        </div>
    </div>
@endsection