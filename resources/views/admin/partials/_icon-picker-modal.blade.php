@php
    $faIconGroups = config('fontawesome_icons', ['solid' => [], 'regular' => [], 'brands' => []]);
    $faAllIconsPayload = [];
    foreach (['solid', 'regular', 'brands'] as $styleKey) {
        foreach ($faIconGroups[$styleKey] ?? [] as $cls) {
            $faAllIconsPayload[] = [
                'c' => $cls,
                's' => $styleKey,
                'n' => trim(preg_replace('/^(fa|fas|far|fab)\s+fa-/', '', $cls)),
            ];
        }
    }
    $solidCount = count($faIconGroups['solid'] ?? []);
    $regularCount = count($faIconGroups['regular'] ?? []);
    $brandsCount = count($faIconGroups['brands'] ?? []);
    $totalIconsCount = count($faAllIconsPayload);
@endphp

<style>
    .fa-picker-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(96px, 1fr));
        gap: 8px;
        max-height: 410px;
        overflow-y: auto;
        padding: 4px;
    }
    .fa-picker-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 10px 6px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #ffffff;
        color: #1e293b;
        cursor: pointer;
        transition: all 0.14s ease;
        text-align: center;
        min-height: 76px;
    }
    .fa-picker-item:hover {
        border-color: #4f46e5;
        background: #eef2ff;
        color: #4f46e5;
        transform: translateY(-1px);
    }
    .fa-picker-item.is-selected {
        border-color: #4f46e5;
        background: #4f46e5;
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(79, 70, 229, 0.25);
    }
    .fa-picker-item i {
        font-size: 22px;
        margin-bottom: 6px;
    }
    .fa-picker-item span {
        font-size: 10px;
        line-height: 1.2;
        word-break: break-word;
        max-width: 100%;
        opacity: 0.85;
    }
</style>

<!-- Font Awesome Icon Picker Modal -->
<div class="modal fade" id="faIconPickerModal" tabindex="-1" role="dialog" aria-labelledby="faIconPickerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content text-dark">
            <div class="modal-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                <h5 class="modal-title text-dark" id="faIconPickerModalLabel">
                    <i class="fas fa-shapes text-primary mr-2"></i>Select Font Awesome Icon
                    <span class="badge badge-primary ml-2">{{ $totalIconsCount }} Icons</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-3">
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-3" style="gap: 10px;">
                    <div class="input-group" style="flex: 1; min-width: 220px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input type="text"
                               id="faPickerSearchInput"
                               class="form-control"
                               placeholder="Search icons (e.g. folder, passport, user, file, shield, star)...">
                    </div>

                    <div class="btn-group btn-group-sm" role="group" id="faPickerStyleTabs">
                        <button type="button" class="btn btn-primary active" data-style="all">All ({{ $totalIconsCount }})</button>
                        <button type="button" class="btn btn-outline-secondary" data-style="solid">Solid ({{ $solidCount }})</button>
                        <button type="button" class="btn btn-outline-secondary" data-style="regular">Regular ({{ $regularCount }})</button>
                        <button type="button" class="btn btn-outline-secondary" data-style="brands">Brands ({{ $brandsCount }})</button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="text-muted" id="faPickerResultInfo">Showing icons...</small>
                    <button type="button" class="btn btn-xs btn-outline-secondary btn-sm" id="faPickerUseDefaultBtn">
                        <i class="fas fa-undo mr-1"></i> Reset to Default
                    </button>
                </div>

                <div class="fa-picker-grid" id="faPickerGrid"></div>

                <div class="text-center mt-2" id="faPickerLoadMoreWrap" style="display: none;">
                    <button type="button" class="btn btn-sm btn-outline-primary" id="faPickerLoadMoreBtn">
                        Load More Icons
                    </button>
                </div>
            </div>
            <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0;">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const allIcons = @json($faAllIconsPayload);
    const PAGE_SIZE = 240;

    let activeWidget = null;
    let currentStyle = 'all';
    let currentSearch = '';
    let visibleLimit = PAGE_SIZE;

    const modalEl = document.getElementById('faIconPickerModal');
    const searchInput = document.getElementById('faPickerSearchInput');
    const gridEl = document.getElementById('faPickerGrid');
    const infoEl = document.getElementById('faPickerResultInfo');
    const loadMoreWrap = document.getElementById('faPickerLoadMoreWrap');
    const loadMoreBtn = document.getElementById('faPickerLoadMoreBtn');
    const useDefaultBtn = document.getElementById('faPickerUseDefaultBtn');
    const styleTabs = document.getElementById('faPickerStyleTabs');

    function normalizeIconClass(cls, fallback) {
        const cleaned = String(cls || '').trim().replace(/\s+/g, ' ');
        return /^(fa|fas|far|fab)\s+fa-[a-z0-9-]+$/i.test(cleaned) ? cleaned.toLowerCase() : fallback;
    }

    function getWidgetEls(widget) {
        return {
            iconClassInput: widget.querySelector('.ip-icon-class-input'),
            removeIconInput: widget.querySelector('.ip-remove-icon-input'),
            fileInput: widget.querySelector('.ip-file-input'),
            previewImg: widget.querySelector('.ip-preview-img'),
            previewFa: widget.querySelector('.ip-preview-fa'),
            removeImageBtn: widget.querySelector('.ip-remove-image-btn'),
            statusText: widget.querySelector('.ip-status-text'),
            errorText: widget.querySelector('.ip-error-text'),
        };
    }

    function setRemoveIconState(removeInput, shouldRemove) {
        if (!removeInput) return;
        if (removeInput.type === 'checkbox') {
            removeInput.checked = Boolean(shouldRemove);
        } else {
            removeInput.value = shouldRemove ? '1' : '0';
        }
    }

    function showFontAwesomeInWidget(widget, iconClass) {
        const els = getWidgetEls(widget);
        const defaultIcon = widget.dataset.defaultIcon || 'fas fa-folder';
        const validClass = normalizeIconClass(iconClass, defaultIcon);

        els.iconClassInput.value = validClass;
        setRemoveIconState(els.removeIconInput, widget.dataset.hasExistingImage === '1');
        if (els.fileInput) {
            els.fileInput.value = '';
        }

        els.previewImg.style.display = 'none';
        els.previewImg.src = '';
        els.previewFa.className = validClass + ' ip-preview-fa';
        els.previewFa.style.display = '';
        els.removeImageBtn.style.display = 'none';
        if (els.errorText) {
            els.errorText.style.display = 'none';
            els.errorText.textContent = '';
        }
        els.statusText.innerHTML = 'Icon: <code class="text-primary">' + validClass + '</code>';
    }

    function showImageInWidget(widget, imageUrl, metaLabel) {
        const els = getWidgetEls(widget);
        setRemoveIconState(els.removeIconInput, false);
        els.previewFa.style.display = 'none';
        els.previewImg.src = imageUrl;
        els.previewImg.style.display = '';
        els.removeImageBtn.style.display = '';
        els.statusText.textContent = metaLabel;
    }

    function getFilteredIcons() {
        const q = currentSearch.trim().toLowerCase();
        return allIcons.filter(function (item) {
            if (currentStyle !== 'all' && item.s !== currentStyle) {
                return false;
            }
            if (q !== '' && item.n.indexOf(q) === -1 && item.c.indexOf(q) === -1) {
                return false;
            }
            return true;
        });
    }

    function renderGrid() {
        if (!gridEl) return;
        const filtered = getFilteredIcons();
        const selectedClass = activeWidget
            ? normalizeIconClass(activeWidget.querySelector('.ip-icon-class-input').value, '')
            : '';

        const toRender = filtered.slice(0, visibleLimit);
        gridEl.innerHTML = '';

        if (toRender.length === 0) {
            gridEl.innerHTML = '<div class="text-center text-muted py-4" style="grid-column: 1 / -1;">No matching icons found. Try a different keyword.</div>';
            infoEl.textContent = '0 icons matched';
            loadMoreWrap.style.display = 'none';
            return;
        }

        const frag = document.createDocumentFragment();
        toRender.forEach(function (item) {
            const btn = document.createElement('button');
            btn.type = 'button';
            const isSelected = selectedClass === item.c || (selectedClass === 'fa ' + item.c.split(' ')[1] && item.s === 'solid');
            btn.className = 'fa-picker-item' + (isSelected ? ' is-selected' : '');
            btn.title = item.c;
            btn.innerHTML = '<i class="' + item.c + '"></i><span>' + item.n + '</span>';
            btn.addEventListener('click', function () {
                if (activeWidget) {
                    showFontAwesomeInWidget(activeWidget, item.c);
                }
                if (window.jQuery) {
                    window.jQuery('#faIconPickerModal').modal('hide');
                }
            });
            frag.appendChild(btn);
        });
        gridEl.appendChild(frag);

        infoEl.textContent = 'Showing ' + toRender.length + ' of ' + filtered.length + ' icons';
        if (filtered.length > visibleLimit) {
            loadMoreWrap.style.display = '';
        } else {
            loadMoreWrap.style.display = 'none';
        }
    }

    function openPickerForWidget(widget) {
        activeWidget = widget;
        currentStyle = 'all';
        currentSearch = '';
        visibleLimit = PAGE_SIZE;
        if (searchInput) searchInput.value = '';
        if (styleTabs) {
            styleTabs.querySelectorAll('button').forEach(function (b) {
                const isAll = b.dataset.style === 'all';
                b.className = 'btn ' + (isAll ? 'btn-primary active' : 'btn-outline-secondary');
            });
        }
        renderGrid();
        if (window.jQuery) {
            window.jQuery('#faIconPickerModal').modal('show');
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            currentSearch = this.value;
            visibleLimit = PAGE_SIZE;
            renderGrid();
        });
    }

    if (styleTabs) {
        styleTabs.addEventListener('click', function (e) {
            const btn = e.target.closest('button[data-style]');
            if (!btn) return;
            currentStyle = btn.dataset.style;
            visibleLimit = PAGE_SIZE;
            styleTabs.querySelectorAll('button').forEach(function (b) {
                const active = b === btn;
                b.className = 'btn ' + (active ? 'btn-primary active' : 'btn-outline-secondary');
            });
            renderGrid();
        });
    }

    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function () {
            visibleLimit += PAGE_SIZE;
            renderGrid();
        });
    }

    if (useDefaultBtn) {
        useDefaultBtn.addEventListener('click', function () {
            if (activeWidget) {
                const defaultIcon = activeWidget.dataset.defaultIcon || 'fas fa-folder';
                showFontAwesomeInWidget(activeWidget, defaultIcon);
            }
            if (window.jQuery) {
                window.jQuery('#faIconPickerModal').modal('hide');
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (modalEl && window.jQuery) {
            window.jQuery(modalEl).on('shown.bs.modal', function () {
                if (searchInput) searchInput.focus();
            });
        }
    });

    // Event delegation for all icon-picker-widget instances on the page
    document.addEventListener('click', function (e) {
        const openBtn = e.target.closest('.ip-open-modal-btn, .ip-preview-box');
        if (openBtn) {
            const widget = openBtn.closest('.icon-picker-widget');
            if (widget) {
                e.preventDefault();
                openPickerForWidget(widget);
            }
            return;
        }

        const removeBtn = e.target.closest('.ip-remove-image-btn');
        if (removeBtn) {
            const widget = removeBtn.closest('.icon-picker-widget');
            if (widget) {
                e.preventDefault();
                const currentIcon = widget.querySelector('.ip-icon-class-input').value || widget.dataset.defaultIcon || 'fas fa-folder';
                showFontAwesomeInWidget(widget, currentIcon);
            }
        }
    });

    document.addEventListener('change', function (e) {
        const removeCheckbox = e.target.closest('input.ip-remove-icon-input[type="checkbox"]');
        if (removeCheckbox) {
            const widget = removeCheckbox.closest('.icon-picker-widget');
            if (!widget) return;
            const currentIcon = widget.querySelector('.ip-icon-class-input').value || widget.dataset.defaultIcon || 'fas fa-folder';
            if (removeCheckbox.checked) {
                showFontAwesomeInWidget(widget, currentIcon);
            } else if (widget.dataset.hasExistingImage === '1' && widget.dataset.existingImageUrl) {
                showImageInWidget(widget, widget.dataset.existingImageUrl, 'Using uploaded image (or click Select Icon to switch)');
            }
            return;
        }

        const fileInput = e.target.closest('.ip-file-input');
        if (!fileInput) return;
        const widget = fileInput.closest('.icon-picker-widget');
        if (!widget) return;

        const els = getWidgetEls(widget);
        if (els.errorText) {
            els.errorText.style.display = 'none';
            els.errorText.textContent = '';
        }

        const file = fileInput.files && fileInput.files[0];
        if (!file) {
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            if (els.errorText) {
                els.errorText.textContent = 'Icon image must not exceed 5MB.';
                els.errorText.style.display = 'block';
            }
            fileInput.value = '';
            return;
        }

        if (!file.type.startsWith('image/')) {
            if (els.errorText) {
                els.errorText.textContent = 'Please select a valid image file (JPG, PNG, GIF, WEBP).';
                els.errorText.style.display = 'block';
            }
            fileInput.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function (ev) {
            showImageInWidget(widget, ev.target.result, file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)');
        };
        reader.readAsDataURL(file);
    });
})();
</script>
