<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        $faqItems = Faq::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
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
}