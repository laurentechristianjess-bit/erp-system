@extends('layout.main')

@section('style')
    <style>
        .card-small {
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
@endsection

@section('content')
    <div id="contentArea">
        <!-- Dashboard view -->
        <div id="view-dashboard">
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <div class="card p-3 card-small">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <small class="text-muted">Total Items</small>
                                <div class="h4 mt-2" id="statItems">{{ $totalItem }}</div>
                            </div>
                            <i class="bi bi-box-seam fs-2 text-muted"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3 card-small">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <small class="text-muted">Stock Value</small>
                                <div class="h4 mt-2" id="statStockValue">₱{{ number_format($stockValue, 2) }}</div>
                            </div>
                            <i class="bi bi-cash-stack fs-2 text-muted"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3 card-small">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <small class="text-muted">Customers</small>
                                <div class="h4 mt-2" id="statCustomers">0</div>
                            </div>
                            <i class="bi bi-people fs-2 text-muted"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3 card-small">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <small class="text-muted">Employees</small>
                                <div class="h4 mt-2" id="statEmployees">0</div>
                            </div>
                            <i class="bi bi-person-badge fs-2 text-muted"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title">Recent Inventory</h5>
            <div class="mt-3 table-wrap">
                <table class="table table-hover table-sm" id="inventoryTable">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>SKU</th>
                            <th>Qty</th>
                            <th>Cost</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($inventories as $inventories)
                            <tr>
                                <td>{{ $inventories->name }}</td>
                                <td>{{ $inventories->sku }}</td>
                                <td>{{ $inventories->qty }}</td>
                                <td>{{ $inventories->cost }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>
@endsection


@endsection
