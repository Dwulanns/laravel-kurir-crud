<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourierRequest;
use App\Http\Requests\UpdateCourierRequest;
use App\Http\Resources\CourierResource;
use App\Models\Courier;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class CourierController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        $couriers = Courier::query()
            ->search($request->query('search'))
            ->filterByLevels($request->query('level'))
            ->sortByOption($request->query('sort'), $request->query('direction'))
            ->paginate($perPage)
            ->withQueryString();

        return CourierResource::collection($couriers);
    }

    public function store(StoreCourierRequest $request): CourierResource
    {
        $courier = Courier::create($request->validated())->refresh();

        return new CourierResource($courier);
    }

    public function show(Courier $courier): CourierResource
    {
        return new CourierResource($courier);
    }

    public function update(UpdateCourierRequest $request, Courier $courier): CourierResource
    {
        $courier->update($request->validated());

        return new CourierResource($courier->refresh());
    }

    public function destroy(Courier $courier): Response
    {
        $courier->delete();

        return response()->noContent();
    }
}
