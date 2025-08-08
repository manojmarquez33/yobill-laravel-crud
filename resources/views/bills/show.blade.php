<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YoBill - Bill Details</title>
</head>
<body>
    <div>
        <h1>Bill Details</h1>
        <a href="{{ route('bills.index') }}">Back to Bills</a>
    </div>

    <div>
        <h3>Bill {{ $bill->bill_number }}</h3>
        <p><strong>Bill Date:</strong> {{ $bill->bill_date}}</p>
        <p><strong>Customer Name:</strong> {{ $bill->customer_name }}</p>
        <p><strong>Customer Email:</strong> {{ $bill->customer_email}}</p>
        <p><strong>Total Amount:</strong> ₹{{$bill->total_amount }}</p>
        <p><strong>Status:</strong> {{ $bill->status }}</p>
        <p><strong>Items Description:</strong></p>
        <pre>{{ $bill->items_description}}</pre>
        <p><small>Created At: {{ $bill->created_at->format('d M Y, h:i A') }}</small></p>
        <p><small>Last Updated At: {{ $bill->updated_at->format('d M Y, h:i A') }}</small></p>
    </div>
    <div>
        <a href="{{ route('bills.edit', $bill->id) }}">Edit Bill</a>
    </div>
</body>
</html>