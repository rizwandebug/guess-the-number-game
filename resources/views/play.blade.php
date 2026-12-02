<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Guess the Number</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #101828, #253b80, #5269c9);
            font-family: Arial, sans-serif;
        }

        .game-card {
            width: 100%;
            max-width: 500px;
            border: 0;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 70px #0003;
        }

        .game-header {
            background: linear-gradient(135deg, #4338ca, #6366f1);
            color: white;
            padding: 30px 20px;
        }

        .game-icon {
            font-size: 42px;
        }

        .number-input {
            height: 60px;
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            font-size: 24px;
            font-weight: bold;
            text-align: center;
        }

        .number-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 0.2rem #6366f133;
        }

        .stat-box {
            background: #f1f5f9;
            border-radius: 14px;
            padding: 15px;
        }

        .range-box {
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            border-radius: 14px;
            padding: 15px;
        }

        .guess-row {
            background: #fff;
            transition: background 0.2s ease;
        }

        .guess-row:hover {
            background: #f8fafc;
        }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center p-3">

    <main class="card game-card">

        <header class="game-header text-center">
            <div class="game-icon mb-2">🎯</div>

            <h1 class="fw-bold">Guess the Number</h1>

            <p class="mb-0 text-white-50">
                Think smart. Guess right. Win the game!
            </p>
        </header>

        <div class="card-body p-4 p-md-5">

            {{-- Game heading --}}
            <div class="text-center mb-4">

                <span class="badge text-bg-primary rounded-pill px-3 py-2 mb-3">
                    NUMBER CHALLENGE
                </span>

                <h5 class="fw-bold">Find the secret number</h5>

                <p class="text-secondary mb-0">
                    Make your best guess and try to win!
                </p>

            </div>

            {{-- Game statistics --}}
            <div class="stat-box d-flex justify-content-between align-items-center mb-4">

                <div>
                    <small class="text-secondary d-block">Number Range</small>

                    <strong class="fs-5">
                        {{ $game->min_number }}–{{ $game->max_number }}
                    </strong>
                </div>

                <div class="text-end">
                    <small class="text-secondary d-block">Attempts</small>

                    <strong class="fs-5">
                        {{ $game->attempts }}
                    </strong>
                </div>

            </div>

            {{-- Selected range information --}}
            {{-- <div class="range-box text-center mb-4">
            <div class="text-primary fw-semibold mb-1">
                Your selected range
            </div>

            <div class="fs-3 fw-bold text-dark">
                {{ $game->min_number }} – {{ $game->max_number }}
            </div>

            <small class="text-secondary">
                Enter a whole number within this range.
            </small>
        </div> --}}

            {{-- Validation errors --}}
            @if (!empty($validationErrors))
                <div class="alert alert-danger rounded-3">
                    @foreach ($validationErrors as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            {{-- Laravel validation errors --}}
            @if ($errors->any())
                <div class="alert alert-danger rounded-3">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            {{-- Guess result message --}}
            @if ($message)
                <div
                    class="alert {{ $game->status === 'won' ? 'alert-success' : 'alert-primary' }} text-center rounded-4">

                    <strong>
                        {{ $game->status === 'won' ? '🏆 You did it!' : '💡 Hint' }}
                    </strong>

                    <div class="mt-1">
                        {{ $message }}
                    </div>

                </div>
            @endif

            {{-- Guess form and history --}}
            @if ($game->status !== 'won')
                <form action="{{ route('guess', $game) }}" method="POST">

                    @csrf

                    <label for="num" class="form-label fw-semibold">
                        Enter your guess
                    </label>

                    <input type="number" name="num" id="num" class="form-control number-input mb-3"
                        min="{{ $game->min_number }}" max="{{ $game->max_number }}" value="{{ old('num') }}"
                        placeholder="Enter your guess" required autofocus>

                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3">
                        Check My Guess →
                    </button>

                </form>
            @endif

            {{-- Guess history --}}
            <div class="mt-4">

                <h5 class="fw-bold mb-3">
                    📋 Guess History
                </h5>

                @forelse ($game->guesses as $index => $guess)
                    <div class="guess-row d-flex justify-content-between align-items-center border rounded-3 p-3 mb-2">

                        <div>
                            <div class="fw-semibold">
                                Attempt {{ $index + 1 }}
                            </div>

                            <small class="text-secondary">
                                {{ $guess->result }}
                            </small>
                        </div>

                        <div class="d-flex align-items-center gap-2">

                            <span class="fs-5 fw-bold">
                                {{ $guess->guess }}
                            </span>

                            @if ($guess->result === 'Correct')
                                <span class="badge text-bg-success">
                                    Won!
                                </span>
                            @elseif ($guess->result === 'Too high')
                                <span class="badge text-bg-danger">
                                    High
                                </span>
                            @else
                                <span class="badge text-bg-warning">
                                    Low
                                </span>
                            @endif

                        </div>

                    </div>

                @empty

                    <p class="text-secondary text-center py-3">
                        No guesses yet. Make your first guess!
                    </p>
                @endforelse

            </div>

            {{-- Winning state --}}
            @if ($game->status === 'won')
                <div class="text-center py-3">

                    <div class="display-4">🎉</div>

                    <h5 class="fw-bold text-success mt-2">
                        Congratulations!
                    </h5>

                    <p class="text-secondary mb-0">
                        You completed this game in
                        {{ $game->attempts }}
                        {{ $game->attempts === 1 ? 'attempt' : 'attempts' }}.
                    </p>

                </div>
            @endif

        </div>

        {{-- Footer buttons --}}
        <footer class="bg-light border-top p-3">

    <div class="d-flex justify-content-center align-items-center gap-2 flex-wrap">

        {{-- New Game Button --}}
        <form action="{{ route('restart', $game) }}" method="POST">
            @csrf

            <button type="submit"
                class="btn btn-outline-dark rounded-pill px-4">
                ↻ New Game
            </button>
        </form>

        {{-- Back to Home Button --}}
        <a href="{{ route('index') }}"
            class="btn btn-outline-secondary rounded-pill px-4">
            ← Back to Home
        </a>

    </div>

</footer>

    </main>

</body>

</html>
