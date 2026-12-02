@extends('layouts.app')
@section('content')
<div class="card mt-3 index-card">
  <h2 class="card-header">
    Data Rombel
  </h2>
  <div class="card-body">

    <table class="table table-bordered table-striped">
      <tr>
        <th>No</th>
        <th>Rombel</th>
        <th>Jumlah Murid</th>
        <th>Action</th>
      </tr>
      @forelse ($rombels as $rb)
      <tr>
        <td>{{ $rombels->firstItem() + $loop->index }}</td>
        <td>{{ $rb->rombel }}</td>
        <td>{{ $rb->murids_count }}</td>
        <td>
          <form action="{{ route('rombels.destroy', $rb->id) }}" method="POST" data-confirm="Yakin ingin menghapus rombel &quot;{{ $rb->rombel }}&quot;?">
            <a class="btn btn-info" href="{{ route('rombels.show', $rb->id) }}"><i class="fa-solid fa-list"></i> Show</a>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editRombelModal"
              data-action="{{ route('rombels.update', $rb->id) }}"
              data-id="{{ $rb->id }}"
              data-rombel="{{ $rb->rombel }}">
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
      {{ $rombels->links() }}
    </div>
  </div>
</div>

@include('partials.create-fab', ['href' => route('rombels.create'), 'label' => 'Tambah Rombel'])

<div class="modal fade modal-slide-up" id="editRombelModal" tabindex="-1" aria-labelledby="editRombelModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="editRombelForm" method="POST" action="{{ old('edit_id') ? route('rombels.update', old('edit_id')) : '#' }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="edit_id" value="{{ old('edit_id') }}">

        <div class="modal-header">
          <h5 class="modal-title" id="editRombelModalLabel">Edit Data Rombel</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>

        <div class="modal-body">
          @include('rombels._form', ['rombel' => null])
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
    var modalElement = document.getElementById('editRombelModal');
    var form = document.getElementById('editRombelForm');

    modalElement.addEventListener('show.bs.modal', function (event) {
      var button = event.relatedTarget;

      if (!button) {
        return;
      }

      form.action = button.dataset.action;
      form.querySelector('[name="edit_id"]').value = button.dataset.id;
      form.querySelector('[name="rombel"]').value = button.dataset.rombel;
    });

    @if ($errors->any() && old('edit_id'))
      new bootstrap.Modal(modalElement).show();
    @endif
  });
</script>
@endsection