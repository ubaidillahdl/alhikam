<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\View\View;
use Illuminate\Http\Response;

class FaqController extends Controller
{
    public function index(): View
    {
        $faqItems = Faq::query()
            ->where('is_published', true)
            ->orderByDesc('views_count')
            ->latest()
            ->get(['id', 'question', 'answer'])
            ->map(fn(Faq $faq) => [
                'id' => $faq->id,
                'question' => $faq->question,
                'answer' => trim((string) preg_replace('/\s+/', ' ', strip_tags((string) $faq->answer))),
            ])
            ->values();

        return view('faq.index', [
            'faqItems' => $faqItems,
        ]);
    }

    public function trackView(Faq $faq): Response
    {
        abort_unless($faq->is_published, 404);

        $faq->increment('views_count');

        return response()->noContent(); // HTTP 204
    }
}