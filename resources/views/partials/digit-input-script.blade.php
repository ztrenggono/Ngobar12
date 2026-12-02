<script>
    // Bikin input NIS & no. telepon cuma bisa diisi angka.
    document.querySelectorAll('[data-digits]').forEach(function (input) {
        input.addEventListener('input', function () {
            var max = input.dataset.maxlength ? parseInt(input.dataset.maxlength, 10) : null;
            var value = input.value.replace(/[^0-9]/g, '');

            if (max) {
                value = value.slice(0, max);
            }

            input.value = value;
        });
    });
</script>
