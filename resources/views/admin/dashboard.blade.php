@extends('layouts.admin')

@section('header', 'Dashboard')

@section('content')
@if (Auth::user()->role == "acara")
	@include('admin.dashboard.acara')
@elseif(Auth::user()->role == "rnd")
	@include('admin.dashboard.rnd')
@elseif(Auth::user()->role == "supervisor")
	@include('admin.dashboard.supervisor')
@elseif(Auth::user()->role == "factory")
	@include('admin.dashboard.factory')
@elseif(Auth::user()->role == "gathertown")
	@include('admin.dashboard.gathertown')
@endif
@endsection

@section('script')
@if (Auth::user()->role == "acara")
	@include('admin.dashboard.script.acara')
@else
	@include('admin.dashboard.script.general')
@endif
@endsection

@section('modal')
@if (Auth::user()->role == "acara")
	@include('admin.dashboard.modal.acara')
@else

@endif
@endsection