<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class GameController extends Controller
{
    // Display the game home page
    public function index()
    {
        return view('home');
    }

    // Create a new game in the database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'range_type' => 'required|in:preset,custom',

            'preset_range' => 'required_if:range_type,preset|in:1-10,1-50,1-100,50-500',

            'min_number' => 'required_if:range_type,custom|nullable|integer|min:1|max:9999',

            'max_number' => 'required_if:range_type,custom|nullable|integer|gt:min_number|max:10000',
        ]);

        if ($validated['range_type'] === 'preset') {
            [$min, $max] = array_map('intval', explode('-', $validated['preset_range']));
        } else {
            $min = (int) $validated['min_number'];
            $max = (int) $validated['max_number'];
        }

        $game = Game::create([
            'min_number' => $min,
            'max_number' => $max,
            'secret_number' => random_int($min, $max),
            'attempts' => 0,
            'status' => 'playing',
        ]);

        return redirect()->route('show', $game);
    }
    public function restart(Game $game)
{
    $newGame = Game::create([
        'min_number' => $game->min_number,
        'max_number' => $game->max_number,
        'secret_number' => random_int($game->min_number, $game->max_number),
        'attempts' => 0,
        'status' => 'playing',
    ]);

    return redirect()->route('show', $newGame);
}
    // Display a specific game
    public function show(Game $game)
{
    $guesses = $game->guesses()
    ->latest()
    ->paginate(10);

    return view('play', [
        'game' => $game,
        'message' => session('message'),
    ]);
}

    // Process a guess

    

public function guess(Request $request, Game $game)
{
    $validated = $request->validate([
        'num' => [
            'required',
            'integer',
            'min:' . $game->min_number,
            'max:' . $game->max_number,
        ],
    ]);

    $num = (int) $validated['num'];

    $message = DB::transaction(function () use ($game, $num) {

        // Lock the game row during the update
        $game = Game::whereKey($game->id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($game->status === 'won') {
            return 'This game has already been completed.';
        }

        if ($num > $game->secret_number) {
            $message = 'Too high! Try a smaller number.';
            $result = 'Too high';

        } elseif ($num < $game->secret_number) {
            $message = 'Too low! Try a bigger number.';
            $result = 'Too low';

        } else {
            $message = 'Congratulations! You guessed correctly!';
            $result = 'Correct';

            $game->status = 'won';
        }

        // Save guess
        $game->guesses()->create([
            'guess' => $num,
            'result' => $result,
        ]);

        // Update attempts
        $game->attempts++;

        $game->save();

        return $message;
    });

    return redirect()
        ->route('show', $game)
        ->with('message', $message);
}
}
