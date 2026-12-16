<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <link rel="shortcut icon" href="/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
    <meta name="apple-mobile-web-app-title" content="Pigeonhole" />
    <link rel="manifest" href="/site.webmanifest" />
    <title>{{ $meta_title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="h-full ui-app">
    <a href="#main-content" class="ui-skip-link">Skip to content</a>

    <div class="min-h-full">
        <nav class="ui-navigation" aria-label="Main navigation">
            <a href="{{ route('dashboard') }}" class="ui-brand"><x-logo class="h-8 w-8" /><span>Pigeonhole</span></a>
            <x-nav :href="route('dashboard')" icon="home" :active="request()->is('/') || request()->is('month/*') || request()->is('outgoings/*')"><span class="lg:hidden">Home</span><span class="hidden lg:inline">Dashboard</span></x-nav>
            <x-nav :href="route('wishlist.index')" icon="heart" :active="request()->is('wishlist*')">Wishlist</x-nav>
            <x-nav :href="route('recurring-outgoings.index')" icon="repeat" :active="request()->is('recurring-outgoings*')">Recurring</x-nav>
            <div class="hidden lg:contents">
                <x-nav :href="route('categories.index')" icon="tag" :active="request()->is('categories*')">Categories</x-nav>
                <x-nav href="/profile" icon="user" :active="request()->is('profile')">Profile</x-nav>
                <button type="button" class="ui-nav-link" data-appearance aria-pressed="false"><x-icon name="sun" /><span>Dark mode</span></button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="ui-nav-link w-full"><x-icon name="logout" /><span>Log out</span></button>
                </form>
            </div>
            <button type="button" class="ui-nav-link lg:hidden {{ request()->is('categories*', 'profile') ? 'is-active' : '' }}"
                data-open-dialog="more-dialog" aria-haspopup="dialog"><x-icon name="more" /><span>More</span></button>
        </nav>

        <div class="ui-main-shell">
        <header class="ui-app-header">
            <div class="ui-page-header">
                @isset($heading)
                    {{ $heading }}
                @else
                    <h1 class="ui-page-title">{{ $page_title }}</h1>
                @endisset
                @if(trim((string) $buttons) !== '')<div class="ui-page-actions">{{ $buttons }}</div>@endif
            </div>
        </header>
        <main id="main-content" tabindex="-1">
            <div class="ui-page-content">
                {{ $slot }}
            </div>
        </main>
        </div>
    </div>
    <dialog id="more-dialog" class="ui-dialog ui-sheet" aria-labelledby="more-title">
        <div class="flex items-center justify-between mb-4">
            <h2 id="more-title" class="text-xl font-semibold">More</h2>
            <x-icon-button icon="close" label="Close more navigation" data-close-dialog autofocus />
        </div>
        <div class="grid gap-2">
            <x-button :href="route('categories.index')" variant="ghost" icon="tag">Categories</x-button>
            <x-button href="/profile" variant="ghost" icon="user">Profile</x-button>
            <x-button variant="ghost" icon="sun" data-appearance aria-pressed="false">Dark mode</x-button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-button type="submit" variant="ghost" icon="logout">Log out</x-button>
            </form>
        </div>
    </dialog>
    <x-confirm-dialog />
</body>

</html>
