@extends('layouts.master')

@section('content')
<div class="box box-success" style="width:50%;">
    <div class="box-header">
        <h3 class="box-title">Product Price Ranges</h3>
    </div>

    <div class="box-body">

        {{-- Success message after save --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Error message --}}
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('price-ranges.update') }}">
            {{-- CSRF token (Laravel security) --}}
            @csrf

            {{-- Form is PUT update --}}
            @method('PUT')

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Product Group</th>
                        <th style="width:180px;">Min Price</th>
                        <th style="width:180px;">Max Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ranges as $range)
                        <tr>
                            <td>
                                <strong>{{ $range->label }}</strong>
                            </td>
                            <td>
                                <input
                                    type="number"
                                    step="any"
                                    class="form-control"
                                    name="ranges[{{ $range->id }}][min_price]"
                                    value="{{ $range->min_price }}"
                                    required
                                >
                            </td>
                            <td>
                                <input
                                    type="number"
                                    step="any"
                                    class="form-control"
                                    name="ranges[{{ $range->id }}][max_price]"
                                    value="{{ $range->max_price }}"
                                    required
                                >
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <button type="submit" class="btn btn-success">
                <i class="fa fa-save"></i> Save Ranges
            </button>
        </form>

    </div>
</div>
@endsection
