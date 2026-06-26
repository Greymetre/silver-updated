<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Account Ledger</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 20px;
        }

        .text-center {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th,
        td {
            padding: 3px;
            text-align: left;
            max-width: 76px;
            word-wrap: break-word;
            word-break: break-all;
            white-space: normal;
            line-height: 15px;
        }

        .header {
            font-weight: bold;
        }

        .footer {
            font-weight: bold;
            background: #eee;
        }

        .nowrap {
            white-space: nowrap;
        }
    </style>
</head>

<body>
    <div class="text-center">
        <h3>{{$data[0]->branch->branch_name}}</h3>
        <p>{{$data[0]->branch->address ?? '-'}}</p>
        <p><strong>SEL-Account Ledger</strong></p>
        <p>Account Name : <strong>{{$data[0]->customer->name}}</strong></p>
        <p>For the period: <strong>{{$request->start_date . ' to ' . $request->end_date}}</strong></p>
        <p>Opening : {{$data[0]->opening_amount }} DR | Closing : {{$data->last()?->balance}} DR</p>
    </div>

    <table>
        <thead>
            <tr class="header">
                <th>S.No</th>
                <th>Info</th>
                <th>A/C</th>
                <th>Serial</th>
                <th>Date</th>
                <th>Code</th>
                <th>Name</th>
                <th>Bill No</th>
                <th>Bill Date</th>
                <th>Debit</th>
                <th>Credit</th>
                <th>Balance</th>
                <th>D/C</th>
                <th>Narration</th>
                <th>Adjusted Bill No.</th>
                <th>Adjusted Bill Date</th>
                <th>Adj. Amount</th>
                <th>User ID</th>
                <th>Branch</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$item->info}}</td>
                <td>{{$item->a_c}}</td>
                <td>{{$item->serial}}</td>
                <td>{{$item->date}}</td>
                <td>{{$item->code}}</td>
                <td>{{$item->name}}</td>
                <td>{{$item->bill_no}}</td>
                <td>{{$item->bill_date}}</td>
                <td>{{$item->debit}}</td>
                <td>{{$item->credit}}</td>
                <td>{{$item->balance}}</td>
                <td>{{$item->d_c}}</td>
                <td>{{$item->narration}}</td>
                <td>{{$item->adjusted_bill_no}}</td>
                <td>{{$item->adjusted_bill_date}}</td>
                <td>{{$item->adjusted_amount}}</td>
                <td>{{$item->user_id}}</td>
                <td>{{$item->branch->branch_name}}</td>
            </tr>
            @endforeach
            <!-- Repeat rows dynamically as needed -->

            <!-- Totals -->
            <tr class="footer">
                <td colspan="9" class="text-center">Total</td>
                <td>{{$debitsum}}</td>
                <td>{{$creditsum}}</td>
                <td></td>
                <td>{{($data[0]->opening_amount + $debitsum) - $creditsum}}</td>
                <td colspan="6"></td>
            </tr>
        </tbody>
    </table>
</body>

</html>