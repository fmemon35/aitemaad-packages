<!doctype html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Delivery Challan - {{ $gp->gp_number }}</title>
    <meta name="viewport" content="width=device-width,initial-scale=1" />

    <style>
        body {
            width: 750px;
            margin: 0 auto;
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
        }

        .header-line {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            margin-top: 10px;
        }

        .title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-top: 5px;
        }

        /* CUSTOMER BOX */
        .customer-box {
            border: 1px solid #000;
            height: 90px;
            width: 45%;
            padding: 5px;
            margin-top: 12px;
            font-size: 12px;
        }

        table.items {
            width: 100%;
            margin-top: 15px;
            border-collapse: collapse;
            font-size: 12px;
        }

        table.items th, table.items td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }

        table.items th {
            background: #f0f0f0;
            font-weight: bold;
        }

        .print-controls {
            text-align: right;
            margin-bottom: 8px;
        }
        .print-controls button {
            padding: 6px 12px;
            background: #000;
            color: #fff;
            border: none;
            border-radius: 4px;
        }
         /* RIGHT SIDE BOXES (Builty#, PO#, Date, Time, Challan#) */
        .right-boxes {
            width: 70mm;
            float: right;
            font-size: 11px;
          }
           .value-box {
            border: 1px solid #000;
            height: 6mm;
            width: 32mm;
            padding-left: 2mm;
            padding-top: 2mm;
            display: flex;
            align-items: center;
        }
           .clear { clear: both; }
    </style>
</head>

<body>

<div class="print-controls">
    <button onclick="window.print()">Print</button>
</div>

<!-- HEADER -->
<div class="header-line">
    <div><strong>{{ $gp->company_name }}</strong></div>
</div>

<div class="header-line">
    <div><strong>Phone:</strong> 0300-0000000</div>
   
</div>

<div class="title">DELIVERY CHALLAN</div>
<!-- TOP ROW: CUSTOMER BOX + RIGHT BOXES -->
<div style="
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-top: 15px;
    width: 100%;
    gap: 10px;
">
<!-- CUSTOMER BOX -->
<div class="customer-box" style="width: 30%; height: 90px;">
    <strong>Customer:</strong> {{ $gp->customer->name ?? '' }} <br>
    <strong>Phone:</strong> {{ $gp->customer->phone ?? 'N/A' }} <br><br>

   
</div>

<!-- RIGHT SIDE INFORMATION - CLEAN & CENTERED -->
<div style="width: 30%; text-align:left; font-size:12px; margin-left:auto;">

    <div style="margin-bottom:6px;">
        <strong>Delivery Challan #</strong><br>
        <div class="value-box">{{ $gp->gp_number }}</div>
    </div>

    <div style="margin-bottom:6px;">
        <strong>Builty #</strong><br>
        <div class="value-box">{{ $gp->builty_no ?? '-' }}</div>
    </div>

    <div style="margin-bottom:6px;">
        <strong>Purchase Order #</strong><br>
        <div class="value-box">{{ $gp->purchase_order_no ?? '-' }}</div>
    </div>

    <div style="margin-bottom:6px;">
        <strong>Delivery Date</strong><br>
        <div class="value-box">
            {{ \Carbon\Carbon::parse($gp->date)->format('d-m-Y') }}
        </div>
    </div>

    <div style="margin-bottom:6px;">
        <strong>Delivery Time</strong><br>
        <div class="value-box">{{ $gp->delivery_time }}</div>
    </div>

</div>

<div class="clear"></div>


    </div>

<!-- TABLE -->
<table class="items">
    <thead>
        <tr>
            <th>SN</th>
            <th>Description</th>
            <th>Ctn</th>
            <th>Pcs/Ctn</th>
            <th>Total Pcs</th>
            <th>Gross</th>
        </tr>
    </thead>

    <tbody>

        @php
            $sn = 1;
            $minRows = 4;
            $rowCount = count($gp->items);
        @endphp

        <!-- FILLED ROWS -->
        @foreach($gp->items as $item)
            <tr>
                <td>{{ $sn++ }}</td>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->ctn ?? '-' }}</td>
                <td>{{ $item->pcs_per_ctn ?? '-' }}</td>
                <td>{{ number_format($item->quantity_pcs) }}</td>
                <td>{{ number_format($item->gross_decimal, 2) }}</td>
            </tr>
        @endforeach

        <!-- BLANK ROWS -->
        @for($i = $rowCount; $i < $minRows; $i++)
            <tr>
                <td style="height:22px;">&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
        @endfor

    </tbody>
</table>

<br><br>

<!-- TOTAL CARTONS IN WORDS -->
@php
    function numberToWords($num) {
        $ones = [
            0=>"Zero",1=>"One",2=>"Two",3=>"Three",4=>"Four",5=>"Five",6=>"Six",
            7=>"Seven",8=>"Eight",9=>"Nine",10=>"Ten",11=>"Eleven",12=>"Twelve",
            13=>"Thirteen",14=>"Fourteen",15=>"Fifteen",16=>"Sixteen",17=>"Seventeen",
            18=>"Eighteen",19=>"Nineteen"
        ];
        $tens = [
            2=>"Twenty",3=>"Thirty",4=>"Forty",5=>"Fifty",
            6=>"Sixty",7=>"Seventy",8=>"Eighty",9=>"Ninety"
        ];

        if ($num < 20) return $ones[$num];
        if ($num < 100)
            return $tens[intval($num/10)] . " " . ($num%10 != 0 ? $ones[$num%10] : "");

        if ($num < 1000)
            return $ones[intval($num/100)] . " Hundred " . ($num%100 != 0 ? numberToWords($num%100) : "");

        return $num;
    }

    $totalCt = $gp->items->sum('ctn');
@endphp

<strong>Total Cartons (in words):</strong>
{{ numberToWords($totalCt) }} Cartons
<br><br><br>

<table style="width:100%; margin-top:20px; font-size:12px;">
    <tr>
        <td style="width:50%;"><strong>Receiver Signature</strong></td>
        <td style="text-align:right;"><strong>Authorized Signature</strong></td>
    </tr>
</table>

<br><br>

</body>
</html>