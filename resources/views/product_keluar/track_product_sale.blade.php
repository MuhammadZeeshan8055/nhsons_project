@extends('layouts.master')

@section('top')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
@endsection

@section('content')
    <style>
        .filter-form {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 15px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background: #f8f9fa;
        }
        .filter-form .form-group {
            margin-bottom: 0;
        }
        .filter-form .form-group select,
        .filter-form .form-group input {
            min-width: 160px;
            max-width: 220px;
        }
    </style>
    
    <div class="row">
        <div class="col-md-12">
            <form method="GET" class="filter-form">
                
                <!-- Sales Person -->
                <div class="form-group">
                    <label class="control-label">Sales Person</label>
                    <select name="salesperson" id="salesperson" 
                            class="form-control select customer-select" required>
                        <option value="">Select Sales Person</option>
                        @foreach($users as $id => $name)
                            <option value="{{ $id }}" {{ request('salesperson') == $id ? 'selected' : '' }}>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                </div>
    
                <!-- From Date -->
                <div class="form-group">
                    <label for="from-date">From Date</label>
                    <input type="date" id="from-date" name="from_date" 
                           value="{{ request('from_date') }}" 
                           class="form-control">
                </div>
    
                <!-- To Date -->
                <div class="form-group">
                    <label for="to-date">To Date</label>
                    <input type="date" id="to-date" name="to_date" 
                           value="{{ request('to_date') }}" 
                           class="form-control">
                </div>
    
                <!-- Buttons -->
                <div class="form-group d-flex gap-2">
                    <button type="submit" id="apply-date-filter" class="btn btn-primary">
                        Apply
                    </button>
                    <a href="{{ route('track_product_sale') }}" class="btn btn-secondary">
                        Reset
                    </a>
                </div>
    
            </form>
        </div>
    </div>


    @php
        $colors = ['bg-yellow', 'bg-primary', 'bg-maroon', 'bg-green', 'bg-aqua', 'bg-red', 'bg-purple'];
    @endphp


    <!-- Results in Box Format -->
    @if($productSales->isNotEmpty())
        <div class="box box-success mt-3">
            <div class="box-header with-border">
                <h3 class="box-title">Product Sales Summary</h3>
            </div>
            <div class="box-body">
                <div class="row">
                    @foreach($productSales as $product)
                        @php
                            // Pick color based on index
                            $colorClass = $colors[$loop->index % count($colors)];
                        @endphp
                        <div class="col-lg-3 col-xs-6">
                            <div class="small-box {{ $colorClass }}">
                                <div class="inner">
                                    <h3 id="total-balance-{{ $loop->index }}">
                                        {{ number_format($product->total_sold) }}
                                    </h3>
                                    <p>{{ $product->nama }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @elseif($salesperson && $fromDate && $toDate)
        <div class="box box-warning mt-3">
            <div class="box-body">
                <div class="alert alert-info text-center">
                    No sales found for the selected criteria.
                </div>
            </div>
        </div>
    @endif
@endsection

@section('bot')
    
@endsection