@extends('layouts.app')
@section('content')
<div class="card mt-3 index-card">
  <h2 class="card-header">
    Data Rayon
  </h2>
  <div class="card-body">

    <table class="table table-bordered table-striped">
      <tr>
        <th>No</th>
        <th>Rayon</th>
        <th>Jumlah Murid</th>
        <th>Action</th>
      </tr>
      @forelse ($rayons as $ry)
      <tr>
        <td>{{ $rayons->firstItem() + $loop->index }}</td>
        <td>{{ $ry->rayon }}</td>
        <td>{{ $ry->murids_count }}</td>
        <td>
          <form action="{{ route('rayons.destroy', $ry->id) }}" method="POST" data-confirm="Yakin ingin menghapus rayon &quot;{{ $ry->rayon }}&quot;?">
            <a class="btn btn-info" href="{{ route('rayons.show', $ry->id) }}"><i class="fa-solid fa-list"></i> Show</a>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editRayonModal"
              data-action="{{ route('rayons.update', $ry->id) }}"
              data-id="{{ $ry->id }}"
              data-rayon="{{ $ry->rayon }}">
              <i class="fa-solid fa-edit"></i> Edit
            </button>
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger"><i class="fa-solid fa-trash"></i> Delete</button>
          </form>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="4" class="text-center">Tidak ada Data</td>
      </tr>
      @endforelse
    </table>

    <div class="d-flex justify-content-end">
      {{ $rayons->links() }}
    </div>
  </div>
</div>

@include('partials.create-fab', ['href' => route('rayons.create'), 'label' => 'Tambah Rayon'])

<div class="modal fade modal-slide-up" id="editRayonModal" tabindex="-1" aria-labelledby="editRayonModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="editRayonForm" method="POST" action="{{ old('edit_id') ? route('rayons.update', old('edit_id')) : '#' }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="edit_id" value="{{ old('edit_id') }}">

        <div class="modal-header">
          <h5 class="modal-title" id="editRayonModalLabel">Edit Data Rayon</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>

        <div class="modal-body">
          @include('rayons._form', ['rayon' => null])
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success"><i class="fa-solid fa-floppy-disk"></i> Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var modalElement = document.getElementById('editRayonModal');
    var form = document.getElementById('editRayonForm');

    modalElement.addEventListener('show.bs.modal', function (event) {
      var button = event.relatedTarget;

      if (!button) {
        return;
      }

      form.action = button.dataset.action;
      form.querySelector('[name="edit_id"]').value = button.dataset.id;
      form.querySelector('[name="rayon"]').value = button.dataset.rayon;
    });

    @if ($errors->any() && old('edit_id'))
      new bootstrap.Modal(modalElement).show();
    @endif
  });
</script>
@endsection
