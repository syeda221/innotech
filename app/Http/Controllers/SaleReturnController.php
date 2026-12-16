<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleReturn;
use App\Models\SaleReturnItem;
use App\Models\Customer;
use App\Models\Warehouse;
use App\Models\Product;
use App\Models\WarehouseStock;
use App\Models\StockMovement;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SaleReturnController extends Controller
{
    public function createDirectReturn()
    {
        $customer = Customer::with('salesOfficer')->orderBy('customer_name')->get();
        $salesOfficers = \App\Models\SalesOfficer::active()->orderBy('name')->get();
        $orderBookers = \App\Models\SalesOfficer::active()->bookers()->orderBy('name')->get();
        $salesmen = \App\Models\SalesOfficer::active()->salesmen()->orderBy('name')->get();
        $warehouse = Warehouse::all();
        
        // Generate Next Return Invoice Number
        $lastReturnId = SaleReturn::max('id') ?? 0;
        do {
            $lastReturnId++;
            $nextInvoiceNumber = 'SR-' . str_pad($lastReturnId, 4, '0', STR_PAD_LEFT);
        } while (SaleReturn::where('return_invoice', $nextInvoiceNumber)->exists());

        $recentProducts = Product::where('is_active', true)
            ->with(['taxType', 'brand'])
            ->latest()
            ->take(12)
            ->get();
            
        $allProducts = Product::where('is_active', true)
            ->with(['taxType', 'brand'])
            ->orderBy('item_name')
            ->get();

        $chequeAccount = \App\Models\Account::firstOrCreate(
            ['title' => 'Cheques in Hand'],
            [
                'head_id' => (\App\Models\AccountHead::where('name', 'LIKE', '%cheque%')->orWhere('name', 'LIKE', '%cash%')->value('id')) ?: (\App\Models\AccountHead::firstOrCreate(['name' => 'Cheque'], ['type' => 'Asset', 'level' => 1, 'opening_balance' => 0])->id ?? null),
                'opening_balance' => 0,
                'current_balance' => 0,
                'type' => 'Debit',
                'status' => 1
            ]
        );
        $accounts = \App\Models\Account::whereHas('head', function($q) {
            $q->whereIn('name', ['Cash', 'Bank', 'cash', 'bank', 'Cheque', 'cheque']);
        })->where('status', 1)
            ->where('title', '!=', 'Cheques in Hand')
            ->orderBy('title')
            ->get();

        $termsAndConditions = \App\Models\TermsAndCondition::active()->ordered()->get();

        return view('admin_panel.sale.sale_return.standalone_create', compact(
            'customer', 'salesOfficers', 'orderBookers', 'salesmen', 'warehouse',
            'nextInvoiceNumber', 'recentProducts', 'allProducts', 'accounts',
            'chequeAccount', 'termsAndConditions'
        ));
    }

    public function showReturnForm($id)
    {
        $sale = Sale::with([
            'customer_relation',
            'items.product.brand',
            'items.product.unit',
            'items.product.taxType',
            'orderBooker',
            'salesman',
            'warehouse'
        ])->findOrFail($id);

        $accounts = Account::whereHas('head', function($q) {
            $q->whereIn('name', ['Cash', 'Bank', 'cash', 'bank', 'Cheque', 'cheque']);
        })->where('status', 1)->orderBy('title')->get();

        $warehouses = Warehouse::all();
        
        // Calculate already returned quantities
        $pastReturns = SaleReturn::where('sale_id', $id)
            ->with('items')
            ->get();
        
        $returnedQtyMap = [];
        foreach ($pastReturns as $sr) {
            foreach ($sr->items as $srItem) {
                $key = (int) $srItem->product_id;
                $returnedQtyMap[$key] = ($returnedQtyMap[$key] ?? 0) + (float) $srItem->qty;
            }
        }
        $remainingReturnedPool = $returnedQtyMap;

        // Format sale items with exact billed pricing, taxes & return limits
        $sale->items->each(function ($item) use (&$remainingReturnedPool) {
            $product = $item->product;
            $ppb = ($product && (float) $product->pieces_per_box > 0) ? (int) $product->pieces_per_box : 1;
            $item->ppb = $ppb;

            // Total sold pieces
            $totalPieces = (float) ($item->total_pieces ?: ($item->qty ?: 0));
            $item->sold_total_pieces = $totalPieces;
            $item->sold_cartons = $ppb > 1 ? floor($totalPieces / $ppb) : 0;
            $item->sold_loose = $ppb > 1 ? round(fmod($totalPieces, $ppb), 4) : $totalPieces;

            // Allocate previously returned qty sequentially across rows for the same product
            $prodId = (int) $item->product_id;
            $poolAvail = (float) ($remainingReturnedPool[$prodId] ?? 0);
            $alreadyReturned = min($totalPieces, $poolAvail);
            $remainingReturnedPool[$prodId] = max(0, $poolAvail - $alreadyReturned);

            $item->already_returned_pieces = $alreadyReturned;
            $item->already_returned_cartons = $ppb > 1 ? floor($alreadyReturned / $ppb) : 0;
            $item->already_returned_loose = $ppb > 1 ? round(fmod($alreadyReturned, $ppb), 4) : $alreadyReturned;

            // Max returnable
            $maxReturnable = max(0, $totalPieces - $alreadyReturned);
            $item->max_returnable_pieces = $maxReturnable;
            $item->max_returnable_cartons = $ppb > 1 ? floor($maxReturnable / $ppb) : 0;
            $item->max_returnable_loose = $ppb > 1 ? round(fmod($maxReturnable, $ppb), 4) : $maxReturnable;

            // Exact original billed discounts, taxes & gross from sale_items snapshot
            $origSalesTax = (float) ($item->sales_tax_amount ?? 0);
            $origMrpTax = (float) ($item->mrp_amount ?? 0);
            $origFurtherTax = (float) ($item->further_tax_amount ?? 0);
            $origAdvTax = (float) ($item->adv_tax_amount ?? 0);
            $origTaxTotal = round($origSalesTax + $origMrpTax + $origFurtherTax + $origAdvTax, 2);

            $origRegDisc = (float) ($item->reg_disc_amount ?? 0);
            $origSpDisc = (float) ($item->sp_disc_amount ?? 0);
            if ($origRegDisc == 0.0 && $origSpDisc == 0.0 && (float) ($item->discount_amount ?? 0) > 0) {
                $origRegDisc = (float) $item->discount_amount;
            }
            $origDisc = round($origRegDisc + $origSpDisc, 2);
            $origTradeActivity = (float) ($item->trade_activity ?? 0);

            $sizeMode = $product ? ($product->size_mode ?? 'by_pieces') : ($item->size_mode ?? 'by_pieces');
            $origGross = (float) ($item->gross_amount ?? 0);
            if ($origGross <= 0) {
                if ((float) ($item->exclusive_gst_amount ?? 0) > 0) {
                    $origGross = (float) $item->exclusive_gst_amount + $origDisc + $origTradeActivity;
                } elseif ((float) ($item->total ?? 0) > 0) {
                    $origGross = max(0, (float) $item->total - $origTaxTotal) + $origDisc + $origTradeActivity;
                } else {
                    $fallbackUnitPrice = (float) ($item->price ?: ($product ? $product->trade_price : 0));
                    $isCtnMode = in_array($sizeMode, ['by_cartons', 'by_bandal', 'by_carton']) && $ppb > 1;
                    $origGross = $isCtnMode ? (($totalPieces / $ppb) * $fallbackUnitPrice) : ($totalPieces * $fallbackUnitPrice);
                }
            }
            $origGross = round($origGross, 2);
            $origExclGst = max(0, round($origGross - $origDisc - $origTradeActivity, 2));
            $origNet = (float) ($item->total > 0 ? $item->total : round($origExclGst + $origTaxTotal, 2));

            // Exact per-piece & per-carton gross rate derived from original invoiced gross
            $pieceRate = ($totalPieces > 0 && $origGross > 0)
                ? round($origGross / $totalPieces, 6)
                : (float) ($item->price ?: ($product ? ($product->sale_price_per_piece ?: $product->trade_price) : 0));
            $tradeRate = $ppb > 1 ? round($pieceRate * $ppb, 2) : round($pieceRate, 2);

            $item->piece_rate = $pieceRate;
            $item->trade_rate = $tradeRate;

            $item->orig_gross = $origGross;
            $item->orig_reg_disc = round($origRegDisc, 2);
            $item->orig_sp_disc = round($origSpDisc, 2);
            $item->orig_disc = $origDisc;
            $item->orig_trade_activity = round($origTradeActivity, 2);
            $item->orig_sales_tax = round($origSalesTax, 2);
            $item->orig_mrp_tax = round($origMrpTax, 2);
            $item->orig_further_tax = round($origFurtherTax, 2);
            $item->orig_adv_tax = round($origAdvTax, 2);
            $item->orig_tax_total = $origTaxTotal;
            $item->orig_net = round($origNet, 2);

            $item->reg_disc_pct_eff = (float) ($item->reg_disc_percent ?: ($origGross > 0 && $origRegDisc > 0 ? round(($origRegDisc / $origGross) * 100, 2) : 0));
            $item->sp_disc_pct_eff = (float) ($item->sp_disc_percent ?: ($origGross > 0 && $origSpDisc > 0 ? round(($origSpDisc / $origGross) * 100, 2) : 0));
            $item->total_disc_pct = $item->reg_disc_pct_eff + $item->sp_disc_pct_eff;
            $item->discount_rate = $item->total_disc_pct;

            // Tax & MRP metadata
            $taxType = $product ? $product->taxType : null;
            $item->gst_rate = (float) ($item->sales_tax_percent ?: ($origSalesTax > 0 && $origExclGst > 0 ? round(($origSalesTax / $origExclGst) * 100, 2) : ($taxType ? $taxType->getSaleGstRate() : 0)));
            $item->further_tax_pct_eff = (float) ($item->further_tax_percent ?: ($origFurtherTax > 0 && $origExclGst > 0 ? round(($origFurtherTax / $origExclGst) * 100, 2) : 0));
            $item->is_3rd = (bool) ($origMrpTax > 0 || ($taxType && $taxType->isThirdSchedule()) || ($product && $product->is_third_schedule));
            $item->mrp_rate = (float) ($item->retail_price ?: ($product ? ($product->retail_price ?: $product->sale_price_per_piece) : 0));

            // Meta labels
            $item->item_title = $item->product_name ?: ($product ? $product->item_name : 'Product');
            $item->brand_title = $product && $product->brand ? $product->brand->name : ($product->brand_name ?? '');
            $item->unit_title = $product && $product->unit ? $product->unit->name : 'pc';
            $item->batch_title = $item->batch_no ?: '—';
            $item->size_mode = $sizeMode;
        });
        
        return view('admin_panel.sale.sale_return.create', compact('sale', 'accounts', 'warehouses', 'returnedQtyMap'));
    }

    /**
     * Process the sale return
     */
    public function processSaleReturn(Request $request)
    {
        $whId = $request->warehouse_id;
        if (is_array($whId)) {
            $whId = reset($whId);
        }
        if (!$whId) {
            $whId = auth()->user()->warehouse_id ?? 1;
        }

        $validated = $request->validate([
            'sale_id' => 'nullable|exists:sales,id',
            'customer_id' => 'nullable',
            'customer' => 'nullable',
            'warehouse_id' => 'nullable',
            'return_date' => 'nullable|date',
            'sale_date' => 'nullable',
            'product_id' => 'required|array',
            'product_id.*' => 'nullable',
            'color' => 'nullable|array',
            'qty' => 'nullable|array',
            'total_pieces' => 'nullable|array',
            'price' => 'nullable|array',
            'trade_price' => 'nullable|array',
            'item_disc' => 'nullable|array',
            'extra_discount' => 'nullable|numeric|min:0',
            'return_reason' => 'nullable|string',
            'return_type' => 'nullable|in:fresh,damage,expired,near_expiry,defective',
            'item_return_type' => 'nullable|array',
            'remarks' => 'nullable|string',
            'payment_account_id' => 'nullable|array',
            'payment_amount' => 'nullable|array',
        ]);

        DB::beginTransaction();

        try {
            // Generate Return Invoice Number
            $lastReturnId = SaleReturn::max('id') ?? 0;
            do {
                $lastReturnId++;
                $nextInvoice = 'SR-' . str_pad($lastReturnId, 4, '0', STR_PAD_LEFT);
            } while (SaleReturn::where('return_invoice', $nextInvoice)->exists());

            // Resolve Customer ID (fallback to Walking Customer if empty/null)
            $isWalkin = $request->boolean('is_walkin') || ($request->partyType === 'Walking Customer') || ($request->customer_type === 'Walking Customer');
            $customerId = $request->customer_id ?: ($request->customer ?: null);

            if ($isWalkin || !$customerId) {
                $walkingCustomer = \App\Models\Customer::where('customer_type', 'Walking Customer')->first();
                if ($walkingCustomer) {
                    $customerId = $walkingCustomer->id;
                } else {
                    $walkingCustomer = \App\Models\Customer::create([
                        'customer_id' => 'CUST-WALK',
                        'customer_name' => 'Walking Customer',
                        'customer_type' => 'Walking Customer',
                        'mobile' => '-',
                        'status' => 'active',
                        'opening_balance' => 0,
                    ]);
                    $customerId = $walkingCustomer->id;
                }
            }

            // Validate that at least one item has return quantity > 0
            $hasItems = false;
            foreach ($request->product_id as $idx => $productId) {
                if (empty($productId)) continue;
                $qty = (float) ($request->total_pieces[$idx] ?? ($request->qty[$idx] ?? 0));
                if ($qty > 0) {
                    $hasItems = true;
                    break;
                }
            }
            if (!$hasItems) {
                throw new \Exception("Please enter a return quantity for at least one item.");
            }

            $returnDate = $request->return_date ?: ($request->sale_date ?: date('Y-m-d'));
            $remarksText = $request->return_reason ?: ($request->remarks ?: ($request->reference ?: null));
            $headerReturnType = $request->input('return_type', 'fresh');
            if (! in_array($headerReturnType, ['fresh', 'damage', 'expired', 'near_expiry', 'defective'], true)) {
                $headerReturnType = 'fresh';
            }

            $sale = !empty($request->sale_id) ? Sale::with('items')->find($request->sale_id) : null;
            $branchId = $sale?->branch_id ?? (auth()->user()?->branch_id ?? 1);

            // Create Sale Return Header
            $return = SaleReturn::create([
                'sale_id' => $request->sale_id ?: null,
                'branch_id' => $branchId,
                'return_invoice' => $nextInvoice,
                'customer_id' => $customerId,
                'sales_officer_id' => $request->sales_officer_id ?: ($request->order_booker_id ?: null),
                'order_booker_id' => $request->order_booker_id ?: ($request->sales_officer_id ?: null),
                'salesman_id' => $request->salesman_id ?: null,
                'walkin_name' => $isWalkin ? ($request->walkin_name ?: 'Walk-in Customer') : null,
                'warehouse_id' => $whId,
                'return_date' => $returnDate,
                'return_type' => $headerReturnType,
                'remarks' => $remarksText,
                'status' => 'posted',
            ]);
            $now = Carbon::now();
            $movements = [];
            $subtotal = 0;
            $totalItemDiscount = 0;
            $sumRegDisc = 0;
            $sumSpDisc = 0;
            $sumSalesTax = 0;
            $sumMrpTax = 0;
            $sumFurtherTax = 0;
            $sumAdvTax = 0;

            // Process Each Return Item
            foreach ($request->product_id as $idx => $productId) {
                if (empty($productId)) continue;
                $qty = (float) ($request->total_pieces[$idx] ?? ($request->qty[$idx] ?? 0)); // Total pieces
                if ($qty <= 0) continue;

                $price = (float) ($request->price[$idx] ?? ($request->trade_price[$idx] ?? 0));
                $rowRegDisc = (float) ($request->reg_disc_amt[$idx] ?? 0);
                $rowSpDisc = (float) ($request->sp_disc_amt[$idx] ?? 0);
                $itemDisc = (float) ($request->item_disc[$idx] ?? ($rowRegDisc + $rowSpDisc));
                $rowSalesTax = (float) ($request->sales_tax_amount[$idx] ?? ($request->gst_pkr[$idx] ?? 0));
                $rowMrpTax = (float) ($request->mrp_amount[$idx] ?? 0);
                $rowFurtherTax = (float) ($request->further_tax_amount[$idx] ?? ($request->further_tax_pkr[$idx] ?? 0));
                $rowAdvTax = (float) ($request->adv_tax_amount[$idx] ?? 0);
                if ($rowSalesTax == 0.0 && $rowMrpTax == 0.0 && $rowFurtherTax == 0.0 && !empty($request->tax_amount[$idx])) {
                    $rowSalesTax = (float) $request->tax_amount[$idx];
                }
                
                // Get product for PPB and size_mode calculation
                $product = Product::find($productId);
                if (!$product) continue;

                $sizeMode = $product->size_mode ?? 'by_pieces';
                $ppm2 = $product->m2_of_box ?? 0;

                $rColor = $request->color[$idx] ?? null;
                $vData = [];
                if (!empty($rColor)) {
                    $b64 = base64_decode($rColor, true);
                    $vData = ($b64 !== false) ? json_decode($b64, true) : (is_string($rColor) ? json_decode($rColor, true) : (array)$rColor);
                    if (!is_array($vData)) $vData = [];
                }

                $liveVariant = null;
                if (!empty($product->color)) {
                    $prodVariants = json_decode($product->color, true);
                    if (is_array($prodVariants)) {
                        if (!empty($vData['barcode'])) {
                            $liveVariant = collect($prodVariants)->firstWhere('barcode', $vData['barcode']);
                        }
                        if (!$liveVariant && !empty($vData['name'])) {
                            $liveVariant = collect($prodVariants)->first(function($v) use ($vData) {
                                $n1 = strtolower(trim($v['name'] ?? ''));
                                $n2 = strtolower(trim($vData['name'] ?? ''));
                                return $n1 === $n2 || ($n1 && $n2 && (str_contains($n1, $n2) || str_contains($n2, $n1)));
                            });
                        }
                        if (!$liveVariant && !empty($vData['size']) && $vData['size'] !== '-') {
                            $liveVariant = collect($prodVariants)->first(function($v) use ($vData) {
                                $s1 = strtolower(trim($v['size'] ?? ''));
                                $s2 = strtolower(trim($vData['size'] ?? ''));
                                return $s1 === $s2 || ($s1 && $s2 && (str_starts_with($s1, $s2) || str_starts_with($s2, $s1)));
                            });
                        }
                        if (!$liveVariant && count($prodVariants) === 1) {
                            $liveVariant = $prodVariants[0];
                        }
                    }
                }

                $ppb = 1;
                if ($liveVariant && !empty($liveVariant['conv_factor']) && (float)$liveVariant['conv_factor'] > 0) {
                    $ppb = (float)$liveVariant['conv_factor'];
                } elseif ($liveVariant && !empty($liveVariant['pieces_per_box']) && (float)$liveVariant['pieces_per_box'] > 0) {
                    $ppb = (float)$liveVariant['pieces_per_box'];
                } elseif (!empty($vData['conv_factor']) && (float)$vData['conv_factor'] > 0) {
                    $ppb = (float)$vData['conv_factor'];
                } elseif (!empty($vData['pieces_per_box']) && (float)$vData['pieces_per_box'] > 0) {
                    $ppb = (float)$vData['pieces_per_box'];
                } elseif ($product && (float)$product->pieces_per_box > 0) {
                    $ppb = (float)$product->pieces_per_box;
                }

                if ($ppb <= 0) $ppb = 1;

                // Calculate boxes and loose pieces (preserve fractional/decimal quantities)
                $boxes = (float)($request->return_carton[$idx] ?? ($request->carton[$idx] ?? ($ppb > 1 ? floor($qty / $ppb) : 0)));
                $loosePieces = (float)($request->return_loose[$idx] ?? ($request->loose_piece[$idx] ?? ($ppb > 1 ? round(fmod($qty, $ppb), 4) : $qty)));

                // Calculate Line Total Logic based on size mode or direct line net
                if (!empty($request->line_total[$idx]) && (float)$request->line_total[$idx] > 0) {
                    $netLineTotal = (float)$request->line_total[$idx];
                    $lineTotal = (float)($request->line_gross[$idx] ?? $netLineTotal);
                } elseif (!empty($request->line_net[$idx]) && (float)$request->line_net[$idx] > 0) {
                    $netLineTotal = (float)$request->line_net[$idx];
                    $lineTotal = (float)($request->line_gross[$idx] ?? $netLineTotal);
                } else {
                    if ($sizeMode === 'by_size') {
                        $lineTotal = round($ppm2 * $qty * $price, 2);
                    } else {
                        // qty is pieces and price from SaleItem is per-piece
                        $lineTotal = round($qty * $price, 2);
                    }
                    $netLineTotal = $lineTotal - $itemDisc;
                }

                $itemReturnType = $request->input("item_return_type.{$idx}", $headerReturnType);
                if (! in_array($itemReturnType, ['fresh', 'damage', 'expired', 'near_expiry', 'defective'], true)) {
                    $itemReturnType = $headerReturnType;
                }

                // Create Return Item
                $returnItem = SaleReturnItem::create([
                    'sale_return_id' => $return->id,
                    'product_id' => $productId,
                    'product_name' => $product->item_name ?? $product->product_name ?? 'Product',
                    'return_type' => $itemReturnType,
                    'color' => $request->color[$idx] ?? null,
                    'warehouse_id' => $whId,
                    'qty' => $qty,
                    'boxes' => $boxes,
                    'loose_pieces' => $loosePieces,
                    'price' => $price,
                    'trade_price' => (float)($request->trade_price[$idx] ?? $price),
                    'retail_price' => (float)($request->retail_price[$idx] ?? ($product->retail_price ?? 0)),
                    'reg_disc_percent' => (float)($request->reg_disc_percent[$idx] ?? 0),
                    'sp_disc_percent' => (float)($request->sp_disc_percent[$idx] ?? 0),
                    'item_discount' => $itemDisc,
                    'sales_tax_percent' => (float)($request->sales_tax_percent[$idx] ?? ($request->gst_pct[$idx] ?? 0)),
                    'sales_tax_amount' => (float)($request->sales_tax_amount[$idx] ?? ($request->gst_pkr[$idx] ?? 0)),
                    'further_tax_percent' => (float)($request->further_tax_percent[$idx] ?? ($request->further_tax_pct[$idx] ?? 0)),
                    'further_tax_amount' => (float)($request->further_tax_amount[$idx] ?? ($request->further_tax_pkr[$idx] ?? 0)),
                    'mrp_amount' => (float)($request->mrp_amount[$idx] ?? 0),
                    'unit' => $product->unit->name ?? 'pc',
                    'line_total' => $netLineTotal,
                ]);

                // Calculate Stock Qty with Variant Conv Factor
                $stockQty = $qty;
                if ($sizeMode === 'by_kg' || $sizeMode === 'by_gm') {
                    $rColor = $request->color[$idx] ?? null;
                    if (!empty($rColor)) {
                        try {
                            $variantData = is_string($rColor) ? json_decode($rColor, true) : $rColor;
                            if (is_array($variantData) && isset($variantData['conv_factor'])) {
                                $factor = (float)$variantData['conv_factor'];
                                if ($factor > 0) {
                                    $stockQty = $qty * $factor;
                                }
                            }
                        } catch (\Exception $e) {}
                    }
                }

                // Fresh items go into sellable WarehouseStock; Damage/Expired/etc. are managed separately in DamagedReturnStock
                if ($itemReturnType === 'fresh') {
                    // Update Stock (INCREMENT - goods coming back to sellable warehouse)
                    $stock = WarehouseStock::where('warehouse_id', $whId)
                        ->where('product_id', $productId)
                        ->lockForUpdate()
                        ->first();

                    if ($stock) {
                        $currentTotalPieces = $stock->total_pieces;
                        if ($currentTotalPieces == 0 && $stock->quantity > 0) {
                            $currentTotalPieces = $stock->quantity * $ppb;
                        }
                        $newTotalPieces = $currentTotalPieces + $stockQty;

                        $stock->total_pieces = $newTotalPieces;
                        $stock->quantity = $newTotalPieces / $ppb;
                        $stock->save();
                    } else {
                        WarehouseStock::create([
                            'warehouse_id' => $whId,
                            'product_id' => $productId,
                            'total_pieces' => $stockQty,
                            'quantity' => $stockQty / $ppb,
                            'price' => 0
                        ]);
                    }

                    // Restore serials back to available in the return warehouse if original sale had serials
                    if ($sale) {
                        $origItem = $sale->items->where('product_id', $productId)->first();
                        if ($origItem && !empty($origItem->serials)) {
                            $serialsArr = is_string($origItem->serials) ? json_decode($origItem->serials, true) : (array) $origItem->serials;
                            if (is_array($serialsArr) && count($serialsArr) > 0) {
                                $toRestore = array_slice($serialsArr, 0, (int) $stockQty);
                                \App\Models\ProductSerial::where('product_id', $productId)
                                    ->whereIn('serial_number', $toRestore)
                                    ->update([
                                        'status' => 'available',
                                        'warehouse_id' => $whId,
                                    ]);
                            }
                        }
                    }

                    // Stock Movement (IN - sellable fresh goods returned to warehouse)
                    $movements[] = [
                        'product_id' => $productId,
                        'type' => 'in',
                        'qty' => $stockQty,
                        'ref_type' => 'SALE_RETURN',
                        'ref_id' => $return->id,
                        'note' => "Return (Fresh - Sellable) #{$nextInvoice}",
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                } else {
                    \App\Models\DamagedReturnStock::create([
                        'branch_id' => $return->branch_id,
                        'sale_return_id' => $return->id,
                        'sale_return_item_id' => $returnItem->id,
                        'product_id' => $productId,
                        'warehouse_id' => $whId,
                        'customer_id' => $customerId,
                        'return_type' => $itemReturnType,
                        'qty' => $stockQty,
                        'unit_price' => $price,
                        'total_value' => $netLineTotal,
                        'status' => 'pending',
                        'notes' => $remarksText,
                    ]);
                }

                $subtotal += $lineTotal;
                $totalItemDiscount += $itemDisc;
                $sumRegDisc += $rowRegDisc;
                $sumSpDisc += $rowSpDisc;
                $sumSalesTax += $rowSalesTax;
                $sumMrpTax += $rowMrpTax;
                $sumFurtherTax += $rowFurtherTax;
                $sumAdvTax += $rowAdvTax;
            }

            // Bulk Insert Stock Movements
            if (!empty($movements)) {
                DB::table('stock_movements')->insert($movements);
            }

            $finalSalesTax = $request->filled('total_sales_tax') ? (float) $request->total_sales_tax : round($sumSalesTax + $sumMrpTax, 2);
            $finalFurtherTax = $request->filled('total_further_tax') ? (float) $request->total_further_tax : round($sumFurtherTax, 2);
            $finalAdvTax = $request->filled('total_adv_tax') ? (float) $request->total_adv_tax : round($sumAdvTax, 2);
            $finalRegDisc = $request->filled('total_reg_discount') ? (float) $request->total_reg_discount : round($sumRegDisc, 2);
            $finalSpDisc = $request->filled('total_sp_discount') ? (float) $request->total_sp_discount : round($sumSpDisc, 2);
            $extraDiscount = (float) ($request->extra_discount ?? 0);

            $totalTax = $finalSalesTax + $finalFurtherTax + $finalAdvTax;
            if (!empty($request->total_net) && (float)$request->total_net > 0) {
                $netAmount = round((float)$request->total_net, 2);
            } else {
                $netAmount = round(max(0, ($subtotal - $totalItemDiscount - $extraDiscount) + $totalTax), 2);
            }

            // Handle Refund Payment (Payment Voucher)
            $totalPaid = 0;
            if (!empty($request->payment_account_id)) {
                // Calculate total refund amount submitted
                $tempTotalPaid = 0;
                foreach ($request->payment_amount as $pAmt) {
                    $tempTotalPaid += (float)$pAmt;
                }
                
                if ($tempTotalPaid > $netAmount) {
                    throw new \Exception("Refund amount cannot exceed the Net Return Amount of " . number_format($netAmount, 2));
                }

                $voucherService = app(\App\Services\VoucherService::class);
                $arId = app(\App\Services\BalanceService::class)->getAccountsReceivableId();

                foreach ($request->payment_account_id as $idx => $accId) {
                    $amt = (float) ($request->payment_amount[$idx] ?? 0);
                    if ($accId && $amt > 0) {
                        $totalPaid += $amt;
                        
                        // Create Payment Voucher via Service
                        $voucherData = [
                            'voucher_type' => \App\Models\VoucherMaster::TYPE_PAYMENT,
                            'date' => $returnDate,
                            'status' => \App\Models\VoucherMaster::STATUS_POSTED,
                            'party_type' => \App\Models\Customer::class,
                            'party_id' => $customerId,
                            'remarks' => "Refund for Return #{$nextInvoice}",
                        ];

                        $lines = [
                            [
                                'account_id' => $accId, 
                                'debit' => 0,
                                'credit' => $amt,
                                'narration' => 'Cash Refund Paid'
                            ],
                            [
                                'account_id' => $arId, 
                                'debit' => $amt,
                                'credit' => 0,
                                'narration' => 'Refund to Customer'
                            ]
                        ];

                        $voucherService->createVoucher($voucherData, $lines, auth()->id());
                    }
                }
            }

            // Update Return Totals
            $return->update([
                'bill_amount' => round($subtotal, 2),
                'item_discount' => round($totalItemDiscount, 2),
                'total_reg_discount' => $finalRegDisc,
                'total_sp_discount' => $finalSpDisc,
                'total_sales_tax' => $finalSalesTax,
                'total_further_tax' => $finalFurtherTax,
                'total_adv_tax' => $finalAdvTax,
                'extra_discount' => $extraDiscount,
                'net_amount' => $netAmount,
                'paid' => $totalPaid,
                'balance' => round($netAmount - $totalPaid, 2),
            ]);

            // Update Sale Status (only if it is a full return against original sale)
            if ($sale) {
                $totalSold = $sale->items->sum('total_pieces');
                $totalReturned = SaleReturnItem::join('sale_returns', 'sale_returns.id', '=', 'sale_return_items.sale_return_id')
                    ->where('sale_returns.sale_id', $sale->id)
                    ->sum('sale_return_items.qty');
                
                if ($totalReturned >= $totalSold) {
                    $sale->update(['sale_status' => 'returned']);
                }
            }

            // Create Journal Voucher (Credit Note)
            $transactionService = app(\App\Services\TransactionService::class);
            if (method_exists($transactionService, 'createSaleReturnVoucher')) {
                $transactionService->createSaleReturnVoucher($return);
            }

            // Sync Legacy CustomerLedger so Customer balance matches BalanceService
            if ($customerId) {
                $balanceService = app(\App\Services\BalanceService::class);
                $latestBalance = $balanceService->getCustomerBalance((int) $customerId);
                $latestLedger = \App\Models\CustomerLedger::where('customer_id', $customerId)->latest('id')->first();
                $prevBal = $latestLedger ? (float) $latestLedger->closing_balance : (float) (\App\Models\Customer::find($customerId)->opening_balance ?? 0);
                \App\Models\CustomerLedger::create([
                    'customer_id' => $customerId,
                    'admin_or_user_id' => auth()->id() ?? 1,
                    'previous_balance' => $prevBal,
                    'opening_balance' => 0,
                    'closing_balance' => $latestBalance,
                    'description' => "Sale Return #{$nextInvoice}",
                ]);
            }

            DB::commit();

            $msg = "Sale Return #{$nextInvoice} processed successfully.";
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $msg,
                    'redirect_url' => route('sale.return.view', $return->id),
                ]);
            }

            return redirect()->route('sale.return.view', $return->id)->with('success', $msg);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error("Sale Return Error: " . $e->getMessage() . "\n" . $e->getTraceAsString());
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 422);
            }

            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Display all sale returns
     */
    public function saleReturnIndex()
    {
        $user = auth()->user();
        $returnsQuery = SaleReturn::with(['customer', 'sale']);

        if ($user && !$user->isSuperAdmin() && method_exists($user, 'getEffectiveBranchId') && $user->getEffectiveBranchId()) {
            $branchId = $user->getEffectiveBranchId();
            $returnsQuery->whereHas('sale', function ($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            });
        }

        $returns = $returnsQuery->latest()->get();
        
        // Calculate updated financial details
        $returns->each(function ($return) {
            if ($return->sale) {
                $sale = $return->sale;
                
                $return->original_net_amount = $sale->total_net;
                
                $totalReturned = SaleReturn::where('sale_id', $sale->id)
                    ->sum('net_amount');
                
                $return->new_net_amount = max(0, $sale->total_net - $totalReturned);
                $return->total_returned = $totalReturned;

                $originalDue = max(0, (float)$sale->total_net - ((float)$sale->cash + (float)$sale->card));
                $return->new_due_amount = max(0, $originalDue - $totalReturned);
            }
        });

        return view('admin_panel.sale.sale_return.index', compact('returns'));
    }

    /**
     * View a specific sale return
     */
    public function viewReturn($id)
    {
        $return = SaleReturn::with(['customer', 'sale', 'warehouse', 'items.product'])->findOrFail($id);
        return view('admin_panel.sale.sale_return.show', compact('return'));
    }

    /**
     * Separate Damaged / Expired / Defective Return Stock Management Page
     */
    public function damagedStockIndex(Request $request)
    {
        $query = \App\Models\DamagedReturnStock::with(['product:id,item_name,item_code', 'customer:id,customer_name', 'warehouse:id,warehouse_name', 'saleReturn:id,return_invoice,return_date'])
            ->latest('id');

        if ($request->filled('return_type')) {
            $query->where('return_type', $request->input('return_type'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('search')) {
            $s = trim($request->input('search'));
            $query->whereHas('product', function ($q) use ($s) {
                $q->where('item_name', 'like', "%{$s}%")->orWhere('item_code', 'like', "%{$s}%");
            });
        }

        $items = $query->get();

        $summary = [
            'damage_qty' => $items->where('return_type', 'damage')->sum('qty'),
            'damage_val' => $items->where('return_type', 'damage')->sum('total_value'),
            'expired_qty' => $items->where('return_type', 'expired')->sum('qty'),
            'expired_val' => $items->where('return_type', 'expired')->sum('total_value'),
            'other_qty' => $items->whereIn('return_type', ['near_expiry', 'defective'])->sum('qty'),
            'other_val' => $items->whereIn('return_type', ['near_expiry', 'defective'])->sum('total_value'),
            'pending_val' => $items->where('status', 'pending')->sum('total_value'),
        ];

        return view('admin_panel.sale.sale_return.damaged_stock', compact('items', 'summary'));
    }

    /**
     * Update status of a Damaged/Expired return item (Claim to Vendor, Dispose, or Restore to Fresh Sellable Stock)
     */
    public function updateDamagedStockStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,claimed_to_vendor,disposed,restored_to_fresh',
        ]);

        $record = \App\Models\DamagedReturnStock::findOrFail($id);
        $newStatus = $request->input('status');
        $oldStatus = $record->status;

        DB::transaction(function () use ($record, $newStatus, $oldStatus) {
            if ($newStatus === 'restored_to_fresh' && $oldStatus !== 'restored_to_fresh') {
                $whId = $record->warehouse_id ?: (Warehouse::orderBy('id')->value('id') ?? 1);
                $product = Product::find($record->product_id);
                $ppb = max(1, (float) ($product->pieces_per_box ?? 1));

                $stock = WarehouseStock::where('warehouse_id', $whId)
                    ->where('product_id', $record->product_id)
                    ->lockForUpdate()
                    ->first();

                if ($stock) {
                    $stock->total_pieces = (float) $stock->total_pieces + (float) $record->qty;
                    $stock->quantity = $stock->total_pieces / $ppb;
                    $stock->save();
                } else {
                    WarehouseStock::create([
                        'warehouse_id' => $whId,
                        'product_id' => $record->product_id,
                        'total_pieces' => (float) $record->qty,
                        'quantity' => (float) $record->qty / $ppb,
                        'price' => 0,
                    ]);
                }

                StockMovement::create([
                    'product_id' => $record->product_id,
                    'type' => 'in',
                    'qty' => (float) $record->qty,
                    'ref_type' => 'DAMAGED_RESTORE',
                    'ref_id' => $record->id,
                    'note' => "Restored from {$record->return_type} return #{$record->id} to Fresh Sellable Stock",
                ]);
            }

            $record->status = $newStatus;
            $record->save();
        });

        return redirect()->back()->with('success', 'Damaged/Expired stock status updated to ' . strtoupper(str_replace('_', ' ', $newStatus)) . '.');
    }
}
