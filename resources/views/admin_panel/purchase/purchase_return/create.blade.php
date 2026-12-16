@extends('admin_panel.layout.app')

@section('content')
    <style>
        :root {
            --pos-bg: #F1F5F9;
            --pos-surface: #FFFFFF;
            --pos-border: #CBD5E1;
            --pos-text: #0F172A;
            --pos-muted: #64748B;
            --pos-blue: #2563EB;
            --pos-blue-soft: #EFF6FF;
            --pos-red: #DC2626;
            --pos-green: #16A34A;
        }

        body {
            background-color: var(--pos-bg);
            color: var(--pos-text);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            font-size: 13px;
        }

        .pos-page {
            padding: 10px 14px 30px;
            max-width: 100%;
        }

        /* Header Bar */
        .pos-topbar {
            background: var(--pos-surface);
            border: 1px solid var(--pos-border);
            border-radius: 10px;
            padding: 10px 16px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
        }

        .btn-icon-back {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid var(--pos-border);
            background: #F8FAFC;
            color: var(--pos-text);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all .15s;
        }
        .btn-icon-back:hover {
            background: #E2E8F0;
            color: var(--pos-blue);
        }

        /* Compact Meta Strip */
        .pos-card {
            background: var(--pos-surface);
            border: 1px solid var(--pos-border);
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 10px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
        }

        .pos-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .3px;
            color: var(--pos-muted);
            margin-bottom: 4px;
            display: block;
        }

        .pos-input {
            height: 34px;
            font-size: 13px;
            font-weight: 500;
            border: 1px solid var(--pos-border);
            border-radius: 6px;
            padding: 4px 10px;
            color: var(--pos-text);
            background: #fff;
        }
        .pos-input:focus {
            border-color: var(--pos-blue);
            box-shadow: 0 0 0 2px rgba(37, 99, 235, .15);
            outline: none;
        }
        .pos-input[readonly] {
            background: #F8FAFC;
            color: #475569;
            font-weight: 600;
        }

        /* Strict Excel Grid Table */
        .pos-table-wrap {
            background: var(--pos-surface);
            border: 1px solid #94A3B8;
            border-radius: 8px;
            overflow-x: auto;
            margin-bottom: 12px;
        }

        .sales-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
            font-size: 13px;
        }

        .sales-table thead th {
            background: #E2E8F0;
            color: #1E293B;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .25px;
            padding: 8px 6px !important;
            border: 1px solid #94A3B8 !important;
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
        }

        .sales-table thead th.col-product,
        .sales-table tbody td.col-product {
            width: 210px !important;
            min-width: 210px !important;
            max-width: 210px !important;
            text-align: left !important;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sales-table tbody td {
            border: 1px solid #CBD5E1 !important;
            padding: 0 !important;
            height: 36px;
            vertical-align: middle;
            background: #FFFFFF;
        }

        .sales-table tbody tr:hover td {
            background: #F8FAFC;
        }

        .sales-table tbody td.cell-pad {
            padding: 4px 8px !important;
        }

        .sales-table tbody input.grid-input {
            width: 100%;
            height: 36px;
            border: none !important;
            border-radius: 0 !important;
            background: transparent;
            padding: 4px 8px;
            font-size: 13px;
            font-weight: 600;
            color: #0F172A;
            outline: none;
        }

        .sales-table tbody input.grid-input-edit {
            background: #EFF6FF !important;
            color: #1D4ED8 !important;
            font-weight: 700 !important;
        }
        .sales-table tbody input.grid-input-edit:focus {
            background: #FFFFFF !important;
            box-shadow: inset 0 0 0 2px var(--pos-blue) !important;
        }

        .sales-table tbody input.grid-input[readonly] {
            background: #F8FAFC;
            color: #475569;
            cursor: default;
        }

        .sales-table tfoot td {
            border: 1px solid #94A3B8 !important;
            background: #F8FAFC;
            padding: 7px 8px !important;
            font-weight: 700;
        }

        /* Bottom Summary Panel */
        .summary-box {
            background: var(--pos-surface);
            border: 1px solid var(--pos-border);
            border-radius: 10px;
            padding: 14px 16px;
            height: 100%;
        }

        .summary-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px 0;
            font-size: 13px;
            border-bottom: 1px dashed #E2E8F0;
        }
        .summary-line:last-child {
            border-bottom: none;
        }
    </style>

    <div class="pos-page">
        <form action="{{ route('purchase.return.store') }}" method="POST" id="returnForm">
            @csrf
            <input type="hidden" name="purchase_id" value="{{ $purchase->id }}">
            <input type="hidden" name="warehouse_id" value="{{ $purchase->warehouse_id ?? 1 }}">
            <input type="hidden" name="vendor_id" value="{{ $purchase->vendor_id }}">

            {{-- Top Bar --}}
            <div class="pos-topbar">
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('Purchase.home') }}" class="btn-icon-back" title="Back to Purchases">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <div>
                        <h5 class="mb-0 fw-bold text-dark" style="font-size: 16px;">
                            <i class="fas fa-undo-alt text-primary me-1"></i> Purchase Return
                        </h5>
                        <small class="text-muted">Original Bill: <strong>{{ $purchase->invoice_no }}</strong> ({{ $purchase->purchase_date ? \Carbon\Carbon::parse($purchase->purchase_date)->format('d M, Y') : $purchase->created_at->format('d M, Y') }})</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-outline-primary btn-sm fw-bold px-3" id="btnReturnAll">
                        <i class="fas fa-check-double me-1"></i> Return All
                    </button>
                    <a href="{{ route('Purchase.home') }}" class="btn btn-outline-secondary btn-sm fw-bold px-3">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary btn-sm fw-bold px-3">
                        <i class="fas fa-check-circle me-1"></i> Process Return
                    </button>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show py-2 px-3 mb-2" role="alert">
                    <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show py-2 px-3 mb-2" role="alert">
                    <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Invoice Header Strip --}}
            <div class="pos-card">
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="pos-label">Vendor / Supplier</label>
                        <input type="text" class="form-control pos-input" value="{{ optional($purchase->vendor)->name ?? 'Unknown Vendor' }}" readonly>
                    </div>
                    <div class="col-md-2">
                        <label class="pos-label">Reference / Invoice #</label>
                        <input type="text" name="reference" class="form-control pos-input" value="{{ $purchase->invoice_no ?? '' }}" readonly>
                    </div>
                    <div class="col-md-2">
                        <label class="pos-label">Return Date <span class="text-danger">*</span></label>
                        <input type="date" name="return_date" class="form-control pos-input" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-5">
                        <label class="pos-label">Return Reason / Notes</label>
                        <input type="text" name="return_reason" class="form-control pos-input" placeholder="e.g., Damaged goods, Expiry, Wrong item...">
                    </div>
                </div>
            </div>

            {{-- Excel-Style Return Grid --}}
            <div class="pos-table-wrap">
                <table class="sales-table" id="returnTable">
                    <thead>
                        <tr>
                            <th style="width: 36px;">#</th>
                            <th class="col-product">Item</th>
                            <th style="width: 110px;">Purchased</th>
                            <th style="width: 110px;">Remaining</th>
                            <th style="width: 100px;">Price</th>
                            <th style="width: 135px; background: #DBEAFE; color: #1E3A8A;">Return Qty</th>
                            <th style="width: 120px;">Total Amount</th>
                            <th style="width: 36px;"><i class="fas fa-times text-danger"></i></th>
                        </tr>
                    </thead>
                    <tbody id="returnItems">
                        @foreach ($purchaseItems as $index => $item)
                            @php
                                $remPieces = (float) ($item['qty'] ?? 0);
                                $origPieces = (float) ($item['original_qty'] ?? $remPieces);
                                $retPieces = (float) ($item['returned_qty'] ?? 0);
                                $ppb = (float) ($item['pieces_per_box'] ?? 1);
                            @endphp
                            <tr data-sizemode="{{ $item['size_mode'] ?? 'by_pieces' }}">
                                <td class="text-center fw-bold text-muted cell-pad">{{ $loop->iteration }}</td>

                                <td class="col-product cell-pad" title="{{ $item['item_name'] }}">
                                    <div class="fw-bold text-dark text-truncate" style="font-size: 12.5px;">{{ $item['item_name'] }}</div>
                                    <div class="text-muted" style="font-size: 10.5px;">
                                        {{ $item['item_code'] ?: 'SKU' }}
                                        @if ($ppb > 1)
                                            &bull; {{ $ppb }} pcs/box
                                        @endif
                                    </div>

                                    <input type="hidden" name="product_id[]" value="{{ $item['product_id'] }}">
                                    <input type="hidden" name="item_disc[]" class="item_disc" value="{{ $item['discount'] ?? 0 }}">
                                    <input type="hidden" name="unit[]" value="{{ $item['unit'] ?? 'pc' }}">
                                    <input type="hidden" name="size_mode[]" class="size-mode" value="{{ $item['size_mode'] ?? 'by_pieces' }}">
                                    <input type="hidden" name="pieces_per_m2[]" class="pieces-per-m2" value="{{ $item['pieces_per_m2'] ?? 0 }}">
                                    <input type="hidden" name="color[]" value="{{ $item['color'] }}">
                                    <input type="hidden" class="pieces-per-box" value="{{ $ppb }}">
                                    <input type="hidden" name="qty[]" class="quantity"
                                           value="0" min="0" max="{{ $remPieces }}"
                                           data-max="{{ $remPieces }}" data-original="{{ $origPieces }}"
                                           data-returned="{{ $retPieces }}">
                                </td>

                                <td class="text-center cell-pad">
                                    <span class="fw-semibold text-dark">{{ $item['purchased_box_display'] ?? $origPieces }}</span>
                                    <small class="text-muted d-block" style="font-size: 10px;">{{ $origPieces }} pcs</small>
                                </td>

                                <td class="text-center cell-pad">
                                    <span class="fw-bold {{ $remPieces > 0 ? 'text-success' : 'text-muted' }}">{{ $item['remaining_box_display'] ?? $remPieces }}</span>
                                    <small class="text-muted d-block" style="font-size: 10px;">
                                        {{ $remPieces }} pcs @if ($retPieces > 0) <span class="text-danger">(Ret: {{ $retPieces }})</span> @endif
                                    </small>
                                </td>

                                <td>
                                    <input type="number" name="price[]" step="0.01"
                                           class="grid-input text-end font-monospace price"
                                           value="{{ (float) $item['price'] }}" readonly>
                                </td>

                                <td>
                                    <input type="text" name="qty_box[]"
                                           class="grid-input grid-input-edit text-center font-monospace quantity-box"
                                           value="0"
                                           placeholder="{{ $ppb > 1 ? 'Box.Pc' : '0' }}"
                                           {{ $remPieces <= 0 ? 'readonly' : '' }}
                                           title="{{ $ppb > 1 ? 'Enter Box.Piece (e.g. 2.5) or click to fill max' : 'Enter pieces to return' }}">
                                </td>

                                <td>
                                    <input type="text" name="total[]"
                                           class="grid-input text-end font-monospace fw-bold row-total"
                                           value="0.00" readonly>
                                </td>

                                <td class="text-center cell-pad">
                                    <button type="button" class="btn btn-sm text-danger p-0 remove-row" title="Remove Item">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td class="text-center text-muted" style="font-size: 11px;">TOTAL</td>
                            <td class="text-secondary" style="font-size: 11.5px;"><span id="footItemCount">{{ count($purchaseItems) }}</span> Items</td>
                            <td colspan="3" class="text-end text-muted" style="font-size: 11.5px;">Total Pieces Returning: <span id="totalPieces" class="text-dark fw-bold">0</span></td>
                            <td class="text-center text-primary" style="font-size: 11.5px;" id="footReturnStatus">0% Returned</td>
                            <td class="text-end font-monospace text-primary" style="font-size: 13.5px;" id="footReturnTotal">0.00</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- Clean Bottom Summary & Refund Section --}}
            <div class="row g-3">
                <div class="col-md-7">
                    <div class="summary-box d-flex flex-column justify-content-between">
                        <div>
                            <label class="pos-label">Amount in Words</label>
                            <input type="text" name="total_amount_Words" id="amountInWords"
                                   class="form-control border-0 bg-light fw-bold text-primary fst-italic px-3 py-2"
                                   readonly value="Zero Rupees">
                        </div>

                        <div class="row g-2 mt-3 pt-3 border-top">
                            <div class="col-4">
                                <div class="p-2 rounded bg-light border text-center">
                                    <small class="text-muted d-block" style="font-size: 10.5px;">Original Bill</small>
                                    <strong class="text-dark font-monospace">Rs. {{ number_format($purchaseNetAmount, 2) }}</strong>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 rounded bg-light border text-center">
                                    <small class="text-muted d-block" style="font-size: 10.5px;">Paid Amount</small>
                                    <strong class="text-success font-monospace">Rs. {{ number_format($purchasePaidAmount, 2) }}</strong>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 rounded bg-light border text-center">
                                    <small class="text-muted d-block" style="font-size: 10.5px;">Current Due</small>
                                    <strong class="text-danger font-monospace">Rs. {{ number_format($purchaseDueAmount, 2) }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="summary-box">
                        <div class="summary-line">
                            <span class="text-muted">Return Subtotal</span>
                            <input type="text" name="total_subtotal" id="billAmount"
                                   class="form-control form-control-sm w-50 text-end border-0 bg-transparent p-0 fw-bold font-monospace"
                                   readonly value="0.00">
                        </div>
                        <input type="hidden" name="total_discount" id="itemDiscount" value="0.00">
                        <div class="summary-line">
                            <span class="text-muted">Extra Deduction</span>
                            <input type="number" name="extra_discount" id="extraDiscount" step="0.01" min="0"
                                   class="form-control form-control-sm w-50 text-end font-monospace" value="0">
                        </div>
                        <div class="summary-line py-2">
                            <span class="fw-bold text-dark">NET RETURN VALUE</span>
                            <input type="text" name="net_amount" id="netAmount"
                                   class="form-control form-control-sm w-50 text-end border-0 bg-transparent p-0 fw-bold text-primary fs-5 font-monospace"
                                   readonly value="0.00">
                        </div>

                        <div class="mt-2 pt-2 border-top small">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Adjusted in Due:</span>
                                <strong id="dispAdjustedDue" class="font-monospace">Rs. 0.00</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Cash Refund Due:</span>
                                <strong id="dispCashRefundable" class="text-success font-monospace" style="cursor: pointer;">Rs. 0.00</strong>
                            </div>

                            <label class="pos-label">Refund Received Account &amp; Amount</label>
                            <div class="row g-2">
                                <div class="col-7">
                                    <select name="payment_account_id[]" id="paymentAccountId" class="form-select form-select-sm payment-account">
                                        @foreach ($accounts as $acc)
                                            <option value="{{ $acc->id }}" {{ ($loop->first || stripos($acc->title, 'cash') !== false) ? 'selected' : '' }}>
                                                {{ $acc->title }} ({{ $acc->account_code }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-5">
                                    <input type="number" name="payment_amount[]" id="paymentAmountInput" step="0.01" min="0"
                                           class="form-control form-control-sm text-end fw-bold text-success font-monospace" value="0.00">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            const currentUnpaidDue = {{ (float) $purchaseDueAmount }};

            if ($.fn.select2) {
                $('.payment-account').select2({ width: '100%' });
            }

            function num(n) {
                return isNaN(parseFloat(n)) ? 0 : parseFloat(n);
            }

            function numberToWords(n) {
                const a = ["", "One", "Two", "Three", "Four", "Five", "Six", "Seven", "Eight", "Nine", "Ten",
                    "Eleven", "Twelve", "Thirteen", "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eighteen", "Nineteen"
                ];
                const b = ["", "", "Twenty", "Thirty", "Forty", "Fifty", "Sixty", "Seventy", "Eighty", "Ninety"];
                if ((n = n.toString()).length > 9) return "Overflow";
                const m = ("000000000" + n).substr(-9).match(/^(\d{2})(\d{2})(\d{2})(\d{3})$/);
                if (!m) return "";
                let str = "";
                str += (m[1] != 0) ? (a[Number(m[1])] || b[m[1][0]] + " " + a[m[1][1]]) + " Crore " : "";
                str += (m[2] != 0) ? (a[Number(m[2])] || b[m[2][0]] + " " + a[m[2][1]]) + " Lakh " : "";
                str += (m[3] != 0) ? (a[Number(m[3])] || b[m[3][0]] + " " + a[m[3][1]]) + " Thousand " : "";
                str += (m[4] != 0) ? (a[Number(m[4])] || b[m[4][0]] + " " + a[m[4][1]]) + " " : "";
                return str.trim() + " Rupees Only";
            }

            function formatBoxPiece(totalPieces, ppb) {
                if (ppb > 1) {
                    const boxes = Math.floor(totalPieces / ppb);
                    const pieces = Math.round(totalPieces % ppb);
                    return pieces > 0 ? (boxes + '.' + pieces) : String(boxes);
                }
                return String(totalPieces);
            }

            function recalcRow($row) {
                const qty = num($row.find('.quantity').val());
                const price = num($row.find('.price').val());
                const sizeMode = ($row.find('.size-mode').val() || '').toLowerCase();
                const ppm2 = num($row.find('.pieces-per-m2').val());
                const ppb = num($row.find('.pieces-per-box').val()) || 1;
                const unitVal = ($row.find('input[name="unit[]"]').val() || '').toLowerCase();
                const isCarton = (['by_cartons', 'by_bandal'].includes(sizeMode) || ['carton', 'ctn', 'box', 'bandal', 'bundal', 'bndl'].includes(unitVal));

                let total = 0;
                if (sizeMode === 'by_size') {
                    total = qty * (ppm2 || 1) * price;
                } else if (isCarton) {
                    const piecePrice = ppb > 0 ? (price / ppb) : price;
                    total = qty * piecePrice;
                } else {
                    total = qty * price;
                }

                const origQty = num($row.find('.quantity').attr('data-original')) || 0;
                const origDisc = num($row.find('.item_disc').val()) || 0;
                if (origQty > 0 && origDisc > 0 && qty > 0) {
                    const propDisc = (qty / origQty) * origDisc;
                    total = Math.max(0, total - propDisc);
                }

                $row.find('.row-total').val(total.toFixed(2));
            }

            function recalcSummary() {
                let billAmount = 0;
                let totalQty = 0;
                let totalMax = 0;

                $('#returnItems tr').each(function() {
                    const $q = $(this).find('.quantity');
                    totalQty += num($q.val());
                    totalMax += num($q.attr('data-max'));
                    billAmount += num($(this).find('.row-total').val());
                });

                const extraDiscount = num($('#extraDiscount').val());
                const netReturnVal = Math.max(0, billAmount - extraDiscount);

                $('#billAmount').val(billAmount.toFixed(2));
                $('#netAmount').val(netReturnVal.toFixed(2));
                $('#footReturnTotal').text(netReturnVal.toFixed(2));
                $('#totalPieces').text(totalQty);
                $('#footItemCount').text($('#returnItems tr').length);

                const pct = totalMax > 0 ? Math.min(100, (totalQty / totalMax) * 100) : 0;
                $('#footReturnStatus').text(pct.toFixed(0) + '% Returning');

                $('#amountInWords').val(netReturnVal > 0 ? numberToWords(Math.round(netReturnVal)) : 'Zero Rupees');

                const adjustedInDue = Math.min(netReturnVal, currentUnpaidDue);
                const cashRefundable = Math.max(0, netReturnVal - currentUnpaidDue);

                $('#dispAdjustedDue').text('Rs. ' + adjustedInDue.toFixed(2));
                $('#dispCashRefundable').text('Rs. ' + cashRefundable.toFixed(2));

                if (!window.userCustomizedRefund) {
                    $('#paymentAmountInput').val(cashRefundable > 0 ? cashRefundable.toFixed(2) : '0.00');
                }
            }

            $(document).on('input', '#paymentAmountInput', function() {
                window.userCustomizedRefund = true;
            });

            $('#dispCashRefundable').click(function() {
                const netReturnVal = num($('#netAmount').val());
                const cashRefundable = Math.max(0, netReturnVal - currentUnpaidDue);
                $('#paymentAmountInput').val(cashRefundable.toFixed(2));
                window.userCustomizedRefund = false;
            });

            // Return All
            $('#btnReturnAll').click(function() {
                $('#returnItems tr').each(function() {
                    const $row = $(this);
                    const maxQty = parseFloat($row.find('.quantity').attr('data-max')) || 0;
                    const ppb = parseFloat($row.find('.pieces-per-box').val()) || 1;
                    $row.find('.quantity').val(maxQty);
                    $row.find('.quantity-box').val(formatBoxPiece(maxQty, ppb));
                    recalcRow($row);
                });
                recalcSummary();
            });

            // Auto-fill max on focus if 0
            $(document).on('focus', '.quantity-box:not([readonly])', function() {
                const val = $(this).val();
                if (parseFloat(val) === 0 || val === '') {
                    const $row = $(this).closest('tr');
                    const maxQty = parseFloat($row.find('.quantity').attr('data-max')) || 0;
                    const ppb = parseFloat($row.find('.pieces-per-box').val()) || 1;
                    $(this).val(formatBoxPiece(maxQty, ppb)).trigger('input').select();
                }
            });

            // Single Return Qty Input -> sync hidden qty[] (in pieces) & clamp to max
            $(document).on('input', '.quantity-box', function() {
                const $row = $(this).closest('tr');
                const val = ($(this).val() || '').toString().trim();
                const ppb = num($row.find('.pieces-per-box').val()) || 1;
                const maxReturnable = num($row.find('.quantity').attr('data-max'));

                let totalPieces = 0;
                if (ppb > 1) {
                    let boxes = 0;
                    let pieces = 0;
                    if (val.includes('.')) {
                        const parts = val.split('.');
                        boxes = num(parts[0]);
                        pieces = parts[1] ? parseInt(parts[1], 10) || 0 : 0;
                    } else {
                        boxes = num(val);
                    }
                    totalPieces = (boxes * ppb) + pieces;
                } else {
                    totalPieces = num(val);
                }
                if (totalPieces > maxReturnable) {
                    totalPieces = maxReturnable;
                    $(this).val(formatBoxPiece(maxReturnable, ppb));
                } else if (totalPieces < 0) {
                    totalPieces = 0;
                    $(this).val('0');
                }

                $row.find('.quantity').val(totalPieces);
                recalcRow($row);
                recalcSummary();
            });

            $(document).on('input', '#extraDiscount', function() {
                recalcSummary();
            });

            $(document).on('click', '.remove-row', function() {
                $(this).closest('tr').remove();
                $('#returnItems tr').each(function(idx) {
                    $(this).find('td:first').text(idx + 1);
                });
                recalcSummary();
            });

            recalcSummary();
        });
    </script>
@endsection
