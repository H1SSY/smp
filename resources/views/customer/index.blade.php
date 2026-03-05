<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        <style>
            th,td {
                padding: 10px;
            }
        </style>
    </head>
<body>



<div class="container">
    <h1>Клиенты</h1>
    
    @if($customers->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Клиент</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $customer)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            {{ $customer->name }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        
    @else
        <div class="alert alert-info">
            Нет клиентов
        </div>
    @endif
</div>

</body>
</html> 