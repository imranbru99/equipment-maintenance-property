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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Equipment Maintenance Property',
                'category' => 'Real estate',
                'blurb' => 'Property code, Address, Price or rent, Quantity, Balance, Condition',
                'body' => 'Ridgetable records Equipment Maintenance Property for Equipment Maintenance Property in Nairobi.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Equipment Maintenance Property',
                'category' => 'Real estate',
                'blurb' => 'Account, Contact, Credit ok, Account note, Owner, Window start',
                'body' => 'Ridgetable records Accounts · Equipment Maintenance Property for Equipment Maintenance Property in Nairobi.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Ridgetable',
                'category' => 'Real estate',
                'blurb' => 'Currency, Late fee, Money note, Tax, Chase on, Receipt sent',
                'body' => 'Ridgetable records Money · Ridgetable for Equipment Maintenance Property in Nairobi.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Nairobi',
                'category' => 'Real estate',
                'blurb' => 'Station, Skill, Review, Overtime ok, Badge, Active',
                'body' => 'Ridgetable records Crew · Nairobi for Equipment Maintenance Property in Nairobi.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Equipment Maintenance Property',
                'category' => 'Real estate',
                'blurb' => 'Supplier, Item, Supplier SKU, Pack quantity, Minimum order, Ships from',
                'body' => 'Ridgetable records Suppliers · Equipment Maintenance Property for Equipment Maintenance Property in Nairobi.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Ridgetable',
                'category' => 'Real estate',
                'blurb' => 'Entry, Happened, Time, Closed, Severity, Visible to the team',
                'body' => 'Ridgetable records Diary · Ridgetable for Equipment Maintenance Property in Nairobi.',
                'image' => '',
            ],
        ];
    }
}
