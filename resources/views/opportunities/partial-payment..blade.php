@extends('layouts.app')

@section('content')
<h1>Partial Payment for Opportunity</h1>

<form action="{{ route('opportunities.storePartialPayment', $opportunity->id) }}" method="POST">
    @csrf

    <div>
        <label for="paid_amount">Paid Amount:</label>
        <input type="number" name="paid_amount" required>
    </div>

    <div>
        <label for="number_opportunity_pay">Number of Opportunities:</label>
        <input type="number" name="number_opportunity_pay" required>
    </div>

    <button type="submit">Submit Payment</button>
</form>
<!-- CSS for RTL support -->
<style>
    .form-control {
        direction: rtl;
        text-align: right;
    }
    label {
        float: right;
    }
</style>
@endsection
