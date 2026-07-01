<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class LayoutController extends Controller
{
    public function layoutIndex(Event $event)
    {
        $event->load(['stands.sewaStands.user']);
        return view('admin.layout.index', compact('event'));
    }

    public function layoutSave(Request $request, Event $event)
    {
        $request->validate([
            'cols'      => 'required|integer|min:3|max:50',
            'rows'      => 'required|integer|min:3|max:50',
            'cellSize'  => 'required|integer|min:40|max:120',
            'cells'     => 'nullable|array',
        ]);

        $event->update([
            'layout_config' => [
                'cols'     => (int) $request->cols,
                'rows'     => (int) $request->rows,
                'cellSize' => (int) $request->cellSize,
                'cells'    => $request->cells ?? [],
            ],
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('admin.event.layout', $event)
            ->with('success', 'Layout denah berhasil disimpan.');
    }

    public function layoutReset(Event $event)
    {
        $event->update(['layout_config' => null]);

        return redirect()->route('admin.stand')
            ->with('success', 'Layout denah direset ke default.');
    }

    public function layoutData(Event $event)
    {
        $event->load(['stands.sewaStands.user']);
        $placedIds = [];
        $cells = $event->layoutCells();

        foreach ($cells as $key => $cell) {
            if ($cell['type'] === 'stand') {
                $placedIds[] = $cell['stand_id'];
            }
        }

        $unplacedStands = $event->stands->whereNotIn('id', $placedIds)->values();

        return response()->json([
            'layout_config'  => $event->layout_config,
            'unplaced_stands' => $unplacedStands->map(fn($s) => [
                'id'     => $s->id,
                'nomor'  => $s->nomor,
                'status' => $s->status,
            ]),
        ]);
    }
}
