@extends('layout1.app')
@section('title', 'Intellectual_policy ')

@section('content')

 @foreach($Intellectual_policys as $Intellectual_policy)

                     <p>                     
                     {{$Intellectual_policy->description}}
                     </p>
   @endforeach


@endsection