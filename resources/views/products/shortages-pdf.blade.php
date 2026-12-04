<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            direction: rtl;
            text-align: right;
            font-size: 13px;
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        .date {
            text-align: left;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #eeeeee;
        }

        .empty {
            text-align: center;
        }
    </style>
</head>

<body>

    <h2>تقرير نواقص المنتجات</h2>

    <p class="date">
        تاريخ التقرير: {{ now()->format('Y-m-d') }}
    </p>

    <table>

        <thead>
            <tr>
                <th>#</th>
                <th>اسم المنتج</th>
                <th>الوحدة</th>
                <th>الكمية المتبقية</th>
                <th>الحالة</th>
            </tr>
        </thead>

        <tbody>

            @forelse($products as $product)

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->unit }}</td>
                    <td>{{ $product->quantity }}</td>
                    <td>
                        {{ $product->quantity <= 0 ? 'نفد المخزون' : 'كمية منخفضة' }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="5" class="empty">
                        لا توجد منتجات ناقصة
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</body>

</html>
