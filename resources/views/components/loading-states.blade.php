<!-- Loading Button State -->
@props(['loading' => false, 'loadingText' => 'Loading...'])

<button {{ $attributes->merge(['class' => 'btn']) }} @if($loading) disabled @endif>
    @if($loading)
        <i class="fas fa-spinner fa-spin me-1"></i> {{ $loadingText }}
    @else
        {{ $slot }}
    @endif
</button>

<!-- Loading Card Skeleton -->
<div class="card-skeleton" style="display: none;">
    <div class="card">
        <div class="card-body">
            <div class="placeholder-glow">
                <span class="placeholder col-6"></span>
                <span class="placeholder col-4"></span>
                <span class="placeholder col-4"></span>
                <span class="placeholder col-6"></span>
                <span class="placeholder col-8"></span>
            </div>
        </div>
    </div>
</div>

<!-- Loading Table Skeleton -->
<div class="table-skeleton" style="display: none;">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th><span class="placeholder col-8"></span></th>
                    <th><span class="placeholder col-6"></span></th>
                    <th><span class="placeholder col-4"></span></th>
                    <th><span class="placeholder col-3"></span></th>
                </tr>
            </thead>
            <tbody>
                @for($i = 0; $i < 5; $i++)
                <tr>
                    <td><span class="placeholder col-10"></span></td>
                    <td><span class="placeholder col-8"></span></td>
                    <td><span class="placeholder col-6"></span></td>
                    <td><span class="placeholder col-4"></span></td>
                </tr>
                @endfor
            </tbody>
        </table>
    </div>
</div>

<style>
.placeholder {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}
</style>