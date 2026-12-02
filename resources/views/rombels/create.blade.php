@extends('layouts.app')

@section('content')

<div class="card mt-3">
  <h2 class="card-header">Add Rombel Data</h2>
  <div class="card-body">

    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <a class="btn btn-primary btn-sm" href="{{ route('rombels.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
    </div>

    <form action="{{ route('rombels.store') }}" method="POST">
        @csrf

        @include('rombels._form', ['rombel' => null])

        <button type="submit" class="btn btn-success"><i class="fa-solid fa-floppy-disk"></i>Submit</button>
    </form>

  </div>
</div>
@endsection
