<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>POS Terminal — Fateh Jang Honda</title>
    <link rel="icon" type="image/png" href="{{ asset('images/honda-logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/honda-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --honda-red: #D90429;
            --honda-red-dark: #A8001D;
            --honda-red-soft: rgba(217, 4, 41, 0.08);
            --pos-dark: #0B0E14;
            --pos-surface: #131823;
            --pos-bg: #EEF2F6;
            --pos-border: #E2E8F0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 0.84rem;
            background: var(--pos-bg);
            color: #0F172A;
            overflow-x: hidden;
        }

        /* Sleek Carbon-Titanium Top Bar */
        .pos-topbar {
            background: linear-gradient(90deg, #0B0E14 0%, #151B26 60%, #1E1318 100%);
            color: #FFFFFF;
            position: sticky;
            top: 0;
            z-index: 1030;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 6px 24px rgba(11, 14, 20, 0.22);
        }

        .pos-brand-logo {
            width: 38px;
            height: 34px;
            background: #FFFFFF;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 0 2px rgba(217, 4, 41, 0.35);
            flex-shrink: 0;
        }

        .pos-search-wrap {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 12px;
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
        }
        .pos-search-wrap:focus-within {
            background: rgba(255, 255, 255, 0.12);
            border-color: var(--honda-red);
            box-shadow: 0 0 0 3px rgba(217, 4, 41, 0.22);
        }
        .pos-search-wrap input {
            background: transparent !important;
            border: 0 !important;
            color: #FFFFFF !important;
            box-shadow: none !important;
            font-size: 0.82rem;
        }
        .pos-search-wrap input::placeholder {
            color: rgba(255, 255, 255, 0.48);
        }

        .pos-nav-pill {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #E2E8F0;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.36rem 0.72rem;
            transition: all 0.15s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }
        .pos-nav-pill:hover {
            background: rgba(255, 255, 255, 0.16);
            color: #FFFFFF;
            border-color: rgba(255, 255, 255, 0.25);
        }

        .pos-clock-pill {
            background: rgba(217, 4, 41, 0.16);
            border: 1px solid rgba(217, 4, 41, 0.35);
            color: #FCA5A5;
            border-radius: 10px;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.32rem 0.65rem;
            font-variant-numeric: tabular-nums;
        }

        /* Filter Dock */
        .filter-dock {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border: 1px solid var(--pos-border);
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }

        .model-pills-scroll {
            display: flex;
            gap: 0.45rem;
            overflow-x: auto;
            padding-bottom: 0.3rem;
            -webkit-overflow-scrolling: touch;
        }
        .model-pills-scroll::-webkit-scrollbar { height: 4px; }
        .model-pills-scroll::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 4px; }

        .filter-pill {
            white-space: nowrap;
            border-radius: 10px;
            font-size: 0.74rem;
            font-weight: 600;
            padding: 0.38rem 0.78rem;
            border: 1px solid #E2E8F0;
            background: #F8FAFC;
            color: #334155;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .filter-pill:hover {
            border-color: #94A3B8;
            background: #FFFFFF;
        }
        .filter-pill.active {
            background: linear-gradient(135deg, #D90429 0%, #A8001D 100%);
            border-color: #A8001D;
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(217, 4, 41, 0.28);
        }

        .cat-pill {
            font-size: 0.72rem;
            font-weight: 600;
            border-radius: 999px;
            padding: 0.2rem 0.65rem;
            transition: all 0.14s ease;
        }

        /* Flagship Part Card */
        .part-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            padding: 0.8rem;
            height: 100%;
            cursor: pointer;
            transition: transform 0.16s cubic-bezier(0.2, 0.8, 0.2, 1), box-shadow 0.16s ease, border-color 0.16s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            user-select: none;
            position: relative;
            overflow: visible;
        }
        .part-card:hover {
            transform: translateY(-3px);
            border-color: var(--honda-red);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
        }
        .part-card:active {
            transform: scale(0.97);
        }
        .part-card.in-cart {
            border: 1.5px solid var(--honda-red);
            background: linear-gradient(180deg, #FFFFFF 0%, #FFF5F6 100%);
            box-shadow: 0 8px 20px rgba(217, 4, 41, 0.12);
        }
        .part-cart-qty {
            position: absolute;
            top: -8px;
            right: 10px;
            background: linear-gradient(135deg, #D90429 0%, #A8001D 100%);
            color: #fff;
            font-size: 0.66rem;
            font-weight: 800;
            padding: 0.15rem 0.55rem;
            border-radius: 999px;
            box-shadow: 0 3px 10px rgba(217, 4, 41, 0.35);
            letter-spacing: 0.02em;
        }
        .part-code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.7rem;
            background: #F1F5F9;
            color: #0F172A;
            padding: 0.16rem 0.45rem;
            border-radius: 6px;
            font-weight: 700;
            border: 1px solid #E2E8F0;
        }
        .add-chip {
            width: 28px;
            height: 28px;
            border-radius: 9px;
            background: var(--honda-red-soft);
            color: var(--honda-red);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            transition: all 0.15s ease;
        }
        .part-card:hover .add-chip {
            background: var(--honda-red);
            color: #FFFFFF;
        }

        /* Compact List Mode */
        #posPartsGrid.list-view .pos-part-col {
            width: 100% !important;
            flex: 0 0 100% !important;
            max-width: 100% !important;
        }
        #posPartsGrid.list-view .part-card {
            flex-direction: row;
            align-items: center;
            padding: 0.55rem 0.85rem;
            gap: 0.75rem;
        }
        #posPartsGrid.list-view .part-card-bottom {
            border-top: 0 !important;
            margin-top: 0 !important;
            padding-top: 0 !important;
            gap: 0.75rem;
            flex-shrink: 0;
        }

        /* Right Billing Terminal */
        .pos-cart-panel {
            background: #FFFFFF;
            border: 1px solid var(--pos-border);
            border-radius: 18px;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        @media (min-width: 992px) {
            .pos-cart-sticky {
                position: sticky;
                top: 4.55rem;
                max-height: calc(100vh - 5.3rem);
                display: flex;
                flex-direction: column;
            }
        }

        .cart-header-bar {
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
            color: #FFFFFF;
            padding: 0.75rem 1rem;
        }

        .cart-items-list {
            overflow-y: auto;
            max-height: 255px;
            padding: 0 0.9rem;
        }
        .cart-items-list::-webkit-scrollbar { width: 5px; }
        .cart-items-list::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 4px; }

        .qty-stepper {
            display: inline-flex;
            align-items: center;
            background: #F1F5F9;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            padding: 1px;
        }
        .qty-stepper button {
            width: 24px;
            height: 24px;
            border: 0;
            background: transparent;
            font-weight: 700;
            border-radius: 6px;
            color: #0F172A;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .qty-stepper button:hover {
            background: #FFFFFF;
            color: var(--honda-red);
        }

        /* Segmented Customer Toggle */
        .seg-toggle {
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #F1F5F9;
            padding: 3px;
            border-radius: 10px;
            border: 1px solid #E2E8F0;
        }
        .seg-btn {
            border: 0;
            background: transparent;
            font-size: 0.74rem;
            font-weight: 700;
            padding: 0.34rem 0.5rem;
            border-radius: 8px;
            color: #64748B;
            transition: all 0.15s ease;
        }
        .seg-btn.active {
            background: #FFFFFF;
            color: #0F172A;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
        }

        .pos-summary-box {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 0.65rem 0.8rem;
        }

        .grand-total-bar {
            background: linear-gradient(135deg, #0B0E14 0%, #1E293B 100%);
            color: #FFFFFF;
            border-radius: 12px;
            padding: 0.6rem 0.85rem;
        }

        .btn-honda {
            background: linear-gradient(135deg, #E10600 0%, #B30000 100%);
            border: 0;
            color: #FFFFFF;
            box-shadow: 0 6px 18px rgba(217, 4, 41, 0.3);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .btn-honda:hover, .btn-honda:focus {
            background: linear-gradient(135deg, #C90000 0%, #8F0000 100%);
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 8px 22px rgba(217, 4, 41, 0.38);
        }

        .quick-cash-btn {
            font-size: 0.68rem;
            font-weight: 700;
            padding: 0.15rem 0.45rem;
            border-radius: 6px;
            border: 1px solid #CBD5E1;
            background: #FFFFFF;
            color: #334155;
            cursor: pointer;
        }
        .quick-cash-btn:hover {
            border-color: var(--honda-red);
            color: var(--honda-red);
        }

        .mobile-cart-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1040;
            background: #0B0E14;
            color: #FFFFFF;
            padding: 0.7rem 1rem;
            box-shadow: 0 -6px 24px rgba(0, 0, 0, 0.25);
        }

        @media (max-width: 991.98px) {
            body { padding-bottom: 4.8rem; }
        }
    </style>
</head>
<body>
    <!-- Flagship Carbon-Titanium POS Topbar -->
    <header class="pos-topbar py-2 px-3">
        <div class="container-fluid px-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
                <div class="pos-brand-logo p-1">
                    <img src="{{ asset('images/honda-logo.png') }}" alt="Honda" class="img-fluid" style="max-height: 22px;">
                </div>
                <div>
                    <div class="fw-extrabold lh-1 d-flex align-items-center gap-2" style="font-size: 0.92rem; letter-spacing: 0.01em;">
                        <span>FATEH JANG <span style="color: #FF3B5C;">HONDA</span></span>
                        <span class="badge bg-danger rounded-pill px-2 py-0" style="font-size: 0.62rem;">POS</span>
                    </div>
                    <small class="text-white-50" style="font-size: 0.66rem;">3S Counter Billing Terminal</small>
                </div>
            </div>

            <!-- Live Barcode / Part Search -->
            <div class="flex-grow-1 mx-lg-3 order-3 order-lg-2" style="max-width: 470px;">
                <div class="input-group input-group-sm pos-search-wrap">
                    <span class="input-group-text bg-transparent border-0 text-white-50">
                        <i class="bi bi-upc-scan"></i>
                    </span>
                    <input
                        type="search"
                        id="posSearchInput"
                        class="form-control"
                        placeholder="Scan barcode or search part # / name (Press / to focus, Enter to add)..."
                        autofocus
                    >
                    <button type="button" id="clearSearchBtn" class="btn bg-transparent border-0 text-white-50 d-none" title="Clear search" onclick="clearPosSearch()">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Right Controls -->
            <div class="d-flex align-items-center gap-2 order-2 order-lg-3">
                <span class="pos-clock-pill d-none d-xl-inline-flex align-items-center gap-1" id="posLiveClock">
                    <i class="bi bi-clock"></i> --:--:--
                </span>
                <button type="button" class="pos-nav-pill d-none d-sm-inline-flex" id="heldBillsBtn" onclick="openHeldBillsModal()" title="Held Bills">
                    <i class="bi bi-pause-circle"></i>
                    <span>Held</span>
                    <span class="badge bg-danger rounded-pill d-none" id="heldBillsCountBadge" style="font-size: 0.64rem;">0</span>
                </button>
                @can('pos.sales')
                    <a href="{{ route('pos.sales') }}" class="pos-nav-pill">
                        <i class="bi bi-receipt"></i><span class="d-none d-md-inline">POS Sales</span>
                    </a>
                @endcan
                @can('pos.udhar')
                    <a href="{{ route('pos.udhar.index') }}" class="pos-nav-pill">
                        <i class="bi bi-wallet2"></i><span class="d-none d-md-inline">POS Udhar</span>
                    </a>
                @endcan
                @can('dashboard.view')
                    <a href="{{ route('dashboard') }}" class="pos-nav-pill">
                        <i class="bi bi-grid"></i><span class="d-none d-md-inline">Dashboard</span>
                    </a>
                @endcan
                <span class="badge bg-white bg-opacity-10 text-white d-none d-xxl-inline-block py-2 px-2 rounded-3">
                    <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                </span>
            </div>
        </div>
    </header>

    <!-- Main Split POS Workspace -->
    <div class="container-fluid p-2 p-sm-3">
        <div class="row g-3">
            <!-- Left: Catalog & Filters -->
            <div class="col-12 col-lg-8">
                <div class="filter-dock p-2 p-sm-3 mb-3">
                    <div class="d-flex flex-column gap-2">
                        <div class="model-pills-scroll" id="modelFilterPills">
                            <button type="button" class="filter-pill active" data-model="all">All Models ({{ $parts->count() }})</button>
                            @foreach ($bikeModels as $model)
                                <button type="button" class="filter-pill d-inline-flex align-items-center gap-1" data-model="{{ $model->id }}">
                                    @if ($model->image_url)
                                        <img src="{{ $model->image_url }}" alt="" style="width: 18px; height: 14px; object-fit: contain;">
                                    @endif
                                    <span>{{ $model->name }}</span>
                                </button>
                            @endforeach
                        </div>

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top">
                            <div class="d-flex flex-wrap gap-1" id="categoryFilterPills">
                                <button type="button" class="btn btn-xs btn-dark cat-pill active" data-category="all">All Categories</button>
                                @foreach ($categories as $cat)
                                    <button type="button" class="btn btn-xs btn-light border cat-pill" data-category="{{ $cat }}">{{ $cat }}</button>
                                @endforeach
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <div class="form-check form-switch mb-0 d-flex align-items-center gap-1" style="font-size: 0.72rem;">
                                    <input class="form-check-input mt-0" type="checkbox" id="inStockOnlyToggle" onchange="filterParts()">
                                    <label class="form-check-label fw-semibold text-muted" for="inStockOnlyToggle">In Stock</label>
                                </div>
                                <div class="btn-group btn-group-sm" role="group" aria-label="View mode">
                                    <button type="button" class="btn btn-dark px-2 py-0" id="gridViewBtn" onclick="setPartsView('grid')" title="Grid View">
                                        <i class="bi bi-grid-3x3-gap"></i>
                                    </button>
                                    <button type="button" class="btn btn-light border px-2 py-0" id="listViewBtn" onclick="setPartsView('list')" title="Compact List View">
                                        <i class="bi bi-list-ul"></i>
                                    </button>
                                </div>
                                <span class="badge bg-light text-dark border fw-bold" id="partsCountLabel">{{ $parts->count() }} parts</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Parts Grid -->
                <div class="row g-2" id="posPartsGrid">
                    @forelse ($parts as $part)
                        <div
                            class="col-6 col-sm-4 col-xl-3 pos-part-col"
                            data-id="{{ $part->id }}"
                            data-name="{{ strtolower($part->name) }}"
                            data-number="{{ strtolower($part->part_number) }}"
                            data-model="{{ $part->bike_model_id }}"
                            data-category="{{ $part->category ?? '' }}"
                            data-stock="{{ (int) $part->stock_qty }}"
                        >
                            <div
                                class="part-card"
                                data-card-part="{{ $part->id }}"
                                onclick="addToCart({{ $part->id }}, @js($part->name), @js($part->part_number), {{ (float) $part->unit_price }})"
                            >
                                <span class="part-cart-qty d-none" data-card-qty="{{ $part->id }}">0 in bill</span>
                                <div class="flex-grow-1 min-width-0">
                                    <div class="d-flex align-items-center justify-content-between gap-1 mb-2">
                                        <span class="part-code text-truncate">{{ $part->part_number }}</span>
                                        @if ($part->bikeModel?->image_url)
                                            <img src="{{ $part->bikeModel->image_url }}" alt="" style="width: 24px; height: 18px; object-fit: contain; flex-shrink: 0;">
                                        @endif
                                    </div>
                                    <div class="fw-bold text-dark lh-sm mb-1" style="font-size: 0.82rem;">{{ $part->name }}</div>
                                    <div class="text-muted text-truncate" style="font-size: 0.7rem;">
                                        {{ $part->bikeModel?->name ?? 'Universal' }}
                                        @if ($part->category)
                                            &bull; {{ $part->category }}
                                        @endif
                                    </div>
                                </div>

                                <div class="part-card-bottom d-flex align-items-center justify-content-between mt-2 pt-2 border-top">
                                    <div>
                                        <span class="fw-extrabold text-danger d-block" style="font-size: 0.86rem;">
                                            PKR {{ number_format((float) $part->unit_price, 0) }}
                                        </span>
                                        <small class="{{ $part->stock_qty < 0 ? 'text-danger fw-semibold' : ($part->stock_qty > 0 ? 'text-success' : 'text-muted') }} pos-stock-label" data-stock-part="{{ $part->id }}" style="font-size: 0.66rem;">
                                            Stock: {{ $part->stock_qty }}
                                        </small>
                                    </div>
                                    <span class="add-chip">
                                        <i class="bi bi-plus-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="bg-white border rounded-4 p-4 text-center text-muted">
                                No active spare parts found. Add parts in Parts Catalog first.
                            </div>
                        </div>
                    @endforelse
                </div>

                <div id="noMatchMsg" class="bg-white border rounded-4 p-4 text-center text-muted mt-2 d-none">
                    <i class="bi bi-search fs-4 d-block mb-1"></i>
                    No parts match your search or filter.
                </div>
            </div>

            <!-- Right: Flagship Desktop Billing Terminal -->
            <div class="col-lg-4 d-none d-lg-block">
                <div class="pos-cart-panel pos-cart-sticky" id="desktopCartContainer">
                    <div class="cart-header-bar d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-receipt-cutoff text-danger fs-5"></i>
                            <div>
                                <h2 class="h6 fw-bold mb-0 d-flex align-items-center gap-2">
                                    <span>Current Bill</span>
                                    <span class="badge bg-danger rounded-pill d-none" id="cartQtyBadgeDesktop" style="font-size: 0.66rem;">0</span>
                                </h2>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            <button type="button" class="btn btn-sm btn-outline-light border-secondary py-0 px-2" onclick="holdCurrentBill()" style="font-size: 0.7rem;" title="Park / Hold Bill">
                                <i class="bi bi-pause-fill me-1"></i>Hold
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-light border-secondary py-0 px-2" onclick="clearCart()" style="font-size: 0.7rem;">
                                Clear
                            </button>
                        </div>
                    </div>

                    <div class="cart-items-list flex-grow-1 my-2" id="cartItemsDesktop">
                        <div class="text-center text-muted py-5 small">
                            <i class="bi bi-basket fs-3 d-block mb-1"></i>
                            Tap any part to add to bill
                        </div>
                    </div>

                    <div class="p-3 pt-2 border-top bg-white">
                        <!-- Segmented Customer Type -->
                        <div class="row g-2 mb-2 align-items-start">
                            <div class="col-5">
                                <label class="form-label mb-1 text-muted fw-bold" style="font-size: 0.64rem;">CUSTOMER TYPE</label>
                                <div class="seg-toggle">
                                    <button type="button" class="seg-btn active" id="segWalkinDesktop" onclick="syncCustomerType('walkin')">Walk-in</button>
                                    <button type="button" class="seg-btn" id="segRegDesktop" onclick="syncCustomerType('registered')">Registered</button>
                                </div>
                                <select id="customerTypeDesktop" class="d-none" onchange="syncCustomerType(this.value)">
                                    <option value="walkin" selected>Walk-in</option>
                                    <option value="registered">Registered</option>
                                </select>
                            </div>
                            <div class="col-7 d-none" id="registeredCustomerWrapDesktop">
                                <label for="customerIdDesktop" class="form-label mb-1 text-muted fw-bold" style="font-size: 0.64rem;">SELECT CUSTOMER</label>
                                <select id="customerIdDesktop" class="form-select form-select-sm bg-light" onchange="syncCustomerId(this.value)">
                                    <option value="">Select Customer...</option>
                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->phone }})</option>
                                    @endforeach
                                </select>
                                <div id="customerUdharBadgeDesktop" class="mt-1 d-none" style="font-size: 0.7rem;"></div>
                            </div>
                            <div class="col-7" id="walkinNoteWrapDesktop">
                                <label for="walkinNameDesktop" class="form-label mb-1 text-muted fw-bold" style="font-size: 0.64rem;">WALK-IN NAME (OPTIONAL)</label>
                                <input type="text" id="walkinNameDesktop" class="form-control form-control-sm bg-light" placeholder="Walk-in Customer" oninput="syncWalkinName(this.value)">
                            </div>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-7">
                                <label for="mechanicDesktop" class="form-label mb-1 text-muted fw-bold" style="font-size: 0.64rem;">MECHANIC (OPTIONAL)</label>
                                <select id="mechanicDesktop" class="form-select form-select-sm bg-light" onchange="syncMechanic(this.value)">
                                    <option value="">Select Mechanic...</option>
                                    @foreach ($mechanics as $mechanic)
                                        <option value="{{ $mechanic->id }}">{{ $mechanic->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-5">
                                <label for="laborDesktop" class="form-label mb-1 text-muted fw-bold" style="font-size: 0.64rem;">MAZDOORI (PKR)</label>
                                <input type="number" min="0" value="0" id="laborDesktop" class="form-control form-control-sm text-end bg-light" placeholder="0" oninput="syncLabor(this.value)" disabled>
                            </div>
                        </div>

                        <div class="pos-summary-box mb-2">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted">Subtotal</span>
                                <span class="fw-semibold" id="subtotalDesktop">PKR 0</span>
                            </div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted">Mechanic Mazdoori</span>
                                <span class="fw-semibold text-dark" id="laborDisplayDesktop">PKR 0</span>
                            </div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted">FBR POS Fee</span>
                                <span class="fw-semibold text-dark">PKR 1</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center small mb-1">
                                <span class="text-muted">Discount (PKR)</span>
                                <input type="number" min="0" value="0" id="discountDesktop" class="form-control form-control-sm text-end bg-white" style="width: 96px;" oninput="syncDiscount(this.value)">
                            </div>
                            <div class="d-flex justify-content-between align-items-center small mb-1">
                                <span class="text-muted">Cash Received</span>
                                <input type="number" min="0" value="0" id="cashReceivedDesktop" class="form-control form-control-sm text-end bg-light" style="width: 96px;" readonly oninput="syncCashReceived(this.value)">
                            </div>
                            <div class="d-none justify-content-end gap-1 mb-1" id="quickCashRowDesktop">
                                <button type="button" class="quick-cash-btn" onclick="setExactCash()">Exact</button>
                                <button type="button" class="quick-cash-btn" onclick="addQuickCash(500)">+500</button>
                                <button type="button" class="quick-cash-btn" onclick="addQuickCash(1000)">+1k</button>
                                <button type="button" class="quick-cash-btn" onclick="addQuickCash(5000)">+5k</button>
                            </div>
                            <div class="d-flex justify-content-between small d-none" id="changeReturnRowDesktop">
                                <span class="text-muted">Change Return</span>
                                <span class="fw-bold text-success" id="changeReturnDesktop">PKR 0</span>
                            </div>
                        </div>

                        <div class="grand-total-bar d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold small text-white-50">GRAND TOTAL</span>
                            <span class="fw-extrabold fs-5 text-white" id="grandTotalDesktop">PKR 0</span>
                        </div>

                        <button type="button" id="checkoutBtnDesktop" class="btn btn-honda w-100 fw-bold rounded-3 py-2" onclick="checkoutPos()">
                            <i class="bi bi-printer me-1"></i> Complete &amp; Print Bill
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Sticky Bottom Cart Bar -->
    <div class="mobile-cart-bar d-lg-none d-flex align-items-center justify-content-between">
        <div>
            <div class="small text-white-50" id="mobileCartCount">0 Items</div>
            <div class="fw-bold" id="mobileCartTotal">PKR 0</div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-outline-light btn-sm rounded-3" onclick="openHeldBillsModal()">
                <i class="bi bi-pause-circle"></i>
            </button>
            <button type="button" class="btn btn-honda btn-sm rounded-3 px-3 fw-semibold" data-bs-toggle="offcanvas" data-bs-target="#mobileCartDrawer">
                <i class="bi bi-cart3 me-1"></i> View Bill
            </button>
        </div>
    </div>

    <!-- Mobile Cart Offcanvas -->
    <div class="offcanvas offcanvas-bottom h-75 rounded-top-4" tabindex="-1" id="mobileCartDrawer">
        <div class="offcanvas-header border-bottom py-2 bg-dark text-white">
            <h5 class="offcanvas-title h6 fw-bold"><i class="bi bi-receipt-cutoff text-danger me-1"></i>Current Bill</h5>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-outline-light btn-sm py-0 px-2" onclick="holdCurrentBill()" style="font-size: 0.72rem;">Hold</button>
                <button type="button" class="btn btn-outline-light btn-sm py-0 px-2" onclick="clearCart()" style="font-size: 0.72rem;">Clear</button>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
            </div>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between p-3">
            <div class="overflow-y-auto flex-grow-1 mb-3" id="cartItemsMobile">
                <div class="text-center text-muted py-4 small">Tap any part to add to bill</div>
            </div>

            <div class="border-top pt-2">
                <div class="row g-2 mb-2">
                    <div class="col-5">
                        <label for="customerTypeMobile" class="form-label mb-1 text-muted fw-semibold" style="font-size: 0.68rem;">CUSTOMER TYPE</label>
                        <select id="customerTypeMobile" class="form-select form-select-sm bg-light" onchange="syncCustomerType(this.value)">
                            <option value="walkin" selected>Walk-in</option>
                            <option value="registered">Registered</option>
                        </select>
                    </div>
                    <div class="col-7 d-none" id="registeredCustomerWrapMobile">
                        <label for="customerIdMobile" class="form-label mb-1 text-muted fw-semibold" style="font-size: 0.68rem;">SELECT CUSTOMER</label>
                        <select id="customerIdMobile" class="form-select form-select-sm bg-light" onchange="syncCustomerId(this.value)">
                            <option value="">Select Customer...</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->phone }})</option>
                            @endforeach
                        </select>
                        <div id="customerUdharBadgeMobile" class="mt-1 d-none" style="font-size: 0.7rem;"></div>
                    </div>
                    <div class="col-7" id="walkinNoteWrapMobile">
                        <label for="walkinNameMobile" class="form-label mb-1 text-muted fw-semibold" style="font-size: 0.68rem;">WALK-IN NAME (OPTIONAL)</label>
                        <input type="text" id="walkinNameMobile" class="form-control form-control-sm bg-light" placeholder="Walk-in Customer" oninput="syncWalkinName(this.value)">
                    </div>
                </div>

                <div class="row g-2 mb-2">
                    <div class="col-7">
                        <label for="mechanicMobile" class="form-label mb-1 text-muted fw-semibold" style="font-size: 0.68rem;">MECHANIC (OPTIONAL)</label>
                        <select id="mechanicMobile" class="form-select form-select-sm bg-light" onchange="syncMechanic(this.value)">
                            <option value="">Select Mechanic...</option>
                            @foreach ($mechanics as $mechanic)
                                <option value="{{ $mechanic->id }}">{{ $mechanic->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-5">
                        <label for="laborMobile" class="form-label mb-1 text-muted fw-semibold" style="font-size: 0.68rem;">MAZDOORI (PKR)</label>
                        <input type="number" min="0" value="0" id="laborMobile" class="form-control form-control-sm text-end bg-light" placeholder="0" oninput="syncLabor(this.value)" disabled>
                    </div>
                </div>

                <div class="d-flex justify-content-between small mb-1">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-semibold" id="subtotalMobile">PKR 0</span>
                </div>
                <div class="d-flex justify-content-between small mb-1">
                    <span class="text-muted">Mechanic Mazdoori</span>
                    <span class="fw-semibold text-dark" id="laborDisplayMobile">PKR 0</span>
                </div>
                <div class="d-flex justify-content-between small mb-1">
                    <span class="text-muted">FBR POS Fee</span>
                    <span class="fw-semibold text-dark">PKR 1</span>
                </div>
                <div class="d-flex justify-content-between align-items-center small mb-2">
                    <span class="text-muted">Discount (PKR)</span>
                    <input type="number" min="0" value="0" id="discountMobile" class="form-control form-control-sm text-end" style="width: 95px;" oninput="syncDiscount(this.value)">
                </div>
                <div class="d-flex justify-content-between align-items-center small mb-2">
                    <span class="text-muted">Cash Received</span>
                    <input type="number" min="0" value="0" id="cashReceivedMobile" class="form-control form-control-sm text-end bg-light" style="width: 95px;" readonly oninput="syncCashReceived(this.value)">
                </div>
                <div class="d-flex justify-content-between fw-bold fs-6 border-top pt-2 mb-2">
                    <span>Grand Total</span>
                    <span class="text-danger" id="grandTotalMobile">PKR 0</span>
                </div>
                <button type="button" id="checkoutBtnMobile" class="btn btn-honda w-100 fw-semibold rounded-3 py-2" onclick="checkoutPos()">
                    <i class="bi bi-printer me-1"></i> Complete &amp; Print Bill
                </button>
            </div>
        </div>
    </div>

    <!-- Held Bills Modal -->
    <div class="modal fade" id="heldBillsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header bg-dark text-white py-2">
                    <h5 class="modal-title h6 fw-bold"><i class="bi bi-pause-circle text-danger me-1"></i>Held / Parked Bills</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="heldBillsList">
                    <div class="text-center text-muted py-3 small">No held bills right now.</div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        let activeModel = 'all';
        let activeCategory = 'all';
        let discount = 0;
        let laborFee = 0;
        let cashReceived = '';
        let cashReceivedEdited = false;
        let selectedMechanicId = '';
        let customerType = 'walkin';
        let selectedCustomerId = '';
        let walkinName = '';
        let lastGrandTotal = 0;
        const cart = {};
        const heldBills = JSON.parse(localStorage.getItem('hondaPosHeldBills') || '[]');
        const customerBalances = @json($customers->mapWithKeys(fn ($c) => [(string) $c->id => (float) ($c->pos_net_balance ?? 0)]));

        function updatePosClock() {
            const el = document.getElementById('posLiveClock');
            if (!el) return;
            const now = new Date();
            el.innerHTML = '<i class="bi bi-clock"></i> ' + now.toLocaleTimeString('en-PK', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        }
        updatePosClock();
        setInterval(updatePosClock, 1000);

        function formatPKR(val) {
            return 'PKR ' + Math.max(0, Math.round(val)).toLocaleString('en-PK');
        }

        function setPartsView(mode) {
            const grid = document.getElementById('posPartsGrid');
            const gridBtn = document.getElementById('gridViewBtn');
            const listBtn = document.getElementById('listViewBtn');
            if (!grid) return;

            const isList = mode === 'list';
            grid.classList.toggle('list-view', isList);
            gridBtn.className = isList ? 'btn btn-light border px-2 py-0' : 'btn btn-dark px-2 py-0';
            listBtn.className = isList ? 'btn btn-dark px-2 py-0' : 'btn btn-light border px-2 py-0';
        }

        function filterParts() {
            const input = document.getElementById('posSearchInput');
            const q = (input.value || '').trim().toLowerCase();
            const inStockOnly = document.getElementById('inStockOnlyToggle')?.checked || false;
            document.getElementById('clearSearchBtn')?.classList.toggle('d-none', !q);
            const cols = document.querySelectorAll('.pos-part-col');
            let visible = 0;

            cols.forEach(col => {
                const matchModel = activeModel === 'all' || col.dataset.model === activeModel;
                const matchCat = activeCategory === 'all' || col.dataset.category === activeCategory;
                const matchQuery = !q || col.dataset.name.includes(q) || col.dataset.number.includes(q);
                const matchStock = !inStockOnly || parseInt(col.dataset.stock || '0', 10) > 0;

                const show = matchModel && matchCat && matchQuery && matchStock;
                col.classList.toggle('d-none', !show);
                if (show) visible++;
            });

            document.getElementById('partsCountLabel').textContent = visible + ' parts';
            document.getElementById('noMatchMsg').classList.toggle('d-none', visible > 0);
        }

        function clearPosSearch() {
            const input = document.getElementById('posSearchInput');
            if (!input) return;
            input.value = '';
            filterParts();
            input.focus();
        }

        document.getElementById('posSearchInput')?.addEventListener('input', filterParts);
        document.getElementById('posSearchInput')?.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                const q = (this.value || '').trim().toLowerCase();
                if (!q) return;
                const visibleCols = Array.from(document.querySelectorAll('.pos-part-col:not(.d-none)'));
                const exact = visibleCols.find(col => col.dataset.number === q);
                const target = exact || (visibleCols.length === 1 ? visibleCols[0] : null);
                if (target) {
                    e.preventDefault();
                    target.querySelector('.part-card')?.click();
                    clearPosSearch();
                }
            }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === '/' && document.activeElement?.tagName !== 'INPUT' && document.activeElement?.tagName !== 'SELECT') {
                e.preventDefault();
                document.getElementById('posSearchInput')?.focus();
            }
        });

        document.querySelectorAll('#modelFilterPills .filter-pill').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('#modelFilterPills .filter-pill').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                activeModel = this.dataset.model;
                filterParts();
            });
        });

        document.querySelectorAll('#categoryFilterPills .cat-pill').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('#categoryFilterPills .cat-pill').forEach(b => {
                    b.classList.remove('active', 'btn-dark');
                    b.classList.add('btn-light', 'border');
                });
                this.classList.add('active', 'btn-dark');
                this.classList.remove('btn-light', 'border');
                activeCategory = this.dataset.category;
                filterParts();
            });
        });

        function addToCart(id, name, partNumber, price) {
            if (!cart[id]) {
                cart[id] = { id, name, partNumber, price, qty: 0 };
            }
            cart[id].qty += 1;
            renderCart();
        }

        function updateQty(id, delta) {
            if (!cart[id]) return;
            cart[id].qty += delta;
            if (cart[id].qty <= 0) {
                delete cart[id];
            }
            renderCart();
        }

        function syncDiscount(val) {
            discount = Math.max(0, parseFloat(val) || 0);
            document.getElementById('discountDesktop').value = discount;
            document.getElementById('discountMobile').value = discount;
            renderCart();
        }

        function syncCashReceived(val) {
            cashReceived = val;
            cashReceivedEdited = val !== '';
            document.getElementById('cashReceivedDesktop').value = val;
            document.getElementById('cashReceivedMobile').value = val;
            renderCart();
        }

        function setExactCash() {
            syncCashReceived(String(Math.round(lastGrandTotal)));
        }

        function addQuickCash(amount) {
            const current = parseFloat(cashReceived) || 0;
            syncCashReceived(String(Math.round(current + amount)));
        }

        function syncLabor(val) {
            laborFee = Math.max(0, parseFloat(val) || 0);
            document.getElementById('laborDesktop').value = laborFee;
            document.getElementById('laborMobile').value = laborFee;
            renderCart();
        }

        function syncCustomerType(val) {
            customerType = val || 'walkin';
            cashReceivedEdited = false;
            document.getElementById('customerTypeDesktop').value = customerType;
            document.getElementById('customerTypeMobile').value = customerType;

            const isReg = customerType === 'registered';
            document.getElementById('segWalkinDesktop')?.classList.toggle('active', !isReg);
            document.getElementById('segRegDesktop')?.classList.toggle('active', isReg);
            document.getElementById('registeredCustomerWrapDesktop').classList.toggle('d-none', !isReg);
            document.getElementById('registeredCustomerWrapMobile').classList.toggle('d-none', !isReg);
            document.getElementById('walkinNoteWrapDesktop').classList.toggle('d-none', isReg);
            document.getElementById('walkinNoteWrapMobile').classList.toggle('d-none', isReg);
            document.getElementById('quickCashRowDesktop')?.classList.toggle('d-none', !isReg);
            document.getElementById('quickCashRowDesktop')?.classList.toggle('d-flex', isReg);

            ['cashReceivedDesktop', 'cashReceivedMobile'].forEach(id => {
                const el = document.getElementById(id);
                if (!el) return;
                el.readOnly = !isReg;
                el.classList.toggle('bg-light', !isReg);
            });

            updateCustomerUdharBadge();
            renderCart();
        }

        function syncCustomerId(val) {
            selectedCustomerId = val || '';
            document.getElementById('customerIdDesktop').value = selectedCustomerId;
            document.getElementById('customerIdMobile').value = selectedCustomerId;
            updateCustomerUdharBadge();
        }

        function updateCustomerUdharBadge() {
            ['Desktop', 'Mobile'].forEach(mode => {
                const badgeEl = document.getElementById('customerUdharBadge' + mode);
                if (!badgeEl) return;

                if (customerType !== 'registered' || !selectedCustomerId) {
                    badgeEl.classList.add('d-none');
                    badgeEl.innerHTML = '';
                    return;
                }

                const bal = parseFloat(customerBalances[String(selectedCustomerId)] || 0);
                badgeEl.classList.remove('d-none');
                if (bal < 0) {
                    badgeEl.innerHTML = `<span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1">Previous Udhar: PKR ${Math.abs(bal).toLocaleString('en-PK')}</span>`;
                } else if (bal > 0) {
                    badgeEl.innerHTML = `<span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1">Advance: PKR ${bal.toLocaleString('en-PK')}</span>`;
                } else {
                    badgeEl.innerHTML = `<span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-2 py-1">POS Udhar: PKR 0</span>`;
                }
            });
        }

        function syncWalkinName(val) {
            walkinName = val || '';
            document.getElementById('walkinNameDesktop').value = walkinName;
            document.getElementById('walkinNameMobile').value = walkinName;
        }

        function syncMechanic(val) {
            selectedMechanicId = val || '';
            document.getElementById('mechanicDesktop').value = selectedMechanicId;
            document.getElementById('mechanicMobile').value = selectedMechanicId;

            const hasMechanic = selectedMechanicId !== '';
            document.getElementById('laborDesktop').disabled = !hasMechanic;
            document.getElementById('laborMobile').disabled = !hasMechanic;

            if (!hasMechanic) {
                laborFee = 0;
                document.getElementById('laborDesktop').value = 0;
                document.getElementById('laborMobile').value = 0;
                renderCart();
            }
        }

        function clearCart() {
            Object.keys(cart).forEach(k => delete cart[k]);
            discount = 0;
            laborFee = 0;
            cashReceived = '';
            cashReceivedEdited = false;
            selectedMechanicId = '';
            selectedCustomerId = '';
            walkinName = '';
            document.getElementById('discountDesktop').value = 0;
            document.getElementById('discountMobile').value = 0;
            document.getElementById('cashReceivedDesktop').value = '';
            document.getElementById('cashReceivedMobile').value = '';
            document.getElementById('laborDesktop').value = 0;
            document.getElementById('laborMobile').value = 0;
            document.getElementById('laborDesktop').disabled = true;
            document.getElementById('laborMobile').disabled = true;
            document.getElementById('mechanicDesktop').value = '';
            document.getElementById('mechanicMobile').value = '';
            document.getElementById('customerIdDesktop').value = '';
            document.getElementById('customerIdMobile').value = '';
            document.getElementById('walkinNameDesktop').value = '';
            document.getElementById('walkinNameMobile').value = '';
            syncCustomerType('walkin');
            renderCart();
        }

        function updateHeldBillsBadge() {
            const badge = document.getElementById('heldBillsCountBadge');
            if (!badge) return;
            badge.textContent = heldBills.length;
            badge.classList.toggle('d-none', heldBills.length === 0);
        }
        updateHeldBillsBadge();

        function holdCurrentBill() {
            const items = Object.values(cart);
            if (items.length === 0 && laborFee <= 0) {
                Swal.fire({ icon: 'info', title: 'Nothing to Hold', text: 'Add at least one part or mazdoori first.', confirmButtonColor: '#D90429' });
                return;
            }
            heldBills.push({
                id: Date.now(),
                time: new Date().toLocaleTimeString('en-PK', { hour: '2-digit', minute: '2-digit' }),
                customerLabel: customerType === 'registered' && selectedCustomerId
                    ? (document.getElementById('customerIdDesktop').selectedOptions[0]?.text || 'Registered')
                    : (walkinName || 'Walk-in Customer'),
                items: JSON.parse(JSON.stringify(cart)),
                discount,
                laborFee,
                selectedMechanicId,
                customerType,
                selectedCustomerId,
                walkinName,
                total: lastGrandTotal
            });
            localStorage.setItem('hondaPosHeldBills', JSON.stringify(heldBills));
            updateHeldBillsBadge();
            clearCart();
            Swal.fire({ toast: true, position: 'top-end', icon: 'info', title: 'Bill parked in Held Bills', showConfirmButton: false, timer: 1800 });
        }

        function openHeldBillsModal() {
            const list = document.getElementById('heldBillsList');
            if (heldBills.length === 0) {
                list.innerHTML = '<div class="text-center text-muted py-3 small">No held bills right now.</div>';
            } else {
                list.innerHTML = heldBills.map((b, idx) => `
                    <div class="d-flex align-items-center justify-content-between p-2 border rounded-3 mb-2">
                        <div>
                            <div class="fw-bold text-dark small">${b.customerLabel}</div>
                            <small class="text-muted">${b.time} &bull; ${Object.keys(b.items).length} items &bull; ${formatPKR(b.total)}</small>
                        </div>
                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-sm btn-honda rounded-2 px-2 py-1" style="font-size: 0.72rem;" onclick="resumeHeldBill(${idx})">Resume</button>
                            <button type="button" class="btn btn-sm btn-light border rounded-2 px-2 py-1" style="font-size: 0.72rem;" onclick="deleteHeldBill(${idx})"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                `).join('');
            }
            new bootstrap.Modal(document.getElementById('heldBillsModal')).show();
        }

        function resumeHeldBill(index) {
            const bill = heldBills.splice(index, 1)[0];
            if (!bill) return;
            localStorage.setItem('hondaPosHeldBills', JSON.stringify(heldBills));
            updateHeldBillsBadge();
            clearCart();

            Object.entries(bill.items || {}).forEach(([id, item]) => { cart[id] = item; });
            syncDiscount(bill.discount || 0);
            syncMechanic(bill.selectedMechanicId || '');
            syncLabor(bill.laborFee || 0);
            syncCustomerType(bill.customerType || 'walkin');
            if (bill.customerType === 'registered') syncCustomerId(bill.selectedCustomerId || '');
            else syncWalkinName(bill.walkinName || '');
            renderCart();

            bootstrap.Modal.getInstance(document.getElementById('heldBillsModal'))?.hide();
        }

        function deleteHeldBill(index) {
            heldBills.splice(index, 1);
            localStorage.setItem('hondaPosHeldBills', JSON.stringify(heldBills));
            updateHeldBillsBadge();
            openHeldBillsModal();
        }

        function renderCart() {
            const items = Object.values(cart);
            let html = '';
            let subtotal = 0;
            let totalQty = 0;

            if (items.length === 0) {
                html = '<div class="text-center text-muted py-4 small"><i class="bi bi-basket fs-3 d-block mb-1"></i>Tap any part to add to bill</div>';
            } else {
                items.forEach(item => {
                    const lineTotal = item.price * item.qty;
                    subtotal += lineTotal;
                    totalQty += item.qty;
                    html += `
                        <div class="d-flex align-items-center justify-content-between gap-2 py-2 border-bottom">
                            <div class="min-width-0 flex-grow-1">
                                <div class="fw-semibold text-dark text-truncate" style="font-size: 0.79rem;">${item.name}</div>
                                <div class="text-muted" style="font-size: 0.69rem;">${item.partNumber} &bull; ${formatPKR(item.price)}</div>
                            </div>
                            <div class="qty-stepper">
                                <button type="button" onclick="updateQty(${item.id}, -1)">-</button>
                                <span class="fw-bold px-2" style="min-width: 22px; text-align: center; font-size: 0.76rem;">${item.qty}</span>
                                <button type="button" onclick="updateQty(${item.id}, 1)">+</button>
                            </div>
                            <div class="fw-bold text-end" style="min-width: 68px; font-size: 0.78rem;">
                                ${formatPKR(lineTotal)}
                            </div>
                        </div>
                    `;
                });
            }

            const fbrFee = (items.length > 0 || laborFee > 0) ? 1 : 0;
            const grandTotal = Math.max(0, subtotal + laborFee - discount + fbrFee);
            lastGrandTotal = grandTotal;

            if (customerType === 'walkin' || !cashReceivedEdited) {
                cashReceived = String(Math.round(grandTotal));
                document.getElementById('cashReceivedDesktop').value = cashReceived;
                document.getElementById('cashReceivedMobile').value = cashReceived;
            }

            const paidVal = parseFloat(cashReceived) || 0;
            const changeVal = Math.max(0, paidVal - grandTotal);
            const showChange = customerType === 'registered' && changeVal > 0;
            document.getElementById('changeReturnRowDesktop')?.classList.toggle('d-none', !showChange);
            if (document.getElementById('changeReturnDesktop')) {
                document.getElementById('changeReturnDesktop').textContent = formatPKR(changeVal);
            }

            const qtyBadge = document.getElementById('cartQtyBadgeDesktop');
            if (qtyBadge) {
                qtyBadge.textContent = totalQty;
                qtyBadge.classList.toggle('d-none', totalQty === 0);
            }

            document.querySelectorAll('[data-card-part]').forEach(card => {
                const id = card.getAttribute('data-card-part');
                const inCartQty = cart[id]?.qty || 0;
                card.classList.toggle('in-cart', inCartQty > 0);
                const badge = card.querySelector(`[data-card-qty="${id}"]`);
                if (badge) {
                    badge.textContent = inCartQty + ' in bill';
                    badge.classList.toggle('d-none', inCartQty === 0);
                }
            });

            ['Desktop', 'Mobile'].forEach(mode => {
                document.getElementById('cartItems' + mode).innerHTML = html;
                document.getElementById('subtotal' + mode).textContent = formatPKR(subtotal);
                document.getElementById('laborDisplay' + mode).textContent = formatPKR(laborFee);
                document.getElementById('grandTotal' + mode).textContent = formatPKR(grandTotal);
            });

            document.getElementById('mobileCartCount').textContent = totalQty + (totalQty === 1 ? ' Item' : ' Items');
            document.getElementById('mobileCartTotal').textContent = formatPKR(grandTotal);
        }

        async function checkoutPos() {
            const items = Object.values(cart);
            if (items.length === 0 && laborFee <= 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Empty Bill',
                    text: 'Please add at least one part or mechanic mazdoori to the bill.',
                    confirmButtonColor: '#D90429'
                });
                return;
            }

            if (customerType === 'registered' && !selectedCustomerId) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Customer Required',
                    text: 'Please select a registered customer.',
                    confirmButtonColor: '#D90429'
                });
                return;
            }

            const btnDesktop = document.getElementById('checkoutBtnDesktop');
            const btnMobile = document.getElementById('checkoutBtnMobile');
            [btnDesktop, btnMobile].forEach(b => {
                if (!b) return;
                b.disabled = true;
                b.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving Bill...';
            });

            try {
                const response = await fetch('{{ route('pos.checkout') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        items: items.map(i => ({ id: i.id, qty: i.qty })),
                        customer_type: customerType,
                        customer_id: selectedCustomerId || null,
                        walkin_name: walkinName || null,
                        mechanic_id: selectedMechanicId || null,
                        labor_fee: laborFee,
                        discount: discount,
                        cash_received: cashReceived !== '' ? parseFloat(cashReceived) : null
                    })
                });

                const data = await response.json();

                if (!response.ok) {
                    const firstError = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Checkout failed.');
                    Swal.fire({
                        icon: 'error',
                        title: 'Checkout Error',
                        text: firstError,
                        confirmButtonColor: '#D90429'
                    });
                    return;
                }

                if (data.updated_stocks) {
                    Object.entries(data.updated_stocks).forEach(([partId, newStock]) => {
                        const col = document.querySelector(`.pos-part-col[data-id="${partId}"]`);
                        if (col) col.dataset.stock = newStock;
                        const label = document.querySelector(`[data-stock-part="${partId}"]`);
                        if (label) {
                            label.textContent = 'Stock: ' + newStock;
                            label.classList.toggle('text-danger', newStock < 0);
                            label.classList.toggle('fw-semibold', newStock < 0);
                            label.classList.toggle('text-success', newStock > 0);
                            label.classList.toggle('text-muted', newStock === 0);
                        }
                    });
                }

                if (data.customer_id && data.customer_balance !== null && data.customer_balance !== undefined) {
                    customerBalances[String(data.customer_id)] = parseFloat(data.customer_balance);
                }

                clearCart();
                updateCustomerUdharBadge();

                const mobileDrawerEl = document.getElementById('mobileCartDrawer');
                const mobileDrawer = mobileDrawerEl ? bootstrap.Offcanvas.getInstance(mobileDrawerEl) : null;
                if (mobileDrawer) mobileDrawer.hide();

                if (data.receipt_url) {
                    const separator = data.receipt_url.includes('?') ? '&' : '?';
                    window.open(data.receipt_url + separator + 'autoprint=1', '_blank');
                }

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Invoice #' + data.invoice_number + ' saved!',
                    showConfirmButton: false,
                    timer: 2500,
                    timerProgressBar: true
                });
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Network Error',
                    text: 'Network error while saving POS bill. Please try again.',
                    confirmButtonColor: '#D90429'
                });
            } finally {
                [btnDesktop, btnMobile].forEach(b => {
                    if (!b) return;
                    b.disabled = false;
                    b.innerHTML = '<i class="bi bi-printer me-1"></i> Complete &amp; Print Bill';
                });
            }
        }
    </script>
</body>
</html>
