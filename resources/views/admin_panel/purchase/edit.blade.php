@extends('admin_panel.layout.app')

@section('content')
    <style>
        /* ==================== POS / SALE STYLE COMPACT ERP THEME ==================== */
        :root {
            --pos-blue: #2563EB;
            --pos-blue-hover: #1D4ED8;
            --pos-blue-soft: #EFF6FF;
            --pos-green: #16A34A;
            --pos-green-soft: #F0FDF4;
            --pos-red: #DC2626;
            --pos-red-soft: #FEF2F2;
            --pos-orange: #F59E0B;
            --pos-orange-soft: #FFFBEB;
            --pos-text: #0F172A;
            --pos-muted: #64748B;
            --pos-border: #CBD5E1;
            --pos-border-strong: #94A3B8;
            --pos-bg: #F1F5F9;
            --pos-card: #FFFFFF;
            --pos-radius: 8px;
            --pos-radius-lg: 12px;
            --pos-shadow-sm: 0 1px 3px rgba(0,0,0,.05);
            --pos-shadow-md: 0 4px 14px rgba(15,23,42,.08);
            --pos-input-h: 38px;
        }

        body {
            background-color: var(--pos-bg) !important;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
            color: var(--pos-text) !important;
            -webkit-font-smoothing: antialiased;
        }

        .purchase-page {
            max-width: 1560px;
            margin: 0 auto;
        }

        /* ---------- CARDS & CONTAINERS ---------- */
        .sale-card {
            background: var(--pos-card);
            border: 1px solid var(--pos-border);
            border-radius: var(--pos-radius-lg);
            box-shadow: var(--pos-shadow-sm);
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .field-label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            color: var(--pos-muted);
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: .3px;
            line-height: 1.2;
        }

        /* ---------- TOP FORM CONTROLS ---------- */
        .purchase-page .form-control,
        .purchase-page .form-select {
            height: var(--pos-input-h);
            border: 1px solid var(--pos-border);
            border-radius: 6px;
            padding: 6px 10px;
            font-size: 13.5px;
            font-weight: 500;
            color: var(--pos-text);
            background-color: #ffffff;
            box-shadow: none;
            transition: border-color .12s ease, box-shadow .12s ease;
        }
        .purchase-page select.form-select,
        .purchase-page select.form-select-sm {
            padding-right: 30px !important;
            background-position: right 10px center !important;
        }
        .purchase-page .form-control::placeholder {
            color: #94A3B8;
            font-weight: 400;
        }
        .purchase-page .form-control:focus,
        .purchase-page .form-select:focus,
        .purchase-page .form-control:focus-visible {
            border: 2px solid var(--pos-blue) !important;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, .15) !important;
            outline: none !important;
            background-color: #ffffff !important;
        }
        .purchase-page .input-readonly,
        .purchase-page input[readonly] {
            background-color: #F8FAFC !important;
            color: #475569 !important;
            border-color: #E2E8F0 !important;
            cursor: default;
            font-weight: 600;
        }

        /* Select2 (Vendor) */
        #vendorInputWrapper .select2-container--default .select2-selection--single {
            height: var(--pos-input-h) !important;
            border: 1px solid var(--pos-border) !important;
            border-radius: 6px !important;
            background-color: #ffffff !important;
            padding: 0 !important;
        }
        #vendorInputWrapper .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 36px !important;
            padding-left: 10px !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            color: var(--pos-text) !important;
        }
        #vendorInputWrapper .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
            right: 6px !important;
        }
        #vendorInputWrapper .select2-container--default.select2-container--focus .select2-selection--single,
        #vendorInputWrapper .select2-container--default.select2-container--open .select2-selection--single {
            border: 2px solid var(--pos-blue) !important;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, .15) !important;
        }

        .customer-input-group {
            display: flex;
            flex-wrap: nowrap !important;
            align-items: center;
            width: 100%;
        }
        .customer-input-group #vendorInputWrapper {
            flex: 1 1 auto;
            min-width: 0;
        }
        .customer-input-group #btnOpenAddVendorModal,
        .customer-input-group #btnOpenVendorDetailsModal {
            height: var(--pos-input-h);
            border-radius: 0 !important;
            border-left: 0 !important;
            padding: 0 11px !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .customer-input-group #btnOpenVendorDetailsModal {
            border-radius: 0 6px 6px 0 !important;
        }

        /* ---------- WIDE POLISHED SELECT2 PRODUCT DROPDOWN ---------- */
        .select2-dropdown.purchase-product-dropdown {
            min-width: 460px !important;
            max-width: 600px !important;
            width: auto !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 10px !important;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.14), 0 2px 6px rgba(15, 23, 42, 0.06) !important;
            overflow: hidden !important;
            margin-top: 4px !important;
        }
        .select2-dropdown.purchase-product-dropdown .select2-search--dropdown {
            padding: 8px 10px !important;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .select2-dropdown.purchase-product-dropdown .select2-search__field {
            border: 1px solid #cbd5e1 !important;
            border-radius: 6px !important;
            padding: 6px 10px !important;
            font-size: 13px !important;
            outline: none !important;
        }
        .select2-dropdown.purchase-product-dropdown .select2-search__field:focus {
            border-color: #2563eb !important;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12) !important;
        }
        .select2-dropdown.purchase-product-dropdown .select2-results__options {
            max-height: 320px !important;
            overflow-x: hidden !important;
        }
        .select2-dropdown.purchase-product-dropdown .select2-results__option {
            padding: 8px 12px !important;
            border-bottom: 1px solid #f1f5f9;
            white-space: normal !important;
            word-break: break-word;
            color: #0f172a !important;
            transition: background-color .1s ease;
        }
        .select2-dropdown.purchase-product-dropdown .select2-results__option:last-child {
            border-bottom: none;
        }
        .select2-dropdown.purchase-product-dropdown .select2-results__option--highlighted[aria-selected],
        .select2-dropdown.purchase-product-dropdown .select2-results__option--highlighted {
            background-color: #EFF6FF !important;
            color: #0f172a !important;
        }
        .select2-dropdown.purchase-product-dropdown .select2-results__option[aria-selected="true"] {
            background-color: #dbeafe !important;
            color: #1e3a8a !important;
        }

        /* ---------- TABLE HEADER & WHT CELL POLISH ---------- */
        .sales-table thead th {
            background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
            color: #334155;
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        .wht-cell-wrap {
            display: flex;
            align-items: center;
            gap: 3px;
            height: 34px;
            width: 100%;
        }
        .wht-pct-group {
            display: flex;
            align-items: center;
            flex: 0 0 54px;
            height: 34px;
            border: 1px solid var(--pos-border);
            border-radius: 5px;
            background: #fff;
            overflow: hidden;
        }
        .wht-pct-group input.item-wht-percent {
            border: 0 !important;
            border-radius: 0 !important;
            height: 32px !important;
            min-height: 32px !important;
            padding: 2px 3px !important;
            font-size: 11px !important;
            box-shadow: none !important;
            width: 38px !important;
            text-align: center;
        }
        .wht-pct-group .wht-pct-sign {
            font-size: 10px;
            font-weight: 600;
            color: #64748b;
            background: #f8fafc;
            border-left: 1px solid #e2e8f0;
            padding: 0 4px;
            height: 100%;
            display: inline-flex;
            align-items: center;
        }
        .wht-cell-wrap input.item-wht-amt {
            flex: 1 1 auto;
            min-width: 0;
            height: 34px !important;
            padding: 2px 5px !important;
            font-size: 11.5px !important;
            border-radius: 5px;
        }

        /* ---------- PAGE HEADER ---------- */
        .sale-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 12px;
        }
        .sale-header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .sale-title-ic {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: var(--pos-blue-soft);
            color: var(--pos-blue);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
            border: 1px solid #BFDBFE;
        }
        .sale-title-main h5 {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -.3px;
            color: var(--pos-text);
            margin-bottom: 2px;
        }
        .sale-subtitle {
            font-size: 12.5px;
            color: var(--pos-muted);
        }

        .btn-icon-back {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--pos-border);
            background: #ffffff;
            color: var(--pos-muted);
            font-size: 14px;
            flex-shrink: 0;
            transition: all .15s ease;
            text-decoration: none;
        }
        .btn-icon-back:hover {
            background: #F1F5F9;
            color: var(--pos-text);
            border-color: var(--pos-border-strong);
        }

        /* ---------- STRICT EXCEL GRID TABLE (NO SPACE, NO GAP) ---------- */
        .items-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 22px;
            height: 22px;
            padding: 0 6px;
            border-radius: 11px;
            background: var(--pos-blue-soft);
            color: var(--pos-blue);
            font-size: 11.5px;
            font-weight: 800;
        }

        .pos-table-wrap {
            overflow-x: auto;
            border: 1px solid var(--pos-border);
            border-radius: 6px;
            background: #ffffff;
        }

        
        /* ==================== CLEAN EXCEL GRID & REMOVE NUMBER SPINNERS ==================== */
        input[type=number]::-webkit-outer-spin-button,
        input[type=number]::-webkit-inner-spin-button {
            -webkit-appearance: none !important;
            margin: 0 !important;
        }
        input[type=number] {
            -moz-appearance: textfield !important;
        }

        .sales-table {
            width: 100%;
            border-collapse: collapse !important;
            border-spacing: 0 !important;
            margin: 0 !important;
            font-size: 13px;
        }

        .sales-table thead th {
            background: #F8FAFC !important;
            color: #475569 !important;
            font-size: 11.5px !important;
            font-weight: 800 !important;
            text-transform: uppercase;
            letter-spacing: .4px;
            padding: 8px 6px !important;
            border-bottom: 1px solid var(--pos-border) !important;
            border-right: 1px solid var(--pos-border) !important;
            vertical-align: middle;
            white-space: nowrap;
        }
        .sales-table thead th:last-child {
            border-right: none !important;
        }

        .sales-table tbody td {
            padding: 0 !important;
            margin: 0 !important;
            border-bottom: 1px solid #E2E8F0 !important;
            border-right: 1px solid #E2E8F0 !important;
            vertical-align: middle;
            background: #ffffff;
            height: 34px !important;
        }
        .sales-table tbody td:last-child {
            border-right: none !important;
        }

        .sales-table tbody tr:hover td {
            background-color: #F8FAFC;
        }

        .row-index-cell {
            font-size: 11.5px;
            font-weight: 700;
            color: #64748B;
            text-align: center;
            background: #F8FAFC !important;
            width: 36px;
            user-select: none;
        }

        /* STRICT EXCEL GRID CELLS: 0 border radius, 0 margin */
        .sales-table tbody .form-control,
        .sales-table tbody .form-select {
            height: 34px !important;
            border: none !important;
            border-radius: 0 !important;
            padding: 2px 4px !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            background: transparent !important;
            box-shadow: none !important;
            color: #0F172A !important;
            width: 100% !important;
            margin: 0 !important;
        }

        .sales-table tbody .form-control:focus,
        .sales-table tbody .form-select:focus,
        .sales-table tbody .form-control:focus-visible {
            border: 2px solid var(--pos-blue) !important;
            background: #ffffff !important;
            box-shadow: inset 0 0 0 1px var(--pos-blue) !important;
            outline: none !important;
            z-index: 2;
            position: relative;
        }

        .sales-table tbody input[readonly],
        .sales-table tbody .input-readonly {
            background: #F8FAFC !important;
            color: #475569 !important;
            cursor: default !important;
            font-weight: 600 !important;
        }

        /* Product Description Cell */
        .sales-table thead th.col-product,
        .sales-table tbody .col-product,
        .sales-table tbody td:nth-child(2) {
            width: 260px !important;
            min-width: 260px !important;
            max-width: 260px !important;
            overflow: hidden !important;
        }
        .sales-table tbody td:nth-child(2) .select2-container {
            width: 100% !important;
            max-width: 256px !important;
        }
        .sales-table tbody td:nth-child(2) .select2-selection__rendered {
            max-width: 235px !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            white-space: nowrap !important;
            display: block !important;
        }

        .sales-table tbody .select2-container .select2-selection--single {
            height: 34px !important;
            border: none !important;
            border-radius: 0 !important;
            background: transparent !important;
            padding: 0 !important;
        }
        .sales-table tbody .select2-container--open .select2-selection--single,
        .sales-table tbody .select2-container--focus .select2-selection--single {
            border: 2px solid var(--pos-blue) !important;
            background: #ffffff !important;
            outline: none !important;
        }
        .sales-table tbody .select2-container .select2-selection__rendered {
            line-height: 34px !important;
            padding-left: 6px !important;
            padding-right: 20px !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            color: #0F172A !important;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .sales-table tbody .select2-container .select2-selection__arrow {
            height: 34px !important;
            right: 4px !important;
        }

        .unit-toggle-btn {
            height: 34px !important;
            width: 100% !important;
            border-radius: 0 !important;
            border: none !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 !important;
            margin: 0 !important;
        }
        .remove-row {
            height: 34px !important;
            width: 100% !important;
            border: none !important;
            border-radius: 0 !important;
            color: #DC2626 !important;
            background: transparent !important;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 !important;
            margin: 0 !important;
            cursor: pointer;
        }
        .remove-row:hover {
            background: #FEF2F2 !important;
            color: #991B1B !important;
        }

        /* ---------- SUMMARY CARD (IDENTICAL TO SALE SCREEN) ---------- */
        /* ---------- ORDER SUMMARY (COMPACT 2-3 ITEMS PER ROW GRID) ---------- */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-bottom: 8px;
        }
        @media (max-width: 1300px) {
            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 575px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }
        }
        .sm-card {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            padding: 5px 8px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 48px;
        }
        .sm-card.sm-card-danger {
            background: #FEF2F2;
            border-color: #FECACA;
        }
        .sm-card.sm-card-primary {
            background: #F1F5F9;
            border-color: #CBD5E1;
        }
        .sm-card.sm-card-success {
            background: #F0FDF4;
            border-color: #BBF7D0;
        }
        .sm-card.sm-card-wht {
            background: #EFF6FF;
            border-color: #BFDBFE;
        }
        .sm-card.sm-card-net {
            background: #EFF6FF !important;
            border: 1.5px solid #2563EB !important;
            box-shadow: 0 1px 3px rgba(37, 99, 235, 0.12);
        }
        .sm-label {
            font-size: 10.5px;
            font-weight: 700;
            color: #64748B;
            text-transform: uppercase;
            letter-spacing: 0.2px;
            line-height: 1.15;
            margin-bottom: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sm-val {
            font-size: 13.5px;
            font-weight: 800;
            color: #0F172A;
            font-variant-numeric: tabular-nums;
            line-height: 1.2;
        }
        .net-card {
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            border-radius: 6px;
            padding: 7px 12px;
        }
        .sb-label {
            font-size: 13px;
            letter-spacing: 0.3px;
        }
        .sb-val {
            font-size: 17px;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }
        .s-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 6px;
            padding: 4px 0;
            font-size: 12px;
            border-bottom: 1px solid #F1F5F9;
        }
        .s-label {
            color: #64748B;
            font-weight: 600;
        }
        .s-val {
            font-weight: 700;
            color: #0F172A;
            font-variant-numeric: tabular-nums;
        }
        .s-row.net {
            padding: 6px 10px;
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            border-radius: 6px;
            margin: 6px 0;
        }
        .net-label {
            font-size: 13px;
            font-weight: 800;
            color: #1E3A8A;
            text-transform: uppercase;
        }
        .net-val {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -.3px;
            color: #2563EB;
            font-variant-numeric: tabular-nums;
        }
        .paid-val {
            font-weight: 800;
            font-size: 13px;
            color: #16A34A;
            font-variant-numeric: tabular-nums;
        }
        .change-val {
            font-weight: 700;
            font-size: 13px;
            font-variant-numeric: tabular-nums;
        }
        .change-val.text-danger {
            color: var(--pos-red) !important;
        }
        .discount-input {
            width: 120px;
            flex-shrink: 0;
        }
        .discount-input input {
            height: 28px !important;
            font-size: 12px !important;
            font-weight: 700;
        }
        .discount-input .input-group-text {
            height: 28px !important;
            font-size: 11px !important;
            padding: 0 8px !important;
        }

        /* Modal Close Button Styling for Bootstrap 4 / 5 */
        .modal .close,
        .modal .btn-close {
            background: transparent !important;
            border: 0 !important;
            font-size: 1.5rem !important;
            font-weight: 700 !important;
            line-height: 1 !important;
            color: #475569 !important;
            opacity: 0.75 !important;
            padding: 2px 8px !important;
            cursor: pointer !important;
            text-shadow: none !important;
            box-shadow: none !important;
        }
        .modal .close:hover,
        .modal .btn-close:hover {
            color: #0F172A !important;
            opacity: 1 !important;
        }
    </style>

    <div class="container-fluid px-3 px-lg-4 pt-3 pb-4 purchase-page">
        <div id="alertBox" class="alert d-none" role="alert"></div>

        <form id="purchaseForm" action="{{ route('purchase.update', $purchase->id) }}" method="POST" autocomplete="off">
            @csrf
            @method('PUT')
            <input type="hidden" id="action" name="action" value="{{ $purchase->status_purchase === 'draft' ? 'save_only' : 'update' }}">

            {{-- ============================ PAGE HEADER ============================ --}}
            <div class="sale-header">
                <div class="sale-header-left">
                    <a href="{{ route('Purchase.home') }}" class="btn-icon-back" title="Back to Purchase List">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <div class="sale-title-ic">
                        <i class="fas fa-edit"></i>
                    </div>
                    <div class="sale-title-main">
                        <h5 class="header-text mb-0">Edit Purchase #{{ $purchase->invoice_no }}</h5>
                        <div class="sale-subtitle">Update purchase invoice, stock &amp; batches/IMEIs</div>
                    </div>
                </div>

                {{-- Header Right: Invoice No, FBR Inv #, Vendor Ref # & Date --}}
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    {{-- System Inv # --}}
                    <div class="d-flex align-items-center gap-2">
                        <label class="field-label mb-0 fw-bold text-secondary">Inv #:</label>
                        <input type="text" class="form-control text-center fw-bold input-readonly" name="invoice_no" value="{{ $purchase->invoice_no }}" readonly style="width: 140px; height: 38px;">
                    </div>

                    {{-- FBR Invoice # --}}
                    <div class="d-flex align-items-center gap-2">
                        <label class="field-label mb-0 fw-bold text-secondary">FBR Inv #:</label>
                        <input type="text" class="form-control text-center fw-bold" name="fbr_invoice_number" placeholder="FBR Invoice #" value="{{ $purchase->fbr_invoice_number }}" style="width: 160px; height: 38px;">
                    </div>

                    {{-- Vendor Ref # --}}
                    <div class="d-flex align-items-center gap-2">
                        <label class="field-label mb-0 fw-bold text-secondary">Vendor Ref #:</label>
                        <input type="text" class="form-control text-center fw-bold" name="purchase_order_no" placeholder="Vendor Ref #" value="{{ $purchase->purchase_order_no }}" style="width: 140px; height: 38px;">
                    </div>

                    {{-- Date --}}
                    <div class="d-flex align-items-center gap-2">
                        <label class="field-label mb-0 fw-bold text-secondary">Date:</label>
                        <input type="date" name="purchase_date" class="form-control text-center fw-bold" value="{{ $purchase->purchase_date ? \Carbon\Carbon::parse($purchase->purchase_date)->format('Y-m-d') : date('Y-m-d') }}" style="width: 150px; height: 38px;">
                    </div>
                </div>
            </div>

            {{-- ============================ VENDOR INFORMATION (COMPACT SINGLE ROW) ============================ --}}
            <div class="sale-card mb-2 p-2 px-3">
                <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
                    {{-- Vendor Select Group --}}
                    <div class="d-flex align-items-center gap-2" style="max-width: 440px; flex: 1 1 300px;">
                        <label class="field-label mb-0 text-nowrap fw-bold">Vendor <span class="text-danger">*</span>:</label>
                        <div class="input-group input-group-sm customer-input-group flex-nowrap" style="min-width: 0; flex: 1;">
                            <div id="vendorInputWrapper" style="min-width: 0; flex: 1;">
                                <select class="form-select select2" id="vendorSelect" name="vendor_id" style="width:100%">
                                    <option value="" disabled>Select Vendor...</option>
                                    @foreach ($Vendor as $v)
                                        <option value="{{ $v->id }}" 
                                                data-phone="{{ $v->phone }}" 
                                                data-address="{{ $v->address }}"
                                                data-email="{{ $v->email ?? '' }}"
                                                data-ntn="{{ $v->ntn_number ?? '' }}"
                                                data-strn="{{ $v->strn_number ?? '' }}"
                                                data-cnic="{{ $v->cnic ?? '' }}"
                                                {{ $purchase->vendor_id == $v->id ? 'selected' : '' }}>
                                            {{ $v->name }} {{ $v->phone ? '(' . $v->phone . ')' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="button" id="btnOpenAddVendorModal"
                                    class="btn btn-outline-primary"
                                    data-bs-toggle="modal" data-bs-target="#addVendorModal"
                                    data-toggle="modal" data-target="#addVendorModal"
                                    title="Quick Add Vendor">
                                <i class="fas fa-plus"></i>
                            </button>
                            <button type="button" id="btnOpenVendorDetailsModal"
                                    class="btn btn-outline-info"
                                    data-bs-toggle="modal" data-bs-target="#vendorDetailsModal"
                                    data-toggle="modal" data-target="#vendorDetailsModal"
                                    title="View Vendor Details">
                                <i class="fas fa-info-circle"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Branch Select (Super Admin Only) --}}
                    @if(auth()->user()->isSuperAdmin())
                    <div class="d-flex align-items-center gap-2">
                        <label class="field-label mb-0 text-nowrap fw-bold"><i class="fas fa-code-branch text-danger me-1"></i>Branch: <span class="text-danger">*</span></label>
                        <select class="form-select form-select-sm fw-bold border-danger shadow-sm" name="branch_id" id="branchSelect" required style="min-width: 190px;">
                            <option value="">-- Select Branch --</option>
                            @foreach ($allBranches ?? [] as $branch)
                                <option value="{{ $branch->id }}" {{ $branch->id == $purchase->branch_id ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @else
                        <input type="hidden" name="branch_id" value="{{ $purchase->branch_id }}">
                    @endif

                    {{-- Warehouse Select --}}
                    @php
                        $user = auth()->user();
                        $canSelectWarehouse = $user && (
                            (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) ||
                            (method_exists($user, 'hasRole') && ($user->hasRole('Super Admin') || $user->hasRole('admin') || $user->hasRole('superadmin'))) ||
                            $user->can('warehouse.view')
                        );
                        $userWarehouseId = $user ? ($user->warehouse_id ?? 1) : 1;
                    @endphp
                    @if($canSelectWarehouse)
                    <div class="d-flex align-items-center gap-2">
                        <label class="field-label mb-0 text-nowrap fw-bold"><i class="fas fa-warehouse text-primary me-1"></i>Warehouse:</label>
                        <select class="form-select form-select-sm fw-bold border-primary shadow-sm" name="warehouse_id" id="warehouseSelect" style="min-width: 175px;">
                            @foreach ($Warehouse as $w)
                                <option value="{{ $w->id }}" {{ $w->id == $purchase->warehouse_id ? 'selected' : '' }}>
                                    {{ $w->warehouse_name ?? $w->name ?? ('Warehouse ' . $w->id) }}
                                </option>
                            @endforeach
                        </select>
                        <input type="hidden" name="header_warehouse_id" id="headerWarehouseId" value="{{ $purchase->warehouse_id }}">
                    </div>
                    @else
                        <input type="hidden" name="warehouse_id" id="warehouseSelect" value="{{ $purchase->warehouse_id ?? $userWarehouseId }}">
                        <input type="hidden" name="header_warehouse_id" id="headerWarehouseId" value="{{ $purchase->warehouse_id ?? $userWarehouseId }}">
                    @endif

                    {{-- Previous Balance --}}
                    <div class="d-flex align-items-center gap-2 px-3 py-1 bg-light border rounded-2 ms-auto">
                        <span class="field-label mb-0 text-muted" style="font-size:11px;">Prev Balance:</span>
                        <span class="fw-bold text-danger fs-6" id="vbPrevBal">0.00</span>
                    </div>
                </div>
            </div>

            {{-- ============================ ITEMS SECTION (EXCEL GRID) ============================ --}}
            <div class="sale-card mb-2 p-2">
                <div class="d-flex justify-content-between align-items-center mb-1 px-1">
                    <div class="d-flex align-items-center gap-2">
                        <span class="items-count" id="itemsRowCount" title="Total Items">{{ $purchase->items->count() }}</span>
                    </div>
                    <div>
                        <button type="button" class="btn btn-outline-success btn-sm py-0 px-2 fw-bold" data-bs-toggle="modal" data-bs-target="#quickAddProductModal" data-toggle="modal" data-target="#quickAddProductModal" title="Quick Add Product">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>

                <div class="pos-table-wrap">
                    <table class="sales-table" id="purchaseTable">
                        <thead>
                            <tr>
                                <th style="width: 28px;" class="text-center">#</th>
                                <th class="col-product text-center" style="width: 260px; min-width: 260px; max-width: 260px;">Item</th>
                                <th style="width: 65px;" class="text-center" title="Unit / Carton">Carton</th>
                                <th style="width: 65px;" class="text-center">Qty</th>
                                <th style="width: 92px;" class="text-center" title="Net Weight (Pieces × Piece Weight)">Net<br>Weight</th>
                                <th style="width: 95px;" class="text-center" title="Retail Value Exc. All Taxes">Retail<br>Value</th>
                                <th style="width: 95px;" class="text-center" title="Trade Value Exc. All Taxes">Trade<br>Value</th>
                                <th style="width: 70px;" class="text-center" title="Trade Discount Rate (%)">Disc -<br>Trader</th>
                                <th style="width: 90px;" class="text-center" title="Discount Value Amount">Discount<br>Value</th>
                                <th style="width: 95px;" class="text-center" title="Value After Discount">Value After<br>Discount</th>
                                @if($purchaseGstEnabled ?? true)
                                    <th style="width: 65px;" class="col-purchase-gst text-center" title="Sales Tax Rate (%)">Sales Tax<br>(%)</th>
                                    <th style="width: 100px;" class="col-purchase-gst text-center" title="Sales Tax on Retail Value">Sales Tax on<br>Retail Value</th>
                                    <th style="width: 105px;" class="col-purchase-gst text-center" title="Sales Tax on Disct. Trade">Sales Tax on<br>Disct. Trade</th>
                                @endif
                                <th style="width: 72px; min-width: 70px;" class="text-center" title="Withholding Tax 0.1% per product">WHT<br>(0.1%)</th>
                                <th style="width: 100px;" class="text-center">Total</th>
                                <th style="width: 28px;" class="text-center"><i class="fas fa-times text-danger"></i></th>
                            </tr>
                        </thead>
                        <tbody id="purchaseTableBody">
                            @foreach ($purchase->items as $item)
                                @php
                                    $sizeMode = $item->size_mode ?? 'by_pieces';
                                    $ppb = (float) ($item->pieces_per_box > 0 ? $item->pieces_per_box : 1);
                                    $displayQty = (float) $item->qty;
                                    $uVal = strtolower($item->unit ?? 'pcs');
                                    $isCtn = in_array($uVal, ['carton', 'ctn', 'box', 'bandal', 'bundal', 'bndl']) || in_array($sizeMode, ['by_cartons', 'by_bandal']);
                                    if ($isCtn && ($item->loose_qty > 0 || $item->boxes_qty > 0)) {
                                        $b = (int) $item->boxes_qty;
                                        $l = (int) $item->loose_qty;
                                        $displayQty = $l > 0 ? ($b . '.' . $l) : $b;
                                    }

                                    $baseProductName = $item->product->item_name ?? 'Product';
                                    $variantNameDisplay = $baseProductName;
                                    $rawVariantData = $item->color ?? '';
                                    $unitName = !empty($item->unit) ? $item->unit : ($item->product->unit->name ?? 'Pcs');

                                    $pieceSize = '';
                                    $weightPerPieceItem = (float)($item->product->weight_per_piece ?? 0);
                                    $vNameTmp = '';
                                    $snapSizeTmp = '';
                                    $snapWppTmp = 0.0;
                                    if (!empty($item->color)) {
                                        $decodedColor = base64_decode($item->color, true);
                                        $vData = ($decodedColor !== false) ? json_decode($decodedColor, true) : null;
                                        if (!$vData) $vData = json_decode($item->color, true);
                                        if (is_array($vData)) {
                                            $vNameTmp = trim($vData['name'] ?? ($vData['variant_name'] ?? ''));
                                            if ($vNameTmp !== '') {
                                                $variantNameDisplay = (stripos($vNameTmp, $baseProductName) !== false) ? $vNameTmp : ($baseProductName . ' — ' . $vNameTmp);
                                            }
                                            $vSizeTmp = trim((string)($vData['size'] ?? ''));
                                            if ($vSizeTmp !== '' && $vSizeTmp !== '-') {
                                                $snapSizeTmp = $vSizeTmp;
                                            }
                                            if (!empty($vData['weight_per_piece']) && (float)$vData['weight_per_piece'] > 0) {
                                                $snapWppTmp = (float)$vData['weight_per_piece'];
                                            }
                                        }
                                    }
                                    $liveSizeTmp = '';
                                    $liveVarWppTmp = 0.0;
                                    if (!empty($item->product->color)) {
                                        $prodVariants = json_decode($item->product->color, true);
                                        if (is_array($prodVariants)) {
                                            $baseVar = null;
                                            if ($vNameTmp !== '') {
                                                foreach ($prodVariants as $pv) {
                                                    if (is_array($pv) && strcasecmp(trim((string)($pv['name'] ?? '')), $vNameTmp) === 0) {
                                                        $baseVar = $pv;
                                                        break;
                                                    }
                                                }
                                            }
                                            if (!$baseVar) {
                                                $baseVar = collect($prodVariants)->firstWhere('is_base_variant', 1) ?? ($prodVariants[0] ?? null);
                                            }
                                            if (is_array($baseVar)) {
                                                $bvSize = trim((string)($baseVar['size'] ?? ''));
                                                if ($bvSize !== '' && $bvSize !== '-') {
                                                    $liveSizeTmp = $bvSize;
                                                }
                                                if (!empty($baseVar['weight_per_piece']) && (float)$baseVar['weight_per_piece'] > 0) {
                                                    $liveVarWppTmp = (float)$baseVar['weight_per_piece'];
                                                }
                                            }
                                        }
                                    }
                                    $pieceSize = $liveSizeTmp !== '' ? $liveSizeTmp : $snapSizeTmp;
                                    if ($liveVarWppTmp > 0) {
                                        $weightPerPieceItem = $liveVarWppTmp;
                                    } elseif ($weightPerPieceItem <= 0 && $snapWppTmp > 0) {
                                        $weightPerPieceItem = $snapWppTmp;
                                    }
                                    if ($pieceSize === '' && preg_match('/(\d+(?:\.\d+)?)\s*(kilograms|kilogram|kgs|kg|grams|gram|grms|grm|gms|gm|milligrams|milligram|mg)(?=x\d|[^a-z]|$)/i', $variantNameDisplay . ' ' . $baseProductName, $mWt)) {
                                        $pieceSize = $mWt[1] . strtolower($mWt[2]);
                                    }
                                    if ($pieceSize === '' && $weightPerPieceItem > 0) {
                                        $pieceSize = rtrim(rtrim(number_format($weightPerPieceItem, 3, '.', ''), '0'), '.') . 'gm';
                                    }

                                    $optionVal = $item->product_id;
                                    if (!empty($rawVariantData)) {
                                        $encodedVar = (base64_decode($rawVariantData, true) !== false) ? $rawVariantData : base64_encode($rawVariantData);
                                        $optionVal = $item->product_id . '|variant|' . $encodedVar;
                                    }

                                    $tValItem = (float)($item->trade_value ?: ($item->price * $displayQty));
                                    $rValItem = (float)($item->retail_value ?: (($item->retail_price ?: ($item->product->retail_price ?: $item->price)) * $displayQty));
                                    $curTradePrice = (float)$item->price;
                                    $fallbackRetPiece = (float)($item->product->retail_price ?: ($item->product->sale_price_per_piece ?: 0));
                                    $curRetPrice = (float)($item->retail_price > 0
                                        ? $item->retail_price
                                        : ($isCtn ? ($item->product->retail_price_per_box ?: ($fallbackRetPiece * $ppb)) : $fallbackRetPiece));
                                    $pPricePiece = $isCtn && $ppb > 0 ? round($curTradePrice / $ppb, 4) : $curTradePrice;
                                    $pPriceBox = $isCtn ? $curTradePrice : round($curTradePrice * $ppb, 4);
                                    $rPricePiece = $isCtn && $ppb > 0 ? round($curRetPrice / $ppb, 4) : $curRetPrice;
                                    $rPriceBox = $isCtn ? $curRetPrice : round($curRetPrice * $ppb, 4);
                                    $unitBtnClass = $isCtn ? 'btn-outline-success' : (in_array($uVal, ['kg', 'gm', 'g']) ? 'btn-outline-primary' : 'btn-outline-info');
                                    $dPct = $tValItem > 0 ? ($item->item_discount / $tValItem) * 100 : 0;
                                    $isThirdItem = (bool)($item->is_third_schedule ?? ($item->product->is_third_schedule ?? false));
                                @endphp
                                <tr data-sizemode="{{ $sizeMode }}"
                                    data-pieces_per_m2="{{ $item->pieces_per_m2 }}"
                                    data-pieces_per_box="{{ $ppb }}"
                                    data-piece_size="{{ $pieceSize }}"
                                    data-weight_per_piece="{{ $weightPerPieceItem }}"
                                    data-p_price_piece="{{ $pPricePiece }}"
                                    data-p_price_box="{{ $pPriceBox }}"
                                    data-r_price_piece="{{ $rPricePiece }}"
                                    data-r_price_box="{{ $rPriceBox }}">
                                    <td class="row-index-cell text-center">{{ $loop->iteration }}</td>
                                    <td>
                                        <select class="form-select product-select2" name="product_id[]">
                                            <option value="{{ $optionVal }}" selected>
                                                {{ $variantNameDisplay }} ({{ $item->product->item_code ?? 'SKU' }})
                                            </option>
                                        </select>
                                        {{-- Hidden Snapshots & Prices --}}
                                        <input type="hidden" name="warehouse_id[]" class="row-warehouse-select" value="{{ $item->warehouse_id ?: ($purchase->warehouse_id ?? $userWarehouseId) }}">
                                        <input type="hidden" name="unit[]" class="unit-input-val" value="{{ $unitName }}">
                                        <input type="hidden" name="price[]" class="price trade-price-input" value="{{ $curTradePrice }}">
                                        <input type="hidden" name="retail_price[]" class="retail-price-input" value="{{ $curRetPrice }}">
                                        <input type="hidden" name="size_mode[]" class="hidden-size-mode" value="{{ $sizeMode }}">
                                        <input type="hidden" name="pieces_per_box[]" class="hidden-pieces-per-box" value="{{ $ppb }}">
                                        <input type="hidden" name="pieces_per_m2[]" class="hidden-pieces-per-m2" value="{{ $item->pieces_per_m2 }}">
                                        <input type="hidden" name="price_per_carton[]" class="hidden-price-per-carton" value="{{ $item->price_per_carton ?? 0 }}">
                                        <input type="hidden" name="boxes_qty[]" class="hidden-boxes-qty" value="{{ $item->boxes_qty ?? 0 }}">
                                        <input type="hidden" name="loose_qty[]" class="hidden-loose-qty" value="{{ $item->loose_qty ?? 0 }}">
                                        <input type="hidden" name="length[]" class="hidden-length" value="{{ $item->length }}">
                                        <input type="hidden" name="width[]" class="hidden-width" value="{{ $item->width }}">
                                        <input type="hidden" name="color[]" class="hidden-variant-data" value="{{ $rawVariantData }}">
                                        <input type="hidden" class="product-id-hidden" value="{{ $item->product_id }}">
                                        <input type="hidden" class="batch-id-hidden" name="batch_id[]" value="{{ $item->batch_id ?? '' }}">
                                        <input type="hidden" class="batch-no-hidden" name="batch_no[]" value="{{ $item->batch_no ?? '' }}">
                                        <input type="hidden" class="mfg-date-hidden" name="mfg_date[]" value="{{ $item->mfg_date ?? '' }}">
                                        <input type="hidden" class="exp-date-hidden" name="exp_date[]" value="{{ $item->exp_date ?? '' }}">
                                        <input type="hidden" class="serials-hidden" name="serials[]" value="{{ isset($item->serials) ? (is_array($item->serials) ? json_encode($item->serials) : $item->serials) : '' }}">
                                        <input type="hidden" class="tracking-type-hidden" name="tracking_type[]" value="{{ $item->product->tracking_type ?? 'simple' }}">
                                        <input type="hidden" class="hidden-tax-type-id" name="item_tax_type_id[]" value="{{ $item->tax_type_id ?? '' }}">
                                        <input type="hidden" class="hidden-is-third-schedule" name="is_third_schedule[]" value="{{ $isThirdItem ? '1' : '0' }}">
                                        <input type="hidden" class="hidden-piece-size" value="{{ $pieceSize }}">
                                        <div class="row-tracking-badges d-flex flex-wrap align-items-center gap-1 px-1 py-0">
                                            @php
                                                $curRowTax = $item->taxType ?? ($item->product->taxType ?? null);
                                                $bClass = $isThirdItem ? 'bg-warning-subtle text-warning-emphasis border-warning-subtle' : 'bg-info-subtle text-info border-info-subtle';
                                                $bTxt = $curRowTax ? '[' . $curRowTax->code . '] ' . \Illuminate\Support\Str::limit($curRowTax->title, 14) : ($isThirdItem ? '3rd Sched' : 'Standard');
                                            @endphp
                                            <span class="badge border row-tax-badge me-1 {{ $bClass }}" style="cursor:pointer; font-size:0.68rem;" title="Click to change Tax Schedule">
                                                <i class="fas fa-file-invoice-dollar me-1"></i><span class="tax-badge-text">{{ $bTxt }}</span>
                                            </span>
                                            @if(!empty($item->batch_no))
                                                <span class="badge bg-info text-dark tracking-badge" style="cursor:pointer; font-size:0.7rem;"><i class="fas fa-layer-group me-1"></i>Batch: {{ $item->batch_no }}</span>
                                            @endif
                                            @if(!empty($item->serials) && count((array)$item->serials) > 0)
                                                <span class="badge bg-secondary text-light tracking-badge" style="cursor:pointer; font-size:0.7rem;" title="{{ implode(', ', (array)$item->serials) }}"><i class="fas fa-barcode me-1"></i>{{ count((array)$item->serials) }} IMEI(s)</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center align-middle">
                                        <button type="button" class="btn btn-sm {{ $unitBtnClass }} fw-bold unit-toggle-btn w-100" data-unit="{{ $unitName }}" style="height:30px; border:none; border-radius:0; font-size:11px;" title="Click to toggle (Carton / Pcs)">{{ $unitName }}</button>
                                    </td>
                                    <td>
                                        <input type="number" step="any" min="0.0001" name="qty[]" class="form-control text-center main-qty-input fw-bold" value="{{ $displayQty }}" placeholder="Qty">
                                    </td>
                                    <td class="text-center align-middle total-size-cell">
                                        <div class="fw-bold text-primary total-size-display font-monospace" style="font-size: 12px; line-height: 1.15;">—</div>
                                        <div class="text-muted total-size-sub" style="font-size: 9.5px; line-height: 1.1;"></div>
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" class="form-control text-end item-retail-value fw-semibold" name="retail_value[]" value="{{ number_format($rValItem, 2, '.', '') }}" title="Retail Value Exc. All Taxes">
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" class="form-control text-end item-trade-value fw-semibold" name="trade_value[]" value="{{ number_format($tValItem, 2, '.', '') }}" title="Trade Value Exc. All Taxes">
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" min="0" max="100" name="item_discount_percent[]" class="form-control text-end item-disc-percent" value="{{ round($dPct, 2) }}" title="Disc - Trader (%)">
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-1">
                                            <input type="number" step="0.01" name="item_discount[]" class="form-control text-end item-disc-amt" value="{{ number_format($item->item_discount, 2, '.', '') }}" title="Discount Value">
                                            <button type="button" class="btn btn-outline-primary btn-xs p-1 btn-open-item-split" title="Split Discount (Owner / Customer / Expiry / Return)" style="font-size: 11px; line-height: 1; min-width: 26px;">
                                                <i class="fas fa-sliders-h"></i>
                                            </button>
                                        </div>
                                        <div class="item-split-badge-container mt-1">
                                            @php
                                                $hasSplit = ($item->our_disc_percent > 0 || $item->customer_disc_percent > 0 || !empty($item->custom_disc_breakdown));
                                            @endphp
                                            @if($hasSplit)
                                                <div class="d-flex align-items-center gap-1" style="cursor: pointer;" title="Click to view/edit split">
                                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 9px; line-height: 1.2; padding: 2px 4px; white-space: normal;">
                                                        @php
                                                            $parts = [];
                                                            if ($item->our_disc_percent > 0) $parts[] = 'Own: ' . (float)$item->our_disc_percent . '%';
                                                            if ($item->customer_disc_percent > 0) $parts[] = 'Cust: ' . (float)$item->customer_disc_percent . '%';
                                                            if (!empty($item->custom_disc_breakdown) && is_array($item->custom_disc_breakdown)) {
                                                                foreach ($item->custom_disc_breakdown as $ch) {
                                                                    if (!empty($ch['percent'])) $parts[] = ($ch['head'] ?? 'Other') . ': ' . (float)$ch['percent'] . '%';
                                                                }
                                                            }
                                                        @endphp
                                                        {{ implode(' | ', $parts) }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                        <input type="hidden" name="item_our_disc_percent[]" class="item-our-disc-percent" value="{{ (float)($item->our_disc_percent ?? 0) }}">
                                        <input type="hidden" name="item_our_disc_amount[]" class="item-our-disc-amount" value="{{ (float)($item->our_disc_amount ?? 0) }}">
                                        <input type="hidden" name="item_customer_disc_percent[]" class="item-customer-disc-percent" value="{{ (float)($item->customer_disc_percent ?? 0) }}">
                                        <input type="hidden" name="item_customer_disc_amount[]" class="item-customer-disc-amount" value="{{ (float)($item->customer_disc_amount ?? 0) }}">
                                        <input type="hidden" name="item_custom_disc_breakdown[]" class="item-custom-disc-breakdown" value="{{ json_encode($item->custom_disc_breakdown ?? []) }}">
                                        <input type="hidden" name="item_our_disc_breakdown[]" class="item-our-disc-breakdown" value="{{ json_encode($item->our_disc_breakdown ?? []) }}">
                                        <input type="hidden" name="item_our_disc_notes[]" class="item-our-disc-notes" value="{{ $item->our_disc_notes ?? '' }}">
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" class="form-control text-end input-readonly item-val-after-disc fw-bold text-dark" name="value_after_discount[]" value="{{ number_format($item->value_after_discount ?? max(0, $tValItem - $item->item_discount), 2, '.', '') }}" readonly tabindex="-1" title="Value After Discount">
                                    </td>
                                    @if($purchaseGstEnabled ?? true)
                                    <td class="col-purchase-gst">
                                        <input type="number" step="0.01" min="0" max="100" name="gst_percent[]" class="form-control text-center item-gst-percent fw-semibold" value="{{ (float)($item->gst_percent ?? ($defaultGstPercent ?? 18)) }}" placeholder="18" title="Sales Tax (%)">
                                        <input type="hidden" name="gst_amount[]" class="item-gst-amt" value="{{ number_format($item->gst_amount ?? 0, 2, '.', '') }}">
                                        <input type="hidden" name="exclusive_gst_amount[]" class="item-excl-gst-amt" value="{{ number_format($item->exclusive_gst_amount ?? 0, 2, '.', '') }}">
                                    </td>
                                    <td class="col-purchase-gst">
                                        <input type="number" step="0.01" class="form-control text-end input-readonly item-st-retail text-success fw-semibold" name="sales_tax_on_retail[]" value="{{ number_format($item->sales_tax_on_retail ?? 0, 2, '.', '') }}" readonly tabindex="-1" title="Sales Tax on Retail Value">
                                    </td>
                                    <td class="col-purchase-gst">
                                        <input type="number" step="0.01" class="form-control text-end input-readonly item-st-trade text-info fw-semibold" name="sales_tax_on_trade[]" value="{{ number_format($item->sales_tax_on_trade ?? 0, 2, '.', '') }}" readonly tabindex="-1" title="Sales Tax on Disct. Trade">
                                    </td>
                                    @else
                                    <input type="hidden" name="sales_tax_on_retail[]" class="item-st-retail" value="0.00">
                                    <input type="hidden" name="gst_percent[]" class="item-gst-percent" value="0">
                                    <input type="hidden" name="gst_amount[]" class="item-gst-amt" value="0.00">
                                    <input type="hidden" name="exclusive_gst_amount[]" class="item-excl-gst-amt" value="0.00">
                                    <input type="hidden" name="sales_tax_on_trade[]" class="item-st-trade" value="0.00">
                                    @endif
                                    @php
                                        $itemWhtPct = $item->wht_percent !== null ? (float)$item->wht_percent : (float)($purchase->wht_percent ?? 0.10);
                                        $itemWhtAmt = ($item->wht_amount !== null && (float)$item->wht_amount > 0)
                                            ? (float)$item->wht_amount
                                            : round(((float)$item->line_total) * ($itemWhtPct / 100), 2);
                                    @endphp
                                    <td>
                                        <div class="wht-cell-wrap justify-content-center">
                                            <div class="wht-pct-group w-100 justify-content-center border-0">
                                                <input type="number" step="0.01" min="0" max="100" name="item_wht_percent[]" class="form-control item-wht-percent fw-semibold text-center" value="{{ number_format($itemWhtPct, 2, '.', '') }}" title="WHT Rate (%)">
                                                <span class="wht-pct-sign pe-1">%</span>
                                            </div>
                                            <input type="hidden" class="item-wht-amt" name="item_wht_amount[]" value="{{ number_format($itemWhtAmt, 2, '.', '') }}">
                                        </div>
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" class="form-control text-end input-readonly row-total fw-bold text-primary" name="line_total[]" value="{{ number_format($item->line_total, 2, '.', '') }}" readonly tabindex="-1" title="Total">
                                    </td>
                                    <td class="text-center align-middle">
                                        <button type="button" class="remove-row" title="Remove Item"><i class="fas fa-times"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot style="border-top: 2px solid #64748B;">
                            <tr style="background: #F8FAFC;">
                                <td class="text-center fw-bold text-muted py-2" style="font-size: 11px;">TOTAL</td>
                                <td class="text-center fw-bold text-secondary py-2" style="font-size: 11px;"><span id="footItemCount">0</span> Items</td>
                                <td class="text-center text-muted py-2" style="font-size: 11px;">—</td>
                                <td class="text-center fw-bold text-dark py-2 font-monospace" style="font-size: 12.5px;" id="footQtyTotal">0</td>
                                <td class="text-center fw-bold text-primary py-2 font-monospace" style="font-size: 12px;" id="footSizeTotal">—</td>
                                <td class="text-end fw-bold text-dark py-2 pe-1 font-monospace" style="font-size: 12.5px;" id="tRetailValue">0.00</td>
                                <td class="text-end fw-bold text-dark py-2 pe-1 font-monospace" style="font-size: 12.5px;" id="tTradeValue">0.00</td>
                                <td class="text-center text-muted py-2" style="font-size: 11px;">—</td>
                                <td class="text-end fw-bold text-danger py-2 pe-1 font-monospace" style="font-size: 12.5px;" id="tLineDisc">0.00</td>
                                <td class="text-end fw-bold text-primary py-2 pe-1 font-monospace" style="font-size: 12.5px;" id="tValueAfterDisc">0.00</td>
                                @if($purchaseGstEnabled ?? true)
                                    <td class="text-center py-2" style="font-size: 10px;">
                                        <span class="badge bg-success-subtle text-success border border-success px-1" title="Total GST Amount">GST: <span id="tGstAmount">0.00</span></span>
                                    </td>
                                    <td class="text-end fw-bold text-success py-2 pe-1 font-monospace" style="font-size: 12.5px;" id="tStRetail">0.00</td>
                                    <td class="text-end fw-bold text-info py-2 pe-1 font-monospace" style="font-size: 12.5px;" id="tStTrade">0.00</td>
                                @endif
                                <td class="text-end fw-bold text-warning-emphasis py-2 pe-1 font-monospace" style="font-size: 12.5px;" id="tWhtAmount">0.00</td>
                                <td class="text-end fw-bold text-dark py-2 pe-1 font-monospace fs-6" style="background: #EFF6FF; border-left: 2px solid #2563EB !important; border-right: 2px solid #2563EB !important;" id="totalAmount">0.00</td>
                                <td style="background: #F8FAFC;"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- Invoice Level Adjustments (Order Discount, Freight, WHT & Total Net Amount) --}}
                <div class="p-2 p-md-3 bg-light border rounded mt-2">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-3 col-6">
                            <div class="p-2 bg-white border rounded">
                                <span class="d-block text-secondary fw-bold text-uppercase" style="font-size: 10px;">Order Discount</span>
                                <div class="input-group input-group-sm mt-1">
                                    <input type="number" step="0.01" class="form-control text-end fw-bold" id="billDiscount" name="discount" value="{{ (float)$purchase->discount }}" placeholder="0">
                                    <span class="input-group-text bg-light small fw-bold">Rs</span>
                                </div>
                                <input type="hidden" id="discountInput" name="discount_amt" value="{{ (float)$purchase->discount }}">
                                <input type="hidden" id="billDiscountPct" name="discount_percent" value="0">
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="p-2 bg-white border rounded">
                                <span class="d-block text-secondary fw-bold text-uppercase" style="font-size: 10px;">Freight / Shipping</span>
                                <div class="input-group input-group-sm mt-1">
                                    <input type="number" step="0.01" class="form-control text-end fw-bold" id="extraCost" name="extra_cost" value="{{ (float)$purchase->extra_cost }}" placeholder="0">
                                    <span class="input-group-text bg-light small fw-bold">Rs</span>
                                </div>
                                <input type="hidden" name="freight" id="freightInput" value="{{ (float)$purchase->extra_cost }}">
                            </div>
                        </div>
                        <div class="col-md-3 col-12">
                            <div class="p-2 bg-white border rounded" style="border-left: 3px solid #2563EB !important;">
                                <span class="d-block text-primary fw-bold text-uppercase" style="font-size: 10px;">Withholding Tax (WHT)</span>
                                <div class="input-group input-group-sm mt-1">
                                    <input type="number" step="0.01" class="form-control text-center fw-bold p-1" id="whtPct" name="wht_percent" placeholder="0" style="max-width: 48px;" value="{{ (float)($purchase->wht_percent ?? 0) }}">
                                    <span class="input-group-text px-1 bg-light small fw-bold">%</span>
                                    <input type="number" step="0.01" class="form-control text-end fw-bold p-1" id="whtAmount" name="wht_amount" placeholder="0.00" value="{{ (float)($purchase->wht_amount ?? 0) }}">
                                    <span class="input-group-text px-1 bg-light small fw-bold">Rs</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-12">
                            <div class="p-2 rounded d-flex justify-content-between align-items-center" style="background: #EFF6FF; border: 1.5px solid #2563EB;">
                                <div>
                                    <span class="d-block fw-bold text-primary text-uppercase" style="font-size: 11px;">
                                        <i class="fas fa-file-invoice-dollar me-1"></i> Total Net Amount
                                    </span>
                                    <small class="text-muted" style="font-size: 10px;">Amount + WHT + Freight - Disc</small>
                                </div>
                                <span class="fw-bold text-primary fs-5 font-monospace" id="tPayable">{{ number_format($purchase->net_amount, 2) }}</span>
                                <input type="hidden" name="net_amount" id="netAmountInput" value="{{ $purchase->net_amount }}">
                            </div>
                        </div>
                    </div>

                    {{-- Hidden inputs for backend controller --}}
                    <input type="hidden" name="total_trade_value" id="tradeValueInput" value="{{ $purchase->total_trade_value ?? 0 }}">
                    <input type="hidden" name="subtotal" id="subtotalInput" value="{{ $purchase->subtotal }}">
                    <input type="hidden" name="total_retail_value" id="retailValueInput" value="{{ $purchase->total_retail_value ?? 0 }}">
                    <input type="hidden" name="total_value_after_discount" id="valueAfterDiscInput" value="{{ $purchase->total_value_after_discount ?? 0 }}">
                    <input type="hidden" name="total_sales_tax_on_retail" id="stRetailInput" value="{{ $purchase->total_sales_tax_on_retail ?? 0 }}">
                    <input type="hidden" name="total_sales_tax_on_trade" id="stTradeInput" value="{{ $purchase->total_sales_tax_on_trade ?? 0 }}">
                    <input type="hidden" name="total_gst" id="totalGstInput" value="{{ $purchase->total_gst ?? 0 }}">
                    <input type="hidden" name="total_exclusive_gst" id="exclusiveGstInput" value="{{ $purchase->total_exclusive_gst ?? 0 }}">
                    <span class="d-none" id="tTotalBeforeWht">0.00</span>
                    <span class="d-none" id="tSub">0.00</span>
                    <span class="d-none" id="tExclusiveGst">0.00</span>
                    <span class="d-none" id="tBreakValAfterDisc">0.00</span>
                    <span class="d-none" id="tBreakGst">0.00</span>
                    <span class="d-none" id="tBreakBeforeWht">0.00</span>
                    <span class="d-none" id="tBreakWht">0.00</span>
                    <span class="d-none" id="tBreakFreight">0.00</span>
                    <span class="d-none" id="tBreakDisc">0.00</span>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-1 px-1">
                    <small class="text-muted" style="font-size: 11px;">
                        <i class="fas fa-keyboard text-primary me-1"></i> <strong>Excel Navigation:</strong> Press <kbd>Enter</kbd> to move from Qty &rarr; Retail &rarr; Trade &rarr; Disc%. On the last cell, <kbd>Enter</kbd> automatically creates a new row!
                    </small>
                </div>
            </div>

            {{-- ============================ PAYMENT & FINANCIAL SETTLEMENT ============================ --}}
            <div class="row g-3">
                {{-- Left: Payment Accounts --}}
                <div class="col-lg-6 col-md-12">
                    <div class="sale-card p-2 p-md-3 h-100">
                        <div>
                            <div class="mb-3">
                                <label class="field-label mb-1 fw-bold text-dark"><i class="fas fa-sticky-note text-secondary me-1"></i> Remarks / Note</label>
                                <input type="text" class="form-control form-control-sm" name="note" id="remarks" placeholder="Optional notes about this purchase..." value="{{ $purchase->note }}">
                            </div>

                            {{-- Payment Accounts Box --}}
                            <div class="border rounded-3 p-3 bg-white shadow-sm mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">
                                    <span class="field-label mb-0 text-primary fw-bold" style="font-size: 13px;">
                                        <i class="fas fa-wallet me-1"></i> Payment Accounts
                                    </span>
                                    <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2 fw-semibold" id="btnAddPayment">
                                        <i class="fas fa-plus me-1"></i> Add Account
                                    </button>
                                </div>
                                <div id="paymentWrapper">
                                    @if (isset($existingPayments) && $existingPayments->isNotEmpty())
                                        @foreach ($existingPayments as $pIndex => $pDetail)
                                            <div class="d-flex gap-2 align-items-center mb-2 payment-row">
                                                <div class="flex-grow-1">
                                                    <select class="form-select form-select-sm rv-account fw-semibold" name="payment_account_id[]">
                                                        <option value="">-- Select Account --</option>
                                                        @foreach ($accounts as $acc)
                                                            <option value="{{ $acc->id }}" {{ $acc->id == $pDetail->account_id ? 'selected' : '' }}>
                                                                {{ $acc->title }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="input-group input-group-sm" style="width: 170px;">
                                                    <span class="input-group-text bg-light fw-bold text-muted">Rs</span>
                                                    <input type="number" class="form-control text-end payment-amount fw-bold" name="payment_amount[]" value="{{ (float) $pDetail->credit }}" placeholder="0.00" step="0.01">
                                                </div>
                                                @if ($loop->first)
                                                    <button type="button" class="btn btn-outline-danger btn-sm px-2 remove-payment" title="Remove" style="visibility: hidden;"><i class="fas fa-times"></i></button>
                                                @else
                                                    <button type="button" class="btn btn-outline-danger btn-sm px-2 remove-payment" title="Remove"><i class="fas fa-times"></i></button>
                                                @endif
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="d-flex gap-2 align-items-center mb-2 payment-row">
                                            <div class="flex-grow-1">
                                                <select class="form-select form-select-sm rv-account fw-semibold" name="payment_account_id[]">
                                                    <option value="">-- Select Account --</option>
                                                    @foreach ($accounts as $acc)
                                                        <option value="{{ $acc->id }}" {{ (str_contains(strtolower($acc->title), 'cash') || $loop->first) ? 'selected' : '' }}>{{ $acc->title }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="input-group input-group-sm" style="width: 170px;">
                                                <span class="input-group-text bg-light fw-bold text-muted">Rs</span>
                                                <input type="number" class="form-control text-end payment-amount fw-bold" name="payment_amount[]" placeholder="0.00" value="0.00" step="0.01">
                                            </div>
                                            <button type="button" class="btn btn-outline-danger btn-sm px-2 remove-payment" title="Remove" style="visibility: hidden;"><i class="fas fa-times"></i></button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right: Financial Settlement & Update Button --}}
                <div class="col-lg-6 col-md-12">
                    <div class="sale-card p-2 p-md-3 h-100 d-flex flex-column justify-content-between">
                        {{-- Financial Settlement Summary --}}
                        <div class="border rounded-3 p-3 bg-light shadow-sm">
                            <div class="d-flex align-items-center justify-content-between mb-2 pb-1 border-bottom">
                                <span class="field-label mb-0 text-dark fw-bold" style="font-size: 13px;">
                                    <i class="fas fa-balance-scale text-primary me-1"></i> Bill &amp; Payment Summary
                                </span>
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="p-2 bg-white border rounded">
                                        <span class="d-block text-muted fw-bold text-uppercase" style="font-size: 10px;">Total Net Amount</span>
                                        <span class="fw-bold text-primary fs-6 font-monospace" id="tPayableLeft">0.00</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 bg-white border rounded">
                                        <span class="d-block text-muted fw-bold text-uppercase" style="font-size: 10px;">Previous Balance</span>
                                        <span class="fw-bold text-secondary fs-6 font-monospace" id="tPrev">0.00</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 bg-white border rounded" style="border-left: 3px solid #2563EB !important;">
                                        <span class="d-block text-muted fw-bold text-uppercase" style="font-size: 10px;">Total Payable</span>
                                        <span class="fw-bold text-dark fs-6 font-monospace" id="tTotalPayable">0.00</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 bg-white border rounded" style="border-left: 3px solid #16A34A !important;">
                                        <span class="d-block text-success fw-bold text-uppercase" style="font-size: 10px;">Paid Amount</span>
                                        <span class="fw-bold text-success fs-6 font-monospace" id="totalPaid">0.00</span>
                                        <span class="d-none" id="tPaidSummary">0.00</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="p-2 rounded d-flex justify-content-between align-items-center" style="background: #FEF2F2; border: 1.5px solid #FECACA;">
                                        <div>
                                            <span class="d-block fw-bold text-danger text-uppercase" style="font-size: 11px;">Balance Due</span>
                                            <small class="text-muted" style="font-size: 10.5px;">Remaining balance payable</small>
                                        </div>
                                        <span class="fw-bold text-danger fs-5 font-monospace" id="tBalanceDue">0.00</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="mt-3 pt-2 border-top d-flex justify-content-end gap-2 flex-wrap">
                            <a href="{{ route('Purchase.home') }}" class="btn btn-outline-secondary fw-bold px-3">
                                <i class="fas fa-arrow-left me-1"></i> Cancel
                            </a>
                            @if($purchase->status_purchase === 'draft')
                                <button type="submit" class="btn btn-outline-primary fw-bold px-4" id="btnSaveDraftEdit">
                                    <i class="fas fa-save me-1"></i> Save Draft
                                </button>
                                <button type="button" class="btn btn-success fw-bold px-4 shadow-sm" id="btnConfirmEdit">
                                    <i class="fas fa-check-circle me-1"></i> Confirm Purchase
                                </button>
                            @else
                                <button type="submit" class="btn btn-success fw-bold px-4 shadow-sm" id="btnUpdatePurchase">
                                    <i class="fas fa-save me-1"></i> Update Purchase
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Quick Add Vendor Modal -->
    <div class="modal fade" id="addVendorModal" tabindex="-1" aria-labelledby="addVendorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white border-bottom-0 py-2 px-3">
                    <h6 class="modal-title fw-bold text-white mb-0" id="addVendorModalLabel">
                        <i class="fas fa-truck me-2"></i>Quick Add Vendor
                    </h6>
                    <button type="button" class="close btn-close text-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="color:#ffffff !important; opacity:0.9;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="quickAddVendorForm">
                    @csrf
                    <div class="modal-body p-3">
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Vendor Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" required placeholder="Enter vendor name">
                        </div>
                        <div class="row g-2">
                            <div class="col-md-6 mb-2">
                                <label class="form-label fw-bold small text-muted">Phone Number</label>
                                <input type="text" class="form-control" name="phone" placeholder="0300-1234567">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label fw-bold small text-muted">Email Address</label>
                                <input type="email" class="form-control" name="email" placeholder="vendor@example.com">
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-6 mb-2">
                                <label class="form-label fw-bold small text-muted">CNIC Number</label>
                                <input type="text" class="form-control" name="cnic" placeholder="Optional">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label fw-bold small text-muted">Opening Balance</label>
                                <input type="number" step="0.01" class="form-control" name="opening_balance" value="0" placeholder="0.00">
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-6 mb-2">
                                <label class="form-label fw-bold small text-muted">NTN Number</label>
                                <input type="text" class="form-control" name="ntn_number" placeholder="Optional">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label fw-bold small text-muted">STRN Number</label>
                                <input type="text" class="form-control" name="strn_number" placeholder="Optional">
                            </div>
                        </div>
                                                <div class="row g-2 mb-2">
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">Province</label>
                                <select class="form-select form-control" name="province">
                                    <option value="">Optional</option>
                                    @foreach(app(\App\Services\LocationService::class)->getProvinces() as $p)
                                        <option value="{{ $p }}">{{ $p }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">City</label>
                                <div class="input-group">
                                    <select class="form-select form-control" name="city">
                                        <option value="">Optional</option>
                                        @foreach(app(\App\Services\LocationService::class)->getCities() as $c)
                                            <option value="{{ $c }}">{{ $c }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="btn btn-outline-primary btn-sm btn-quick-add-city px-2" title="Add New City">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">Area</label>
                                <div class="input-group">
                                    <select class="form-select form-control" name="area">
                                        <option value="">Optional</option>
                                        @foreach(app(\App\Services\LocationService::class)->getAreas() as $a)
                                            <option value="{{ $a }}">{{ $a }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="btn btn-outline-primary btn-sm btn-quick-add-area px-2" title="Add New Area">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
<div class="mb-2">
                            <label class="form-label fw-bold small text-muted">Address</label>
                            <textarea class="form-control" name="address" rows="2" placeholder="Optional"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top p-2 px-3">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm px-4 fw-bold" id="btnQuickSaveVendor">Save Vendor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Vendor Full Details -->
    <div class="modal fade" id="vendorDetailsModal" tabindex="-1" aria-labelledby="vendorDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow-lg rounded-3">
                <div class="modal-header bg-light border-bottom py-2 px-3">
                    <h6 class="modal-title fw-bold text-dark mb-0" id="vendorDetailsModalLabel">
                        <i class="fas fa-info-circle text-primary me-2"></i>Vendor Details
                    </h6>
                    <button type="button" class="close btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-3 small">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <span class="cb-avatar"><i class="fas fa-truck text-white"></i></span>
                        <div>
                            <div class="fw-bold text-dark fs-6" id="modalVdName">No Vendor Selected</div>
                            <div class="text-muted" id="modalVdContact">—</div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Phone:</span>
                        <strong id="modalVdPhone">—</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Email:</span>
                        <strong id="modalVdEmail">—</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">NTN:</span>
                        <strong id="modalVdNtn">—</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">STRN:</span>
                        <strong id="modalVdStrn">—</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">CNIC:</span>
                        <strong id="modalVdCnic">—</strong>
                    </div>
                    <div class="py-1 border-bottom">
                        <span class="text-muted d-block mb-1">Address:</span>
                        <div class="fw-semibold text-dark" id="modalVdAddress">—</div>
                    </div>
                    <div class="d-flex justify-content-between pt-2">
                        <span class="text-muted fw-bold">Previous Balance:</span>
                        <strong class="text-danger fs-6" id="modalVdPrevBal">0.00</strong>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top p-2 px-3 text-end">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Enter / Restock Batch Details for Purchase -->
    <div class="modal fade" id="modalSelectBatch" tabindex="-1" aria-labelledby="modalSelectBatchLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-bottom bg-light px-3 py-2">
                    <h6 class="modal-title fw-bold text-dark mb-0" id="modalSelectBatchLabel">
                        <i class="fas fa-layer-group text-primary me-1"></i> Enter / Restock Batch Details
                    </h6>
                    <button type="button" class="close btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-3">
                    <input type="hidden" id="activeBatchRowIndex" value="">
                    <div class="alert alert-light border py-1 px-2 mb-3 small d-flex align-items-center gap-2">
                        <i class="fas fa-box text-primary"></i>
                        <span id="modalBatchProductName" class="fw-bold text-dark">Selected Product</span>
                    </div>

                    <!-- Existing Batches Restock Dropdown -->
                    <div class="mb-3" id="existingBatchContainer" style="display:none;">
                        <label class="form-label fw-bold small text-muted">Restock Existing Batch (Optional)</label>
                        <select class="form-select form-select-sm" id="selectExistingBatch">
                            <option value="">-- Create New Batch Below --</option>
                        </select>
                        <div class="form-text" style="font-size:0.75rem;">Purana batch select karein ya neeche naya batch number darj karein.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Batch Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm font-monospace fw-bold" id="inputBatchNo" placeholder="e.g. BATCH-2026-001">
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label fw-bold small text-muted">MFG Date</label>
                            <input type="date" class="form-control form-control-sm" id="inputBatchMfgDate">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small text-muted">Expiry Date</label>
                            <input type="date" class="form-control form-control-sm" id="inputBatchExpiryDate">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top p-2 px-3">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary btn-sm fw-bold px-3" id="btnSaveBatchInfo">
                        <i class="fas fa-check me-1"></i> Save Batch Info
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Enter / Scan Serial & IMEI Numbers for Purchase -->
    <div class="modal fade" id="modalSelectSerial" tabindex="-1" aria-labelledby="modalSelectSerialLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-bottom bg-light px-3 py-2">
                    <h6 class="modal-title fw-bold text-dark mb-0" id="modalSelectSerialLabel">
                        <i class="fas fa-barcode text-success me-1"></i> Add / Scan Serial &amp; IMEI Numbers
                    </h6>
                    <button type="button" class="close btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-3">
                    <input type="hidden" id="activeSerialRowIndex" value="">
                    <div class="alert alert-light border py-1 px-2 mb-3 small d-flex align-items-center gap-2">
                        <i class="fas fa-box text-success"></i>
                        <span id="modalSerialProductName" class="fw-bold text-dark">Selected Product</span>
                    </div>
                    
                    <!-- Single Barcode Scan Input -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Scan / Type Single IMEI (Press Enter to Add)</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light"><i class="fas fa-barcode"></i></span>
                            <input type="text" class="form-control font-monospace" id="inputSingleSerial" placeholder="Scan barcode or type IMEI number...">
                            <button type="button" class="btn btn-primary fw-bold" id="btnAddSingleSerial">Add IMEI</button>
                        </div>
                    </div>

                    <!-- Bulk Paste Input -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Or Paste Multiple IMEIs (One per line or comma separated)</label>
                        <textarea class="form-control font-monospace form-control-sm" id="inputBulkSerials" rows="3" placeholder="860000000000001&#10;860000000000002&#10;860000000000003"></textarea>
                        <div class="text-end mt-1">
                            <button type="button" class="btn btn-sm btn-outline-primary fw-bold" id="btnApplyBulkSerials">
                                <i class="fas fa-plus-circle me-1"></i> Add Bulk IMEIs
                            </button>
                        </div>
                    </div>

                    <!-- List of Entered IMEIs -->
                    <div class="border rounded p-2 bg-light">
                        <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                            <span class="fw-bold small text-secondary">Entered IMEIs List (<span id="purchaseSerialCount" class="text-success fs-6">0</span>)</span>
                            <button type="button" class="btn btn-link text-danger p-0 small text-decoration-none" id="btnClearAllSerials">Clear All</button>
                        </div>
                        <div id="enteredSerialsContainer" class="d-flex flex-wrap gap-1 overflow-auto p-1 bg-white border rounded" style="max-height: 180px; min-height: 80px;">
                            <div class="text-muted text-center w-100 py-3 small">No IMEIs added yet. Scan barcode or paste IMEIs above.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top p-2 px-3">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success btn-sm fw-bold px-3" id="btnApplySelectedSerials">
                        <i class="fas fa-check me-1"></i> Apply IMEIs to Purchase
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/select2/js/select2.min.js') }}"></script>

    {{-- Quick Add Product Modal --}}
    @include('admin_panel.partials.quick_add_product_modal')

    <script>
        $(document).ready(function() {
            // ==================== TAX SCHEDULE SELECTOR LOGIC ====================
            let $activeTaxRow = null;

            $(document).on('click', '.row-tax-badge', function(e) {
                e.preventDefault();
                $activeTaxRow = $(this).closest('tr');
                const curTaxId = $activeTaxRow.find('.hidden-tax-type-id').val();
                if (curTaxId) {
                    $(`#tax_opt_${curTaxId}`).prop('checked', true);
                } else {
                    $('input[name="selected_modal_tax_type"]:first').prop('checked', true);
                }
                $('#modalSelectTaxType').modal('show');
            });

            $('#btnApplyTaxToRow').click(function() {
                if (!$activeTaxRow) return;
                const $selected = $('input[name="selected_modal_tax_type"]:checked');
                if (!$selected.length) return;

                applyTaxTypeToRow($activeTaxRow, $selected);
                $('#modalSelectTaxType').modal('hide');
            });

            $('#btnApplyTaxToAllRows').click(function() {
                const $selected = $('input[name="selected_modal_tax_type"]:checked');
                if (!$selected.length) return;

                $('#purchaseTableBody tr').each(function() {
                    applyTaxTypeToRow($(this), $selected);
                });
                $('#modalSelectTaxType').modal('hide');
            });

            function applyTaxTypeToRow($row, $taxOpt) {
                const taxId = $taxOpt.val();
                const isThird = $taxOpt.data('is-third') === '1' || $taxOpt.data('is-third') === 1;
                const gstRate = parseFloat($taxOpt.data('gst')) || 0;
                const taxCode = $taxOpt.data('code') || '';
                const taxTitle = $taxOpt.data('title') || '';

                $row.find('.hidden-tax-type-id').val(taxId);
                $row.find('.hidden-is-third-schedule').val(isThird ? '1' : '0');
                $row.find('.item-gst-percent').val(gstRate.toFixed(2));

                let badgeClass = isThird ? 'bg-warning-subtle text-warning-emphasis border-warning-subtle' : (gstRate === 0 ? 'bg-secondary-subtle text-muted' : (gstRate < 18 ? 'bg-primary-subtle text-primary border-primary-subtle' : 'bg-info-subtle text-info border-info-subtle'));
                let badgeText = taxCode ? `[${taxCode}] ${taxTitle ? taxTitle.substring(0, 16) : ''}` : (isThird ? '3rd Sched' : (gstRate < 18 && gstRate > 0 ? `Reduced (${gstRate}%)` : 'Standard'));
                $row.find('.row-tax-badge').attr('class', `badge border row-tax-badge me-1 ${badgeClass}`).html(`<i class="fas fa-file-invoice-dollar me-1"></i><span class="tax-badge-text">${badgeText}</span>`);

                recalcRow($row);
                recalcAll();
            }

            // Init Select2 for static inputs
            $('.select2').select2({
                width: '100%',
                dropdownParent: $(document.body)
            });

            // Universal modal dismiss handler (ensures close & cancel buttons always work in Bootstrap 4 / 5)
            $(document).on('click', '[data-dismiss="modal"], [data-bs-dismiss="modal"], .modal .close, .modal .btn-close', function(e) {
                const $modal = $(this).closest('.modal');
                if ($modal.length) {
                    $modal.modal('hide');
                }
            });

            // Initialize existing row select2
            $('#purchaseTableBody tr').each(function() {
                initProductSelect2($(this).find('.product-select2'));
            });

            // Vendor Select Logic & Modal Population
            const originalVendorId = @json($purchase->vendor_id);
            const isDraftPurchase = @json($purchase->status_purchase === 'draft');
            const origPurchaseNetEffect = {{ (float)$purchase->net_amount - (float)$purchase->paid_amount }};

            $('#vendorSelect').on('change', function() {
                const vendorId = $(this).val();
                if (!vendorId) {
                    $('#vbPrevBal').text('0.00');
                    $('#modalVdName').text('No Vendor Selected');
                    $('#modalVdContact').text('—');
                    $('#modalVdPhone').text('—');
                    $('#modalVdEmail').text('—');
                    $('#modalVdNtn').text('—');
                    $('#modalVdStrn').text('—');
                    $('#modalVdCnic').text('—');
                    $('#modalVdAddress').text('—');
                    $('#modalVdPrevBal').text('0.00');
                    $('#tPrev').text('0.00');
                    recalcAll();
                    return;
                }

                const $selectedOpt = $(this).find(':selected');
                const name = $selectedOpt.text().split('(')[0].trim();
                const phone = $selectedOpt.data('phone') || '—';
                const address = $selectedOpt.data('address') || '—';
                const email = $selectedOpt.data('email') || '—';
                const ntn = $selectedOpt.data('ntn') || '—';
                const strn = $selectedOpt.data('strn') || '—';
                const cnic = $selectedOpt.data('cnic') || '—';

                $('#modalVdName').text(name);
                $('#modalVdContact').text(phone);
                $('#modalVdPhone').text(phone);
                $('#modalVdEmail').text(email);
                $('#modalVdNtn').text(ntn);
                $('#modalVdStrn').text(strn);
                $('#modalVdCnic').text(cnic);
                $('#modalVdAddress').text(address);

                // Fetch Vendor Info & Ledger (exclude current approved invoice's net effect to avoid double-counting)
                $.get(`/vendor/${vendorId}/ledger-json`, function(data) {
                    let prevBal = parseFloat(data.current_balance) || 0;
                    if (!isDraftPurchase && originalVendorId && String(vendorId) === String(originalVendorId)) {
                        prevBal = prevBal - origPurchaseNetEffect;
                    }
                    $('#vbPrevBal').text(prevBal.toFixed(2));
                    $('#modalVdPrevBal').text(prevBal.toFixed(2));
                    $('#tPrev').text(prevBal.toFixed(2));
                    if (data.vendor) {
                        if (data.vendor.ntn_number) $('#modalVdNtn').text(data.vendor.ntn_number);
                        if (data.vendor.strn_number) $('#modalVdStrn').text(data.vendor.strn_number);
                        if (data.vendor.cnic) $('#modalVdCnic').text(data.vendor.cnic);
                        if (data.vendor.email) $('#modalVdEmail').text(data.vendor.email);
                        if (data.vendor.address) $('#modalVdAddress').text(data.vendor.address);
                    }
                    recalcAll();
                }).fail(function() {
                    $('#vbPrevBal').text('0.00');
                    $('#modalVdPrevBal').text('0.00');
                    $('#tPrev').text('0.00');
                    recalcAll();
                });
            });

            // Trigger vendor change on load to fetch previous balance
            if ($('#vendorSelect').val()) {
                $('#vendorSelect').trigger('change');
            }

            // Quick Add Vendor Submission via AJAX
            $('#quickAddVendorForm').on('submit', function(e) {
                e.preventDefault();
                let $btn = $('#btnQuickSaveVendor');
                let originalText = $btn.text();
                $btn.prop('disabled', true).text('Saving...');

                $.ajax({
                    url: "{{ route('vendors.store.ajax') }}",
                    method: "POST",
                    data: $(this).serialize(),
                    success: function(response) {
                        $btn.prop('disabled', false).text(originalText);
                        $('#addVendorModal').modal('hide');
                        $('#quickAddVendorForm')[0].reset();

                        Swal.fire({
                            icon: 'success',
                            title: 'Vendor Added!',
                            text: response.message || 'Vendor created successfully.',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            let vendor = response.vendor || response.data || response;
                            let vendorId = vendor.id;
                            let vendorName = vendor.name + (vendor.phone ? ' (' + vendor.phone + ')' : '');

                            if (vendorId) {
                                let newOption = new Option(vendorName, vendorId, false, true);
                                $(newOption).attr('data-phone', vendor.phone || '')
                                            .attr('data-address', vendor.address || '')
                                            .attr('data-email', vendor.email || '')
                                            .attr('data-ntn', vendor.ntn_number || '')
                                            .attr('data-strn', vendor.strn_number || '')
                                            .attr('data-cnic', vendor.cnic || '');
                                $('#vendorSelect').append(newOption).trigger('change');
                            }
                        });
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false).text(originalText);
                        let msg = 'Error adding vendor.';
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            msg = Object.values(xhr.responseJSON.errors).flat().join('\n');
                        }
                        Swal.fire('Error', msg, 'error');
                    }
                });
            });

            function addBlankRow() {
                const userDefaultWh = {{ $userWarehouseId ?? 1 }};
                const curHeaderWh = $('#warehouseSelect').val() || userDefaultWh;

                const html = `
                <tr>
                    <td class="row-index-cell text-center">1</td>
                    <td>
                        <select class="form-select product-select2" name="product_id[]"></select>
                        <input type="hidden" name="warehouse_id[]" class="row-warehouse-select" value="${curHeaderWh}">
                        <input type="hidden" name="unit[]" class="unit-input-val" value="Pcs">
                        <input type="hidden" name="price[]" class="price trade-price-input" value="0.00">
                        <input type="hidden" name="retail_price[]" class="retail-price-input" value="0.00">
                        <input type="hidden" name="size_mode[]" class="hidden-size-mode" value="">
                        <input type="hidden" name="pieces_per_box[]" class="hidden-pieces-per-box" value="1">
                        <input type="hidden" name="pieces_per_m2[]" class="hidden-pieces-per-m2" value="0">
                        <input type="hidden" name="price_per_carton[]" class="hidden-price-per-carton" value="0">
                        <input type="hidden" name="boxes_qty[]" class="hidden-boxes-qty" value="0">
                        <input type="hidden" name="loose_qty[]" class="hidden-loose-qty" value="0">
                        <input type="hidden" name="length[]" class="hidden-length" value="">
                        <input type="hidden" name="width[]" class="hidden-width" value="">
                        <input type="hidden" name="color[]" class="hidden-variant-data" value="">
                        <input type="hidden" class="product-id-hidden" value="">
                        <input type="hidden" class="batch-id-hidden" name="batch_id[]" value="">
                        <input type="hidden" class="batch-no-hidden" name="batch_no[]" value="">
                        <input type="hidden" class="mfg-date-hidden" name="mfg_date[]" value="">
                        <input type="hidden" class="exp-date-hidden" name="exp_date[]" value="">
                        <input type="hidden" class="serials-hidden" name="serials[]" value="">
                        <input type="hidden" class="tracking-type-hidden" name="tracking_type[]" value="">
                        <input type="hidden" class="hidden-tax-type-id" name="item_tax_type_id[]" value="">
                        <input type="hidden" class="hidden-is-third-schedule" name="is_third_schedule[]" value="0">
                        <input type="hidden" class="hidden-piece-size" value="">
                        <div class="row-tracking-badges d-flex flex-wrap align-items-center gap-1 px-1 py-0">
                            <span class="badge bg-light text-muted border row-tax-badge me-1" style="cursor:pointer; font-size:0.68rem;" title="Click to change Tax Schedule"><i class="fas fa-file-invoice-dollar me-1"></i><span class="tax-badge-text">Tax: Auto</span></span>
                        </div>
                    </td>
                    <td class="text-center align-middle">
                        <button type="button" class="btn btn-sm btn-outline-info fw-bold unit-toggle-btn w-100" data-unit="Pcs" style="height:30px; border:none; border-radius:0; font-size:11px;" title="Click to toggle (Carton / Pcs)">Pcs</button>
                    </td>
                    <td>
                        <input type="number" step="any" min="0.001" name="qty[]" class="form-control text-center main-qty-input fw-bold" value="1" placeholder="Qty">
                    </td>
                    <td class="text-center align-middle total-size-cell">
                        <div class="fw-bold text-primary total-size-display font-monospace" style="font-size: 12px; line-height: 1.15;">—</div>
                        <div class="text-muted total-size-sub" style="font-size: 9.5px; line-height: 1.1;"></div>
                    </td>
                    <td>
                        <input type="number" step="0.01" class="form-control text-end item-retail-value fw-semibold" name="retail_value[]" value="0.00" title="Retail Value Exc. All Taxes">
                    </td>
                    <td>
                        <input type="number" step="0.01" class="form-control text-end item-trade-value fw-semibold" name="trade_value[]" value="0.00" title="Trade Value Exc. All Taxes">
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" max="100" name="item_discount_percent[]" class="form-control text-end item-disc-percent" value="0" placeholder="0" title="Disc - Trader (%)">
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-1">
                            <input type="number" step="0.01" name="item_discount[]" class="form-control text-end item-disc-amt" value="0.00" placeholder="0.00" title="Discount Value">
                            <button type="button" class="btn btn-outline-primary btn-xs p-1 btn-open-item-split" title="Split Discount (Owner / Customer / Expiry / Return)" style="font-size: 11px; line-height: 1; min-width: 26px;">
                                <i class="fas fa-sliders-h"></i>
                            </button>
                        </div>
                        <div class="item-split-badge-container mt-1"></div>
                        <input type="hidden" name="item_our_disc_percent[]" class="item-our-disc-percent" value="0">
                        <input type="hidden" name="item_our_disc_amount[]" class="item-our-disc-amount" value="0">
                        <input type="hidden" name="item_customer_disc_percent[]" class="item-customer-disc-percent" value="0">
                        <input type="hidden" name="item_customer_disc_amount[]" class="item-customer-disc-amount" value="0">
                        <input type="hidden" name="item_custom_disc_breakdown[]" class="item-custom-disc-breakdown" value="[]">
                        <input type="hidden" name="item_our_disc_breakdown[]" class="item-our-disc-breakdown" value="[]">
                        <input type="hidden" name="item_our_disc_notes[]" class="item-our-disc-notes" value="">
                    </td>
                    <td>
                        <input type="number" step="0.01" class="form-control text-end input-readonly item-val-after-disc fw-bold text-dark" name="value_after_discount[]" value="0.00" readonly tabindex="-1" title="Value After Discount">
                    </td>
                    @if($purchaseGstEnabled ?? true)
                    <td class="col-purchase-gst">
                        <input type="number" step="0.01" min="0" max="100" name="gst_percent[]" class="form-control text-center item-gst-percent fw-semibold" value="{{ (float)($defaultGstPercent ?? 18) }}" placeholder="18" title="Sales Tax (%)">
                        <input type="hidden" name="gst_amount[]" class="item-gst-amt" value="0.00">
                        <input type="hidden" name="exclusive_gst_amount[]" class="item-excl-gst-amt" value="0.00">
                    </td>
                    <td class="col-purchase-gst">
                        <input type="number" step="0.01" class="form-control text-end input-readonly item-st-retail text-success fw-semibold" name="sales_tax_on_retail[]" value="0.00" readonly tabindex="-1" title="Sales Tax on Retail Value">
                    </td>
                    <td class="col-purchase-gst">
                        <input type="number" step="0.01" class="form-control text-end input-readonly item-st-trade text-info fw-semibold" name="sales_tax_on_trade[]" value="0.00" readonly tabindex="-1" title="Sales Tax on Disct. Trade">
                    </td>
                    @else
                    <input type="hidden" name="sales_tax_on_retail[]" class="item-st-retail" value="0.00">
                    <input type="hidden" name="gst_percent[]" class="item-gst-percent" value="0">
                    <input type="hidden" name="gst_amount[]" class="item-gst-amt" value="0.00">
                    <input type="hidden" name="exclusive_gst_amount[]" class="item-excl-gst-amt" value="0.00">
                    <input type="hidden" name="sales_tax_on_trade[]" class="item-st-trade" value="0.00">
                    @endif
                    <td>
                        <div class="wht-cell-wrap justify-content-center">
                            <div class="wht-pct-group w-100 justify-content-center border-0">
                                <input type="number" step="0.01" min="0" max="100" name="item_wht_percent[]" class="form-control item-wht-percent fw-semibold text-center" value="0.10" title="WHT Rate (%)">
                                <span class="wht-pct-sign pe-1">%</span>
                            </div>
                            <input type="hidden" class="item-wht-amt" name="item_wht_amount[]" value="0.00">
                        </div>
                    </td>
                    <td>
                        <input type="number" step="0.01" class="form-control text-end input-readonly row-total fw-bold text-primary" name="line_total[]" value="0.00" readonly tabindex="-1" title="Total">
                    </td>
                    <td class="text-center align-middle">
                        <button type="button" class="remove-row" title="Remove Item"><i class="fas fa-times"></i></button>
                    </td>
                </tr>`;

                const $newRow = $(html);
                $('#purchaseTableBody').append($newRow);
                initProductSelect2($newRow.find('.product-select2'));
                updateRowIndexes();
                return $newRow;
            }
            window.addBlankRow = addBlankRow;

            // Client-side Memory Cache for Lightning-Fast Instant Product Loading
            window.productSearchCache = window.productSearchCache || {};

            function initProductSelect2($el) {
                $el.select2({
                    placeholder: 'Type Product Name or Code...',
                    allowClear: true,
                    width: '100%',
                    dropdownAutoWidth: true,
                    dropdownCssClass: 'purchase-product-dropdown',
                    dropdownParent: $(document.body),
                    ajax: {
                        url: "{{ route('products.ajax.search') }}",
                        dataType: 'json',
                        delay: 50,
                        transport: function(params, success, failure) {
                            window.productSearchCache = window.productSearchCache || {};
                            var term = (params.data.q || params.data.term || '').toLowerCase().trim();
                            var page = params.data.page || 1;
                            var cacheKey = term + '_p' + page;

                            // 1. Instant RAM Cache Hit (0ms - ZERO loading spinner!)
                            if (window.productSearchCache[cacheKey]) {
                                success(window.productSearchCache[cacheKey]);
                                return;
                            }
                            if (!term && page === 1 && window.productSearchCache['']) {
                                success(window.productSearchCache['']);
                                return;
                            }

                            // 2. Fast Network Fetch and Cache
                            var $request = $.ajax(params);
                            $request.then(function(data) {
                                window.productSearchCache[cacheKey] = data;
                                if (!term && page === 1) window.productSearchCache[''] = data;
                                success(data);
                            });
                            $request.fail(failure);
                            return $request;
                        },
                        data: function(params) {
                            return {
                                q: params.term || '',
                                page: params.page || 1,
                                is_purchase: 1,
                                allow_zero_stock: 1
                            };
                        },
                        processResults: function(data, params) {
                            params.page = params.page || 1;
                            const items = data.results || (Array.isArray(data) ? data : []);
                            return {
                                results: items,
                                pagination: data.pagination || false
                            };
                        },
                        cache: true
                    },
                    templateResult: formatProduct,
                    templateSelection: formatProductSelection
                });

                $el.on('select2:open', function() {
                    setTimeout(function() {
                        const searchInput = document.querySelector('.select2-container--open .select2-search__field');
                        if (searchInput) {
                            searchInput.focus();
                        }
                    }, 50);
                });

                $el.on('select2:select', function(e) {
                    const data = e.params.data;
                    const $row = $(this).closest('tr');
                    
                    let pid = data.id;
                    if (typeof pid === 'string' && pid.includes('|variant|')) {
                        pid = pid.split('|variant|')[0];
                    }
                    $row.find('.product-id-hidden').val(pid);

                    let unitName = data.unit_name || 'Pcs';
                    const ppb = parseFloat(data.pieces_per_box) || parseFloat(data.ppb) || 1;
                    const isCartonMode = (['by_cartons', 'by_bandal'].includes(data.size_mode) || unitName.toLowerCase() === 'carton' || unitName.toLowerCase() === 'ctn' || ppb > 1);

                    // Dynamic Unit & Style
                    if (isCartonMode) {
                        unitName = (data.size_mode === 'by_bandal') ? 'Bundal' : 'Carton';
                        $row.find('.unit-toggle-btn')
                            .removeClass('btn-outline-primary btn-outline-info')
                            .addClass('btn-outline-success')
                            .attr('data-unit', unitName)
                            .text(unitName);
                        $row.find('.unit-input-val').val(unitName);
                    } else if (data.size_mode === 'by_kg' || data.size_mode === 'by_gm') {
                        unitName = 'Kg';
                        $row.find('.unit-toggle-btn')
                            .removeClass('btn-outline-info btn-outline-success')
                            .addClass('btn-outline-primary')
                            .attr('data-unit', 'Kg')
                            .text('Kg');
                        $row.find('.unit-input-val').val('Kg');
                    } else {
                        $row.find('.unit-toggle-btn')
                            .removeClass('btn-outline-primary btn-outline-success')
                            .addClass('btn-outline-info')
                            .attr('data-unit', unitName)
                            .text(unitName);
                        $row.find('.unit-input-val').val(unitName);
                    }

                    // Prices (Trade & Retail)
                    const pPiece = parseFloat(data.trade_price) || parseFloat(data.purchase_price_per_piece) || 0;
                    const pBox = parseFloat(data.trade_price_per_box) || parseFloat(data.purchase_price_per_box) || (pPiece * ppb);
                    const rPiece = parseFloat(data.retail_price) || parseFloat(data.sale_price_per_piece) || 0;
                    const rBox = parseFloat(data.retail_price_per_box) || parseFloat(data.sale_price_per_box) || (rPiece * ppb);
                    const pM2 = parseFloat(data.purchase_price_per_m2) || 0;
                    const sizeMode = data.size_mode || 'std';

                    // HS Code & Third Schedule
                    if (data.hs_code) {
                        $row.find('.hs-val').text(data.hs_code);
                        $row.find('.hs-badge').removeClass('d-none');
                    } else {
                        $row.find('.hs-badge').addClass('d-none');
                    }

                    // Tax Type & Third Schedule Handling (Inherited directly from Product)
                    let itemTaxId = data.tax_type_id || '';
                    let isThird = !!data.is_third_schedule;
                    let gstRate = (data.tax_purchase_gst !== undefined && data.tax_purchase_gst !== null) ? parseFloat(data.tax_purchase_gst) : (isThird ? 18.0 : 18.0);
                    let taxCode = data.tax_type_code || '';
                    let taxTitle = data.tax_type_title || '';

                    $row.find('.hidden-tax-type-id').val(itemTaxId || '');
                    $row.find('.hidden-is-third-schedule').val(isThird ? '1' : '0');
                    if (gstRate !== null) {
                        $row.find('.item-gst-percent').val(gstRate.toFixed(2));
                    }
                    let whtRate = (data.tax_purchase_adv !== undefined && data.tax_purchase_adv !== null && parseFloat(data.tax_purchase_adv) > 0)
                        ? parseFloat(data.tax_purchase_adv)
                        : 0.10;
                    $row.find('.item-wht-percent').val(whtRate.toFixed(2));

                    let badgeClass = isThird ? 'bg-warning-subtle text-warning-emphasis border-warning-subtle' : (gstRate === 0 ? 'bg-secondary-subtle text-muted' : (gstRate < 18 ? 'bg-primary-subtle text-primary border-primary-subtle' : 'bg-info-subtle text-info border-info-subtle'));
                    let badgeText = taxCode ? `[${taxCode}] ${taxTitle ? taxTitle.substring(0, 16) : ''}` : (isThird ? '3rd Sched' : (gstRate < 18 && gstRate > 0 ? `Reduced (${gstRate}%)` : 'Standard'));
                    $row.find('.row-tax-badge').attr('class', `badge border row-tax-badge me-1 ${badgeClass}`).html(`<i class="fas fa-file-invoice-dollar me-1"></i><span class="tax-badge-text">${badgeText}</span>`);

                    // Snapshot Data Population
                    $row.find('.hidden-size-mode').val(data.size_mode || '');
                    $row.find('.hidden-pieces-per-box').val(ppb);
                    $row.find('.hidden-pieces-per-m2').val(data.pieces_per_m2 || 0);
                    $row.find('.hidden-price-per-carton').val(pBox);
                    $row.find('.hidden-length').val(data.length || '');
                    $row.find('.hidden-width').val(data.width || '');
                    $row.find('.hidden-variant-data').val(data.variant_data || '');
                    $row.find('.hidden-piece-size').val(data.piece_size || '');

                    $row.data('sizemode', data.size_mode);
                    $row.data('pieces_per_m2', Number(data.pieces_per_m2) || 0);
                    $row.data('piece_size', data.piece_size || '');
                    $row.data('weight_per_piece', Number(data.weight_per_piece) || 0);
                    $row.data('p_price_piece', pPiece);
                    $row.data('p_price_box', pBox);
                    $row.data('r_price_piece', rPiece);
                    $row.data('r_price_box', rBox);
                    $row.data('pieces_per_box', ppb);

                    // Discount
                    $row.find('.item-disc-percent').val(data.purchase_discount_percent || 0);

                    // Determine initial price based on selected unit mode
                    let finalTradePrice = pPiece;
                    let finalRetailPrice = rPiece;
                    if (sizeMode === 'by_size') {
                        finalTradePrice = pM2;
                    } else if (isCartonMode) {
                        finalTradePrice = pBox > 0 ? pBox : (pPiece * ppb);
                        finalRetailPrice = rBox > 0 ? rBox : (rPiece * ppb);
                    }

                    $row.find('.trade-price-input').val(finalTradePrice.toFixed(2));
                    $row.find('.retail-price-input').val(finalRetailPrice.toFixed(2));

                    recalcRow($row);
                    recalcAll();

                    // Check and open Batch / Serial tracking modal if applicable, or focus Qty directly
                    checkAndOpenProductTracking($row, pid);
                });
            }

            function formatProduct(repo) {
                if (repo.loading) return repo.text;
                let name = repo.name || repo.text || '';
                let sku = repo.sku || 'N/A';
                let unit = repo.unit_name || 'Pcs';
                let brand = repo.brand || '';
                let stockVal = parseFloat(repo.stock_pieces !== undefined ? repo.stock_pieces : repo.stock) || 0;

                return $(`
                    <div class="d-flex justify-content-between align-items-start gap-3 py-1">
                        <div style="min-width: 0; flex: 1;">
                            <div class="fw-bold text-dark" style="font-size: 0.85rem; line-height: 1.35; white-space: normal;">${name}</div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mt-1 text-muted" style="font-size: 0.74rem;">
                                ${brand ? `<span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-semibold">${brand}</span>` : ''}
                                <span>SKU: <span class="font-monospace fw-semibold text-secondary">${sku}</span></span>
                                <span>&bull; Unit: <span class="fw-semibold text-secondary">${unit}</span></span>
                            </div>
                        </div>
                        <div class="text-end flex-shrink-0 pt-1">
                            <span class="badge ${stockVal > 0 ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle'} rounded-pill px-2 py-1" style="font-size: 0.72rem; white-space: nowrap;">Stock: ${repo.stock || stockVal}</span>
                        </div>
                    </div>
                `);
            }

            function formatProductSelection(repo) {
                return repo.text || repo.name || 'Select Product...';
            }

            function updateRowIndexes() {
                $('#purchaseTableBody tr').each(function(index) {
                    $(this).find('.row-index-cell').text(index + 1);
                });
                $('#itemsRowCount').text($('#purchaseTableBody tr').length);
            }

            // Remove Row
            $('#warehouseSelect').on('change', function() {
                const newWh = $(this).val();
                $('#headerWarehouseId').val(newWh);
                $('.row-warehouse-select').val(newWh);
            });

            $(document).on('click', '.remove-row', function() {
                if ($('#purchaseTableBody tr').length <= 1) {
                    addBlankRow();
                }
                $(this).closest('tr').remove();
                updateRowIndexes();
                recalcAll();
            });

            // Unit Toggle Button
            $(document).on('click', '.unit-toggle-btn', function() {
                const $btn = $(this);
                const $row = $btn.closest('tr');
                const sizeMode = $row.data('sizemode') || $row.find('.hidden-size-mode').val();
                let currentUnit = $btn.attr('data-unit') || 'Pcs';
                const packQty = parseFloat($row.find('.hidden-pieces-per-box').val()) || parseFloat($row.data('pieces_per_box')) || 1;
                const $priceInp = $row.find('.price');
                const $retInp = $row.find('.retail-price-input');
                const curPrice = parseFloat($priceInp.val()) || 0;
                const curRet = parseFloat($retInp.val()) || 0;

                const isCartonMode = (['by_cartons', 'by_bandal'].includes(sizeMode) || packQty > 1);

                if (isCartonMode) {
                    if (['carton', 'ctn', 'bundal', 'box'].includes(currentUnit.toLowerCase())) {
                        currentUnit = 'Pcs';
                        $btn.text('Pcs')
                            .removeClass('btn-outline-success btn-outline-primary')
                            .addClass('btn-outline-info')
                            .attr('data-unit', 'Pcs');
                        $row.find('.unit-input-val').val('Pcs');

                        const pPiece = parseFloat($row.data('p_price_piece')) || (packQty > 1 && curPrice > 0 ? curPrice / packQty : curPrice);
                        const rPiece = parseFloat($row.data('r_price_piece')) || (packQty > 1 && curRet > 0 ? curRet / packQty : curRet);
                        if (curPrice > 0) $priceInp.val(pPiece.toFixed(2));
                        if (curRet > 0) $retInp.val(rPiece.toFixed(2));
                    } else {
                        currentUnit = (sizeMode === 'by_bandal') ? 'Bundal' : 'Carton';
                        $btn.text(currentUnit)
                            .removeClass('btn-outline-info btn-outline-primary')
                            .addClass('btn-outline-success')
                            .attr('data-unit', currentUnit);
                        $row.find('.unit-input-val').val(currentUnit);

                        const pBox = parseFloat($row.data('p_price_box')) || (packQty > 1 && curPrice > 0 ? curPrice * packQty : curPrice);
                        const rBox = parseFloat($row.data('r_price_box')) || (packQty > 1 && curRet > 0 ? curRet * packQty : curRet);
                        if (curPrice > 0) $priceInp.val(pBox.toFixed(2));
                        if (curRet > 0) $retInp.val(rBox.toFixed(2));
                    }
                    recalcRow($row);
                    recalcAll();
                } else if (sizeMode === 'by_kg' || sizeMode === 'by_gm') {
                    if (currentUnit.toLowerCase() === 'kg') {
                        currentUnit = 'Gm';
                        $btn.text('Gm').removeClass('btn-outline-primary').addClass('btn-outline-info').attr('data-unit', 'Gm');
                    } else {
                        currentUnit = 'Kg';
                        $btn.text('Kg').removeClass('btn-outline-info').addClass('btn-outline-primary').attr('data-unit', 'Kg');
                    }
                    $row.find('.unit-input-val').val(currentUnit);
                    recalcRow($row);
                    recalcAll();
                }
            });

            // Auto-select on focus for faster editing
            $('#purchaseTableBody').on('focus', '.item-retail-value, .item-trade-value, .main-qty-input, .item-disc-percent, .item-disc-amt', function() {
                $(this).select();
            });

            // Grid Inputs -> Recalculate
            $('#purchaseTableBody').on('input', '.main-qty-input, .price, .trade-price-input, .retail-price-input, .item-gst-percent', function() {
                recalcRow($(this).closest('tr'), 'qty');
                recalcAll();
            });

            $('#purchaseTableBody').on('input', '.item-retail-value', function() {
                recalcRow($(this).closest('tr'), 'retail_val');
                recalcAll();
            });

            $('#purchaseTableBody').on('blur change', '.item-retail-value', function() {
                const val = parseFloat($(this).val()) || 0;
                $(this).val(val.toFixed(2));
                recalcRow($(this).closest('tr'), 'retail_val');
                recalcAll();
            });

            $('#purchaseTableBody').on('input', '.item-trade-value', function() {
                recalcRow($(this).closest('tr'), 'trade_val');
                recalcAll();
            });

            $('#purchaseTableBody').on('blur change', '.item-trade-value', function() {
                const val = parseFloat($(this).val()) || 0;
                $(this).val(val.toFixed(2));
                recalcRow($(this).closest('tr'), 'trade_val');
                recalcAll();
            });

            $('#purchaseTableBody').on('input', '.item-disc-percent', function() {
                let p = parseFloat($(this).val()) || 0;
                if (p > 100) {
                    p = 100;
                    $(this).val('100');
                }
                if (p < 0) {
                    p = 0;
                    $(this).val('0');
                }
                const $row = $(this).closest('tr');
                $row.data('last_disc_input', 'pct');
                recalcRow($row, 'disc_pct');
                if (typeof window.syncRowSplitWithDiscInput === 'function') {
                    window.syncRowSplitWithDiscInput($row);
                }
                recalcAll();
            });

            $('#purchaseTableBody').on('input', '.item-disc-amt', function() {
                const $row = $(this).closest('tr');
                const tradeVal = parseFloat($row.find('.item-trade-value').val()) || 0;
                let amt = parseFloat($(this).val()) || 0;
                if (tradeVal > 0 && amt > tradeVal) {
                    amt = tradeVal;
                    $(this).val(tradeVal.toFixed(2));
                }
                $row.data('last_disc_input', 'amt');
                recalcRow($row, 'disc_amt');
                if (typeof window.syncRowSplitWithDiscInput === 'function') {
                    window.syncRowSplitWithDiscInput($row);
                }
                recalcAll();
            });

            // Toggle Third Schedule per row
            $('#purchaseTableBody').on('click', '.toggle-third-schedule-btn', function(e) {
                e.preventDefault();
                const $row = $(this).closest('tr');
                const $hidden = $row.find('.hidden-is-third-schedule');
                const isThird = $hidden.val() === '1';
                if (isThird) {
                    $hidden.val('0');
                    $(this).removeClass('btn-warning text-dark fw-bold').addClass('btn-outline-secondary').find('.sched-text').text('Standard');
                } else {
                    $hidden.val('1');
                    $(this).removeClass('btn-outline-secondary').addClass('btn-warning text-dark fw-bold').find('.sched-text').text('3rd Sched (Tax on Retail)');
                }
                recalcRow($row);
                recalcAll();
            });

            $('#purchaseTableBody').on('input', '.item-wht-percent', function() {
                const $row = $(this).closest('tr');
                recalcRow($row);
                recalcAll();
            });

            $('#billDiscount, #billDiscountPct, #extraCost, #whtPct, #whtAmount').on('input', function() {
                if ($(this).is('#whtPct')) {
                    const globalWhtPct = parseFloat($(this).val()) || 0;
                    $('#purchaseTableBody tr').each(function() {
                        $(this).find('.item-wht-percent').val(globalWhtPct);
                        recalcRow($(this));
                    });
                }
                recalcAll();
            });

            // ==================== EXCEL KEYBOARD NAVIGATION (ENTER -> NEXT CELL / NEXT ROW) ====================
            $(document).on('keydown', '.sales-table input', function(e) {
                if (e.which === 13) { // ENTER KEY
                    e.preventDefault();
                    const $input = $(this);
                    const $row = $input.closest('tr');

                    if ($input.hasClass('main-qty-input')) {
                        $row.find('.item-retail-value').focus().select();
                    } else if ($input.hasClass('item-retail-value')) {
                        $row.find('.item-trade-value').focus().select();
                    } else if ($input.hasClass('item-trade-value')) {
                        $row.find('.item-disc-percent').focus().select();
                    } else if ($input.hasClass('item-disc-percent')) {
                        $row.find('.item-disc-amt').focus().select();
                    } else if ($input.hasClass('item-disc-amt')) {
                        if ($row.find('.item-gst-percent').length) {
                            $row.find('.item-gst-percent').focus().select();
                        } else {
                            const $nextRow = $row.next('tr');
                            if ($nextRow.length) {
                                $nextRow.find('.product-select2').select2('open');
                            } else {
                                const $newRow = addBlankRow();
                                setTimeout(() => { $newRow.find('.product-select2').select2('open'); }, 50);
                            }
                        }
                    } else if ($input.hasClass('item-gst-percent')) {
                        if ($row.find('.item-wht-percent').length) {
                            $row.find('.item-wht-percent').focus().select();
                        } else {
                            const $nextRow = $row.next('tr');
                            if ($nextRow.length) {
                                $nextRow.find('.product-select2').select2('open');
                            } else {
                                const $newRow = addBlankRow();
                                setTimeout(() => { $newRow.find('.product-select2').select2('open'); }, 50);
                            }
                        }
                    } else if ($input.hasClass('item-wht-percent')) {
                        // WHT % -> Next Row's Product or Create New Row
                        const $nextRow = $row.next('tr');
                        if ($nextRow.length) {
                            $nextRow.find('.product-select2').select2('open');
                        } else {
                            const $newRow = addBlankRow();
                            setTimeout(() => {
                                $newRow.find('.product-select2').select2('open');
                            }, 50);
                        }
                    }
                }
            });

            function parsePieceSizeSpec(sizeStr, fallbackGrams = 0) {
                const raw = String(sizeStr || '').trim();
                if (raw && raw !== '-') {
                    const m = raw.match(/^(\d+(?:\.\d+)?)\s*(kg|kgs|kilogram|kilograms|gm|gms|grm|grms|g|gram|grams|mg|milligram|milligrams|ton|tons|tonne|tonnes|t|ml|milliliter|milliliters|l|ltr|ltrs|litre|liter|litres|liters)$/i);
                    if (m) {
                        const val = parseFloat(m[1]) || 0;
                        const u = m[2].toLowerCase();
                        if (val > 0) {
                            if (['kg', 'kgs', 'kilogram', 'kilograms'].includes(u)) return { kind: 'weight', baseUnitVal: val * 1000, rawLabel: raw };
                            if (['ton', 'tons', 'tonne', 'tonnes', 't'].includes(u)) return { kind: 'weight', baseUnitVal: val * 1000000, rawLabel: raw };
                            if (['mg', 'milligram', 'milligrams'].includes(u)) return { kind: 'weight', baseUnitVal: val / 1000, rawLabel: raw };
                            if (['gm', 'gms', 'grm', 'grms', 'g', 'gram', 'grams'].includes(u)) return { kind: 'weight', baseUnitVal: val, rawLabel: raw };
                            if (['l', 'ltr', 'ltrs', 'litre', 'liter', 'litres', 'liters'].includes(u)) return { kind: 'volume', baseUnitVal: val * 1000, rawLabel: raw };
                            if (['ml', 'milliliter', 'milliliters'].includes(u)) return { kind: 'volume', baseUnitVal: val, rawLabel: raw };
                        }
                    }
                    if (/^\d+(?:\.\d+)?$/.test(raw)) {
                        const val = parseFloat(raw) || 0;
                        if (val > 0) return { kind: 'weight', baseUnitVal: val, rawLabel: `${raw}gm` };
                    }
                    return { kind: 'text', baseUnitVal: 0, rawLabel: raw };
                }
                const fb = parseFloat(fallbackGrams) || 0;
                if (fb > 0) {
                    const lbl = fb >= 1000 ? `${parseFloat((fb / 1000).toFixed(3))}kg` : `${parseFloat(fb.toFixed(3))}gm`;
                    return { kind: 'weight', baseUnitVal: fb, rawLabel: lbl };
                }
                return { kind: 'none', baseUnitVal: 0, rawLabel: '' };
            }

            function formatTotalMeasure(kind, totalBaseVal) {
                if (!totalBaseVal || totalBaseVal <= 0) return '—';
                const fmt = (n) => parseFloat(n.toFixed(3)).toString();
                if (kind === 'weight') {
                    const totalGrams = Math.round(totalBaseVal);
                    if (totalGrams >= 1000) {
                        const wholeKg = Math.floor(totalGrams / 1000);
                        const remGm = totalGrams % 1000;
                        return remGm > 0 ? `${wholeKg} KG ${remGm} GM` : `${wholeKg} KG`;
                    }
                    return `${fmt(totalBaseVal)} GM`;
                }
                if (kind === 'volume') {
                    return totalBaseVal >= 1000 ? `${fmt(totalBaseVal / 1000)} L` : `${fmt(totalBaseVal)} ML`;
                }
                return '—';
            }

            function updateRowSizeDisplay($row) {
                const qtyStr = String($row.find('.main-qty-input').val() || '0').trim();
                const qty = parseFloat(qtyStr) || 0;
                const unitVal = ($row.find('.unit-input-val').val() || $row.find('.unit-toggle-btn').attr('data-unit') || '').toLowerCase();
                const ppb = parseFloat($row.find('.hidden-pieces-per-box').val()) || parseFloat($row.data('pieces_per_box')) || 1;
                const sizeMode = $row.find('.hidden-size-mode').val() || $row.data('sizemode') || '';
                const pieceSizeStr = $row.find('.hidden-piece-size').val() || $row.data('piece_size') || '';
                const weightPerPiece = parseFloat($row.data('weight_per_piece')) || 0;

                const $disp = $row.find('.total-size-display');
                const $sub = $row.find('.total-size-sub');

                // Weight-based products entered directly in Kg / Gm
                if (unitVal === 'kg' || unitVal === 'gm' || unitVal === 'g') {
                    const grams = (unitVal === 'kg') ? (qty * 1000) : qty;
                    $disp.text(qty > 0 ? formatTotalMeasure('weight', grams) : '—');
                    $sub.text(qty > 0 ? `${qty} ${unitVal.toUpperCase()}` : '');
                    return { grams: Math.max(0, grams), ml: 0 };
                }

                const spec = parsePieceSizeSpec(pieceSizeStr, weightPerPiece);
                const isPiece = ['pcs', 'piece', 'pieces'].includes(unitVal);
                const isCarton = ['carton', 'ctn', 'bundal', 'box'].includes(unitVal) || (!isPiece && ['by_cartons', 'by_bandal'].includes(sizeMode));

                let totalPieces = qty;
                if (isCarton && !isPiece) {
                    let s = qtyStr;
                    if (s.startsWith('.')) s = '0' + s;
                    if (s.includes('.')) {
                        const parts = s.split('.');
                        const b = parseInt(parts[0], 10) || 0;
                        const l = parseInt(parts[1], 10) || 0;
                        totalPieces = (b * ppb) + l;
                    } else {
                        totalPieces = (parseInt(s, 10) || 0) * ppb;
                    }
                }

                if (spec.kind === 'weight' && totalPieces > 0) {
                    const grams = totalPieces * spec.baseUnitVal;
                    $disp.text(formatTotalMeasure('weight', grams));
                    $sub.text(`${parseFloat(totalPieces.toFixed(3))} pcs × ${spec.rawLabel}`);
                    return { grams, ml: 0 };
                }
                if (spec.kind === 'volume' && totalPieces > 0) {
                    const ml = totalPieces * spec.baseUnitVal;
                    $disp.text(formatTotalMeasure('volume', ml));
                    $sub.text(`${parseFloat(totalPieces.toFixed(3))} pcs × ${spec.rawLabel}`);
                    return { grams: 0, ml };
                }
                if (spec.kind === 'text' && spec.rawLabel) {
                    $disp.text(spec.rawLabel);
                    $sub.text(totalPieces > 0 ? `${parseFloat(totalPieces.toFixed(3))} pcs` : '');
                    return { grams: 0, ml: 0 };
                }

                $disp.text('—');
                $sub.text(totalPieces > 0 && ppb > 1 && isCarton ? `${parseFloat(totalPieces.toFixed(3))} pcs` : '');
                return { grams: 0, ml: 0 };
            }

            function recalcRow($row, source = null) {
                const qtyStr = $row.find('.main-qty-input').val() || '0';
                const qty = parseFloat(qtyStr) || 0;
                let tradePrice = parseFloat($row.find('.trade-price-input').val()) || 0;
                let retailPrice = parseFloat($row.find('.retail-price-input').val()) || 0;
                let discPct = parseFloat($row.find('.item-disc-percent').val()) || 0;
                if (discPct > 100) {
                    discPct = 100;
                    $row.find('.item-disc-percent').val('100.00');
                }
                if (discPct < 0) {
                    discPct = 0;
                    $row.find('.item-disc-percent').val('0.00');
                }
                let discAmt = parseFloat($row.find('.item-disc-amt').val()) || 0;
                const gstPct = parseFloat($row.find('.item-gst-percent').val()) || 0;
                const isThirdSchedule = $row.find('.hidden-is-third-schedule').val() === '1';

                const unitVal = ($row.find('.unit-input-val').val() || '').toLowerCase();
                const ppb = parseFloat($row.find('.hidden-pieces-per-box').val()) || 1;
                const pieces_per_m2 = parseFloat($row.find('.hidden-pieces-per-m2').val()) || 0;
                const sizeMode = $row.find('.hidden-size-mode').val();

                let tradeVal = 0;
                let retailVal = 0;
                const isPiece = (unitVal === 'pcs' || unitVal === 'piece' || unitVal === 'pieces');
                const isCarton = (unitVal === 'carton' || unitVal === 'ctn' || unitVal === 'box' || (!isPiece && ['by_cartons', 'by_bandal'].includes(sizeMode)));

                let boxes = 0;
                let loose = 0;
                let effectiveQty = qty;

                if (sizeMode === 'by_size') {
                    effectiveQty = (pieces_per_m2 || 1) * qty;
                } else if (unitVal === 'gm' || unitVal === 'g') {
                    effectiveQty = qty / 1000.0;
                } else if (isPiece) {
                    effectiveQty = qty;
                    const bQty = ppb > 1 ? Math.floor(qty / ppb) : 0;
                    $row.find('.hidden-boxes-qty').val(bQty);
                    $row.find('.hidden-loose-qty').val(qty);
                } else if (isCarton) {
                    let s = qtyStr.trim();
                    if (s.startsWith('.')) s = '0' + s;
                    if (s.includes('.')) {
                        const parts = s.split('.');
                        boxes = parseInt(parts[0]) || 0;
                        loose = parseInt(parts[1]) || 0;
                    } else {
                        boxes = parseInt(s) || 0;
                    }
                    $row.find('.hidden-boxes-qty').val(boxes);
                    $row.find('.hidden-loose-qty').val(loose);
                    effectiveQty = boxes + (ppb > 0 ? (loose / ppb) : 0);
                    if (effectiveQty <= 0 && qty > 0) effectiveQty = qty;
                }

                // Retail Value Handling (Support manual override)
                if (source === 'retail_val') {
                    retailVal = parseFloat($row.find('.item-retail-value').val()) || 0;
                    if (effectiveQty > 0) {
                        retailPrice = retailVal / effectiveQty;
                        $row.find('.retail-price-input').val(retailPrice.toFixed(2));
                    }
                } else {
                    if (isCarton && ppb > 0) {
                        const pieceRetail = (retailPrice / ppb);
                        retailVal = (boxes * retailPrice) + (loose * pieceRetail);
                    } else {
                        retailVal = effectiveQty * retailPrice;
                    }
                    $row.find('.item-retail-value').val(retailVal.toFixed(2));
                }

                // Trade Value Handling (Support manual override)
                if (source === 'trade_val') {
                    tradeVal = parseFloat($row.find('.item-trade-value').val()) || 0;
                    if (effectiveQty > 0) {
                        tradePrice = tradeVal / effectiveQty;
                        $row.find('.trade-price-input').val(tradePrice.toFixed(2));
                    }
                } else {
                    if (isCarton && ppb > 0) {
                        const pieceTrade = (tradePrice / ppb);
                        tradeVal = (boxes * tradePrice) + (loose * pieceTrade);
                    } else {
                        tradeVal = effectiveQty * tradePrice;
                    }
                    $row.find('.item-trade-value').val(tradeVal.toFixed(2));
                }

                // Discount Handling
                if (source === 'disc_amt') {
                    discAmt = parseFloat($row.find('.item-disc-amt').val()) || 0;
                    discPct = tradeVal > 0 ? ((discAmt / tradeVal) * 100) : 0;
                    $row.find('.item-disc-percent').val(discPct.toFixed(2));
                } else {
                    discAmt = tradeVal * (discPct / 100);
                    $row.find('.item-disc-amt').val(discAmt.toFixed(2));
                }

                const valAfterDisc = Math.max(0, tradeVal - discAmt);

                let stRetail = 0;
                let stTrade = 0;

                if (isThirdSchedule) {
                    stRetail = retailVal * (gstPct / 100);
                    stTrade = 0;
                } else {
                    stRetail = 0;
                    stTrade = valAfterDisc * (gstPct / 100);
                }

                const totalGst = stRetail + stTrade;
                const beforeWht = valAfterDisc + totalGst;
                const rowWhtPct = parseFloat($row.find('.item-wht-percent').val()) || 0;
                const rowWhtAmt = beforeWht * (rowWhtPct / 100);
                const lineTotal = beforeWht + rowWhtAmt;

                $row.find('.item-val-after-disc').val(valAfterDisc.toFixed(2));
                $row.find('.item-st-retail').val(stRetail.toFixed(2));
                $row.find('.item-st-trade').val(stTrade.toFixed(2));
                $row.find('.item-gst-amt').val(totalGst.toFixed(2));
                $row.find('.item-excl-gst-amt').val(valAfterDisc.toFixed(2));
                $row.find('.item-wht-amt').val(rowWhtAmt.toFixed(2));
                $row.find('.row-total').val(lineTotal.toFixed(2));
                updateRowSizeDisplay($row);
            }

            function recalcAll() {
                let subtotal = 0;
                let totalTradeVal = 0;
                let totalRetailVal = 0;
                let totalLineDiscount = 0;
                let totalValAfterDisc = 0;
                let totalStRetail = 0;
                let totalStTrade = 0;
                let totalGstAmount = 0;
                let totalItemWht = 0;
                let totalQty = 0;
                let totalGrams = 0;
                let totalMl = 0;
                let rowCount = 0;

                $('#purchaseTableBody tr').each(function() {
                    const sizeStats = updateRowSizeDisplay($(this));
                    totalGrams += sizeStats.grams;
                    totalMl += sizeStats.ml;
                    const rowTotal = parseFloat($(this).find('.row-total').val()) || 0;
                    const rowTradeVal = parseFloat($(this).find('.item-trade-value').val()) || 0;
                    const rowRetailVal = parseFloat($(this).find('.item-retail-value').val()) || 0;
                    const rowDiscAmt = parseFloat($(this).find('.item-disc-amt').val()) || 0;
                    const rowValAfterDisc = parseFloat($(this).find('.item-val-after-disc').val()) || 0;
                    const rowStRetail = parseFloat($(this).find('.item-st-retail').val()) || 0;
                    const rowStTrade = parseFloat($(this).find('.item-st-trade').val()) || 0;
                    const rowGstAmt = parseFloat($(this).find('.item-gst-amt').val()) || 0;
                    const rowWhtAmt = parseFloat($(this).find('.item-wht-amt').val()) || 0;
                    const rowQty = parseFloat($(this).find('.main-qty-input').val()) || 0;

                    subtotal += rowTotal;
                    totalTradeVal += rowTradeVal;
                    totalRetailVal += rowRetailVal;
                    totalLineDiscount += rowDiscAmt;
                    totalValAfterDisc += rowValAfterDisc;
                    totalStRetail += rowStRetail;
                    totalStTrade += rowStTrade;
                    totalGstAmount += rowGstAmt;
                    totalItemWht += rowWhtAmt;
                    totalQty += rowQty;
                    rowCount++;
                });

                $('#footItemCount').text(rowCount);
                $('#footQtyTotal').text(Number.isInteger(totalQty) ? totalQty : parseFloat(totalQty.toFixed(3)));
                const sizeParts = [];
                if (totalGrams > 0) sizeParts.push(formatTotalMeasure('weight', totalGrams));
                if (totalMl > 0) sizeParts.push(formatTotalMeasure('volume', totalMl));
                $('#footSizeTotal').text(sizeParts.length ? sizeParts.join(' | ') : '—');
                $('#totalAmount').text(subtotal.toFixed(2));
                $('#tSub').text(totalTradeVal.toFixed(2));
                $('#subtotalInput').val(subtotal.toFixed(2));

                $('#tRetailValue').text(totalRetailVal.toFixed(2));
                $('#retailValueInput').val(totalRetailVal.toFixed(2));

                $('#tTradeValue').text(totalTradeVal.toFixed(2));
                $('#tradeValueInput').val(totalTradeVal.toFixed(2));

                $('#tLineDisc').text(totalLineDiscount.toFixed(2));

                $('#tValueAfterDisc').text(totalValAfterDisc.toFixed(2));
                $('#valueAfterDiscInput').val(totalValAfterDisc.toFixed(2));

                $('#tStRetail').text(totalStRetail.toFixed(2));
                $('#stRetailInput').val(totalStRetail.toFixed(2));

                $('#tStTrade').text(totalStTrade.toFixed(2));
                $('#stTradeInput').val(totalStTrade.toFixed(2));

                $('#tExclusiveGst').text(totalValAfterDisc.toFixed(2));
                $('#exclusiveGstInput').val(totalValAfterDisc.toFixed(2));

                $('#tGstAmount').text(totalGstAmount.toFixed(2));
                $('#totalGstInput').val(totalGstAmount.toFixed(2));
                $('#tWhtAmount').text(totalItemWht.toFixed(2));

                let orderDiscount = parseFloat($('#billDiscount').val()) || 0;
                let billDiscPct = parseFloat($('#billDiscountPct').val()) || 0;

                if ($(document.activeElement).is('#billDiscountPct')) {
                    orderDiscount = totalValAfterDisc > 0 ? (totalValAfterDisc * billDiscPct) / 100 : 0;
                    $('#billDiscount').val(orderDiscount.toFixed(2));
                } else if ($(document.activeElement).is('#billDiscount')) {
                    billDiscPct = totalValAfterDisc > 0 ? (orderDiscount / totalValAfterDisc) * 100 : 0;
                    $('#billDiscountPct').val(billDiscPct.toFixed(2));
                }
                $('#discountInput').val(orderDiscount.toFixed(2));

                const extraCost = parseFloat($('#extraCost').val()) || 0;
                $('#freightInput').val(extraCost.toFixed(2));

                // Amount (Before WHT) = Value After Disc + Total GST
                const totalBeforeWht = totalValAfterDisc + totalGstAmount;
                $('#tTotalBeforeWht').text(totalBeforeWht.toFixed(2));

                // WHT (Withholding Tax) synced with per-item WHT column
                let whtPct = parseFloat($('#whtPct').val()) || 0;
                let whtAmount = parseFloat($('#whtAmount').val()) || 0;

                if ($(document.activeElement).is('#whtPct')) {
                    whtAmount = totalItemWht;
                    $('#whtAmount').val(whtAmount.toFixed(2));
                } else if ($(document.activeElement).is('#whtAmount')) {
                    whtPct = totalBeforeWht > 0 ? (whtAmount / totalBeforeWht) * 100 : 0;
                    $('#whtPct').val(whtPct.toFixed(2));
                } else {
                    whtAmount = totalItemWht;
                    whtPct = totalBeforeWht > 0 ? (whtAmount / totalBeforeWht) * 100 : (parseFloat($('.item-wht-percent').first().val()) || 0.1);
                    $('#whtAmount').val(whtAmount.toFixed(2));
                    $('#whtPct').val(whtPct.toFixed(2));
                }

                const net = Math.max(0, totalBeforeWht + whtAmount + extraCost - orderDiscount);

                $('#tPayable').text(net.toFixed(2));
                $('#tPayableLeft').text(net.toFixed(2));
                $('#netAmountInput').val(net.toFixed(2));
                $('#totalAmount').text(subtotal.toFixed(2));

                // Live Formula Breakdown
                $('#tBreakValAfterDisc').text(totalValAfterDisc.toFixed(2));
                $('#tBreakGst').text(totalGstAmount.toFixed(2));
                $('#tBreakBeforeWht').text(totalBeforeWht.toFixed(2));
                $('#tBreakWht').text(whtAmount.toFixed(2));
                $('#tBreakFreight').text(extraCost.toFixed(2));
                $('#tBreakDisc').text(orderDiscount.toFixed(2));

                const prevBal = parseFloat($('#tPrev').text()) || 0;
                let totalPaid = 0;
                $('.payment-amount').each(function() {
                    totalPaid += parseFloat($(this).val()) || 0;
                });
                const totalPayable = prevBal + net;
                const balanceDue = totalPayable - totalPaid;
                
                $('#totalPaid').text(totalPaid.toFixed(2));
                $('#tPaidSummary').text(totalPaid.toFixed(2));
                $('#tTotalPayable').text(totalPayable.toFixed(2));
                $('#tBalanceDue').text(balanceDue.toFixed(2));
            }

            // Payment rows logic
            $('#btnAddPayment').on('click', function() {
                const row = `
                <div class="d-flex gap-2 align-items-center mb-2 payment-row">
                    <div class="flex-grow-1">
                        <select class="form-select form-select-sm rv-account fw-semibold" name="payment_account_id[]">
                            <option value="">-- Select Account --</option>
                            @foreach ($accounts as $acc)
                                <option value="{{ $acc->id }}">{{ $acc->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group input-group-sm" style="width: 170px;">
                        <span class="input-group-text bg-light fw-bold text-muted">Rs</span>
                        <input type="number" step="0.01" class="form-control text-end fw-bold payment-amount" name="payment_amount[]" placeholder="0.00" value="0">
                    </div>
                    <button type="button" class="btn btn-outline-danger btn-sm px-2 remove-payment" title="Remove Account">
                        <i class="fas fa-times"></i>
                    </button>
                </div>`;
                $('#paymentWrapper').append(row);
            });

            $(document).on('click', '.remove-payment', function() {
                $(this).closest('.payment-row').remove();
                recalcPayments();
            });

            $(document).on('input', '.payment-amount', function() {
                recalcPayments();
            });

            function recalcPayments() {
                let total = 0;
                $('.payment-amount').each(function() {
                    total += parseFloat($(this).val()) || 0;
                });
                $('#totalPaid').text(total.toFixed(2));
                $('#tPaidSummary').text(total.toFixed(2));
                recalcAll();
            }

            function normalizeDiscountInput() {
                recalcAll();
            }

            // Draft Save vs Confirm buttons on Edit
            $('#btnSaveDraftEdit').on('click', function() {
                $('#action').val('save_only');
            });

            $('#btnConfirmEdit').on('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Confirm Purchase?',
                    text: 'This will finalize the purchase, add stock, and post vendor & account ledgers.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#16A34A',
                    cancelButtonColor: '#64748B',
                    confirmButtonText: 'Yes, Confirm Purchase!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#action').val('confirm');
                        $('#purchaseForm').submit();
                    }
                });
            });

            $('#purchaseForm').on('submit', function(e) {
                normalizeDiscountInput();

                @if(auth()->user()->isSuperAdmin())
                const selectedBranch = $('#branchSelect').val();
                if (!selectedBranch) {
                    e.preventDefault();
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Branch Required',
                            text: 'Please select a branch before saving this purchase.'
                        });
                    } else {
                        alert('Please select a branch before saving this purchase.');
                    }
                    $('#branchSelect').focus();
                    return false;
                }
                @endif

                let hasPaymentError = false;
                let totalPaid = 0;
                const netAmount = parseFloat($('#netAmountInput').val()) || 0;

                $('.payment-row').each(function(index) {
                    const $row = $(this);
                    const $acc = $row.find('.rv-account');
                    const $amt = $row.find('.payment-amount');
                    const accVal = $acc.val();
                    const amtVal = parseFloat($amt.val() || '0') || 0;

                    if (amtVal < 0) {
                        hasPaymentError = true;
                        $amt.addClass('is-invalid border-danger').focus();
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Invalid Payment Amount',
                                text: 'Payment amount cannot be negative in payment row #' + (index + 1) + '.'
                            });
                        } else {
                            alert('Payment amount cannot be negative in payment row #' + (index + 1) + '.');
                        }
                        return false;
                    }

                    if (amtVal > 0) {
                        if (!accVal || accVal === '') {
                            hasPaymentError = true;
                            $acc.addClass('is-invalid border-danger').focus();
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Payment Account Missing',
                                    text: 'When paying now, please select a valid payment account for payment row #' + (index + 1) + '.'
                                });
                            } else {
                                alert('When paying now, please select a valid payment account for payment row #' + (index + 1) + '.');
                            }
                            return false;
                        } else {
                            $acc.removeClass('is-invalid border-danger');
                            $amt.removeClass('is-invalid border-danger');
                        }
                        totalPaid += amtVal;
                    } else {
                        $acc.removeClass('is-invalid border-danger');
                        $amt.removeClass('is-invalid border-danger');
                    }
                });

                if (hasPaymentError) {
                    e.preventDefault();
                    return false;
                }

                if (totalPaid > netAmount && netAmount > 0) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Overpayment Not Allowed',
                            text: 'Total paid amount (Rs ' + totalPaid.toFixed(2) + ') cannot exceed Net Bill Amount (Rs ' + netAmount.toFixed(2) + ').'
                        });
                    } else {
                        alert('Total paid amount cannot exceed Net Bill Amount.');
                    }
                    e.preventDefault();
                    return false;
                }
            });

            // --- Product Tracking for Purchase (Exact Persistence: Simple / Batch / Serial) ---
            window.checkAndOpenProductTracking = function($row, productId, warehouseId) {
                if (!productId) return;
                warehouseId = warehouseId || $row.find('.row-warehouse-select').val() || $('#warehouseSelect').val() || 1;

                const url = '{{ route("product.tracking_info", ["id" => "__ID__"]) }}'.replace('__ID__', productId);
                $.get(url, { warehouse_id: warehouseId }).done(function(res) {
                    if (!res.success) return;

                    const trackingType = res.tracking_type || 'simple';
                    $row.find('.tracking-type-hidden').val(trackingType);

                    if (trackingType === 'batch') {
                        openBatchSelectModal($row, res.all_batches || [], res.product_name);
                    } else if (trackingType === 'serial') {
                        openSerialSelectModal($row, res.product_name);
                    } else {
                        // Simple Product or Unlocked Product
                        let trackingHtml = '<span class="badge bg-light text-muted border tracking-badge me-1" style="font-size:0.68rem;"><i class="fas fa-box me-1"></i>Simple</span>';
                        if (!res.has_transactions) {
                            trackingHtml += `<button type="button" class="btn btn-outline-secondary btn-xs py-0 px-1 btn-make-serial" style="font-size:10px;" title="Track this product by Serial / IMEI"><i class="fas fa-barcode"></i> Serial</button> `;
                            trackingHtml += `<button type="button" class="btn btn-outline-info btn-xs py-0 px-1 btn-make-batch" style="font-size:10px;" title="Track this product by Batch"><i class="fas fa-layer-group"></i> Batch</button>`;
                        }
                        $row.find('.row-tracking-badges').html(trackingHtml);
                        $row.find('.main-qty-input').focus().select();
                    }
                });
            };

            // Switch to Serial or Batch directly from row
            $(document).on('click', '.btn-make-serial', function(e) {
                e.preventDefault();
                const $row = $(this).closest('tr');
                const pName = $row.find('.product-select2 option:selected').text().split('(')[0].trim() || 'Selected Product';
                $row.find('.tracking-type-hidden').val('serial');
                openSerialSelectModal($row, pName);
            });

            $(document).on('click', '.btn-make-batch', function(e) {
                e.preventDefault();
                const $row = $(this).closest('tr');
                const pName = $row.find('.product-select2 option:selected').text().split('(')[0].trim() || 'Selected Product';
                $row.find('.tracking-type-hidden').val('batch');
                openBatchSelectModal($row, [], pName);
            });

            // Open Purchase Batch Modal
            function openBatchSelectModal($row, allBatches, productName) {
                const rowIndex = $('#purchaseTableBody tr').index($row);
                $('#activeBatchRowIndex').val(rowIndex);

                if (productName) {
                    $('#modalBatchProductName').text(productName);
                }

                // Populate Existing Batches Restock Dropdown
                const $select = $('#selectExistingBatch');
                $select.empty().append('<option value="">-- Create New Batch Below --</option>');
                
                if (allBatches && allBatches.length > 0) {
                    $('#existingBatchContainer').show();
                    allBatches.forEach(b => {
                        const optText = b.batch_no + ' (Exp: ' + (b.expiry_date || 'N/A') + ', Qty: ' + b.qty + ')';
                        const $opt = $('<option></option>')
                            .val(b.batch_no)
                            .text(optText)
                            .attr('data-mfg', b.mfg_date || '')
                            .attr('data-exp', b.expiry_date || '');
                        $select.append($opt);
                    });
                } else {
                    $('#existingBatchContainer').hide();
                }

                // Pre-fill existing values from row if any
                const existingBatchNo = $row.find('.batch-no-hidden').val() || '';
                const existingMfg = $row.find('.mfg-date-hidden').val() || '';
                const existingExp = $row.find('.exp-date-hidden').val() || '';

                $('#inputBatchNo').val(existingBatchNo);
                $('#inputBatchMfgDate').val(existingMfg);
                $('#inputBatchExpiryDate').val(existingExp);

                if (existingBatchNo && $select.find(`option[value="${existingBatchNo}"]`).length) {
                    $select.val(existingBatchNo);
                } else {
                    $select.val('');
                }

                $('#modalSelectBatch').modal('show');
                setTimeout(() => $('#inputBatchNo').focus(), 300);
            }

            // When user picks an existing batch from dropdown
            $(document).on('change', '#selectExistingBatch', function() {
                const bVal = $(this).val();
                if (bVal) {
                    const $opt = $(this).find(':selected');
                    $('#inputBatchNo').val(bVal);
                    $('#inputBatchMfgDate').val($opt.attr('data-mfg') || '');
                    $('#inputBatchExpiryDate').val($opt.attr('data-exp') || '');
                }
            });

            // Save Batch Info Button
            $(document).on('click', '#btnSaveBatchInfo', function() {
                const batchNo = $('#inputBatchNo').val().trim();
                const mfgDate = $('#inputBatchMfgDate').val();
                const expDate = $('#inputBatchExpiryDate').val();
                const rowIndex = $('#activeBatchRowIndex').val();
                const $row = $('#purchaseTableBody tr').eq(rowIndex);

                if (!batchNo) {
                    Swal.fire('Required', 'Please enter a Batch Number.', 'warning');
                    return;
                }

                if ($row.length) {
                    $row.find('.batch-no-hidden').val(batchNo);
                    $row.find('.mfg-date-hidden').val(mfgDate);
                    $row.find('.exp-date-hidden').val(expDate);

                    // Update tracking badges display on row
                    let expText = expDate ? ` (Exp: ${expDate})` : '';
                    let badgeHtml = `<span class="badge bg-info text-dark tracking-badge" style="cursor:pointer; font-size:0.72rem;" title="Click to edit batch"><i class="fas fa-layer-group me-1"></i>Batch: ${batchNo}${expText}</span>`;
                    $row.find('.row-tracking-badges').html(badgeHtml);

                    $('#modalSelectBatch').modal('hide');
                    $row.find('.main-qty-input').focus().select();
                }
            });

            // Open Purchase Serial / IMEI Modal
            let currentPurchaseSerials = [];
            function openSerialSelectModal($row, productName) {
                const rowIndex = $('#purchaseTableBody tr').index($row);
                $('#activeSerialRowIndex').val(rowIndex);

                if (productName) {
                    $('#modalSerialProductName').text(productName);
                }

                // Pre-selected/entered serials if any
                currentPurchaseSerials = [];
                try {
                    const raw = $row.find('.serials-hidden').val();
                    if (raw) {
                        currentPurchaseSerials = Array.isArray(raw) ? raw : JSON.parse(raw);
                    }
                } catch(e) {}

                renderEnteredSerialsList();
                $('#modalSelectSerial').modal('show');
                setTimeout(() => $('#inputSingleSerial').focus(), 300);
            }

            function renderEnteredSerialsList() {
                let html = '';
                if (!currentPurchaseSerials || currentPurchaseSerials.length === 0) {
                    html = '<div class="text-muted text-center w-100 py-3 small">No IMEIs added yet. Scan barcode or paste IMEIs above.</div>';
                } else {
                    currentPurchaseSerials.forEach((sNum, idx) => {
                        html += `
                            <span class="badge bg-light text-dark border p-2 d-flex align-items-center gap-1 font-monospace" style="font-size:0.82rem;">
                                <i class="fas fa-barcode text-success"></i> ${sNum}
                                <i class="fas fa-times text-danger remove-serial-item ms-1" data-index="${idx}" style="cursor:pointer;" title="Remove IMEI"></i>
                            </span>`;
                    });
                }
                $('#enteredSerialsContainer').html(html);
                $('#purchaseSerialCount').text(currentPurchaseSerials.length);
            }

            // Single Serial Add / Scan (on Enter or Button click)
            function addSingleSerialFromInput() {
                const sNum = $('#inputSingleSerial').val().trim();
                if (!sNum) return;

                if (currentPurchaseSerials.includes(sNum)) {
                    Swal.fire('Duplicate', 'This IMEI / Serial number is already added.', 'warning');
                    $('#inputSingleSerial').val('').focus();
                    return;
                }

                currentPurchaseSerials.push(sNum);
                renderEnteredSerialsList();
                $('#inputSingleSerial').val('').focus();
            }

            $(document).on('keydown keypress', '#inputSingleSerial', function(e) {
                if (e.which === 13) {
                    e.preventDefault();
                    e.stopPropagation();
                    addSingleSerialFromInput();
                }
            });

            $(document).on('click', '#btnAddSingleSerial', function() {
                addSingleSerialFromInput();
            });

            // Bulk Serial Add
            $(document).on('click', '#btnApplyBulkSerials', function() {
                const text = $('#inputBulkSerials').val();
                if (!text || !text.trim()) return;

                // Split by newline or comma
                const items = text.split(/[\n,]+/).map(s => s.trim()).filter(s => s.length > 0);

                items.forEach(sNum => {
                    if (!currentPurchaseSerials.includes(sNum)) {
                        currentPurchaseSerials.push(sNum);
                    }
                });

                renderEnteredSerialsList();
                $('#inputBulkSerials').val('');
            });

            // Remove Single Serial Badge
            $(document).on('click', '.remove-serial-item', function() {
                const idx = $(this).data('index');
                if (idx !== undefined) {
                    currentPurchaseSerials.splice(idx, 1);
                    renderEnteredSerialsList();
                }
            });

            // Clear All Serials
            $(document).on('click', '#btnClearAllSerials', function() {
                currentPurchaseSerials = [];
                renderEnteredSerialsList();
            });

            // Apply Selected Serials Button
            $(document).on('click', '#btnApplySelectedSerials', function() {
                const rowIndex = parseInt($('#activeSerialRowIndex').val(), 10);
                const $row = $('#purchaseTableBody tr').eq(rowIndex);

                if ($row.length) {
                    $row.find('.serials-hidden').val(JSON.stringify(currentPurchaseSerials));
                    $row.find('.tracking-type-hidden').val('serial');

                    // Auto update qty in row based on entered IMEIs count
                    if (currentPurchaseSerials.length > 0) {
                        $row.find('.main-qty-input').val(currentPurchaseSerials.length);
                        recalcRow($row);
                        recalcAll();

                        let badgeHtml = `<span class="badge bg-secondary text-light tracking-badge" style="cursor:pointer; font-size:0.72rem;" title="${currentPurchaseSerials.join(', ')}"><i class="fas fa-barcode me-1"></i>${currentPurchaseSerials.length} IMEI(s)</span>`;
                        $row.find('.row-tracking-badges').html(badgeHtml);
                    } else {
                        $row.find('.row-tracking-badges').html('<span class="badge bg-light text-muted border tracking-badge" style="cursor:pointer; font-size:0.68rem;" title="Click to add IMEIs"><i class="fas fa-barcode me-1"></i>Add Serial</span>');
                    }

                    $('#modalSelectSerial').modal('hide');
                    $row.find('.price').focus().select();
                }
            });

            // Re-open Batch or Serial Modal on clicking tracking badge
            $(document).on('click', '.tracking-badge', function() {
                const $row = $(this).closest('tr');
                const tType = $row.find('.tracking-type-hidden').val();
                const pName = $row.find('.product-select2 option:selected').text().split('(')[0].trim() || 'Selected Product';
                if (tType === 'serial') {
                    openSerialSelectModal($row, pName);
                } else if (tType === 'batch') {
                    const pid = $row.find('.product-id-hidden').val();
                    checkAndOpenProductTracking($row, pid);
                }
            });

            // Initial Calculations on page load
            recalcPayments();
            recalcAll();
        });
    </script>
@include('admin_panel.purchase.partials.tax_type_selector_modal')
@include('admin_panel.purchase.item_discount_split_modal')
@include('admin_panel.partials.location_selector_script')
@endsection
