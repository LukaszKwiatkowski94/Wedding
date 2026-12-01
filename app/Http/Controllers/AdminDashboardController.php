<?php

namespace App\Http\Controllers;

use App\Models\FaqGroup;
use App\Models\FaqItem;
use App\Models\GameSuggestion;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Photo;
use App\Models\ScheduleEvent;
use App\Models\SongSuggestion;
use App\Models\TimelineEvent;
use App\Models\WeddingSettings;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        $settings = WeddingSettings::query()->findOrFail(WeddingSettings::ID);
        abort_unless($request->user()->id === $settings->admin_user_id, 403);
    }

    public function index(Request $request)
    {
        $this->authorizeAdmin($request);
        $settings = WeddingSettings::query()->findOrFail(WeddingSettings::ID);

        $metrics = [
            'songs' => SongSuggestion::query()->count(),
            'games' => GameSuggestion::query()->count(),
            'games_published' => GameSuggestion::query()->whereNotNull('published_at')->count(),
            'photos' => Photo::query()->count(),
            'timeline' => TimelineEvent::query()->count(),
            'schedule' => ScheduleEvent::query()->count(),
            'menu_categories' => MenuCategory::query()->count(),
            'menu_items' => MenuItem::query()->count(),
            'faq_groups' => FaqGroup::query()->count(),
            'faq_items' => FaqItem::query()->count(),
        ];

        $recentSongs = SongSuggestion::query()->orderByDesc('created_at')->orderByDesc('id')->limit(5)->get();
        $recentGames = GameSuggestion::query()->orderByDesc('created_at')->orderByDesc('id')->limit(5)->get();
        $recentPhotos = Photo::query()->orderByDesc('created_at')->orderByDesc('id')->limit(6)->get();

        $today = now(config('wedding.timezone'))->startOfDay();
        $ceremony = $settings->ceremony_at->setTimezone(config('wedding.timezone'))->startOfDay();
        $daysToWedding = (int) $today->diffInDays($ceremony, false);

        $gameDeadline = $settings->games_close_at->format('Y-m-d');
        $songDeadline = $settings->songs_close_at->format('Y-m-d');
        $photoOpen = $settings->photos_open_on?->format('Y-m-d');
        $photoClose = $settings->photos_close_on?->format('Y-m-d');

        return view('admin.dashboard', compact(
            'settings',
            'metrics',
            'recentSongs',
            'recentGames',
            'recentPhotos',
            'daysToWedding',
            'gameDeadline',
            'songDeadline',
            'photoOpen',
            'photoClose'
        ));
    }
}
