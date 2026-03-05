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
    <h1>Активные проекты</h1>
    
    @if($projects->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Название</th>
                        <th>Бюджет</th>
                        <th>Закрыт</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($projects as $project)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            {{ $project->name }}
                        </td>
                        <td>
                            {{ $project->budget }}
                        </td>
                        <td>
                            {{ $project->is_close }}
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        
    @else
        <div class="alert alert-info">
            Нет активных проектов
        </div>
    @endif
</div>

</body>
</html> 