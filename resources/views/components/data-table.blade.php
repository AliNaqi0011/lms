@props(['headers', 'data', 'actions' => true])

<div class="card shadow-sm">
    <div class="card-header bg-light d-flex justify-content-between align-items-center flex-wrap">
        <h5 class="card-title mb-0">{{ $title ?? 'Data Table' }}</h5>
        {{ $headerActions ?? '' }}
    </div>
    <div class="card-body p-0">
        @if(count($data) > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            @foreach($headers as $header)
                                <th class="{{ $header['class'] ?? '' }}">
                                    @if(isset($header['icon']))
                                        <i class="{{ $header['icon'] }} me-1"></i>
                                    @endif
                                    {{ $header['label'] }}
                                </th>
                            @endforeach
                            @if($actions)
                                <th width="120">
                                    <i class="fas fa-cogs me-1"></i> Actions
                                </th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        {{ $slot }}
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No Data Found</h5>
                <p class="text-muted">{{ $emptyMessage ?? 'No records available.' }}</p>
                {{ $emptyActions ?? '' }}
            </div>
        @endif
    </div>
</div>