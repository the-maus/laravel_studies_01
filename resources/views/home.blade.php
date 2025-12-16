@extends('layouts.main_layout')
@section('content')

@if(!empty($myName))
    <p class="display-6 text-secondary text-center py-5">{{ $myName }}</p>
@endif

@endsection