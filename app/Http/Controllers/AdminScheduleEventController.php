<?php

namespace App\Http\Controllers;

use App\Models\ScheduleEvent;
use App\Models\WeddingSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AdminScheduleEventController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        $settings = WeddingSettings::query()->findOrFail(WeddingSettings::ID);
        abort_unless($request->user()->id === $settings->admin_user_id, 403);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'starts_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'title' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ], [
            'required' => 'To pole jest wymagane.',
            'date_format' => 'Podaj datę i godzinę w formacie RRRR-MM-DD T HH:MM.',
            'max' => 'Przekroczono dopuszczalną liczbę znaków (:max).',
        ]);

        $timezone = config('wedding.timezone');
        $data['starts_at'] = Carbon::createFromFormat('Y-m-d\TH:i', $data['starts_at'], $timezone)->utc();
        $data['location'] = $data['location'] ?: null;
        $data['description'] = $data['description'] ?: null;

        return $data;
    }

    public function index(Request $request)
    {
        $this->authorizeAdmin($request);
        $events = ScheduleEvent::query()->orderBy('starts_at')->orderBy('id')->paginate(25);

        return view('admin.schedule.index', compact('events'));
    }

    public function create(Request $request)
    {
        $this->authorizeAdmin($request);

        return view('admin.schedule.form', ['event' => null]);
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin($request);
        ScheduleEvent::create($this->validated($request));

        return redirect()->route('admin.schedule.index')->with('status', 'Punkt harmonogramu został dodany.');
    }

    public function edit(Request $request, int $event)
    {
        $this->authorizeAdmin($request);

        return view('admin.schedule.form', ['event' => ScheduleEvent::query()->findOrFail($event)]);
    }

    public function update(Request $request, int $event)
    {
        $this->authorizeAdmin($request);
        ScheduleEvent::query()->findOrFail($event)->update($this->validated($request));

        return redirect()->route('admin.schedule.index')->with('status', 'Punkt harmonogramu został zapisany.');
    }

    public function confirmDelete(Request $request, int $event)
    {
        $this->authorizeAdmin($request);

        return view('admin.schedule.delete', ['event' => ScheduleEvent::query()->findOrFail($event)]);
    }

    public function destroy(Request $request, int $event)
    {
        $this->authorizeAdmin($request);
        ScheduleEvent::query()->findOrFail($event)->delete();

        return redirect()->route('admin.schedule.index')->with('status', 'Punkt harmonogramu został usunięty.');
    }
}
