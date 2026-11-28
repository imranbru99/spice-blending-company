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

        return back()->with('success', 'Thanks! Piperforge will follow up within one business day.');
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
            'custom-rub' => [
                'title' => 'Custom Rub Development',
                'summary' => 'Recipe development with grind specs and heat targets.',
                'body' => 'Piperforge iterates until the lock is signed, then stores mesh size against spice lot IDs.',
                'image' => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-seasoning' => [
                'title' => 'Wholesale Seasoning',
                'summary' => 'Case packs of house and client blends for kitchens and retailers.',
                'body' => 'Reorders pull the locked grind so flavor drift is caught at the mill.',
                'image' => 'https://images.unsplash.com/photo-1506368249639-73a05d4d88b0?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-label-jar' => [
                'title' => 'Private-Label Jars',
                'summary' => 'Branded jars with artwork, net weight, and allergen panels.',
                'body' => 'Label proofs and pack counts live on the same job as the rub lock.',
                'image' => 'https://images.unsplash.com/photo-1532336414038-cf19250c5757?auto=format&fit=crop&w=1600&q=80',
            ],
            'restaurant-house' => [
                'title' => 'Restaurant House Blends',
                'summary' => 'Exclusive blends for chef programs with reorder cadence.',
                'body' => 'Usage forecasts from kitchens drive grind slots.',
                'image' => 'https://images.unsplash.com/photo-1606914501449-5a96b6afe5b0?auto=format&fit=crop&w=1600&q=80',
            ],
            'grind-to-order' => [
                'title' => 'Grind-to-Order',
                'summary' => 'Fresh grind windows for whole-spice clients.',
                'body' => 'Jobs schedule against mill capacity so mesh stays consistent.',
                'image' => 'https://images.unsplash.com/photo-1596040033229-a0fce0db897c?auto=format&fit=crop&w=1600&q=80',
            ],
            'chef-tasting-lab' => [
                'title' => 'Chef Tasting Lab',
                'summary' => 'Guided tastings for new menus and heat profiles.',
                'body' => 'Labs produce tasting cards kitchens can reuse on the line.',
                'image' => 'https://images.unsplash.com/photo-1516714435131-44d6b64dc6a2?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
