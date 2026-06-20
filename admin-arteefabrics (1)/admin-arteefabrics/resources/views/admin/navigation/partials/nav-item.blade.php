<li class="nav-builder-item" 
    data-level="{{ $level }}"
    data-type="{{ $item->type }}" 
    data-ref-id="{{ $item->reference_id ?? '' }}" 
    data-title="{{ $item->title }}"
    data-slug="{{ $item->slug ?? '' }}"
    data-url="{{ $item->url ?? '' }}"
    data-media-id="{{ $item->media_id ?? '' }}"
    data-image="{{ $item->image ?? '' }}">
    <div class="nav-builder-item-header">
        <div class="nav-builder-item-title">
            @if($item->image_url)
                <img src="{{ $item->image_url }}" class="nav-builder-item-image" alt="">
            @endif
            <span>{{ $item->title }}</span>
            <span class="badge {{ $item->type === 'product' ? 'bg-primary' : ($item->type === 'category' ? 'bg-success' : 'bg-secondary') }} nav-builder-item-badge">
                {{ $item->type }}
            </span>
            <span class="badge bg-light text-dark" style="font-size: 0.6rem;">Level {{ $level }}</span>
        </div>
        <div class="nav-builder-item-actions">
            @if($level < 2)
                <button type="button" class="btn btn-sm btn-outline-primary nav-builder-add-child-btn" 
                        title="Add Child Item (Max {{ $level === 0 ? 4 : 5 }})">
                    <i class="fas fa-plus"></i>
                </button>
                <button type="button" class="btn btn-sm btn-outline-info nav-builder-add-image-btn" title="Add/Change Image">
                    <i class="fas fa-image"></i>
                </button>
            @endif
            <button type="button" class="btn btn-sm btn-outline-danger nav-builder-remove-item-btn" title="Remove Item">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>
    <ul class="nav-builder-item-children">
        @if($item->children && $item->children->count() > 0)
            @foreach($item->children as $child)
                @include('admin.navigation.partials.nav-item', ['item' => $child, 'level' => $level + 1])
            @endforeach
        @endif
    </ul>
</li>