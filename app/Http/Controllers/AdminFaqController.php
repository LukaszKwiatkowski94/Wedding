<?php

namespace App\Http\Controllers;

use App\Models\FaqGroup;
use App\Models\FaqItem;
use App\Models\WeddingSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminFaqController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        $settings = WeddingSettings::query()->findOrFail(WeddingSettings::ID);
        abort_unless($request->user()->id === $settings->admin_user_id, 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'faq_group_id' => ['required', 'integer', 'exists:faq_groups,id'],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:5000'],
        ], [
            'required' => 'To pole jest wymagane.',
            'max' => 'Przekroczono dopuszczalną liczbę znaków (:max).',
        ]);
    }

    public function index(Request $request)
    {
        $this->authorizeAdmin($request);
        $groups = FaqGroup::query()->with(['items'])->orderBy('position')->orderBy('id')->get();

        return view('admin.faq.index', compact('groups'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin($request);
        $data = $this->validated($request);
        $data['position'] = (int) (FaqItem::query()->where('faq_group_id', $data['faq_group_id'])->max('position') ?? 0) + 1;
        FaqItem::create($data);

        return redirect()->route('admin.faq.index')->with('status', 'Pytanie zostało dodane.');
    }

    public function update(Request $request, int $item)
    {
        $this->authorizeAdmin($request);
        FaqItem::query()->findOrFail($item)->update($this->validated($request));

        return redirect()->route('admin.faq.index')->with('status', 'Pytanie zostało zapisane.');
    }

    public function confirmDelete(Request $request, int $item)
    {
        $this->authorizeAdmin($request);

        return view('admin.faq.delete', ['item' => FaqItem::query()->with('group')->findOrFail($item)]);
    }

    public function destroy(Request $request, int $item)
    {
        $this->authorizeAdmin($request);

        DB::transaction(function () use ($item) {
            $record = FaqItem::query()->lockForUpdate()->findOrFail($item);
            $groupId = $record->faq_group_id;
            $position = $record->position;
            $record->delete();
            FaqItem::query()->where('faq_group_id', $groupId)->where('position', '>', $position)->lockForUpdate()->decrement('position');
        });

        return redirect()->route('admin.faq.index')->with('status', 'Pytanie zostało usunięte.');
    }

    public function move(Request $request, int $item, string $direction)
    {
        $this->authorizeAdmin($request);
        abort_unless(in_array($direction, ['up', 'down'], true), 404);

        DB::transaction(function () use ($item, $direction) {
            $record = FaqItem::query()->lockForUpdate()->findOrFail($item);
            $targetPosition = $direction === 'up' ? $record->position - 1 : $record->position + 1;
            $target = FaqItem::query()->where('faq_group_id', $record->faq_group_id)->where('position', $targetPosition)->lockForUpdate()->first();
            if (! $target) {
                return;
            }
            $target->update(['position' => $record->position]);
            $record->update(['position' => $targetPosition]);
        });

        return redirect()->route('admin.faq.index');
    }
}
