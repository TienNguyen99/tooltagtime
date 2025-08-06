<!DOCTYPE html>
<html>

<head>
    <title>In Sheet Excel</title>
</head>

<body>
    <h2>Chọn Sheet để in</h2>

    @if (session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p style="color: red">{{ session('error') }}</p>
    @endif

    <form action="/print" method="POST">
        @csrf
        <label>Sheet:</label>
        <select name="sheet" required>
            @foreach ($sheets as $sheet)
                <option value="{{ $sheet }}">{{ $sheet }}</option>
            @endforeach
        </select>
        <button type="submit">In</button>
    </form>
</body>

</html>
