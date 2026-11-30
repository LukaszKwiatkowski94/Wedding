<?php

namespace App\Http\Controllers;

use App\Http\Requests\WeddingData;
use App\Models\FaqGroup;
use App\Models\GameSuggestion;
use App\Models\MenuCategory;
use App\Models\ScheduleEvent;
use App\Models\TimelineEvent;
use App\Models\User;
use App\Models\WeddingSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class WeddingController extends Controller
{
    public function show()
    {
        $settings = WeddingSettings::query()->find(WeddingSettings::ID);
        if (! $settings) {
            abort_if(User::query()->exists(), 503);

            return redirect()->route('setup.create');
        }
        abort_unless($settings->admin_user_id && User::query()->whereKey($settings->admin_user_id)->exists(), 503);

        $today = now(config('wedding.timezone'))->toDateString();
        $songsOpen = $today <= $settings->songs_close_at->format('Y-m-d');
        $gamesOpen = $today <= $settings->games_close_at->format('Y-m-d');
        $games = GameSuggestion::query()->whereNotNull('published_at')->orderBy('published_at')->orderBy('id')->get();
        $timeline = $this->timeline($settings);
        $menuCategories = MenuCategory::query()->with(['items'])->orderBy('position')->orderBy('id')->get();
        $schedule = $this->schedule($settings);
        $faqGroups = FaqGroup::query()->with(['items'])->orderBy('position')->orderBy('id')->get();
        $photosOpen = $this->photosOpen($settings);
        $photosBeforeStart = $settings->photos_open_on && now(config('wedding.timezone'))->toDateString() < $settings->photos_open_on->format('Y-m-d');

        return view('wedding', compact('settings', 'songsOpen', 'gamesOpen', 'games', 'timeline', 'menuCategories', 'schedule', 'faqGroups', 'photosOpen', 'photosBeforeStart'));
    }

    public function edit(Request $request)
    {
        $settings = WeddingSettings::query()->findOrFail(WeddingSettings::ID);
        abort_unless($request->user()->id === $settings->admin_user_id, 403);

        return view('settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = WeddingSettings::query()->findOrFail(WeddingSettings::ID);
        abort_unless($request->user()->id === $settings->admin_user_id, 403);
        $settings->update(WeddingData::validate($request));

        return redirect()->route('settings.edit')->with('status', 'Ustawienia zostały zapisane.');
    }

    private function photosOpen(WeddingSettings $settings): bool
    {
        if (! $settings->photos_open_on || ! $settings->photos_close_on) {
            return false;
        }

        $timezone = config('wedding.timezone');
        $today = now($timezone)->startOfDay();
        $open = $settings->photos_open_on->setTimezone($timezone)->startOfDay();
        $close = $settings->photos_close_on->setTimezone($timezone)->endOfDay();

        return $today->greaterThanOrEqualTo($open) && $today->lessThanOrEqualTo($close);
    }

    private function schedule(WeddingSettings $settings): Collection
    {
        $timezone = config('wedding.timezone');
        $items = ScheduleEvent::query()->orderBy('starts_at')->orderBy('id')->get()->map(function (ScheduleEvent $event) use ($timezone) {
            $local = $event->starts_at->setTimezone($timezone);

            return [
                'timestamp' => $local->format('Y-m-d H:i'),
                'time' => $local->locale('pl')->translatedFormat('H:i'),
                'title' => $event->title,
                'location' => $event->location,
                'description' => $event->description,
                'automatic' => false,
                'id' => $event->id,
            ];
        });

        $ceremony = $settings->ceremony_at->setTimezone($timezone);
        $reception = $settings->reception_at->setTimezone($timezone);

        return $items->push([
            'timestamp' => $ceremony->format('Y-m-d H:i'),
            'time' => $ceremony->locale('pl')->translatedFormat('H:i'),
            'title' => 'Ceremonia ślubna',
            'location' => $settings->ceremony_venue,
            'description' => null,
            'automatic' => true,
            'id' => -2,
        ], [
            'timestamp' => $reception->format('Y-m-d H:i'),
            'time' => $reception->locale('pl')->translatedFormat('H:i'),
            'title' => 'Przyjęcie weselne',
            'location' => $settings->reception_venue,
            'description' => null,
            'automatic' => true,
            'id' => -1,
        ])->sortBy([['timestamp', 'asc'], ['automatic', 'asc'], ['id', 'asc']])->values();
    }

    private function timeline(WeddingSettings $settings): Collection
    {
        $events = TimelineEvent::query()->get()->map(fn (TimelineEvent $event) => [
            'date' => $event->event_date->format('Y-m-d'),
            'label' => $event->event_date->locale('pl')->translatedFormat('j F Y'),
            'title' => $event->title,
            'description' => $event->description,
            'is_wedding' => false,
            'order' => $event->id,
        ]);

        $ceremony = $settings->ceremony_at->setTimezone(config('wedding.timezone'));

        return $events->push([
            'date' => $ceremony->format('Y-m-d'),
            'label' => $ceremony->locale('pl')->translatedFormat('j F Y'),
            'title' => 'Ślub',
            'description' => null,
            'is_wedding' => true,
            'order' => PHP_INT_MAX,
        ])->sortBy([['date', 'asc'], ['is_wedding', 'asc'], ['order', 'asc']])->values();
    }
}
