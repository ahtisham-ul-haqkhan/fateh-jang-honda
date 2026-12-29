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
            --honda-red: #CC0000;
            --honda-red-dark: #A30000;
            --honda-bg: #F3F5F8;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 0.85rem;
            background-color: var(--honda-bg);
            color: #0F172A;
            overflow-x: hidden;
        }

        .pos-topbar {
            background: #111317;
            color: #FFFFFF;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .btn-honda {
            background: linear-gradient(135deg, #D90000 0%, #B30000 100%);
            border-color: #B30000;
            color: #FFFFFF;
        }
        .btn-honda:hover, .btn-honda:focus {
            background: linear-gradient(135deg, #B30000 0%, #8F0000 100%);
            border-color: #8F0000;
            color: #FFFFFF;
        }

        .model-pills-scroll {
            display: flex;
            gap: 0.45rem;
            overflow-x: auto;
            padding-bottom: 0.25rem;
            -webkit-overflow-scrolling: touch;
        }
        .model-pills-scroll::-webkit-scrollbar { height: 4px; }
        .model-pills-scroll::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 4px; }

        .filter-pill {
            white-space: nowrap;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.35rem 0.75rem;
            border: 1px solid #DCE1E8;
            background: #FFFFFF;
            color: #334155;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .filter-pill.active {
            background: var(--honda-red);
            border-color: var(--honda-red);
            color: #FFFFFF;
        }

        .part-card {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 0.85rem;
            padding: 0.75rem;
            height: 100%;
            cursor: pointer;
            transition: transform 0.16s cubic-bezier(0.2, 0.8, 0.2, 1), box-shadow 0.16s ease, border-color 0.16s ease, background-color 0.16s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            user-select: none;
            position: relative;
        }
        .part-card:hover {
            transform: translateY(-2px);
            border-color: var(--honda-red);
            box-shadow: 0 8px 20px rgba(204, 0, 0, 0.09);
        }
        .part-card:active {
            transform: scale(0.98);
        }
        .part-card.in-cart {
            border-color: var(--honda-red);
            background: linear-gradient(180deg, #FFFBFB 0%, #FFF5F5 100%);
            box-shadow: 0 4px 14px rgba(204, 0, 0, 0.08);
        }
        .part-cart-qty {
            position: absolute;
            top: -7px;
            right: 10px;
            background: var(--honda-red);
            color: #fff;
            font-size: 0.66rem;
            font-weight: 700;
            padding: 0.12rem 0.48rem;
            border-radius: 999px;
            box-shadow: 0 2px 6px rgba(204, 0, 0, 0.28);
        }

        .part-code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.72rem;
            background: #F1F5F9;
            color: #0F172A;
            padding: 0.15rem 0.45rem;
            border-radius: 0.35rem;
            font-weight: 600;
        }

        .pos-cart-panel {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 1rem;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
        }

        .pos-summary-box {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 0.75rem;
            padding: 0.65rem 0.75rem;
        }

        .cart-items-list::-webkit-scrollbar { width: 5px; }
        .cart-items-list::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 4px; }

        @media (min-width: 992px) {
            .pos-cart-sticky {
                position: sticky;
                top: 4.5rem;
                max-height: calc(100vh - 5.5rem);
                display: flex;
                flex-direction: column;
            }
        }

        .cart-items-list {
            overflow-y: auto;
            max-height: 330px;
        }

        .mobile-cart-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1040;
            background: #111317;
            color: #FFFFFF;
            padding: 0.65rem 1rem;
            box-shadow: 0 -4px 18px rgba(0, 0, 0, 0.18);
        }

        @media (max-width: 991.98px) {
            body {
                padding-bottom: 4.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Minimal Standalone POS Header (No Sidebar) -->
    <header class="pos-topbar py-2 px-3 shadow-sm">
        <div class="container-fluid px-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-white rounded-2 p-1 d-flex align-items-center justify-content-center" style="width: 36px; height: 32px;">
                    <img src="{{ asset('images/honda-logo.png') }}" alt="Honda" class="img-fluid" style="max-height: 22px;">
                </div>
                <div>
                    <div class="fw-bold lh-1" style="font-size: 0.88rem;">FATEH JANG <span style="color: #FF4D4D;">HONDA</span> POS</div>
                    <small class="text-white-50" style="font-size: 0.66rem;">Spare Parts Counter Billing</small>
                </div>
            </div>

            <!-- Live Barcode / Part Search -->
            <div class="flex-grow-1 mx-lg-3 order-3 order-lg-2" style="max-width: 460px;">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-dark border-secondary text-white-50">
                        <i class="bi bi-upc-scan"></i>
                    </span>
                    <input
                        type="search"
                        id="posSearchInput"
                        class="form-control bg-dark text-white border-secondary"
                        placeholder="Scan barcode or search part # / name (Press / to focus, Enter to add)..."
                        autofocus
                    >
                    <button type="button" id="clearSearchBtn" class="btn btn-dark border-secondary text-white-50 d-none" title="Clear search" onclick="clearPosSearch()">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Right Actions -->
            <div class="d-flex align-items-center gap-2 order-2 order-lg-3">
                <span class="badge bg-secondary bg-opacity-25 text-white d-none d-sm-inline-block py-2 px-2">
                    <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                </span>
                @can('pos.sales')
                    <a href="{{ route('pos.sales') }}" class="btn btn-outline-light btn-sm rounded-2" style="font-size: 0.76rem;">
                        <i class="bi bi-receipt me-1"></i><span class="d-none d-sm-inline">POS Sales</span>
                    </a>
                @endcan
                @can('pos.udhar')
                    <a href="{{ route('pos.udhar.index') }}" class="btn btn-outline-light btn-sm rounded-2" style="font-size: 0.76rem;">
                        <i class="bi bi-wallet2 me-1"></i><span class="d-none d-sm-inline">POS Udhar</span>
                    </a>
                @endcan
                @can('dashboard.view')
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm rounded-2" style="font-size: 0.76rem;">
                        <i class="bi bi-grid me-1"></i><span class="d-none d-sm-inline">Dashboard</span>
                    </a>
                @endcan
            </div>
        </div>
    </header>

    <!-- Main POS Workspace -->
    <div class="container-fluid p-2 p-sm-3">
        <div class="row g-3">
            <!-- Left: All Parts Grid -->
            <div class="col-12 col-lg-8">
                <!-- Model & Category Filter Strip -->
                <div class="bg-white border rounded-3 p-2 p-sm-3 mb-3">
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

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-1 border-top">
                            <div class="d-flex flex-wrap gap-1" id="categoryFilterPills">
                                <button type="button" class="btn btn-xs btn-dark rounded-pill px-2 py-0 cat-pill active" data-category="all" style="font-size: 0.72rem;">All Categories</button>
                                @foreach ($categories as $cat)
                                    <button type="button" class="btn btn-xs btn-light border rounded-pill px-2 py-0 cat-pill" data-category="{{ $cat }}" style="font-size: 0.72rem;">{{ $cat }}</button>
                                @endforeach
                            </div>
                            <small class="text-muted fw-semibold" id="partsCountLabel">{{ $parts->count() }} parts</small>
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
                        >
                            <div
                                class="part-card"
                                data-card-part="{{ $part->id }}"
                                onclick="addToCart({{ $part->id }}, @js($part->name), @js($part->part_number), {{ (float) $part->unit_price }})"
                            >
                                <span class="part-cart-qty d-none" data-card-qty="{{ $part->id }}">0 in bill</span>
                                <div>
                                    <div class="d-flex align-items-center justify-content-between gap-1 mb-2">
                                        <span class="part-code text-truncate">{{ $part->part_number }}</span>
                                        @if ($part->bikeModel?->image_url)
                                            <img src="{{ $part->bikeModel->image_url }}" alt="" style="width: 24px; height: 18px; object-fit: contain; flex-shrink: 0;">
                                        @endif
                                    </div>
                                    <div class="fw-bold text-dark lh-sm mb-1" style="font-size: 0.82rem;">{{ $part->name }}</div>
                                    <div class="text-muted" style="font-size: 0.7rem;">
                                        {{ $part->bikeModel?->name ?? 'Universal' }}
                                        @if ($part->category)
                                            &bull; {{ $part->category }}
                                        @endif
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top">
                                    <div>
                                        <span class="fw-bold text-danger d-block" style="font-size: 0.84rem;">
                                            PKR {{ number_format((float) $part->unit_price, 0) }}
                                        </span>
                                        <small class="{{ $part->stock_qty < 0 ? 'text-danger fw-semibold' : ($part->stock_qty > 0 ? 'text-success' : 'text-muted') }} pos-stock-label" data-stock-part="{{ $part->id }}" style="font-size: 0.66rem;">
                                            Stock: {{ $part->stock_qty }}
                                        </small>
                                    </div>
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1" style="font-size: 0.68rem;">
                                        <i class="bi bi-plus-lg"></i> Add
                                    </span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="bg-white border rounded-3 p-4 text-center text-muted">
                                No active spare parts found. Add parts in Parts Catalog first.
                            </div>
                        </div>
                    @endforelse
                </div>

                <div id="noMatchMsg" class="bg-white border rounded-3 p-4 text-center text-muted mt-2 d-none">
                    <i class="bi bi-search fs-4 d-block mb-1"></i>
                    No parts match your search or filter.
                </div>
            </div>

            <!-- Right: Desktop Billing Cart -->
            <div class="col-lg-4 d-none d-lg-block">
                <div class="pos-cart-panel pos-cart-sticky p-3" id="desktopCartContainer">
                    <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-2">
                        <h2 class="h6 fw-bold mb-0 d-flex align-items-center gap-2">
                            <span><i class="bi bi-cart3 text-danger me-1"></i>Current Bill</span>
                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill d-none" id="cartQtyBadgeDesktop" style="font-size: 0.68rem;">0</span>
                        </h2>
                        <button type="button" class="btn btn-light btn-sm border rounded-2 py-0 px-2" onclick="clearCart()" style="font-size: 0.72rem;">
                            Clear
                        </button>
                    </div>

                    <div class="cart-items-list flex-grow-1 mb-3" id="cartItemsDesktop">
                        <div class="text-center text-muted py-5 small">
                            <i class="bi bi-basket fs-3 d-block mb-1"></i>
                            Tap any part to add to bill
                        </div>
                    </div>

                    <div class="border-top pt-2">
                        <!-- Customer Type: Walk-in vs Registered -->
                        <div class="row g-2 mb-2">
                            <div class="col-5">
                                <label for="customerTypeDesktop" class="form-label mb-1 text-muted fw-semibold" style="font-size: 0.68rem;">CUSTOMER TYPE</label>
                                <select id="customerTypeDesktop" class="form-select form-select-sm bg-light" onchange="syncCustomerType(this.value)">
                                    <option value="walkin" selected>Walk-in</option>
                                    <option value="registered">Registered</option>
                                </select>
                            </div>
                            <div class="col-7 d-none" id="registeredCustomerWrapDesktop">
                                <label for="customerIdDesktop" class="form-label mb-1 text-muted fw-semibold" style="font-size: 0.68rem;">SELECT CUSTOMER</label>
                                <select id="customerIdDesktop" class="form-select form-select-sm bg-light" onchange="syncCustomerId(this.value)">
                                    <option value="">Select Customer...</option>
                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->phone }})</option>
                                    @endforeach
                                </select>
                                <div id="customerUdharBadgeDesktop" class="mt-1 d-none" style="font-size: 0.7rem;"></div>
                            </div>
                            <div class="col-7" id="walkinNoteWrapDesktop">
                                <label for="walkinNameDesktop" class="form-label mb-1 text-muted fw-semibold" style="font-size: 0.68rem;">WALK-IN NAME (OPTIONAL)</label>
                                <input type="text" id="walkinNameDesktop" class="form-control form-control-sm bg-light" placeholder="Walk-in Customer" oninput="syncWalkinName(this.value)">
                            </div>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-7">
                                <label for="mechanicDesktop" class="form-label mb-1 text-muted fw-semibold" style="font-size: 0.68rem;">MECHANIC (OPTIONAL)</label>
                                <select id="mechanicDesktop" class="form-select form-select-sm bg-light" onchange="syncMechanic(this.value)">
                                    <option value="">Select Mechanic...</option>
                                    @foreach ($mechanics as $mechanic)
                                        <option value="{{ $mechanic->id }}">{{ $mechanic->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-5">
                                <label for="laborDesktop" class="form-label mb-1 text-muted fw-semibold" style="font-size: 0.68rem;">MAZDOORI (PKR)</label>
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
                                <input type="number" min="0" value="0" id="discountDesktop" class="form-control form-control-sm text-end bg-white" style="width: 95px;" oninput="syncDiscount(this.value)">
                            </div>
                            <div class="d-flex justify-content-between align-items-center small mb-1">
                                <span class="text-muted">Cash Received</span>
                                <input type="number" min="0" value="0" id="cashReceivedDesktop" class="form-control form-control-sm text-end bg-light" style="width: 95px;" readonly oninput="syncCashReceived(this.value)">
                            </div>
                            <div class="d-flex justify-content-between small d-none" id="changeReturnRowDesktop">
                                <span class="text-muted">Change Return</span>
                                <span class="fw-semibold text-success" id="changeReturnDesktop">PKR 0</span>
                            </div>
                            <div class="d-flex justify-content-between fw-bold fs-6 border-top pt-2 mt-1">
                                <span>Grand Total</span>
                                <span class="text-danger" id="grandTotalDesktop">PKR 0</span>
                            </div>
                        </div>
                        <button type="button" id="checkoutBtnDesktop" class="btn btn-honda w-100 fw-semibold rounded-3 py-2" onclick="checkoutPos()">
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
        <button type="button" class="btn btn-honda btn-sm rounded-3 px-3 fw-semibold" data-bs-toggle="offcanvas" data-bs-target="#mobileCartDrawer">
            <i class="bi bi-cart3 me-1"></i> View Bill
        </button>
    </div>

    <!-- Mobile Cart Offcanvas -->
    <div class="offcanvas offcanvas-bottom h-75 rounded-top-4" tabindex="-1" id="mobileCartDrawer">
        <div class="offcanvas-header border-bottom py-2">
            <h5 class="offcanvas-title h6 fw-bold"><i class="bi bi-cart3 text-danger me-1"></i>Current Bill</h5>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-light btn-sm border rounded-2 py-0 px-2" onclick="clearCart()" style="font-size: 0.72rem;">Clear</button>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
            </div>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between p-3">
            <div class="overflow-y-auto flex-grow-1 mb-3" id="cartItemsMobile">
                <div class="text-center text-muted py-4 small">Tap any part to add to bill</div>
            </div>

            <div class="border-top pt-2">
                <!-- Customer Type: Walk-in vs Registered -->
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
        const cart = {};
        const customerBalances = @json($customers->mapWithKeys(fn ($c) => [(string) $c->id => (float) ($c->pos_net_balance ?? 0)]));

        function formatPKR(val) {
            return 'PKR ' + Math.max(0, Math.round(val)).toLocaleString('en-PK');
        }

        function filterParts() {
            const input = document.getElementById('posSearchInput');
            const q = (input.value || '').trim().toLowerCase();
            document.getElementById('clearSearchBtn')?.classList.toggle('d-none', !q);
            const cols = document.querySelectorAll('.pos-part-col');
            let visible = 0;

            cols.forEach(col => {
                const matchModel = activeModel === 'all' || col.dataset.model === activeModel;
                const matchCat = activeCategory === 'all' || col.dataset.category === activeCategory;
                const matchQuery = !q || col.dataset.name.includes(q) || col.dataset.number.includes(q);

                const show = matchModel && matchCat && matchQuery;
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
            document.getElementById('registeredCustomerWrapDesktop').classList.toggle('d-none', !isReg);
            document.getElementById('registeredCustomerWrapMobile').classList.toggle('d-none', !isReg);
            document.getElementById('walkinNoteWrapDesktop').classList.toggle('d-none', isReg);
            document.getElementById('walkinNoteWrapMobile').classList.toggle('d-none', isReg);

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
                                <div class="fw-semibold text-dark text-truncate" style="font-size: 0.8rem;">${item.name}</div>
                                <div class="text-muted" style="font-size: 0.7rem;">${item.partNumber} &bull; ${formatPKR(item.price)}</div>
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                <button type="button" class="btn btn-light btn-sm border px-2 py-0" onclick="updateQty(${item.id}, -1)">-</button>
                                <span class="fw-bold px-1" style="min-width: 20px; text-align: center;">${item.qty}</span>
                                <button type="button" class="btn btn-light btn-sm border px-2 py-0" onclick="updateQty(${item.id}, 1)">+</button>
                            </div>
                            <div class="fw-bold text-end" style="min-width: 72px; font-size: 0.78rem;">
                                ${formatPKR(lineTotal)}
                            </div>
                        </div>
                    `;
                });
            }

            const fbrFee = (items.length > 0 || laborFee > 0) ? 1 : 0;
            const grandTotal = Math.max(0, subtotal + laborFee - discount + fbrFee);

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
                    confirmButtonColor: '#CC0000'
                });
                return;
            }

            if (customerType === 'registered' && !selectedCustomerId) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Customer Required',
                    text: 'Please select a registered customer.',
                    confirmButtonColor: '#CC0000'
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
                        confirmButtonColor: '#CC0000'
                    });
                    return;
                }

                if (data.updated_stocks) {
                    Object.entries(data.updated_stocks).forEach(([partId, newStock]) => {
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
                    confirmButtonColor: '#CC0000'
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
