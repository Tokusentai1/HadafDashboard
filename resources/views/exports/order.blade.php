<table>
    <thead>
        <th colspan="6" style="text-align: center; font-size: 20px">{{$order->schemeNumber}}</th>
    </thead>
</table>

<br>

<div style="width: 10%; float: left; margin-right: 20px;">
    <img src="{{public_path('images/logo.png')}}" height="100%" alt="">
</div>

<br>

<table>
    <thead>
        <tr>
            <th style="text-align: center; border: 1px solid black">إدارة كهرباء</th>

            <th style="text-align: center; border: 1px solid black">مدينة الرياض</th>
        </tr>
        <tr>
            <th style="text-align: center; border: 1px solid black">دائرة</th>

            <th style="text-align: center; border: 1px solid black">دائراة الانشاءات</th>
        </tr>
        <tr>
            <th style="text-align: center; border: 1px solid black">المقاول</th>

            <th style="text-align: center; border: 1px solid black">{{$order->supplier->name}}</th>
        </tr>
        <tr>
            <th style="text-align: center; border: 1px solid black">التاريخ</th>

            <th style="text-align: center; border: 1px solid black">{{$order->orderDate}}</th>
        </tr>
    </thead>
</table>

<br>

<table>
    <thead>
        <tr>
            <th bgcolor="#8e304f" style="text-align: center; border: 1px solid black">تحتاج إرجاع</th>
            <th bgcolor="#8e304f" style="text-align: center; border: 1px solid black">تحتاج صرف</th>
            <th bgcolor="#8e304f" style="text-align: center; border: 1px solid black">الموازنة</th>
            <th bgcolor="#8e304f" style="text-align: center; border: 1px solid black">المركب</th>
            <th bgcolor="#8e304f" style="text-align: center; border: 1px solid black">المصروف</th>
            <th bgcolor="#8e304f" style="text-align: center; border: 1px solid black"></th>
            <th bgcolor="#8e304f" style="text-align: center; border: 1px solid black"></th>
            <th bgcolor="#8e304f" style="text-align: center; border: 1px solid black"></th>
            <th bgcolor="#8e304f" style="text-align: center; border: 1px solid black"></th>
        </tr>
        <tr>
            <th style="text-align: center; border: 1px solid black">NEED TO</th>
            <th style="text-align: center; border: 1px solid black">NEED TO</th>
            <th rowspan="2" valign="center" style="text-align: center; border: 1px solid black">BALANCE</th>
            <th colspan="2" style="text-align: center; border: 1px solid black">MATERIAL</th>
            <th rowspan="2" valign="center" style="text-align: center; border: 1px solid black">SCECO NUMBER</th>
            <th rowspan="2" valign="center" style="text-align: center; border: 1px solid black">ITEM</th>
            <th rowspan="2" valign="center" style="text-align: center; border: 1px solid black">UNIT</th>
            <th rowspan="2" valign="center" style="text-align: center; border: 1px solid black">S</th>
        </tr>
        <tr>
            <th style="text-align: center; border: 1px solid black">RETURN</th>
            <th style="text-align: center; border: 1px solid black">ISSUE</th>
            <th style="text-align: center; border: 1px solid black">ERRECTED</th>
            <th style="text-align: center; border: 1px solid black">ISSUED</th>
        </tr>
        <tr>
            <th style="text-align: center; border: 1px solid black">C</th>
            <th style="text-align: center; border: 1px solid black">D</th>
            <th style="text-align: center; border: 1px solid black">A-B</th>
            <th style="text-align: center; border: 1px solid black">B</th>
            <th style="text-align: center; border: 1px solid black">A</th>
            <th style="text-align: center; border: 1px solid black">رقم الصنف</th>
            <th style="text-align: center; border: 1px solid black">مسمى الأصناف</th>
            <th style="text-align: center; border: 1px solid black">وحدة القياس</th>
            <th style="text-align: center; border: 1px solid black">م</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($order->products as $product)
        <tr>
            <td
                style="text-align: center; border: 1px solid black; background-color: @if ($product->pivot->difference > 0) red @else white @endif">
                {{ $product->pivot->difference > 0 ? '- ' . $product->pivot->difference : 0 }}
            </td>
            <td
                style="text-align: center; border: 1px solid black; background-color: @if ($product->pivot->difference < 0) green @else white @endif">
                {{ $product->pivot->difference < 0 ? abs($product->pivot->difference) : 0 }}
            </td>
            <td
                style="text-align: center; border: 1px solid black; background-color: @if ($product->pivot->difference < 0) red @elseif ($product->pivot->difference > 0) green @else white @endif">
                {{ $product->pivot->difference }}</td>
            <td style="text-align: center; border: 1px solid black">{{ $product->pivot->quantityBrought }}</td>
            <td style="text-align: center; border: 1px solid black">{{ $product->pivot->quantityOrdered }}</td>
            <td style="text-align: center; border: 1px solid black">{{ $product->code }}</td>
            <td style="text-align: center; border: 1px solid black">{{ $product->name }}</td>
            <td style="text-align: center; border: 1px solid black">{{ $product->unit }}</td>
            <td style="text-align: center; border: 1px solid black">{{ $product->unit_value }}</td>
        </tr>
        @endforeach
</table>

<br>

<table>
    <thead>
        <th colspan="3" bgcolor="yellow" style="text-align: right">الأستشاري {{$order->supervisor->name}}</th>
        <th colspan="3" bgcolor="yellow" style="text-align: right"> المقاول {{$order->supplier->name}}</th>
    </thead>
</table>