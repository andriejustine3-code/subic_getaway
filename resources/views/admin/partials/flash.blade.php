@if (session('success'))
    <div class="alert alert-success admin-alerto data-auto-dismiss role="status">
        <span class="alert-icon">&#10003;</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('status'))
    <div class="alert alert-info admin-alerto data-auto-dismiss role="status">
        <span class="alert-icon">i</span>
        <span>{{ session('status') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger admin-alert" role="alert">
        <span class="alert-icon">!</span>
        <span>{{ session('error') }}</span>
    </div>
@endif




