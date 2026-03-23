<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge"> 
    <title>Print Barcode</title>
    <style>
        /* Add your custom styles here for printing */
        @media print {

            /* Hide the print button when printing */
            .no-print {
                display: none;
            }

            .container {
                display: flex;
                flex-wrap: wrap;
                gap: 50px;
                padding: 50px;
                margin: 50px;
            }

            .container>* {
                flex: 1 1 calc(25% - 50px);
                box-sizing: border-box;
            }

            p {
                margin: 5px;
            }
        }

        .container {
            display: flex;
            gap: 20px;
            padding: 50px;
            margin: 50px;
        }

        p {
            margin: 5px;
        }
    </style>
</head>

<body>
    <div class="container">
        @foreach ($barcodeData as $data)
            @for ($i = 0; $i < $data['quantity']; $i++)
                <div>
                    @if ($show_product)
                        <p>{{ $data['product']->name ?? '' }}</p>
                    @endif
                    @if ($show_price)
                        <p><strong>Price:</strong> {{ $data['product']->price ?? '' }}</p>
                    @endif
                    <div style="text-align: center;">{!! $data['barcodeHTML'] !!}</div>
                </div>
            @endfor
        @endforeach
    </div>    
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>

</html>
