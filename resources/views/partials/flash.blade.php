@if (session('success'))
    <div class="flash-wrap">
        <p class="flash-message flash-successo data-auto-dismiss role="status">{{ session('success') }}</p>
    </div>
@endif

@if (session('status'))
    <div class="flash-wrap">
        <p class="flash-message flash-info" data-auto-dismiss role="status">{{ session('status') }}</p>
    </div>
@endif

@if (session('error'))
    <div class="flash-wrap">
        <p class="flash-message flash-danger" role="alert">{{ session('error') }}</p>
    </div>
@endif



