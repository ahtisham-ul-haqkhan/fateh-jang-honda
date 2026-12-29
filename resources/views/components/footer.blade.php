<footer class="honda-footer bg-white border-top mt-auto py-3 px-3 px-lg-4">
    <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2 text-center text-sm-start">
        <div class="small text-muted">
            &copy; {{ date('Y') }} <span class="fw-semibold text-dark">Fateh Jang Honda</span>. Authorized 3S Dealership.
        </div>
        <div class="d-flex flex-wrap align-items-center justify-content-center gap-3 small">
            @can('inventory.view')
                <a href="{{ route('inventory.index') }}" class="text-muted text-decoration-none hover-honda">Stock</a>
            @endcan
            <span class="text-muted">
                Designed &amp; Developed by
                <a href="https://ahtishamdev.netlify.app/" target="_blank" rel="noopener noreferrer" class="fw-semibold text-honda text-decoration-none">Ahtisham</a>
            </span>
            <span class="badge bg-light text-dark border fw-medium">v1.0</span>
        </div>
    </div>
</footer>
