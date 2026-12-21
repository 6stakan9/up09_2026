<?php

namespace App\Http\Controllers;

use App\Models\Appeal;
use App\Models\Category;
use App\Models\Service;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function services(Request $request)
    {
        return $this->listServices($request);
    }

    public function search(Request $request)
    {
        return $this->listServices($request, true);
    }

    protected function listServices(Request $request, bool $fromSearch = false)
    {
        $query = Service::with(['executor', 'category', 'subcategory'])
            ->whereHas('executor', fn($q) => $q->where('moderation_status', 'approved'));

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('subcategory_id')) {
            $query->where('subcategory_id', $request->subcategory_id);
        }
        if ($request->filled('min_price')) {
            $query->where('min_price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('min_price', '<=', $request->max_price);
        }
        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }
        if ($request->filled('city')) {
            $query->whereHas('executor', fn($q) => $q->where('city', 'like', '%' . $request->city . '%'));
        }
        if ($request->filled('keywords')) {
            $query->where('description', 'like', '%' . $request->keywords . '%');
        }

        $services = $query->latest()->paginate(9)->withQueryString();

        // Количество исполнителей для каждой услуги
        $services->getCollection()->transform(function ($service) {
            $service->executors_count = Service::where('name', $service->name)
                ->whereHas('executor', fn($q) => $q->where('moderation_status', 'approved'))
                ->distinct('executor_id')
                ->count('executor_id');
            return $service;
        });

        $categories = Category::orderBy('name')->get();
        $subcategories = $request->filled('category_id')
            ? Subcategory::where('category_id', $request->category_id)->orderBy('name')->get()
            : Subcategory::orderBy('name')->get();

        return view('services.index', compact('services', 'categories', 'subcategories', 'fromSearch'));
    }

    public function serviceShow(Service $service)
    {
        $service->load(['executor', 'category', 'subcategory']);

        $executors = User::where('role', 'executor')
            ->where('moderation_status', 'approved')
            ->whereHas('services', fn($q) => $q->where('name', $service->name))
            ->get();

        return view('services.show', compact('service', 'executors'));
    }

    public function executors(Request $request)
    {
        $query = User::where('role', 'executor')
            ->where('moderation_status', 'approved')
            ->with(['services', 'primaryCategory']);

        if ($request->filled('category_id')) {
            $catId = $request->category_id;
            $query->where(function ($q) use ($catId) {
                $q->where('primary_category_id', $catId)
                    ->orWhereHas('services', fn($s) => $s->where('category_id', $catId));
            });
        }

        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->filled('min_rating')) {
            $query->whereHas('reviewsReceived', function ($q) use ($request) {
                $q->where('is_hidden', false)
                    ->groupBy('executor_id')
                    ->havingRaw('AVG(rating) >= ?', [$request->min_rating]);
            });
        }

        $executors = $query->get();

        if ($request->filled('min_price')) {
            $executors = $executors->filter(function ($u) use ($request) {
                $prices = $u->services->pluck('min_price')->filter();
                return $prices->isNotEmpty() && $prices->min() >= $request->min_price;
            });
        }
        if ($request->filled('max_price')) {
            $executors = $executors->filter(function ($u) use ($request) {
                $prices = $u->services->pluck('min_price')->filter();
                return $prices->isNotEmpty() && $prices->min() <= $request->max_price;
            });
        }

        $executors = $executors->sortByDesc(fn($u) => $u->averageRating())->values();

        return view('executors.index', [
            'executors' => $executors,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function executorShow(User $executor)
    {
        abort_if($executor->role !== 'executor', 404);

        $executor->load([
            'services.category',
            'services.subcategory',
            'portfolio',
            'reviewsReceived.customer',
            'primaryCategory',
        ]);

        return view('executors.show', compact('executor'));
    }

    public function how()
    {
        return view('how');
    }

    public function contacts()
    {
        return view('contacts');
    }

    public function contactsStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        $admin = User::where('role', 'admin')->first();

        Appeal::create([
            'user_id' => auth()->id() ?? $admin->id,
            'subject' => $data['subject'],
            'message' => "От: {$data['name']} ({$data['email']})\n\n{$data['message']}",
            'status' => 'open',
        ]);

        return back()->with('success', 'Сообщение отправлено. Мы свяжемся с вами.');
    }
}
