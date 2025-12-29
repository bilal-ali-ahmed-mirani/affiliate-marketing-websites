    @forelse($stores as $store)
        <div class="col-xl-4 col-sm-6">
            <x-store-card :store="$store" :loop-iteration="$loop->iteration" />
        </div>
    @empty
        <div class="text-center mt-4">
            <p class="text-muted">No Stores Found</p>
        </div>
    @endforelse

    @if ($stores->hasPages())
            <nav aria-label="Page navigation example" class="mt-5">
                {{ paginateLinks($stores) }}
            </nav>
    @endif
