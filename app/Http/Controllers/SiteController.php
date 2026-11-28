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

        return back()->with('success', 'Thanks! Clearnest will follow up within one business day.');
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
            'whole-home-declutter' => [
                'title' => 'Whole-Home Declutter',
                'summary' => 'Room-by-room keep/donate sessions.',
                'body' => 'Whole-home jobs sequence zones so decisions stay paced and documented.',
                'image' => 'https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1600&q=80',
            ],
            'closet-systems' => [
                'title' => 'Closet Systems',
                'summary' => 'Edit, categorize, and productize hanging space.',
                'body' => 'Closet sessions deplete bin/hanger kits and leave a labeled map.',
                'image' => 'https://images.unsplash.com/photo-1595428774223-ef52624120d2?auto=format&fit=crop&w=1600&q=80',
            ],
            'kitchen-pantry-reset' => [
                'title' => 'Kitchen / Pantry Reset',
                'summary' => 'Zones for cooking flow and expiry control.',
                'body' => 'Pantry resets add clear bins and a restock note for the household.',
                'image' => 'https://images.unsplash.com/photo-1615876235089-da98cd959c29?auto=format&fit=crop&w=1600&q=80',
            ],
            'home-office-systems' => [
                'title' => 'Home Office Systems',
                'summary' => 'Paper, cable, and deep-work zones.',
                'body' => 'Office jobs clear visual noise so desks stay usable on busy weeks.',
                'image' => 'https://images.unsplash.com/photo-1631889993959-41b4e9c6e3c5?auto=format&fit=crop&w=1600&q=80',
            ],
            'garage-sort-down' => [
                'title' => 'Garage Sort-Down',
                'summary' => 'Tools, seasonal, and discard lanes.',
                'body' => 'Garage sessions stage donation piles and safe discard lists.',
                'image' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1600&q=80',
            ],
            'donation-logistics' => [
                'title' => 'Donation Logistics',
                'summary' => 'Bagged pickups and receipt tracking.',
                'body' => 'Donation jobs schedule haulers and attach receipts to the household file.',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
