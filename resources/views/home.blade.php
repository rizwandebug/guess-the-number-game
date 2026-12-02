<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Guess the Number</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light">
    @if (session('error'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">

            {{ session('error') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            </button>
        </div>
    @endif
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">

                <div class="card border-0 shadow-lg rounded-4">
                    <div class="card-body p-4 p-md-5 text-dark">

                        <div class="text-center mb-4">
                            <div class="display-4">🎯</div>
                            <h1 class="fw-bold">Guess the Number</h1>
                            <p class="text-secondary">
                                Choose your range and test your luck!
                            </p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('store') }}" method="POST">
                            @csrf

                            <label class="form-label fw-semibold">
                                Choose range type
                            </label>

                            <div class="form-check border rounded-3 p-3 mb-2">
                                <input class="form-check-input ms-0 me-2" type="radio" name="range_type"
                                    id="preset" value="preset"
                                    {{ old('range_type', 'preset') === 'preset' ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="preset">
                                    Select Range
                                </label>
                            </div>

                            <div id="presetOptions" class="mb-4">
                                <label for="preset_range" class="form-label">
                                    Select difficulty
                                </label>

                                <select name="preset_range" id="preset_range" class="form-select form-select-lg">
                                    <option value="1-10"
                                        {{ old('preset_range', '1-50') === '1-10' ? 'selected' : '' }}>
                                        Easy — 1 to 10
                                    </option>
                                    <option value="1-50"
                                        {{ old('preset_range', '1-50') === '1-50' ? 'selected' : '' }}>
                                        Normal — 1 to 50
                                    </option>
                                    <option value="1-100" {{ old('preset_range') === '1-100' ? 'selected' : '' }}>
                                        Hard — 1 to 100
                                    </option>
                                    <option value="50-500" {{ old('preset_range') === '50-500' ? 'selected' : '' }}>
                                        Expert — 50 to 500
                                    </option>
                                </select>
                            </div>

                            <div class="form-check border rounded-3 p-3 mb-3">
                                <input class="form-check-input ms-0 me-2" type="radio" name="range_type"
                                    id="custom" value="custom" {{ old('range_type') === 'custom' ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="custom">
                                    Create range
                                </label>
                            </div>

                            <div id="customOptions" class="mb-4">
                                <div class="row g-3">
                                    <div class="col-6">
                                        <label for="min_number" class="form-label">
                                            Minimum
                                        </label>
                                        <input type="number" name="min_number" id="min_number"
                                            class="form-control form-control-lg" min="1" max="9999"
                                            value="{{ old('min_number', 1) }}" placeholder="1">
                                    </div>

                                    <div class="col-6">
                                        <label for="max_number" class="form-label">
                                            Maximum
                                        </label>
                                        <input type="number" name="max_number" id="max_number"
                                            class="form-control form-control-lg" min="2" max="10000"
                                            value="{{ old('max_number', 100) }}" placeholder="100">
                                    </div>
                                </div>

                                <small class="text-secondary d-block mt-2">
                                    Use whole numbers from 1 to 10,000.
                                    The maximum must be greater than the minimum.
                                </small>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3">
                                Start Game →
                            </button>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const presetRadio = document.getElementById('preset');
        const customRadio = document.getElementById('custom');
        const presetOptions = document.getElementById('presetOptions');
        const customOptions = document.getElementById('customOptions');
        const presetSelect = document.getElementById('preset_range');
        const minInput = document.getElementById('min_number');
        const maxInput = document.getElementById('max_number');

        function updateRangeOptions() {
            const isCustom = customRadio.checked;

            presetOptions.hidden = isCustom;
            customOptions.hidden = !isCustom;

            presetSelect.disabled = isCustom;
            minInput.disabled = !isCustom;
            maxInput.disabled = !isCustom;
        }

        presetRadio.addEventListener('change', updateRangeOptions);
        customRadio.addEventListener('change', updateRangeOptions);

        updateRangeOptions();
    </script>

</body>

</html>
