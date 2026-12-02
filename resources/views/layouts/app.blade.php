<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Belajar Laravel CRUD </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        .index-card {
            margin-bottom: 6rem;
        }

        .create-fab {
            position: fixed;
            right: calc(1.5rem + env(safe-area-inset-right, 0px));
            bottom: calc(1.5rem + env(safe-area-inset-bottom, 0px));
            z-index: 1030;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            padding: 0;
            border-radius: 50%;
            font-size: 1.5rem;
            box-shadow: 0 .25rem .75rem rgba(0, 0, 0, .25);
        }

        /* Animasi modal edit biar muncul slide-up dari bawah. */
        .modal.fade.modal-slide-up .modal-dialog {
            transform: translateY(100vh);
            transition: transform .3s ease-out;
        }

        .modal.fade.modal-slide-up.show .modal-dialog {
            transform: translateY(0);
        }
    </style>
</head>
<body>
    {{-- Navbar utama, gantiin breadcrumb lama. --}}
    @include('partials.navbar')

    <div class="container">
        @include('partials.flash')

        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    @include('partials.digit-input-script')
    @include('partials.confirm-delete-script')
    @include('partials.toast-script')
</body>
</html>
