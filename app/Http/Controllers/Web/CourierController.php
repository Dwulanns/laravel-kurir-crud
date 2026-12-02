<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourierRequest;
use App\Http\Requests\UpdateCourierRequest;
use App\Models\Courier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourierController extends Controller
{
    public function index(Request $request): View
    {
        $perPage = min(max($request->integer('per_page', 15), 1), 100);
        $rawLevel = $request->query('level');
        $selectedLevels = Courier::parseLevels($rawLevel);

        $couriers = Courier::query()
            ->search($request->query('search'))
            ->filterByLevels($rawLevel)
            ->sortByOption($request->query('sort'), $request->query('direction'))
            ->paginate($perPage)
            ->withQueryString();

        return view('couriers.index', [
            'couriers' => $couriers,
            'selectedLevels' => $selectedLevels,
            'search' => (string) $request->query('search', ''),
            'sort' => (string) $request->query('sort', 'name'),
            'direction' => (string) $request->query('direction', ''),
        ]);
    }

    public function create(): View
    {
        return view('couriers.create', [
            'courier' => new Courier(['level' => 1, 'status' => 'active']),
        ]);
    }

    public function store(StoreCourierRequest $request): RedirectResponse
    {
        Courier::create($request->validated());

        return redirect()
            ->route('couriers.index')
            ->with('status', 'Courier created successfully.');
    }

    public function show(Courier $courier): View
    {
        return view('couriers.show', compact('courier'));
    }

    public function edit(Courier $courier): View
    {
        return view('couriers.edit', compact('courier'));
    }

    public function update(UpdateCourierRequest $request, Courier $courier): RedirectResponse
    {
        $courier->update($request->validated());

        return redirect()
            ->route('couriers.show', $courier)
            ->with('status', 'Courier updated successfully.');
    }

    public function destroy(Courier $courier): RedirectResponse
    {
        $courier->delete();

        return redirect()
            ->route('couriers.index')
            ->with('status', 'Courier deleted successfully.');
    }
}
