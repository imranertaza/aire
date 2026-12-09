@php
    $s = $block['settings'] ?? $block;
    $limit = (int) ($s['limit'] ?? ($block['limit'] ?? 6));
    $limit = ($limit > 0 && $limit <= 24) ? $limit : 6;
    $columnsDesktop = $s['columns_desktop'] ?? ($block['columns_desktop'] ?? 'col-lg-2');
    $columnsMobile = $s['columns_mobile'] ?? ($block['columns_mobile'] ?? 'col-6');
    $showCount = !isset($s['show_count']) || !empty($s['show_count']);
    $styleVariant = $s['style_variant'] ?? 'card'; // 'card' or 'pill' or 'circle'
    $cardRounded = $s['card_rounded'] ?? 'rounded-4';
    $cardShadow = $s['card_shadow'] ?? 'shadow-sm';

    // Visibility
    $vis = $s['visibility'] ?? ($block['visibility'] ?? []);
    $hideClasses = [];
    if (!empty($vis['hideOnMobile']) || !empty($s['hideMobile'])) $hideClasses[] = 'd-none d-md-block';
    if (!empty($vis['hideOnTablet']) || !empty($s['hideTablet'])) $hideClasses[] = 'd-md-none d-lg-block';
    if (!empty($vis['hideOnDesktop']) || !empty($s['hideDesktop'])) $hideClasses[] = 'd-lg-none';
    $hideClassStr = implode(' ', $hideClasses);

    // Margins
    $styles = [];
    $mt = $s['marginTop'] ?? ($block['marginTop'] ?? '');
    $mb = $s['marginBottom'] ?? ($block['marginBottom'] ?? '');
    if ($mt) $styles[] = "margin-top: {$mt};";
    if ($mb) $styles[] = "margin-bottom: {$mb};";
    $styleAttr = !empty($styles) ? 'style="' . implode(' ', $styles) . '"' : '';

    $customClass = $s['custom_class'] ?? ($block['customClass'] ?? '');
    $customId = $s['custom_id'] ?? ($block['customId'] ?? '');
    $customIdAttr = !empty($customId) ? 'id="' . e($customId) . '"' : '';

    $source = $s['source'] ?? 'auto';
    $selectedIds = array_values(array_filter(array_map('intval', (array) ($s['category_ids'] ?? []))));
    if (!isset($s['source']) && !empty($selectedIds)) {
        $source = 'selected';
    }

    // Query categories: either specific selected IDs (preserving selection order) or active top-level categories
    if ($source === 'selected') {
        if (!empty($selectedIds)) {
            $categories = \App\Models\ProductCategory::where('status', 1)
                ->whereIn('id', $selectedIds)
                ->withCount(['products' => function ($q) {
                    $q->where('status', 1);
                }])
                ->get()
                ->sortBy(function ($cat) use ($selectedIds) {
                    $idx = array_search((int) $cat->id, $selectedIds, true);
                    return $idx === false ? PHP_INT_MAX : $idx;
                })
                ->values();
        } else {
            $categories = collect();
        }
    } else {
        $categories = \App\Models\ProductCategory::where('status', 1)
            ->whereNull('parent_id')
            ->withCount(['products' => function ($q) {
                $q->where('status', 1);
            }])
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->take($limit)
            ->get();
    }
@endphp

@once
<style>
    .builder-cat-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0 !important;
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .builder-cat-card:hover {
        transform: translateY(-4px);
        border-color: rgba(0, 149, 218, 0.45) !important;
        box-shadow: 0 14px 28px -12px rgba(15, 23, 42, 0.14) !important;
    }
    .builder-cat-card__media {
        width: 84px;
        height: 84px;
        background: linear-gradient(145deg, #f8fafc, #f1f5f9);
        border: 1px solid rgba(15, 23, 42, 0.06);
        transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.25s ease;
    }
    .builder-cat-card:hover .builder-cat-card__media {
        transform: scale(1.06);
        background: #f0f9ff;
        border-color: rgba(0, 149, 218, 0.2);
    }
    .builder-cat-card__title {
        color: #0f172a;
        font-size: 0.94rem;
        font-weight: 600;
        letter-spacing: -0.01em;
        transition: color 0.2s ease;
    }
    .builder-cat-card:hover .builder-cat-card__title {
        color: var(--color-primary, #0095DA);
    }
    .builder-cat-card__count {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background-color: #f8fafc;
        color: #64748b;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        padding: 3px 10px;
        font-size: 0.72rem;
        font-weight: 600;
        line-height: 1.3;
        transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    }
    .builder-cat-card:hover .builder-cat-card__count {
        background-color: #f0f9ff;
        color: var(--color-primary, #0095DA);
        border-color: rgba(0, 149, 218, 0.25);
    }
</style>
@endonce

<div {!! $customIdAttr !!} class="builder-block-categories {{ $hideClassStr }} {{ $customClass }}" {!! $styleAttr !!}>
    @if ($categories->isNotEmpty())
        <div class="row g-3 g-md-4">
            @foreach ($categories as $cat)
                @php
                    $catUrl = !empty($cat->slug) ? route('category.show', $cat->slug) : '#';
                    $catImg = !empty($cat->image) ? getImageUrl($cat->image, 300, 300) : theme_asset('img/placeholder-category.png');
                    $cardBgStyle = !empty($s['card_bg']) ? 'background-color: ' . e($s['card_bg']) . ';' : '';
                @endphp
                <div class="{{ $columnsMobile }} col-md-4 {{ $columnsDesktop }} d-flex">
                    <a href="{{ $catUrl }}" class="builder-cat-card card {{ $cardRounded }} px-3 py-4 text-center text-decoration-none w-100 {{ $cardShadow }} d-flex flex-column align-items-center justify-content-between" @if($cardBgStyle) style="{{ $cardBgStyle }}" @endif>
                        <div class="builder-cat-card__media d-flex align-items-center justify-content-center mx-auto mb-3 rounded-circle overflow-hidden">
                            @if (!empty($cat->image))
                                <img src="{{ $catImg }}" alt="{{ e($cat->category_name) }}" class="w-100 h-100 object-fit-contain p-2" loading="lazy">
                            @elseif (!empty($cat->icon_class))
                                <i class="{{ $cat->icon_class }} fa-2x text-primary"></i>
                            @else
                                <i class="fas fa-th-large fa-2x text-primary"></i>
                            @endif
                        </div>
                        <div class="w-100">
                            <h6 class="builder-cat-card__title mb-2 text-truncate w-100">
                                {{ $cat->category_name }}
                            </h6>
                            @if ($showCount)
                                <span class="builder-cat-card__count">
                                    {{ $cat->products_count ?? 0 }} {{ \Illuminate\Support\Str::plural('Product', $cat->products_count ?? 0) }}
                                </span>
                            @endif
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5 text-muted bg-light rounded-4 border">
            <i class="fas fa-layer-group fa-2x mb-2 text-secondary opacity-50"></i>
            <p class="small mb-0">No active categories found.</p>
        </div>
    @endif
</div>

