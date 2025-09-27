@props(['title', 'action', 'method' => 'POST'])

<div class="card shadow-sm">
    <div class="card-header bg-light">
        <h5 class="card-title mb-0">{{ $title }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ $action }}" method="{{ $method }}" {{ $attributes->merge(['class' => 'needs-validation']) }} novalidate>
            @csrf
            @if($method !== 'POST')
                @method($method)
            @endif
            
            {{ $slot }}
            
            <div class="row mt-3">
                <div class="col-12">
                    <div class="d-flex justify-content-end gap-2 flex-wrap">
                        <button type="button" class="btn btn-secondary" onclick="history.back()">
                            <i class="fas fa-arrow-left me-1"></i> Back
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Save
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>