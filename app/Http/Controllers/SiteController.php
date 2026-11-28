<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Nestloan will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'travel-stroller-rental' => [
                'title' => 'Travel Stroller Rental',
                'summary' => 'Lightweight strollers with delivery and pickup windows.',
                'body' => 'Nestloan stages sanitized travel strollers with size notes so hotel lobbies and porches get the right unit.',
                'image' => 'https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&w=1600&q=80',
            ],
            'pack-n-play-crib' => [
                'title' => 'Pack-n-Play / Crib',
                'summary' => 'Sleep gear for hotel nights and guest rooms.',
                'body' => 'Cribs and pack-n-plays include sheet kits and sanitation logs tied to the rental job.',
                'image' => 'https://images.unsplash.com/photo-1555252333-9f8e92e65df9?auto=format&fit=crop&w=1600&q=80',
            ],
            'high-chair-kit' => [
                'title' => 'High Chair Kit',
                'summary' => 'Mealtime seats with wipeable trays for short stays.',
                'body' => 'High chair kits pull from inventory with damage checklists at pickup.',
                'image' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=1600&q=80',
            ],
            'pump-loaner-kit' => [
                'title' => 'Pump Loaner Kit',
                'summary' => 'Short-term pump kits with parts inventory tracking.',
                'body' => 'Pump kits document part sets so returns match what left the warehouse.',
                'image' => 'https://images.unsplash.com/photo-1584433144859-1fc3ab64a957?auto=format&fit=crop&w=1600&q=80',
            ],
            'hotel-delivery-package' => [
                'title' => 'Hotel Delivery Package',
                'summary' => 'Lobby drop-offs timed for check-in windows.',
                'body' => 'Hotel packages sync room notes and concierge contacts on the job record.',
                'image' => 'https://images.unsplash.com/photo-1519689373023-dd07c7988603?auto=format&fit=crop&w=1600&q=80',
            ],
            'week-bundle' => [
                'title' => 'Week Bundle',
                'summary' => 'Stroller + sleep + meal seat packages for longer visits.',
                'body' => 'Bundles price deposits and late fees clearly before delivery day.',
                'image' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
