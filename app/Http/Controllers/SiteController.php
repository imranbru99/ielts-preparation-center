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

        return back()->with('success', 'Thanks! Bandspan will follow up within one business day.');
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
            'ielts-prep-admissions' => [
                'title' => 'IELTS Prep Admissions',
                'summary' => 'IELTS Prep Admissions intake with ERP tracking.',
                'body' => 'Bandspan ielts prep admissions desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1600&q=80',
            ],
            'band-score-track-programs' => [
                'title' => 'Band Score Track Programs',
                'summary' => 'Band Score Track Programs intake with ERP tracking.',
                'body' => 'Bandspan band score track programs desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1606326608606-aa0b62935f2b?auto=format&fit=crop&w=1600&q=80',
            ],
            'speaking-mock-test-labs' => [
                'title' => 'Speaking Mock Test Labs',
                'summary' => 'Speaking Mock Test Labs intake with ERP tracking.',
                'body' => 'Bandspan speaking mock test labs desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-14565130808-6b8e2ab76c76?auto=format&fit=crop&w=1600&q=80',
            ],
            'writing-feedback-desk' => [
                'title' => 'Writing Feedback Desk',
                'summary' => 'Writing Feedback Desk intake with ERP tracking.',
                'body' => 'Bandspan writing feedback desk desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1488190211105-8b0e65b80b4e?auto=format&fit=crop&w=1600&q=80',
            ],
            'student-desk-registrar' => [
                'title' => 'Student Desk & Registrar',
                'summary' => 'Student Desk & Registrar intake with ERP tracking.',
                'body' => 'Bandspan student desk & registrar desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80',
            ],
            'continuing-ielts-prep' => [
                'title' => 'Continuing IELTS Prep',
                'summary' => 'Continuing IELTS Prep intake with ERP tracking.',
                'body' => 'Bandspan continuing ielts prep desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1523580821562-f42f705e392e?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
