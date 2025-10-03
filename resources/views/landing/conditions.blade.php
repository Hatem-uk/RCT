@extends('layout1.app')

@section('title', 'conditions ')

@section('content')


 @foreach($conditions as $condition)

                     <p>                     
                     {{$condition->condition}}
                     </p>
   @endforeach



@endsection
