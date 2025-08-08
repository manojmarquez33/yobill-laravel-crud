<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <h1>YoBill</h1>
    <h3>A Powerful Billing Application</h3>

    <a href="{{ route('bills.create')}}">Create New Bill</a>


    @if ($bills -> isEmpty()){
        <div> No Bills Found</div>
    }     
    @else
<table border="" style="border-spacing: 5px;">
    <thead>
        <tr>
            <th>Bill Number</th>
            <th>Bill Date</th>
            <th>Total Amount</th>
            <th>Customer Name</th>
            <th>Status</th>
            <th colspan="5">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($bills as $bill)
            <tr>
                <td> {{ $bill->bill_number}}</td>
                <td> {{ $bill->bill_date}}</td>
                <td> {{ $bill->total_amount}}</td>
                <td> {{ $bill->customer_name}}</td>
                <td> {{ $bill->status}}</td>

                <td>
                    <form action="{{route('bills.destroy',$bill->id)}}" method="POST">
                        <a href="{{route('bills.show',$bill->id)}}">View</a>
                        <a href="{{route('bills.edit',$bill->id)}}">Edit</a>
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you delete')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<div>
    {{ $bills->links()}}
</div>
@endif
</body>
</html>