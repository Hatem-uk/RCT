@extends('layout1.app')

@section('title', 'all terms ')

@section('content')
     
 
                @foreach($allTerms as $allTerm)

<p>                     
{{$allTerm->terms}}
</p>

                                @endforeach

@endsection
