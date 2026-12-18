<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\BlogPost;
use Illuminate\Support\Facades\Schema;

class LandingPageController extends Controller
{
    /**
     * Resolve an author display name from raw DB string into a verified E-E-A-T author profile.
     */
    public static function resolveAuthor(?string $rawAuthor): array
    {
        $people = (array) config('authors.people', []);
        $defaultName = (string) config('authors.default', 'Trần Kế Khang');
        $trimmed = trim((string) $rawAuthor);
        $lower = mb_strtolower($trimmed);

        if (
            $trimmed !== ''
            && isset($people[$trimmed])
            && ! in_array($lower, ['admin', 'unlocktool.us', 'unlocktool.us team', 'đội ngũ unlocktool.us'], true)
        ) {
            return $people[$trimmed];
        }

        foreach ($people as $person) {
            if (mb_strtolower((string) ($person['name'] ?? '')) === $lower || ($person['slug'] ?? '') === $lower) {
                return $person;
            }
        }

        return $people[$defaultName] ?? reset($people) ?: [
            'name' => 'Trần Kế Khang',
            'slug' => 'tran-ke-khang',
            'job_title' => 'Founder & Kỹ thuật viên GSM',
            'facebook' => 'https://www.facebook.com/trankekhang07082000/',
            'avatar' => '/images/authors/tran-ke-khang.webp',
            'short_bio' => 'Founder & Kỹ thuật viên GSM tại UnlockTool.us.',
        ];
    }

    /**
     * E-E-A-T Brand, Team & Service Guarantee Page: /gioi-thieu.
     */
    public function about()
    {
        $authors = array_values((array) config('authors.people', []));
        $availableCount = 0;

        try {
            if (Schema::hasTable('accounts')) {
                $availableCount = Account::available()->count();
            }
        } catch (\Throwable) {
            // Graceful fallback during schema-less tests
        }

        return view('pages.about', compact('authors', 'availableCount'));
    }

    /**
     * E-E-A-T Author Profile Page: /tac-gia/{slug}.
     */
    public function author(string $slug)
    {
        $people = (array) config('authors.people', []);
        $author = null;

        foreach ($people as $person) {
            if (($person['slug'] ?? '') === $slug) {
                $author = $person;
                break;
            }
        }

        if (! $author) {
            abort(404);
        }

        $posts = null;
        try {
            if (Schema::hasTable('blog_posts')) {
                $isDefaultAuthor = ($author['name'] ?? '') === config('authors.default', 'Trần Kế Khang');
                $query = BlogPost::published()->indexable()->orderByDesc('created_at');

                if ($isDefaultAuthor) {
                    $query->where(function ($q) use ($author) {
                        $q->where('author', $author['name'])
                            ->orWhereNull('author')
                            ->orWhereIn('author', ['', 'Admin', 'admin', 'UnlockTool.us Team', 'Đội ngũ UnlockTool.us', 'UnlockTool.us']);
                    });
                } else {
                    $query->where('author', $author['name']);
                }

                $posts = $query->paginate(12);
            }
        } catch (\Throwable) {
            $posts = null;
        }

        $otherAuthors = array_values(array_filter(
            $people,
            fn (array $p): bool => ($p['slug'] ?? '') !== $slug
        ));

        return view('pages.author', compact('author', 'posts', 'otherAuthors'));
    }
}
