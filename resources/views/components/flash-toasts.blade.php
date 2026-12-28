@php
    $toasts = [];

    if (session('success')) {
        $toasts[] = ['type' => 'success', 'title' => 'Success', 'message' => session('success')];
    }
    if (session('error')) {
        $toasts[] = ['type' => 'error', 'title' => 'Error', 'message' => session('error')];
    }
    if (session('warning')) {
        $toasts[] = ['type' => 'warning', 'title' => 'Warning', 'message' => session('warning')];
    }
    if (session('info')) {
        $toasts[] = ['type' => 'info', 'title' => 'Info', 'message' => session('info')];
    }
    if ($errors->any()) {
        $toasts[] = [
            'type' => 'error',
            'title' => 'Error',
            'message' => $errors->first(),
        ];
    }
@endphp

@if (count($toasts) > 0)
    <div class="honda-toast-stack" id="hondaToastStack" aria-live="polite" aria-atomic="true">
        @foreach ($toasts as $toast)
            @php
                $icon = match ($toast['type']) {
                    'success' => 'bi-check-lg',
                    'error' => 'bi-x-lg',
                    'warning' => 'bi-exclamation-triangle-fill',
                    default => 'bi-info-lg',
                };
            @endphp
            <div class="honda-toast honda-toast-{{ $toast['type'] }}" role="alert">
                <div class="honda-toast-icon">
                    <i class="bi {{ $icon }}"></i>
                </div>
                <div class="honda-toast-body">
                    <div class="honda-toast-title">{{ $toast['title'] }}</div>
                    <div class="honda-toast-msg">{{ $toast['message'] }}</div>
                </div>
                <button type="button" class="btn-close btn-sm ms-2 align-self-start" aria-label="Close" onclick="this.closest('.honda-toast').remove()"></button>
                <div class="honda-toast-progress"></div>
            </div>
        @endforeach
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('#hondaToastStack .honda-toast').forEach(function (el, idx) {
                setTimeout(function () {
                    el.style.opacity = '0';
                    el.style.transform = 'translateX(20px)';
                    setTimeout(function () { el.remove(); }, 250);
                }, 4200 + (idx * 300));
            });
        });
    </script>
@endif
