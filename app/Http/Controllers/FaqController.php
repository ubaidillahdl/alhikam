<?php

namespace App\Http\Controllers;

use App\Models\FaqCategory;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        $categories = FaqCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with('publishedFaqs')
            ->get();

        $faqItems = $categories
            ->flatMap(fn($category) => $category->publishedFaqs->map(fn($faq) => [
                'id' => $faq->id,
                'category_id' => $category->id,
                'category_name' => $category->name,
                'question' => $faq->question,
                'answer' => trim((string) preg_replace('/\s+/', ' ', strip_tags((string) $faq->answer))),
            ]))
            ->values();

        return view('faq.index', [
            'categories' => $categories,
            'faqItems' => $faqItems,
        ]);
    }
}