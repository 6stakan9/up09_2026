<?php

namespace App\Http\Controllers\Executor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExecutorServiceController extends Controller
{
    public function index()
    {
        $services = Service::where('executor_id', auth()->id())
            ->with(['category', 'subcategory'])
            ->latest()
            ->get();

        return view('executor.services.index', compact('services'));
    }

    public function create()
    {
        return view('executor.services.create', [
            'categories' => Category::orderBy('name')->get(),
            'subcategories' => Subcategory::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'subcategory_id' => ['required', 'exists:subcategories,id'],
            'description' => ['required', 'string'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:50'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('services', 'public');
        }

        $data['executor_id'] = auth()->id();

        Service::create($data);

        return redirect()->route('executor.services.index')->with('success', 'Услуга добавлена');
    }

    public function edit(Service $service)
    {
        abort_unless($service->executor_id === auth()->id(), 403);

        return view('executor.services.edit', [
            'service' => $service,
            'categories' => Category::orderBy('name')->get(),
            'subcategories' => Subcategory::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Service $service)
    {
        abort_unless($service->executor_id === auth()->id(), 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'subcategory_id' => ['required', 'exists:subcategories,id'],
            'description' => ['required', 'string'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:50'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('image')) {
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }
            $data['image'] = $request->file('image')->store('services', 'public');
        }

        $service->update($data);

        return redirect()->route('executor.services.index')->with('success', 'Услуга обновлена');
    }

    public function destroy(Service $service)
    {
        abort_unless($service->executor_id === auth()->id(), 403);

        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }

        $service->delete();

        return redirect()->route('executor.services.index')->with('success', 'Услуга удалена');
    }
}
