@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Your Score: {{ $score }}</h2>
        <a href="{{ route('dashboard') }}" class="btn btn-primary">Go Back</a>
    </div>
</div>
@endsection