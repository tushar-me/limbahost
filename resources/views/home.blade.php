@extends('layouts.main')

@section('title', 'LimbaHost - Build Your Website Without Sweating')

@section('content')

{{-- ===== HERO SECTION ===== --}}
<section class="bg-linear-to-br from-blue-600 to-blue-800 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <span class="inline-block bg-blue-500 text-white text-xs font-semibold px-3 py-1 rounded-full mb-4">35% OFF on selected Hosting — Up to 9 years!</span>
                <h1 class="text-4xl md:text-5xl font-extrabold leading-tight mb-4">
                    Build, expand your website<br>
                    <span class="text-yellow-300">without sweating</span>
                </h1>
                <p class="text-blue-100 text-lg mb-8">
                    Enjoy reliable speed and security for your website on a powerful hosting platform recommended by many professionals and trusted by 5,000+ users.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#hosting" class="bg-white text-blue-700 font-semibold px-6 py-3 rounded-lg hover:bg-blue-50 transition">
                        Get Started
                    </a>
                    <a href="#" class="border border-white text-white font-semibold px-6 py-3 rounded-lg hover:bg-white hover:text-blue-700 transition">
                        Live Chat
                    </a>
                </div>
            </div>
            <div class="hidden md:flex justify-center">
                <div class="bg-blue-500 bg-opacity-30 rounded-2xl p-10 flex items-center justify-center">
                    <svg class="w-48 h-48 text-blue-200 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M5 12h14M12 5l7 7-7 7"/>
                        <rect x="2" y="3" width="20" height="14" rx="2" stroke-width="1.5"/>
                        <path stroke-linecap="round" stroke-width="1.5" d="M8 21h8M12 17v4"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== DOMAIN SEARCH SECTION ===== --}}
<section id="domains" class="bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Find Your Perfect Domain</h2>
        <p class="text-gray-500 mb-6">Search for your domain name and check availability instantly.</p>
        <form class="flex flex-col sm:flex-row gap-3" onsubmit="return false;">
            <input
                type="text"
                placeholder="Enter your domain name..."
                class="flex-1 border border-gray-300 rounded-lg px-4 py-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
            <select class="border border-gray-300 rounded-lg px-4 py-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                <option>.com</option>
                <option>.net</option>
                <option>.org</option>
                <option>.info</option>
                <option>.bd</option>
                <option>.io</option>
            </select>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition">
                Search
            </button>
        </form>
    </div>
</section>

{{-- ===== HOSTING PACKAGES SECTION (Dynamic) ===== --}}
<section id="hosting" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-3">Our Hosting Plans</h2>
            <p class="text-gray-500 max-w-xl mx-auto">Choose the plan that fits your needs. All plans include free SSL, 24/7 support, and a 30-day money-back guarantee.</p>
        </div>

        @forelse($categories as $category)
            <div class="mb-14">
                <div class="flex items-center gap-3 mb-6">
                    @if($category->icon)
                        <span class="text-2xl">{{ $category->icon }}</span>
                    @endif
                    <h3 class="text-xl font-bold text-gray-800">{{ $category->name }}</h3>
                    @if($category->description)
                        <span class="text-sm text-gray-500">— {{ $category->description }}</span>
                    @endif
                </div>

                @if($category->activePackages->count())
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        @foreach($category->activePackages as $package)
                            <div class="relative border rounded-xl p-6 hover:shadow-md transition {{ $package->is_featured ? 'border-blue-600 shadow-md ring-2 ring-blue-100' : 'border-gray-200' }}">
                                @if($package->badge_text)
                                    <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-full whitespace-nowrap">
                                        {{ $package->badge_text }}
                                    </span>
                                @endif

                                <h4 class="text-lg font-bold text-gray-800 mb-1">{{ $package->name }}</h4>
                                @if($package->description)
                                    <p class="text-sm text-gray-500 mb-3">{{ $package->description }}</p>
                                @endif

                                <div class="flex items-end gap-1 mb-4">
                                    <span class="text-3xl font-extrabold text-blue-600">৳{{ number_format($package->price) }}</span>
                                    <span class="text-sm text-gray-400 mb-1">/{{ $package->billing_cycle === 'yearly' ? 'yr' : 'mo' }}</span>
                                </div>

                                @if($package->features && count($package->features))
                                    <ul class="space-y-2 mb-6">
                                        @foreach($package->features as $feature)
                                            <li class="flex items-start gap-2 text-sm text-gray-600">
                                                <svg class="w-4 h-4 text-green-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                {{ $feature }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif

                                <a href="#" class="block text-center w-full {{ $package->is_featured ? 'bg-blue-600 hover:bg-blue-700 text-white' : 'border border-blue-600 text-blue-600 hover:bg-blue-50' }} font-semibold py-2 rounded-lg transition text-sm">
                                    Get Started
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-400 text-sm">No packages available in this category.</p>
                @endif
            </div>
        @empty
            <div class="text-center py-12">
                <p class="text-gray-500">No hosting packages available yet. <a href="{{ route('admin.login') }}" class="text-blue-600 hover:underline">Add some from the admin panel.</a></p>
            </div>
        @endforelse
    </div>
</section>

{{-- ===== FEATURES SECTION ===== --}}
<section id="features" class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-3">All Plans Included</h2>
            <p class="text-gray-500 max-w-xl mx-auto">Some of the reasons you'll enjoy hosting with us.</p>
        </div>
        <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-6">
            @php
                $features = [
                    ['icon' => '🔧', 'title' => 'Flexible Control',   'desc' => 'We give you the hosting tools to manage your website content from any device.'],
                    ['icon' => '📶', 'title' => 'Filtered Bandwidth', 'desc' => 'There are no restrictions on traffic your site can receive.'],
                    ['icon' => '⚡', 'title' => 'Improve Site Speed', 'desc' => 'By switching to our SSD hosting, you can get a 50% improvement in loading speed.'],
                    ['icon' => '🛠', 'title' => 'Premium Tools',      'desc' => 'Get the tools you need to develop better websites — Cloudflare, LetsEncrypt, Softaculous.'],
                    ['icon' => '🖥',  'title' => 'Dedicated Power',    'desc' => 'Every plan ensures adequate storage, CPU, and memory so you don\'t have to worry.'],
                    ['icon' => '🔒', 'title' => 'Maximum Security',   'desc' => 'We protect your website with enterprise-grade security tools.'],
                    ['icon' => '💬', 'title' => 'Always Customer First', 'desc' => 'The team-friendly client area management enables you to put your team in control.'],
                    ['icon' => '📈', 'title' => 'Improved Performance', 'desc' => 'Top performance for your business on our network infrastructure.'],
                ];
            @endphp
            @foreach($features as $feature)
                <div class="bg-white border border-gray-100 rounded-xl p-5 hover:shadow-sm transition">
                    <span class="text-3xl mb-3 block">{{ $feature['icon'] }}</span>
                    <h4 class="font-bold text-gray-800 mb-1">{{ $feature['title'] }}</h4>
                    <p class="text-sm text-gray-500">{{ $feature['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== SPEED / PERFORMANCE SECTION ===== --}}
<section class="bg-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Enjoy quick and efficient load times stand out <span class="text-blue-600">from the Pack</span></h2>
                <p class="text-gray-500 mb-4">
                    We're constantly working to make your website perform smoothly. All websites we host have static and dynamic caching enabled, which makes them up to 35 times faster. Additionally, we preload an advanced LiteSpeed Cache plugin, which takes out all the box features from front-end and optimizations, as well as an infrastructure management for improved speeds in all instances.
                </p>
                <div class="flex items-center gap-4 mt-6">
                    <div class="text-center bg-blue-50 rounded-xl px-6 py-4">
                        <span class="text-3xl font-extrabold text-blue-600">35x</span>
                        <p class="text-xs text-gray-500 mt-1">Faster Loading</p>
                    </div>
                    <div class="text-center bg-green-50 rounded-xl px-6 py-4">
                        <span class="text-3xl font-extrabold text-green-600">99.9%</span>
                        <p class="text-xs text-gray-500 mt-1">Uptime SLA</p>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 rounded-2xl p-8 text-center">
                <div class="inline-flex items-center justify-center w-32 h-32 rounded-full bg-blue-100 mb-4">
                    <span class="text-5xl font-extrabold text-blue-600">5.0<span class="text-2xl">s</span></span>
                </div>
                <p class="text-gray-500 text-sm">Average global load time for our hosted websites.</p>
            </div>
        </div>
    </div>
</section>

{{-- ===== SECURITY SECTION ===== --}}
<section class="bg-blue-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="flex justify-center">
                <div class="bg-blue-500 bg-opacity-40 rounded-full p-12">
                    <svg class="w-24 h-24 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
            </div>
            <div>
                <h2 class="text-3xl font-bold mb-4">Security for you and <span class="text-yellow-300">your customers</span></h2>
                <p class="text-blue-100 mb-4">
                    At Limba Host, website security and privacy are our top priorities, and we always stand up for individual and consumer online rights. Our mission is to keep the internet open, free, and accessible for every user.
                </p>
                <ul class="space-y-2">
                    <li class="flex items-center gap-2 text-sm text-blue-100">
                        <svg class="w-4 h-4 text-yellow-300 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 00-1.414 0L8 12.586 4.707 9.293a1 1 0 00-1.414 1.414l4 4a1 1 0 001.414 0l8-8a1 1 0 000-1.414z"/></svg>
                        Free SSL Certificates for every plan
                    </li>
                    <li class="flex items-center gap-2 text-sm text-blue-100">
                        <svg class="w-4 h-4 text-yellow-300 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 00-1.414 0L8 12.586 4.707 9.293a1 1 0 00-1.414 1.414l4 4a1 1 0 001.414 0l8-8a1 1 0 000-1.414z"/></svg>
                        Free Domain Privacy
                    </li>
                    <li class="flex items-center gap-2 text-sm text-blue-100">
                        <svg class="w-4 h-4 text-yellow-300 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 00-1.414 0L8 12.586 4.707 9.293a1 1 0 00-1.414 1.414l4 4a1 1 0 001.414 0l8-8a1 1 0 000-1.414z"/></svg>
                        2-Factor Authentication included
                    </li>
                    <li class="flex items-center gap-2 text-sm text-blue-100">
                        <svg class="w-4 h-4 text-yellow-300 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 00-1.414 0L8 12.586 4.707 9.293a1 1 0 00-1.414 1.414l4 4a1 1 0 001.414 0l8-8a1 1 0 000-1.414z"/></svg>
                        DDoS Protection on all servers
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- ===== PROMOTIONS / OFFERS ===== --}}
<section class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Offer & Promos</h2>
            <p class="text-gray-500">Hand-picked coupons, promo codes, discounts, and deals.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-linear-to-br from-blue-600 to-blue-800 text-white rounded-xl p-6">
                <div class="text-xs font-bold uppercase tracking-wide mb-2 text-blue-200">Limited Time</div>
                <h3 class="text-2xl font-extrabold mb-1">35% OFF</h3>
                <p class="text-blue-100 text-sm mb-4">On all shared hosting plans. Use code at checkout.</p>
                <span class="inline-block bg-white text-blue-700 font-bold px-4 py-1 rounded-full text-sm">SAVE35</span>
            </div>
            <div class="bg-linear-to-br from-green-500 to-green-700 text-white rounded-xl p-6">
                <div class="text-xs font-bold uppercase tracking-wide mb-2 text-green-200">New Customers</div>
                <h3 class="text-2xl font-extrabold mb-1">Free SSL</h3>
                <p class="text-green-100 text-sm mb-4">Get a free SSL certificate with any hosting plan you choose.</p>
                <span class="inline-block bg-white text-green-700 font-bold px-4 py-1 rounded-full text-sm">AUTO-APPLIED</span>
            </div>
            <div class="bg-linear-to-br from-orange-400 to-orange-600 text-white rounded-xl p-6">
                <div class="text-xs font-bold uppercase tracking-wide mb-2 text-orange-200">Upgrade Deal</div>
                <h3 class="text-2xl font-extrabold mb-1">36% OFF .BD</h3>
                <p class="text-orange-100 text-sm mb-4">Register a .com, .net, .org and get .bd domain at 36% off.</p>
                <span class="inline-block bg-white text-orange-700 font-bold px-4 py-1 rounded-full text-sm">BD36</span>
            </div>
        </div>
    </div>
</section>

{{-- ===== STATS SECTION ===== --}}
<section class="bg-blue-700 text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-6">
            <p class="text-blue-200 text-sm font-medium uppercase tracking-widest">Trusted by thousands of professionals</p>
            <p class="text-blue-100 text-sm mt-1">Web developers from all over the world are using our products — join them and build something!</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div>
                <div class="text-4xl font-extrabold">5,000+</div>
                <div class="text-blue-200 text-sm mt-1">Happy Clients</div>
            </div>
            <div>
                <div class="text-4xl font-extrabold">10,000+</div>
                <div class="text-blue-200 text-sm mt-1">Sites Hosted</div>
            </div>
            <div>
                <div class="text-4xl font-extrabold">10+</div>
                <div class="text-blue-200 text-sm mt-1">Datacenters</div>
            </div>
            <div>
                <div class="text-4xl font-extrabold">50+</div>
                <div class="text-blue-200 text-sm mt-1">Awards</div>
            </div>
        </div>
    </div>
</section>

{{-- ===== TESTIMONIALS ===== --}}
<section class="bg-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">5000+ Clients believe in us</h2>
            <p class="text-gray-500">We hosted more than 5000 happy customers. Small websites to high traffic enterprise solutions.</p>
        </div>
        @php
            $testimonials = [
                ['name' => 'Arif Hossain',   'role' => 'Web Developer',   'msg' => 'LimbaHost is amazing! My website loads super fast and I never experienced any downtime. Highly recommended.'],
                ['name' => 'Sumaiya Islam',  'role' => 'E-commerce Owner', 'msg' => 'The support team is very responsive. Whenever I have an issue, they solve it within minutes. Great service!'],
                ['name' => 'Tanvir Ahmed',   'role' => 'Blogger',          'msg' => 'I moved my blog from another host and the difference is huge. LimbaHost is 10x better in terms of speed and reliability.'],
            ];
        @endphp
        <div class="grid sm:grid-cols-3 gap-6">
            @foreach($testimonials as $t)
                <div class="bg-gray-50 border border-gray-100 rounded-xl p-6">
                    <p class="text-gray-600 text-sm mb-4">"{{ $t['msg'] }}"</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold text-sm">
                            {{ strtoupper(substr($t['name'], 0, 1)) }}
                        </div>
                        <div>
                            <div class="font-semibold text-gray-800 text-sm">{{ $t['name'] }}</div>
                            <div class="text-xs text-gray-500">{{ $t['role'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== PARTNERS ===== --}}
<section class="bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Meet Partners</h2>
        <p class="text-gray-500 mb-8 text-sm">We collaborate with an extraordinary range of companies.</p>
        <div class="flex flex-wrap justify-center items-center gap-8">
            @php
                $partners = ['cPanel', 'Cloudflare', 'LiteSpeed', 'WHMCS', 'Softaculous', 'APNIC', 'LetsEncrypt', 'Virtualizor'];
            @endphp
            @foreach($partners as $partner)
                <span class="text-gray-400 font-bold text-lg hover:text-blue-600 transition cursor-default">{{ $partner }}</span>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== CONTACT CTA ===== --}}
<section id="contact" class="bg-blue-600 py-16 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-3">Do you have any questions? We are always here to answer you</h2>
        <p class="text-blue-100 mb-8 max-w-2xl mx-auto">Get in touch with one of our specialists. We'll review your needs and offer. Talk to our sales team who will answer all your questions and propose a hosting solution that will specifically suit the needs of your business.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#" class="bg-white text-blue-600 font-semibold px-6 py-3 rounded-lg hover:bg-blue-50 transition flex items-center gap-2">
                💬 Live Chat
            </a>
            <a href="mailto:support@limbahost.com" class="bg-white text-blue-600 font-semibold px-6 py-3 rounded-lg hover:bg-blue-50 transition flex items-center gap-2">
                ✉️ Email Support
            </a>
            <a href="#" class="bg-white text-blue-600 font-semibold px-6 py-3 rounded-lg hover:bg-blue-50 transition flex items-center gap-2">
                🎫 24/7 Helpdesk
            </a>
        </div>
    </div>
</section>

@endsection
