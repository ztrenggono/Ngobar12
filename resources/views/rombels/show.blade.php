@extends('layouts.app')

@section('content')

<div class="card mt-3">
  <h2 class="card-header">Detail Data Rombel</h2>
  <div class="card-body">

    <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-3">
        <a class="btn btn-primary btn-sm" href="{{ route('rombels.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
    </div>

    <div class="row">
        <div class="col-12 mb-2">
            <strong>Rombel:</strong><br/>
            {{ $rombel->rombel }}
        </div>
    </div>

  </div>
</div>
@endsection
