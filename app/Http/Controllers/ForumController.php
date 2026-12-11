<?php

namespace App\Http\Controllers;

use App\Models\DiscussionForum;
use App\Models\ForumReply;
use Illuminate\Http\Request;

class ForumController extends Controller
{
    public const CATEGORIES = [
        'General', 'SEO', 'Content', 'Social Media',
        'Email Marketing', 'Analytics', 'Community',
    ];

    public function index(Request $request)
    {
        // Multiple filter: ?cats[]=SEO&cats[]=Content
        $activeCats = $request->validate([
            'cats' => 'sometimes|array',
            'cats.*' => 'string|in:' . implode(',', self::CATEGORIES),
        ])['cats'] ?? [];
        // Jika tidak ada filter → tampilkan semua
        $query = DiscussionForum::with(['author', 'replies.user'])
            ->orderByDesc('created_at');

        if (!empty($activeCats)) {
            $query->whereIn('category', $activeCats);
        }

        $forums     = $query->paginate(15)->withQueryString();
        $categories = self::CATEGORIES;

        return view('forum.index', compact('forums', 'categories', 'activeCats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'content'  => 'required|string',
            'category' => 'nullable|string|max:50',
        ]);

        DiscussionForum::create([
            'title'     => $request->title,
            'content'   => $request->content,
            'author_id' => auth()->id(),
            'category'  => $request->category ?? 'General',
        ]);

        return redirect()->route('forum')->with('success', 'Topik berhasil dibuat!');
    }

    public function reply(Request $request, DiscussionForum $forum)
    {
        $request->validate(['content' => 'required|string|max:2000']);

        ForumReply::create([
            'forum_id'        => $forum->id,
            'user_id'         => auth()->id(),
            'content'         => $request->content,
            'is_mentor_reply' => auth()->user()->role === 'mentor',
        ]);

        return redirect()->route('forum')->with('success', 'Balasan terkirim!');
    }
}
