<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YoBill - Edit Bill</title>
</head>
<body>
    <div>
        <h1>Edit Bill #{{ $bill->bill_number }}</h1>
        <a href="{{ route('bills.index') }}">Back to Bills</a>
    </div>

    @if ($errors->any())
        <div>
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('bills.update', $bill->id) }}" method="POST">
        
        @method('PUT')
        <div>
            <label for="bill_number">Bill Number:</label><br>
            <input type="text" name="bill_number" id="bill_number" placeholder="e.g., INV-2025-001" value="{{ old('bill_number', $bill->bill_number) }}" required><br>
            @error('bill_number') <span>{{ $message }}</span> @enderror
        </div>
        <div>
            <label for="bill_date">Bill Date:</label><br>
            <input type="date" name="bill_date" id="bill_date" value="{{ old('bill_date', $bill->bill_date) }}" required><br>
            @error('bill_date') <span>{{ $message }}</span> @enderror
        </div>
        <div>
            <label for="customer_name">Customer Name:</label><br>
            <input type="text" name="customer_name" id="customer_name" placeholder="John Doe" value="{{ old('customer_name', $bill->customer_name) }}" required><br>
            @error('customer_name') <span>{{ $message }}</span> @enderror
        </div>
        <div>
            <label for="customer_email">Customer Email (Optional):</label><br>
            <input type="email" name="customer_email" id="customer_email" placeholder="john.doe@example.com" value="{{ old('customer_email', $bill->customer_email) }}"><br>
            @error('customer_email') <span>{{ $message }}</span> @enderror
        </div>
        <div>
            <label for="total_amount">Total Amount:</label><br>
            <input type="number" name="total_amount" id="total_amount" step="0.01" placeholder="100.00" value="{{ old('total_amount', $bill->total_amount) }}" required><br>
            @error('total_amount') <span>{{ $message }}</span> @enderror
        </div>
        <div>
            <label for="status">Status:</label><br>
            <select name="status" id="status" required>
                <option value="pending" {{ old('status', $bill->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="paid" {{ old('status', $bill->status) == 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="cancelled" {{ old('status', $bill->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select><br>
            @error('status') <span>{{ $message }}</span> @enderror
        </div>
        <div>
            <label for="items_description">Items Description (Optional):</label><br>
            <textarea name="items_description" id="items_description" rows="5" placeholder="List of items and their prices...">{{ old('items_description', $bill->items_description) }}</textarea><br>
        </div>
        <div>
            <button type="submit">Update Bill</button>
        </div>
    </form>
</body>
</html>