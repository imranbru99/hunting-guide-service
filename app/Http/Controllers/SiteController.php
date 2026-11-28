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

        return back()->with('success', 'Thanks! Ridgecall will follow up within one business day.');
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
            'elk-guided-hunt' => [
                'title' => 'Elk Guided Hunt',
                'summary' => 'Multi-day guided elk hunts with scouting notes and pack-out support.',
                'body' => 'Ridgecall pairs clients with unit-experienced guides, sets realistic hike profiles, and documents daily plans so weather and access changes stay manageable.',
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80',
            ],
            'mule-deer-hunt' => [
                'title' => 'Mule Deer Hunt',
                'summary' => 'Glass-and-stalk mule deer packages for western Montana terrain.',
                'body' => 'We plan glassing points, wind windows, and extraction routes before opening day so stalk decisions are not improvised at noon.',
                'image' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1600&q=80',
            ],
            'upland-bird-day' => [
                'title' => 'Upland Bird Day',
                'summary' => 'Guided upland bird days with dog-friendly routes and field lunch options.',
                'body' => 'Shorter trips for guests who want Montana bird hunting without a full wilderness camp commitment.',
                'image' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1600&q=80',
            ],
            'drop-camp' => [
                'title' => 'Drop Camp',
                'summary' => 'Remote drop camps with mapped access, gear manifests, and radio check schedules.',
                'body' => 'Drop camps include supply manifests and pickup windows tracked in the ERP so nothing critical is left on the truck.',
                'image' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1600&q=80',
            ],
            'scout-package' => [
                'title' => 'Pre-Season Scout',
                'summary' => 'Guided scouting days to verify access, feed, and glassing before your hunt week.',
                'body' => 'Scouting packages reduce opening-week surprises — we mark viable routes and note private land edges carefully.',
                'image' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=1600&q=80',
            ],
            'lodge-logistics' => [
                'title' => 'Lodge Logistics',
                'summary' => 'Bunk nights, meals, and shuttle coordination for guided parties.',
                'body' => 'Lodge packages keep meals, bunks, and shuttle times on one schedule so guides start field days on time.',
                'image' => 'https://images.unsplash.com/photo-1510798831973-493206d7f864?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
