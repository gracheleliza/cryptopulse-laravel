<h1>CryptoPulse - Market Analyzer</h1>

<a href="{{ route('crypto.fetch') }}">Fetch Live Prices</a>
<a href="{{ route('crypto.sort') }}">Sort by Price</a>

<form method="POST" action="{{ route('crypto.search') }}">
    @csrf
<!-- <pre>{{ print_r($coins ?? 'NO DATA', true) }}</pre> -->
    <select name="coin">
        @if(isset($coins))
            @foreach($coins as $coinOption)
                <option value="{{ $coinOption['coin'] }}">
                    {{ ucfirst($coinOption['coin']) }}
                </option>
            @endforeach
        @endif
    </select>

    <button>Search</button>
</form>

<hr>

@if(isset($coin))
    <h3>Search Result:</h3>
    <p>{{ $coin['coin'] }} - ${{ $coin['price'] }}</p>
@endif