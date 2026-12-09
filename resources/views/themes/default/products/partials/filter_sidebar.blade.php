@php
    $formId = $formId ?? 'desktopFilterForm';
    $showHeader = $showHeader ?? true;
@endphp
<form action="{{ route('products.filter') }}" method="GET" id="{{ $formId }}">
    @if (request('search'))
        <input type="hidden" name="search" value="{{ request('search') }}">
    @endif
    @if ($showHeader)
        <div class="filter-sidebar__header">
            <h2 class="filter-sidebar__title">FILTERS</h2>
            <a href="{{ route('products.filter') }}" class="filter-sidebar__reset-btn text-decoration-none">RESET ALL</a>
        </div>
    @endif



    @php
        $filterIndex = 1;
        $activeCategory = request('category', $currentCategory->slug ?? ($currentCategory->id ?? 'any'));
        $selectedCats = (array) request('category', []);
        if (empty($selectedCats) && isset($currentCategory) && $currentCategory) {
            $selectedCats = [$currentCategory->slug ?? $currentCategory->id];
        }
        $catType = $filterOptionTypes['Categories'] ?? ($filterOptionTypes['Category'] ?? 'radio');
        $isCatCheckbox = $catType === 'checkbox';
        $hasCatChecked = $isCatCheckbox
            ? !empty($selectedCats)
            : $activeCategory !== 'any' && $activeCategory !== 'all';
    @endphp
    @php
        $hasAnyFilterOptions =
            !empty($filterCategories) ||
            collect($dynamicFilterSections ?? [])->contains(fn($s) => !empty($s['options']));
    @endphp
    <div class="filter-all-dropdown">
        <button type="button" class="menu-item--special filter-all-dropdown__trigger" aria-expanded="true">
            <span>ALL PRODUCTS</span>
            <i class="bi bi-chevron-down filter-all-dropdown__icon" aria-hidden="true"></i>
        </button>

        @if ($hasAnyFilterOptions)
            <div class="filter-all-dropdown__collapse">
                <div class="filter-all-dropdown__inner">
                    <div class="filter-all-dropdown__panel">
                        <!-- 1. CATEGORIES -->
                        @if (!empty($filterCategories))
                            <div class="filter-group {{ $hasCatChecked ? '' : 'collapsed' }}">
                                <div class="filter-group__header">
                                    <h3 class="filter-group__title">CATEGORIES</h3>
                                    <i class="bi bi-chevron-down filter-group__icon"></i>
                                </div>
                                <div class="filter-group__content">
                                    @foreach ($filterCategories as $val => $label)
                                        @php
                                            $isCatChecked = $isCatCheckbox
                                                ? in_array($val, $selectedCats)
                                                : $activeCategory == $val ||
                                                    (isset($currentCategory) &&
                                                        ($currentCategory->slug == $val ||
                                                            $currentCategory->id == $val));
                                        @endphp
                                        <label class="filter-option">
                                            <input type="{{ $isCatCheckbox ? 'checkbox' : 'radio' }}"
                                                name="{{ $isCatCheckbox ? 'category[]' : 'category' }}"
                                                value="{{ $val }}"
                                                class="filter-option__input auto-filter-input"
                                                {{ $isCatChecked ? 'checked' : '' }}>
                                            <span class="filter-option__text">{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- DYNAMIC FILTER OPTIONS (Ordered by sort_order with show_in_filter = 1) -->
                        @if (!empty($dynamicFilterSections))
                            @foreach ($dynamicFilterSections as $section)
                                @if (!empty($section['options']))
                                    <div class="filter-group {{ $section['has_checked'] ? '' : 'collapsed' }}">
                                        <div class="filter-group__header">
                                            <h3 class="filter-group__title">{{ strtoupper($section['name']) }}</h3>
                                            <i class="bi bi-chevron-down filter-group__icon"></i>
                                        </div>
                                        <div class="filter-group__content">
                                            @foreach ($section['options'] as $val => $optData)
                                                <label class="filter-option">
                                                    <input type="{{ $section['is_checkbox'] ? 'checkbox' : 'radio' }}"
                                                        name="{{ $section['input_name'] }}"
                                                        value="{{ $val }}"
                                                        class="filter-option__input auto-filter-input"
                                                        {{ $optData['is_checked'] ? 'checked' : '' }}>
                                                    <span class="filter-option__text">{{ $optData['label'] }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        @endif

                        <!-- AVAILABILITY (Based on Stock Quantity) -->
                        @php
                            $selectedAvailability = array_map('strval', (array) request('availability', []));
                            $hasAvailabilityChecked = !empty($selectedAvailability);
                        @endphp
                        <div class="filter-group {{ $hasAvailabilityChecked ? '' : 'collapsed' }}">
                            <div class="filter-group__header">
                                <h3 class="filter-group__title">AVAILABILITY</h3>
                                <i class="bi bi-chevron-down filter-group__icon"></i>
                            </div>
                            <div class="filter-group__content">
                                <label class="filter-option">
                                    <input type="checkbox" name="availability[]" value="in_stock"
                                        class="filter-option__input auto-filter-input"
                                        {{ in_array('in_stock', $selectedAvailability, true) ? 'checked' : '' }}>
                                    <span class="filter-option__text">In Stock</span>
                                </label>
                                <label class="filter-option">
                                    <input type="checkbox" name="availability[]" value="out_of_stock"
                                        class="filter-option__input auto-filter-input"
                                        {{ in_array('out_of_stock', $selectedAvailability, true) ? 'checked' : '' }}>
                                    <span class="filter-option__text">Out of Stock</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
    {{-- <hr class="sidebar-divider mt-3"> --}}
    <a href="{{ route('products.filter-step') }}" class="menu-item--special">
        <span>Accessories & Parts</span>
        {{-- <i class="bi bi-chevron-right chevron"></i> --}}
    </a>
    <a href="{{ route('products.filter-step') }}" class="menu-item--special">
        <span>Find Your Solutions</span>
        {{-- <i class="bi bi-chevron-right chevron"></i> --}}
    </a>
</form>
