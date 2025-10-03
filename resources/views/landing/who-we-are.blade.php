@extends('layout1.app')

@section('title', 'who we are ')

@section('content')

 @foreach($whoWeAres as $whoWeAre)

                     <p>                     
                     {{$whoWeAre->description}}
                     </p>
   @endforeach


@endsection
 