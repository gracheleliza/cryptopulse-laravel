<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CryptoPulse - Market Analyzer</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }
        .card {
            border-radius: 12px;
        }
        .navbar-brand {
            font-weight: bold;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark shadow-sm">
    <div class="container">
        <span class="navbar-brand mb-0 h1">CryptoPulse</span>
    </div>
</nav>

<div class="container mt-5">

    <div class="card shadow-sm p-4 mb-4">
        <h3 class="mb-3">Market Analyzer</h3>

        <div class="d-flex gap-3 mb-3">
            <a href="{{ route('crypto.fetch') }}" 
            id="fetch-btn"
            class="btn btn-primary">
                Fetch Live Prices
            </a>

            <a href="{{ route('crypto.sort') }}" 
            id="sort-btn"
            class="btn btn-outline-secondary">
                Sort by Price
            </a>

        </div>

        <form method="POST" action="{{ route('crypto.search') }}" class="row g-3">
            @csrf

            <div class="col-md-6">
                <select name="coin" class="form-select" required>
                    <option value="">Select Coin</option>
                    @if(isset($coins))
                        @foreach($coins as $coinOption)
                            <option value="{{ $coinOption['coin'] }}">
                                {{ ucfirst($coinOption['coin']) }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>

            <div class="col-md-2">
                <button id="search-btn" class="btn btn-success w-100">
                    Search
                </button>
            </div>
        </form>
    </div>

    @if(isset($coin))
        <div id="search-result" class="card shadow-sm p-4 mb-4 border-success">
            <h5 class="text-success">Search Result</h5>
            <h4>
                {{ ucfirst($coin['coin']) }}
                <span class="badge bg-success">
                    ${{ number_format($coin['price'], 2) }}
                </span>
            </h4>
        </div>
    @endif

    @if(isset($coins))
        <div class="card shadow-sm p-4">
            <h5 class="mb-3">Live Prices</h5>

            <table class="table table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Coin</th>
                        <th>Price (USD)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($coins as $coinItem)
                        <tr>
                            <td>{{ ucfirst($coinItem['coin']) }}</td>
                            <td>
                                <strong>
                                    ${{ number_format($coinItem['price'], 2) }}
                                </strong>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

</div>

</body>
</html>