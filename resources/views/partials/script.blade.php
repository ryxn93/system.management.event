<!-- jQuery -->
<script src="{{ asset('vendors/jquery/dist/jquery.min.js') }}"></script>

<!-- Bootstrap Core JS -->
<script src="{{ asset('vendors/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

<!-- FeatherIcons JS -->
<script src="{{ asset('dist/js/feather.min.js') }}"></script>

<!-- Fancy Dropdown JS -->
<script src="{{ asset('dist/js/dropdown-bootstrap-extended.js') }}"></script>

<!-- Simplebar JS -->
<script src="{{ asset('vendors/simplebar/dist/simplebar.min.js') }}"></script>

<!-- Init JS -->
<script src="{{ asset('dist/js/init.js') }}"></script>

<script>
// Initialize Feather Icons
feather.replace();

// CSRF Token for Ajax
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
</script>