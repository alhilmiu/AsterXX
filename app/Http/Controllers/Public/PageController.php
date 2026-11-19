<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Portfolio;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Models\Post;
use App\Models\Banner;
use App\Models\Lead;
use App\Enums\LeadSource;
use App\Enums\LeadStatus;
use App\Enums\NumberDocumentType;
use App\Services\NumberingService;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $services = Service::published()->orderBy('sort_order')->take(6)->get();
        $portfolios = Portfolio::published()->latest('published_at')->take(6)->get();
        $testimonials = Testimonial::published()->orderBy('sort_order')->take(6)->get();
        $faqs = Faq::published()->orderBy('sort_order')->take(8)->get();

        return view('public.home', compact('services', 'portfolios', 'testimonials', 'faqs'));
    }

    public function services()
    {
        $services = Service::with(['imageMedia', 'packages' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->published()
            ->orderBy('sort_order')
            ->get();
        return view('public.services.index', compact('services'));
    }

    public function serviceDetail($slug)
    {
        $service = Service::with(['imageMedia', 'packages' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->where('slug', $slug)
            ->published()
            ->firstOrFail();
        $relatedPortfolios = Portfolio::with('coverMedia')->where('category', $service->slug)->published()->take(3)->get();
        return view('public.services.show', compact('service', 'relatedPortfolios'));
    }

    public function pricing()
    {
        $services = Service::with(['packages' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->published()
            ->orderBy('sort_order')
            ->get();
        return view('public.pricing', compact('services'));
    }

    public function portfolio()
    {
        $portfolios = Portfolio::with('coverMedia')->published()->latest('published_at')->paginate(9);
        return view('public.portfolio.index', compact('portfolios'));
    }

    public function portfolioDetail($slug)
    {
        $portfolio = Portfolio::with(['coverMedia', 'portfolioImages.media'])->where('slug', $slug)->published()->firstOrFail();
        return view('public.portfolio.show', compact('portfolio'));
    }

    public function about()
    {
        return view('public.about');
    }

    public function contact()
    {
        $services = Service::published()->orderBy('sort_order')->get();
        return view('public.contact', compact('services'));
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:150',
            'email'               => 'nullable|email|max:190',
            'phone'               => 'required|string|max:40',
            'company'             => 'nullable|string|max:190',
            'service_interest_id' => 'nullable|exists:services,id',
            'budget_range'        => 'nullable|string|max:100',
            'message'             => 'required|string',
        ]);

        $lead = Lead::create([
            'lead_number'         => NumberingService::generate(NumberDocumentType::Lead),
            'name'                => $validated['name'],
            'email'               => $validated['email'] ?? null,
            'phone'               => $validated['phone'],
            'company_name'        => $validated['company'] ?? null,
            'service_interest_id' => $validated['service_interest_id'] ?? null,
            'budget_label'        => $validated['budget_range'] ?? null,
            'message'             => $validated['message'],
            'source'              => LeadSource::Website,
            'status'              => LeadStatus::New,
        ]);

        ActivityLogger::log('lead.public_submission', "Pesan konsultasi baru diterima dari {$lead->name} via website", $lead);

        return back()->with('success', 'Terima kasih atas pesan Anda! Tim AsterX Solution akan segera menghubungi Anda.');
    }

    public function blog()
    {
        $posts = Post::with(['category', 'author', 'featuredMedia'])->published()->latest('published_at')->paginate(9);
        return view('public.blog.index', compact('posts'));
    }

    public function blogDetail($slug)
    {
        $post = Post::with(['category', 'author', 'featuredMedia', 'tags'])->where('slug', $slug)->published()->firstOrFail();
        $relatedPosts = Post::with(['category', 'featuredMedia'])->where('category_id', $post->category_id)->where('id', '!=', $post->id)->published()->take(3)->get();
        return view('public.blog.show', compact('post', 'relatedPosts'));
    }

    public function privacyPolicy()
    {
        return view('public.privacy-policy');
    }

    public function terms()
    {
        return view('public.terms');
    }

    public function sitemap()
    {
        $services = Service::published()->get();
        $portfolios = Portfolio::published()->get();
        $posts = Post::published()->get();

        $urls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('services.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('pricing'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('portfolio.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('blog.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('about'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('contact'), 'priority' => '0.8', 'changefreq' => 'monthly'],
        ];

        foreach ($services as $srv) {
            $urls[] = ['loc' => route('services.show', $srv->slug), 'priority' => '0.8', 'changefreq' => 'weekly'];
        }
        foreach ($portfolios as $port) {
            $urls[] = ['loc' => route('portfolio.show', $port->slug), 'priority' => '0.7', 'changefreq' => 'monthly'];
        }
        foreach ($posts as $post) {
            $urls[] = ['loc' => route('blog.show', $post->slug), 'priority' => '0.7', 'changefreq' => 'monthly'];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($u['loc'], ENT_XML1) . "</loc>\n";
            $xml .= "    <changefreq>{$u['changefreq']}</changefreq>\n";
            $xml .= "    <priority>{$u['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= "</urlset>";

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
