@if (isset($modalTarget))
<button type="button" class="btn btn-primary create-fab" data-bs-toggle="modal" data-bs-target="{{ $modalTarget }}" aria-label="{{ $label }}" title="{{ $label }}">
    <i class="fa-solid fa-plus" aria-hidden="true"></i>
</button>
@else
<a class="btn btn-primary create-fab" href="{{ $href }}" aria-label="{{ $label }}" title="{{ $label }}">
    <i class="fa-solid fa-plus" aria-hidden="true"></i>
</a>
@endif
