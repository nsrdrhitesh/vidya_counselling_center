<?php
namespace App\Http\Controllers;
use App\Models\{Post,Category,Tag,Service,SocialInitiative};
use App\Services\{ArticleContent,ArticleSchema};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Gate};
class BlogController extends Controller {
    public function index(Request $r,?string $kind=null,?string $slug=null) {
        $q=Post::eligible()->with(['author','category','media']); $taxonomy=null;
        if($kind) { $model=$kind==='category'?Category::class:Tag::class; $taxonomy=$model::where('slug',$slug)->firstOrFail(); if($kind==='category') $q->where('category_id',$taxonomy->id); else $q->whereHas('tags',fn($q)=>$q->where('tags.id',$taxonomy->id)); }
        if($r->filled('q')) { $s='%'.mb_substr($r->q,0,100).'%';$q->where(fn($q)=>$q->where('title','like',$s)->orWhere('excerpt','like',$s)); }
        $posts=$q->orderByDesc('published_at')->paginate(9)->withQueryString();
        $categories = Category::whereIn('id', Post::eligible()->select('category_id'))->orderBy('name')->get(['id','name','slug']);
        return response()->view('blog.index',compact('posts','taxonomy','kind','categories'))->header('Cache-Control','no-cache');
    }
    public function show(string $slug) {
        $post=Post::eligible()->with(['author','category','tags','media'])->where('slug',$slug)->first();
        if(!$post) { $old=DB::table('post_slugs')->where('slug',$slug)->first(); if($old && ($p=Post::eligible()->find($old->post_id))) return redirect($p->public_url,301); abort(404); }
        return $this->article($post,false);
    }
    public function preview(Post $blog) { Gate::authorize('view',$blog); return $this->article($blog->load(['author','category','tags','media']),true); }
    private function article(Post $post,bool $preview) {
        $related=Post::eligible()->where('id','!=',$post->id)->where(fn($q)=>$q->where('category_id',$post->category_id)->orWhereHas('tags',fn($q)=>$q->whereIn('tags.id',$post->tags->pluck('id'))))->with(['media','author'])->limit(3)->get();
        $comments = $post->comments_enabled
            ? $post->comments()->where('status', 'approved')->latest()->paginate(20, ['id', 'post_id', 'name', 'body', 'created_at'])
            : null;
        $toc=app(ArticleContent::class)->toc($post->body_html??'');
        $schema=$preview?null:app(ArticleSchema::class)->encoded($post);
        $services = Service::eligible()->orderBy('display_order')->get(['id', 'name', 'slug']);
        $categoryTopic = explode('-', $post->category?->slug ?? '')[0];
        $relatedServices = $services->filter(fn (Service $service) => in_array($categoryTopic, explode('-', $service->slug), true));
        $response=response()->view('blog.show',compact('post','preview','related','comments','toc','schema','services','relatedServices'))->header('Cache-Control','private, no-store')->header('Content-Security-Policy',"default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' https: data:; object-src 'none'; frame-src 'none'; base-uri 'self'; form-action 'self'");
        if($preview) $response->header('X-Robots-Tag','noindex, nofollow, noarchive'); return $response;
    }
    public function sitemap()
    {
        $posts = Post::eligible()->where('noindex', false)->orderBy('id')->cursor()->filter(fn ($post) => $post->canonical === $post->public_url);
        $initiatives = SocialInitiative::published()->whereNotNull('detailed_content')->with('media')->orderBy('id')
            ->get()->filter(fn (SocialInitiative $item) => $item->hasDetails() && $item->isShowcaseReady());

        return response()->view('blog.sitemap', compact('posts', 'initiatives'))
            ->header('Content-Type', 'application/xml; charset=UTF-8')->header('Cache-Control', 'no-cache');
    }
}
