<?php

namespace App\Http\Controllers;

use App\Models\GameSuggestion;
use App\Models\WeddingSettings;
use Illuminate\Http\Request;

class AdminGameSuggestionController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        $settings = WeddingSettings::query()->findOrFail(WeddingSettings::ID);
        abort_unless($request->user()->id === $settings->admin_user_id, 403);
    }

    public function index(Request $request)
    {
        $this->authorizeAdmin($request);
        $suggestions = GameSuggestion::query()->orderByDesc('created_at')->orderByDesc('id')->paginate(25);

        return view('admin.games', compact('suggestions'));
    }

    private function find(int $id): GameSuggestion
    {
        return GameSuggestion::query()->findOrFail($id);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'guest_name' => ['nullable', 'string', 'max:100'],
        ], [
            'required' => 'To pole jest wymagane.',
            'string' => 'Podaj tekst.',
            'max' => 'Przekroczono dopuszczalną liczbę znaków (:max).',
        ]);

        $data['guest_name'] = ! empty($data['guest_name']) ? $data['guest_name'] : null;

        return $data;
    }

    public function create(Request $request)
    {
        $this->authorizeAdmin($request);

        return view('admin.games.form', ['suggestion' => null]);
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin($request);
        $suggestion = GameSuggestion::create($this->validated($request));
        $suggestion->published_at = now();
        $suggestion->save();

        return redirect()->route('admin.games.index')->with('status', 'Zabawa została dodana i opublikowana.');
    }

    public function edit(Request $request, int $game)
    {
        $this->authorizeAdmin($request);

        return view('admin.games.form', ['suggestion' => $this->find($game)]);
    }

    public function update(Request $request, int $game)
    {
        $this->authorizeAdmin($request);
        $this->find($game)->update($this->validated($request));

        return redirect()->route('admin.games.index')->with('status', 'Zabawa została zapisana.');
    }

    public function publish(Request $request, int $game)
    {
        $this->authorizeAdmin($request);
        GameSuggestion::query()->findOrFail($game);
        GameSuggestion::query()->whereKey($game)->whereNull('published_at')->update(['published_at' => now()]);

        return redirect()->route('admin.games.index', ['page' => $request->input('page', 1)])->with('status', 'Zabawa jest opublikowana.');
    }

    public function unpublish(Request $request, int $game)
    {
        $this->authorizeAdmin($request);
        GameSuggestion::query()->findOrFail($game);
        GameSuggestion::query()->whereKey($game)->whereNotNull('published_at')->update(['published_at' => null]);

        return redirect()->route('admin.games.index', ['page' => $request->input('page', 1)])->with('status', 'Publikacja zabawy została cofnięta.');
    }
}
