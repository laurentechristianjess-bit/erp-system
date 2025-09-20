@extends('layout.main')

@section('style')
@endsection

@section('content')
    <div class="flex-grow-1 p-3">
        <div class="input-group mb-3">
            <input id="globalSearch" class="form-control form-control-sm" placeholder="Search..." style="width:220px">
            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addInfo"
                style="display: inline-block;">
                <i class="bi bi-plus-lg"></i> Add
            </button>
        </div>

        <!-- Modal Form -->
        <form id="myInfo" method="POST" action="{{ url('inventory') }}">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <div class="modal fade" id="addInfo" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title" id="staticBackdropLabel">Add Inventory Item</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input class="form-control" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">SKU</label>
                                <input class="form-control" name="sku" required>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label class="form-label">Qty</label>
                                    <input type="number" class="form-control" name="qty" value="0" required>
                                </div>
                                <div class="col mb-3">
                                    <label class="form-label">Cost</label>
                                    <input type="number" step="0.01" class="form-control" name="cost" value="0"
                                        required>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>

                    </div>
                </div>
            </div>
        </form>

        <!-- Table -->
        <div class="mt-3 table-wrap">
            <table class="table table-hover table-sm" id="inventoryTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>SKU</th>
                        <th>Qty</th>
                        <th>Cost</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($inventories as $inventories)
                        <tr>
                            <td>{{ $inventories->name }}</td>
                            <td>{{ $inventories->sku }}</td>
                            <td>{{ $inventories->qty }}</td>
                            <td>{{ $inventories->cost }}</td>
                            <td>
                                <div>
                                    <a href="{{ url('/inventory/delete/' . $inventories->id) }}"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this item?')">
                                        <i class="bi bi-trash3"></i>

                                    </a>
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#editModal"><i class="bi bi-pen-fill"></i></button>
                                </div>
                            </td>
                            <form id="myEdit" method="POST" action="{{ url('/inventory/edit/' . $inventories->id) }}">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <div class="modal fade" id="editModal" data-bs-backdrop="static" data-bs-keyboard="false"
                                    tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">

                                            <div class="modal-header">
                                                <h5 class="modal-title" id="staticBackdropLabel">Add Inventory Item</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>

                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="name{{ $inventories->name }}"
                                                        class="form-label">Name</label>
                                                    <input class="form-control" name="name"
                                                        id="name{{ $inventories->name }}"
                                                        value="{{ $inventories->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="sku{{ $inventories->sku }}"
                                                        class="form-label">SKU</label>
                                                    <input class="form-control" name="sku"
                                                        id="ske{{ $inventories->sku }}" value="{{ $inventories->sku }}">
                                                </div>
                                                <div class="row">
                                                    <div class="col mb-3">
                                                        <label for="qty{{ $inventories->qty }}"
                                                            class="form-label">Qty</label>
                                                        <input type="number" class="form-control" name="qty"
                                                            id="qty{{ $inventories->qty }}"
                                                            value="{{ $inventories->qty }}" required>
                                                    </div>
                                                    <div class="col mb-3">
                                                        <label for="cost{{ $inventories->cost }}"
                                                            class="form-label">Cost</label>
                                                        <input type="number" step="0.01" class="form-control"
                                                            name="cost" id="cost{{ $inventories->cost }}"
                                                            value="{{ $inventories->cost }}" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Save</button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </form>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
