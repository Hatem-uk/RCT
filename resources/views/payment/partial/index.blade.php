@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Partial Payments</h3>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Paid Amount</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($partialPays ?? [] as $partialPay)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ number_format($partialPay->paid_amount, 2) }}</td>
                    <td>{{ ucfirst($partialPay->status) }}</td>
                    <td>{{ $partialPay->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Button to trigger modal for adding new partial payment -->
    <button class="btn btn-primary" id="openModal">Add Partial Payment</button>
</div>

<!-- Simple Modal for new partial payment -->
<div id="paymentModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5); z-index:1000;">
    <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); background:white; padding:20px; border-radius:5px;">
        <h5>New Partial Payment</h5>
        <form action="{{ route('partial-payments.store', $payable->id) }}" method="POST" id="paymentForm">
            @csrf
            <div class="form-group">
                <label for="paid_amount">Paid Amount</label>
                <input type="number" class="form-control" name="paid_amount" step="0.01" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Payment</button>
            <button type="button" class="btn btn-secondary" id="closeModal">Cancel</button>
        </form>
    </div>
</div>

<script>
    document.getElementById('openModal').onclick = function() {
        document.getElementById('paymentModal').style.display = 'block';
    }

    document.getElementById('closeModal').onclick = function() {
        document.getElementById('paymentModal').style.display = 'none';
    }

    // Optionally, close the modal when clicking outside of it
    window.onclick = function(event) {
        var modal = document.getElementById('paymentModal');
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    }
</script>

@endsection
