<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.toast').forEach(function (toastElement) {
            new bootstrap.Toast(toastElement).show();
        });
    });
</script>
