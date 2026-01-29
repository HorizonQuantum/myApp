@extends('layouts.app')

@section('header')
    @include('components.header.'.$role.'.header')
@endsection

@section('content')
    @include('features.dashboard.'.$role.'.dashboard')
@endsection

