<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Announcement::query()->latestFirst();

        if ($search = $request->string('q')->toString()) {
            $query->where('text', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('active', $request->string('status')->toString() === 'active');
        }

        return view('admin.announcements.index', [
            'announcements' => $query->paginate(10)->withQueryString(),
            'search' => $request->string('q')->toString(),
            'status' => $request->string('status')->toString(),
        ]);
    }

    public function toggle(Announcement $announcement): RedirectResponse
    {
        $announcement->update(['active' => ! $announcement->active]);

        return back()->with('status', $announcement->active ? 'Announcement activated.' : 'Announcement hidden.');
    }

    public function create(): View
    {
        return view('admin.announcements.create', [
            'announcement' => new Announcement(['active' => true, 'date' => now()]),
        ]);
    }

    public function store(AnnouncementRequest $request): RedirectResponse
    {
        Announcement::create($this->attributes($request));

        return redirect()->route('admin.announcements.index')->with('status', 'Announcement created.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', ['announcement' => $announcement]);
    }

    public function update(AnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $announcement->update($this->attributes($request));

        return redirect()->route('admin.announcements.index')->with('status', 'Announcement updated.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()->route('admin.announcements.index')->with('status', 'Announcement deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(AnnouncementRequest $request): array
    {
        $data = $request->safe()->only(['date', 'text']);
        $data['active'] = $request->boolean('active');

        return $data;
    }
}
