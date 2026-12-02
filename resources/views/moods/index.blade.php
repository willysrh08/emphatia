<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta content="web_dashboard" name="shell-type">
    <title>Mood Journal - Emphatia</title>

    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    <style>
        @layer base {
            html, body { margin: 0; padding: 0; }
            body { overscroll-behavior: none; }
            main>:first-child { margin-top: 0!important; }
            main>:last-child { margin-bottom: 0!important; }
        }
        ::-webkit-scrollbar { display: none; }
    </style >

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config={darkMode:"class",theme:{extend:{colors:{"secondary-fixed-dim":"#55dbca","on-surface-variant":"#464554","tertiary":"#444eaa","tertiary-fixed-dim":"#bdc2ff","secondary-fixed":"#75f7e6","on-error":"#ffffff","on-secondary-fixed":"#00201c","on-background":"#0b1c30","surface-container":"#e5eeff","on-tertiary-fixed":"#000766","secondary":"#006a60","error-container":"#ffdad6","outline":"#767586","on-secondary":"#ffffff","inverse-primary":"#c0c1ff","outline-variant":"#c6c5d6","tertiary-fixed":"#dfe0ff","surface-container-highest":"#d3e4fe","surface-container-high":"#dce9ff","on-error-container":"#93000a","on-tertiary":"#ffffff","surface-container-lowest":"#ffffff","on-primary":"#ffffff","tertiary-container":"#5d67c4","on-primary-fixed-variant":"#2f30b8","error":"#ba1a1a","inverse-surface":"#213145","on-primary-container":"#f5f2ff","on-secondary-container":"#006f65","surface-variant":"#d3e4fe","primary-fixed":"#e1e0ff","on-surface":"#0b1c30","primary-container":"#5b5fe3","surface-container-low":"#eff4ff","secondary-container":"#72f5e3","on-tertiary-fixed-variant":"#333c98","primary-fixed-dim":"#c0c1ff","surface-tint":"#494cd1","surface-bright":"#f8f9ff","surface":"#f8f9ff","inverse-on-surface":"#eaf1ff","on-primary-fixed":"#05006c","primary":"#4144c9","on-secondary-fixed-variant":"#005048","background":"#f8f9ff","on-tertiary-container":"#f5f3ff","surface-dim":"#cbdbf5"},borderRadius:{"DEFAULT":"1rem","lg":"2rem","xl":"3rem","full":"9999px"},spacing:{"space-xs":"0.375rem","space-xl":"2.5rem","space-sm":"0.75rem","space-md":"1.25rem","margin":"2rem","gutter":"1.5rem","gutter-mobile":"1rem","space-lg":"1.75rem","margin-mobile":"1.25rem"},fontFamily:{"body-lg":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"label-md":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"display-lg-mobile":["Plus Jakarta Sans"],"title-md":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"caption":["Plus Jakarta Sans"],"display-lg":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"]},fontSize:{"body-lg":["16px",{"lineHeight":"26px","fontWeight":"400"}],"headline-sm":["20px",{"lineHeight":"28px","fontWeight":"600"}],"label-md":["12px",{"lineHeight":"16px","letterSpacing":"0.04em","fontWeight":"600"}],"headline-lg-mobile":["26px",{"lineHeight":"34px","fontWeight":"600","letterSpacing":"-0.01em"}],"display-lg-mobile":["34px",{"lineHeight":"42px","letterSpacing":"-0.015em","fontWeight":"700"}],"title-md":["18px",{"lineHeight":"26px","fontWeight":"500"}],"headline-lg":["32px",{"lineHeight":"40px","letterSpacing":"-0.01em","fontWeight":"600"}],"caption":["11px",{"lineHeight":"16px","letterSpacing":"0.02em","fontWeight":"500"}],"display-lg":["48px",{"lineHeight":"56px","letterSpacing":"-0.02em","fontWeight":"700"}],"body-md":["14px",{"lineHeight":"22px","fontWeight":"400"}],"headline-md":["24px",{"lineHeight":"32px","letterSpacing":"-0.005em","fontWeight":"600"}]}}}}
    </script>
</head>
<body class="bg-background font-body-md text-on-surface min-h-screen selection:bg-secondary-fixed selection:text-on-secondary-fixed antialiased">
    <svg aria-hidden="true" class="inline-defs-container" style="position:absolute;width:0;height:0;overflow:hidden"></svg>

    <!-- SIDEBAR -->
    <aside class="fixed left-0 top-0 h-full bg-surface-container-lowest border-r border-slate-200/70 z-50 flex flex-col justify-between py-space-md px-3 transition-all duration-300 ease-in-out w-60" id="mainSidebar">
        <div class="flex flex-col gap-4">
            <!-- Brand & Collapse Toggle -->
            <div class="flex items-center justify-between px-1.5 h-10">
                <div class="flex items-center gap-2.5 overflow-hidden">
                    <div class="flex items-center sidebar-text transition-opacity duration-200 overflow-hidden">
                        <span class="text-xl font-bold text-primary tracking-tight">Emphatia</span>
                    </div>
                </div>
                <button class="p-1.5 rounded-lg text-outline hover:text-on-surface hover:bg-surface-container-low transition-colors" id="sidebarToggleBtn" onclick="toggleSidebar()" title="Toggle Sidebar" type="button">
                    <span class="material-symbols-outlined text-[19px]" id="collapseIcon">keyboard_double_arrow_left</span>
                </button>
            </div>
            <!-- Navigation List -->
            <nav class="flex flex-col gap-1 mt-1">
                <a class="group relative flex items-center gap-3 px-3 py-2 rounded-xl text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition-colors font-medium text-[13.5px]" href="{{ route('dashboard') }}" title="Dashboard">
                    <span class="material-symbols-outlined text-[19px] text-outline group-hover:text-primary transition-colors shrink-0">grid_view</span>
                    <span class="sidebar-text truncate">Dashboard</span>
                </a>
                <a class="group relative flex items-center gap-3 px-3 py-2 rounded-xl text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition-colors font-medium text-[13.5px]" href="{{ route('psychologists.index') }}" title="My Psychologist">
                    <span class="material-symbols-outlined text-[19px] text-outline group-hover:text-primary transition-colors shrink-0">clinical_notes</span>
                    <span class="sidebar-text truncate">My Psychologist</span>
                </a>
                <a aria-current="page" class="group relative flex items-center gap-3 px-3 py-2 rounded-xl text-white font-medium text-[13.5px] bg-gradient-to-r from-[#5b5fe3] to-[#20b2aa] shadow-sm shadow-[#5b5fe3]/25 transition-all" href="{{ route('moods.index') }}" title="Mood Journal">
                    <span class="material-symbols-outlined text-[19px] shrink-0 text-white" style="font-variation-settings: 'FILL' 1;">auto_graph</span>
                    <span class="sidebar-text truncate font-semibold text-white">Mood Journal</span>
                </a>
                <a class="group relative flex items-center gap-3 px-3 py-2 rounded-xl text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition-colors font-medium text-[13.5px]" href="{{ route('sleeps.index') }}" title="Sleep Tracker">
                    <span class="material-symbols-outlined text-[19px] text-outline group-hover:text-primary transition-colors shrink-0">bedtime</span>
                    <span class="sidebar-text truncate">Sleep Tracker</span>
                </a>
                <a class="group relative flex items-center gap-3 px-3 py-2 rounded-xl text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition-colors font-medium text-[13.5px]" href="#" title="Articles">
                    <span class="material-symbols-outlined text-[19px] text-outline group-hover:text-primary transition-colors shrink-0">local_library</span>
                    <span class="sidebar-text truncate">Articles</span>
                </a>
                <a class="group relative flex items-center gap-3 px-3 py-2 rounded-xl text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition-colors font-medium text-[13.5px]" href="{{ route('chat.index') }}" title="AI Companion">
                    <span class="material-symbols-outlined text-[19px] text-outline group-hover:text-primary transition-colors shrink-0">psychology_alt</span>
                    <span class="sidebar-text truncate">AI Companion</span>
                </a>
                <a class="group relative flex items-center gap-3 px-3 py-2 rounded-xl text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition-colors font-medium text-[13.5px]" href="#" title="Settings">
                    <span class="material-symbols-outlined text-[19px] text-outline group-hover:text-primary transition-colors shrink-0">settings</span>
                    <span class="sidebar-text truncate">Settings</span>
                </a>
            </nav>
        </div>
        <!-- Bottom User Profile Pill -->
        <div class="flex items-center gap-2.5 p-2 rounded-xl bg-surface-container-low/70 border border-slate-200/50 overflow-hidden">
            <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-[#5b5fe3] to-[#20b2aa] flex items-center justify-center text-white text-[13px] font-semibold shrink-0 shadow-xs">
                {{ strtoupper(substr(Auth::user()->name ?? 'W', 0, 1)) }}
            </div>
            <div class="sidebar-text flex flex-col min-w-0 flex-1 truncate">
                <span class="text-[13px] font-semibold text-on-surface truncate">{{ Auth::user()->name ?? 'Willy' }}</span>
                <span class="text-[11px] text-[#006a60] font-medium truncate">{{ Auth::user()->status ?? 'Active' }}</span>
            </div>
        </div>
    </aside>

    <!-- MAIN WRAPPER -->
    <div class="transition-all duration-300 ease-in-out pl-60" id="mainContent">
        <!-- Minimal Header -->
        <header class="fixed top-0 right-0 h-14 bg-surface/90 backdrop-blur-md border-b border-slate-200/60 z-40 transition-all duration-300 ease-in-out left-60" id="mainHeader">
            <div class="h-14 w-full px-6 flex items-center justify-between gap-4">
                <form action="{{ route('moods.index') }}" class="flex items-center gap-3 flex-1 max-w-sm" method="GET">
                    @if($period !== 'all')
                        <input name="period" type="hidden" value="{{ $period }}">
                    @endif
                    @if($selectedDate)
                        <input name="date" type="hidden" value="{{ $selectedDate }}">
                    @endif
                    @if($selectedMood)
                        <input name="mood" type="hidden" value="{{ $selectedMood }}">
                    @endif
                    <div class="relative w-full flex items-center">
                        <span class="material-symbols-outlined absolute left-3 text-outline text-[18px]">search</span>
                        <input class="w-full pl-9 pr-3 py-1.5 rounded-lg bg-surface-container-lowest border border-slate-200/80 text-on-surface placeholder:text-outline/70 text-[13px] focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-all" name="search" placeholder="Search journal titles, notes, or moods..." type="text" value="{{ $search }}">
                    </div>
                </form>
                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex items-center gap-1.5 text-on-surface-variant text-[12px] px-2.5 py-1 rounded-md bg-surface-container-low">
                        <span class="material-symbols-outlined text-[15px] text-primary">calendar_today</span>
                        <span id="realtime-date">{{ now()->format('M d') }}</span>
                    </div>
                    <button class="relative p-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container-low transition-colors" title="Notifications" type="button">
                        <span class="material-symbols-outlined text-[20px]">notifications</span>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-[#5b5fe3]"></span>
                    </button>
                </div>
            </div>
        </header>

        <!-- Mood Journal Body -->
        <main class="relative pt-14 w-full px-6 lg:px-8 bg-surface min-h-screen">
            <div class="flex flex-col w-full pb-16">
                <!-- Atmospheric Glow Scrims -->
                <div class="relative w-full max-w-7xl mx-auto px-1 sm:px-3 pt-6">
                    <div class="absolute -top-12 left-1/4 w-96 h-96 bg-primary-fixed/20 rounded-full blur-3xl pointer-events-none -z-10"></div>
                    <div class="absolute top-48 right-10 w-80 h-80 bg-secondary-fixed/20 rounded-full blur-3xl pointer-events-none -z-10"></div>

                    <!-- Flash Notifications -->
                    @if(session('success'))
                        <div class="mb-6 flex items-center justify-between gap-3 px-5 py-3.5 rounded-2xl bg-secondary/10 border border-secondary/20 text-on-secondary-fixed text-[13.5px] font-medium">
                            <div class="flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-secondary text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                <span>{{ session('success') }}</span>
                            </div>
                            <button class="text-secondary hover:text-on-secondary-fixed transition-colors" onclick="this.parentElement.remove()" type="button">
                                <span class="material-symbols-outlined text-[18px]">close</span>
                            </button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-6 px-5 py-3.5 rounded-2xl bg-error-container text-on-error-container text-[13px]">
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Header Section -->
                    <header class="flex flex-col md:flex-row md:items-end justify-between gap-5 mb-8">
                        <div class="flex flex-col">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-low text-secondary font-label-md text-label-md">
                                    <span class="w-1.5 h-1.5 rounded-full bg-secondary animate-pulse"></span>
                                    DAILY REFLECTION
                                </span>
                                <span class="text-outline text-caption font-caption tracking-wider uppercase">{{ now()->format('F d, Y') }}</span>
                            </div>
                            <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Mood Journal</h1>
                            <p class="font-body-md text-body-md text-on-surface-variant mt-1 max-w-xl">
                                A gentle space to log, understand, and honor your inner rhythm without judgment.
                            </p>
                        </div>

                        <!-- Action Cluster -->
                        <div class="relative flex flex-wrap items-center gap-3 self-start md:self-end shrink-0">
                            <!-- Filter Button & Popover -->
                            <div class="relative">
                                <button class="flex items-center gap-2 px-4 py-2.5 rounded-full {{ $hasActiveFilters ? 'bg-primary text-white shadow-sm' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-low' }} font-label-md text-label-md shadow-sm transition-all" id="filterToggleBtn" onclick="togglePopover('filterPopover')" type="button">
                                    <span class="material-symbols-outlined text-[18px] {{ $hasActiveFilters ? 'text-white' : 'text-outline' }}">tune</span>
                                    Filter
                                </button>
                                <div class="hidden absolute right-0 mt-2 w-72 rounded-2xl bg-surface-container-lowest border border-slate-200/70 shadow-lg p-4 z-30" id="filterPopover">
                                    <form action="{{ route('moods.index') }}" class="flex flex-col gap-3.5" method="GET">
                                        @if($search !== '')
                                            <input name="search" type="hidden" value="{{ $search }}">
                                        @endif
                                        <div>
                                            <label class="text-caption font-caption text-outline uppercase tracking-wider block mb-2">Time Range</label>
                                            <div class="grid grid-cols-2 gap-1.5">
                                                @foreach(['all' => 'All Time', 'today' => 'Today', '7days' => 'Last 7 Days', '30days' => 'Last 30 Days'] as $key => $label)
                                                    <label class="cursor-pointer">
                                                        <input class="peer sr-only" name="period" type="radio" value="{{ $key }}" {{ $period === $key && !$selectedDate ? 'checked' : '' }}>
                                                        <span class="block text-center px-2.5 py-1.5 rounded-xl text-caption font-label-md bg-surface-container-low text-on-surface-variant peer-checked:bg-primary peer-checked:text-white transition-colors">{{ $label }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                        <div>
                                            <label class="text-caption font-caption text-outline uppercase tracking-wider block mb-2" for="moodFilterSelect">Mood State</label>
                                            <select class="w-full rounded-xl border-slate-200/80 bg-surface text-[13px] text-on-surface focus:ring-primary focus:border-primary" id="moodFilterSelect" name="mood">
                                                <option value="">All Moods</option>
                                                @foreach(['Calm', 'Grateful', 'Resting', 'Restless', 'Heavy', 'Happy', 'Down', 'Tense'] as $moodOption)
                                                    <option value="{{ $moodOption }}" {{ $selectedMood === $moodOption ? 'selected' : '' }}>{{ $moodOption }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="flex items-center justify-between pt-1">
                                            <a class="text-caption font-label-md text-outline hover:text-primary transition-colors" href="{{ route('moods.index') }}">Reset</a>
                                            <button class="px-4 py-1.5 rounded-full bg-primary text-white text-caption font-label-md hover:opacity-95 transition-opacity" type="submit">Apply Filter</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Calendar Button & Popover -->
                            <div class="relative">
                                <button class="flex items-center gap-2 px-4 py-2.5 rounded-full {{ $selectedDate ? 'bg-secondary text-white shadow-sm' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-low' }} font-label-md text-label-md shadow-sm transition-all" id="calendarToggleBtn" onclick="togglePopover('calendarPopover')" type="button">
                                    <span class="material-symbols-outlined text-[18px] {{ $selectedDate ? 'text-white' : 'text-outline' }}">calendar_month</span>
                                    {{ $selectedDate ? \Carbon\Carbon::parse($selectedDate)->format('M d') : 'Calendar' }}
                                </button>
                                <div class="hidden absolute right-0 mt-2 w-64 rounded-2xl bg-surface-container-lowest border border-slate-200/70 shadow-lg p-4 z-30" id="calendarPopover">
                                    <form action="{{ route('moods.index') }}" class="flex flex-col gap-3" method="GET">
                                        @if($selectedMood)
                                            <input name="mood" type="hidden" value="{{ $selectedMood }}">
                                        @endif
                                        @if($search !== '')
                                            <input name="search" type="hidden" value="{{ $search }}">
                                        @endif
                                        <label class="text-caption font-caption text-outline uppercase tracking-wider" for="calendarDateInput">Jump to Date</label>
                                        <input class="w-full rounded-xl border-slate-200/80 bg-surface text-[13px] text-on-surface focus:ring-primary focus:border-primary" id="calendarDateInput" max="{{ now()->toDateString() }}" name="date" type="date" value="{{ $selectedDate ?? now()->toDateString() }}">
                                        <div class="flex items-center justify-between">
                                            <a class="text-caption font-label-md text-outline hover:text-primary" href="{{ route('moods.index') }}">Clear</a>
                                            <button class="px-4 py-1.5 rounded-full bg-secondary text-white text-caption font-label-md hover:opacity-95 transition-opacity" type="submit">Show Date</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- New Entry Primary CTA -->
                            <button class="flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-primary-container to-secondary text-white font-label-md text-label-md shadow-md shadow-primary/20 hover:shadow-lg hover:shadow-primary/30 transition-all hover:scale-[1.01] active:scale-[0.99]" onclick="focusCheckinForm()" type="button">
                                <span class="material-symbols-outlined text-[18px]">add_circle</span>
                                New Entry
                            </button>
                        </div>
                    </header>

                    <!-- Main 2-Column Balanced Architecture -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                        <!-- Primary Column (~60%) -->
                        <section class="lg:col-span-7 flex flex-col gap-6">
                            <!-- Check-in Sanctuary Card -->
                            <div class="relative bg-surface-container-lowest rounded-3xl p-6 sm:p-8 shadow-sm overflow-hidden" id="checkinCard">
                                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-primary-container via-primary-fixed to-secondary"></div>

                                <form action="{{ route('moods.store') }}" id="moodJournalForm" method="POST">
                                    @csrf
                                    <input id="moodScoreInput" name="mood_score" type="hidden" value="{{ old('mood_score', 5) }}">
                                    <input id="moodLabelInput" name="mood_label" type="hidden" value="{{ old('mood_label', 'Calm') }}">
                                    <div id="selectedTagsContainer"></div>

                                    <div class="flex items-start justify-between mb-6">
                                        <div>
                                            <span class="text-caption font-caption text-outline uppercase tracking-wider block">Present Moment</span>
                                            <h2 class="font-headline-sm text-headline-sm text-on-surface mt-0.5">How are you feeling right now?</h2>
                                        </div>
                                        <span class="text-caption font-caption px-2.5 py-1 rounded-full bg-surface-container text-primary font-medium">
                                            {{ $todayCheckInCount > 0 ? "Check-in {$todayCheckInCount} today" : 'Check-in 1 of 2' }}
                                        </span>
                                    </div>

                                    <!-- 5 Mood Selectors -->
                                    @php
                                        $moodOptions = [
                                            ['score' => 5, 'label' => 'Calm', 'sub' => 'Flowing', 'icon' => 'spa'],
                                            ['score' => 4, 'label' => 'Grateful', 'sub' => 'Warmth', 'icon' => 'favorite'],
                                            ['score' => 3, 'label' => 'Resting', 'sub' => 'Slow pace', 'icon' => 'bedtime'],
                                            ['score' => 2, 'label' => 'Restless', 'sub' => 'Tense', 'icon' => 'air'],
                                            ['score' => 1, 'label' => 'Heavy', 'sub' => 'Protected', 'icon' => 'cloud'],
                                        ];
                                        $initialMoodLabel = old('mood_label', 'Calm');
                                    @endphp
                                    <div class="grid grid-cols-5 gap-2.5 sm:gap-3 mb-6" id="moodSelectorGroup">
                                        @foreach($moodOptions as $option)
                                            @php $isSelected = $initialMoodLabel === $option['label']; @endphp
                                            <button class="mood-option group flex flex-col items-center justify-center p-3 sm:py-4 rounded-2xl bg-surface-container-lowest {{ $isSelected ? 'shadow-sm shadow-primary/10' : 'shadow-xs hover:bg-surface-container-low' }} transition-all text-center relative overflow-hidden" data-label="{{ $option['label'] }}" data-score="{{ $option['score'] }}" data-selected="{{ $isSelected ? 'true' : 'false' }}" onclick="selectMoodButton(this, {{ $option['score'] }}, '{{ $option['label'] }}')" type="button">
                                                @if($isSelected)
                                                    <div class="mood-active-bg absolute inset-0 bg-gradient-to-b from-primary/5 to-secondary/10 pointer-events-none"></div>
                                                @endif
                                                <div class="mood-icon-wrap w-10 h-10 sm:w-12 sm:h-12 rounded-full {{ $isSelected ? 'bg-surface-container-lowest text-primary shadow-xs' : 'bg-surface-container-low text-on-surface-variant' }} flex items-center justify-center mb-2 group-hover:scale-105 transition-transform relative z-10">
                                                    <span class="material-symbols-outlined text-[24px]" @if($isSelected) style="font-variation-settings: 'FILL' 1;" @endif>{{ $option['icon'] }}</span>
                                                </div>
                                                <span class="mood-label-text font-label-md text-label-md {{ $isSelected ? 'text-primary font-semibold' : 'text-on-surface font-medium' }} relative z-10">{{ $option['label'] }}</span>
                                                <span class="text-[10px] text-outline font-caption mt-0.5 hidden sm:block relative z-10">{{ $option['sub'] }}</span>
                                                @if($isSelected)
                                                    <div class="mood-active-dot absolute top-2 right-2 w-1.5 h-1.5 rounded-full bg-secondary"></div>
                                                @endif
                                            </button>
                                        @endforeach
                                    </div>

                                    <!-- Context Feeling Chips / Factors -->
                                    <div class="mb-5">
                                        <span class="text-caption font-caption text-outline uppercase tracking-wider block mb-2.5">Nuances &amp; Influences</span>
                                        <div class="flex flex-wrap items-center gap-2" id="tagChipsContainer">
                                            @php
                                                $defaultTags = ['Peaceful', 'Well-rested', 'Morning walk', 'Work clarity', 'Warm beverage', 'Tidur', 'Pekerjaan', 'Hubungan', 'Olahraga'];
                                                $oldTags = old('tags', ['Peaceful']);
                                            @endphp
                                            @foreach($defaultTags as $tag)
                                                @php $isTagActive = in_array($tag, (array) $oldTags, true); @endphp
                                                <button class="tag-chip px-3 py-1.5 rounded-full text-caption font-label-md {{ $isTagActive ? 'bg-secondary/10 text-secondary' : 'bg-surface-container text-on-surface-variant hover:text-on-surface' }} transition-all" data-active="{{ $isTagActive ? 'true' : 'false' }}" data-tag="{{ $tag }}" onclick="toggleTag(this)" type="button">
                                                    {{ $isTagActive ? '✦ ' . $tag : $tag }}
                                                </button>
                                            @endforeach
                                            <button class="px-2.5 py-1.5 rounded-full text-caption font-label-md text-outline hover:text-primary transition-colors flex items-center gap-1" id="addTriggerBtn" onclick="toggleCustomTagInput()" type="button">
                                                <span class="material-symbols-outlined text-[14px]">add</span> Add trigger
                                            </button>
                                            <div class="hidden items-center gap-1.5" id="customTagWrapper">
                                                <input class="px-3 py-1 rounded-full bg-surface border border-slate-200/80 text-caption text-on-surface focus:outline-none focus:ring-1 focus:ring-primary w-36" id="customTagInput" maxlength="40" placeholder="e.g. Family, Study..." type="text">
                                                <button class="px-2.5 py-1 rounded-full bg-primary text-white text-caption font-label-md hover:opacity-90" onclick="addCustomTag()" type="button">Add</button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Journal Title + Compact Quick-Note Input Area -->
                                    <div class="flex flex-col gap-3">
                                        <div class="relative bg-surface rounded-2xl p-4 focus-within:bg-surface-container-lowest focus-within:ring-1 focus-within:ring-primary/20 transition-all">
                                            <input class="w-full bg-transparent border-0 border-b border-slate-200/60 pb-2.5 mb-2.5 px-0 pt-0 text-on-surface placeholder:text-outline/70 font-title-md text-[15px] font-semibold focus:ring-0 focus:border-primary/40 focus:outline-none" id="journalTitleInput" maxlength="150" name="title" placeholder="Title or theme for today... (e.g. Finding peace in quiet moments)" type="text" value="{{ old('title') }}">
                                            <textarea class="w-full bg-transparent border-0 p-0 text-on-surface placeholder:text-outline/70 font-body-md text-body-md focus:ring-0 focus:outline-none resize-none" id="journalNotesInput" maxlength="2000" name="notes" placeholder="One gentle thought on your mind today... (e.g. noticed slower breathing after coffee)" rows="3">{{ old('notes') }}</textarea>
                                            <div class="flex items-center justify-between pt-3">
                                                <div class="flex items-center gap-2 text-outline">
                                                    <span class="material-symbols-outlined text-[17px]">lock</span>
                                                    <span class="text-caption font-caption text-outline/80">Private to you</span>
                                                </div>
                                                <button class="px-4 py-1.5 rounded-full bg-surface-container text-primary font-label-md text-label-md hover:bg-primary hover:text-on-primary transition-colors flex items-center gap-1.5" type="submit">
                                                    Save Note
                                                    <span class="material-symbols-outlined text-[16px]">check</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <!-- Section: Recent Journal Reflections -->
                            <div class="flex flex-col gap-4" id="reflectionsSection">
                                <div class="flex flex-wrap items-center justify-between gap-2 px-1">
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-headline-sm text-headline-sm text-on-surface">Recent Reflections</h3>
                                        <span class="w-2 h-2 rounded-full bg-secondary"></span>
                                    </div>
                                    <a class="text-primary font-label-md text-label-md hover:underline flex items-center gap-1" href="{{ route('moods.index') }}#reflectionsSection">
                                        View all {{ $totalEntries }} {{ \Illuminate\Support\Str::plural('entry', $totalEntries) }}
                                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                    </a>
                                </div>

                                @if($hasActiveFilters)
                                    <div class="flex flex-wrap items-center gap-2 px-1">
                                        <span class="text-caption font-caption text-outline">Active filters:</span>
                                        @if($selectedDate)
                                            <span class="px-2.5 py-1 rounded-full bg-secondary/10 text-secondary text-caption font-label-md">Date: {{ \Carbon\Carbon::parse($selectedDate)->format('M d, Y') }}</span>
                                        @elseif($period !== 'all')
                                            <span class="px-2.5 py-1 rounded-full bg-primary/10 text-primary text-caption font-label-md">Period: {{ $period === 'today' ? 'Today' : ($period === '7days' ? 'Last 7 Days' : 'Last 30 Days') }}</span>
                                        @endif
                                        @if($selectedMood)
                                            <span class="px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed-variant text-caption font-label-md">Mood: {{ $selectedMood }}</span>
                                        @endif
                                        @if($search !== '')
                                            <span class="px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant text-caption font-label-md">Search: "{{ $search }}"</span>
                                        @endif
                                        <a class="text-caption font-label-md text-primary hover:underline ml-1" href="{{ route('moods.index') }}">Clear all</a>
                                    </div>
                                @endif

                                @forelse($moods as $mood)
                                    @php
                                        $moodLabel = $mood->mood_label ?: match ((int) $mood->mood_score) {
                                            5 => 'Calm',
                                            4 => 'Grateful',
                                            3 => 'Resting',
                                            2 => 'Restless',
                                            default => 'Heavy',
                                        };
                                        $visual = match (strtolower($moodLabel)) {
                                            'calm', 'happy' => [
                                                'icon' => 'spa',
                                                'iconBg' => 'bg-secondary/15 text-secondary',
                                                'badge' => 'bg-secondary-fixed/30 text-on-secondary-fixed',
                                                'filled' => true,
                                            ],
                                            'grateful', 'grounded' => [
                                                'icon' => 'favorite',
                                                'iconBg' => 'bg-primary-fixed text-primary',
                                                'badge' => 'bg-primary-fixed-dim/40 text-on-primary-fixed-variant',
                                                'filled' => true,
                                            ],
                                            'resting', 'down' => [
                                                'icon' => 'bedtime',
                                                'iconBg' => 'bg-tertiary-fixed text-tertiary',
                                                'badge' => 'bg-tertiary-fixed/70 text-on-tertiary-fixed-variant',
                                                'filled' => true,
                                            ],
                                            'restless', 'tense', 'anxious' => [
                                                'icon' => 'air',
                                                'iconBg' => 'bg-surface-container text-outline',
                                                'badge' => 'bg-surface-container text-outline',
                                                'filled' => false,
                                            ],
                                            default => [
                                                'icon' => 'cloud',
                                                'iconBg' => 'bg-error-container/70 text-on-error-container',
                                                'badge' => 'bg-error-container/70 text-on-error-container',
                                                'filled' => false,
                                            ],
                                        };
                                        $entryDateLabel = $mood->created_at->isToday()
                                            ? 'Today, ' . $mood->created_at->format('M d')
                                            : ($mood->created_at->isYesterday()
                                                ? 'Yesterday, ' . $mood->created_at->format('M d')
                                                : $mood->created_at->format('l, M d'));
                                        $entryTitle = $mood->title ?: "{$moodLabel} Reflection";
                                        $entryTags = is_array($mood->tags) ? $mood->tags : [];
                                    @endphp
                                    <article class="reflection-entry group bg-surface-container-lowest rounded-3xl p-6 shadow-sm hover:shadow-md transition-all flex flex-col gap-3 relative overflow-hidden" data-date="{{ $entryDateLabel }} • {{ $mood->created_at->format('H:i') }}" data-mood="{{ $moodLabel }}" data-notes="{{ $mood->notes ?? 'No written reflection added for this check-in.' }}" data-score="{{ $mood->mood_score }}" data-tags='@json($entryTags)' data-title="{{ $entryTitle }}">
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="flex items-center gap-3 min-w-0">
                                                <div class="w-9 h-9 rounded-full {{ $visual['iconBg'] }} flex items-center justify-center shrink-0">
                                                    <span class="material-symbols-outlined text-[20px]" @if($visual['filled']) style="font-variation-settings: 'FILL' 1;" @endif>{{ $visual['icon'] }}</span>
                                                </div>
                                                <div class="min-w-0">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <span class="font-title-md text-title-md text-on-surface font-semibold truncate">{{ $entryTitle }}</span>
                                                        <span class="px-2.5 py-0.5 rounded-full text-caption font-caption {{ $visual['badge'] }} font-medium">{{ $moodLabel }}</span>
                                                    </div>
                                                    <div class="flex flex-wrap items-center gap-2 text-outline text-caption font-caption mt-0.5">
                                                        <span>{{ $entryDateLabel }}</span>
                                                        <span>•</span>
                                                        <span>{{ $mood->created_at->format('H:i') }}</span>
                                                        <span>•</span>
                                                        <span>Mood {{ $mood->mood_score }}/5</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <button class="opacity-0 group-hover:opacity-100 p-2 rounded-full hover:bg-surface-container transition-opacity text-outline hover:text-on-surface shrink-0" onclick="openReflectionModal(this.closest('article'))" title="Read full reflection" type="button">
                                                <span class="material-symbols-outlined text-[18px]">more_horiz</span>
                                            </button>
                                        </div>

                                        @if($mood->notes)
                                            <p class="font-body-md text-body-md text-on-surface-variant line-clamp-2 pl-12">
                                                {{ $mood->notes }}
                                            </p>
                                        @endif

                                        <div class="flex flex-wrap items-center justify-between gap-2 pt-2 pl-12">
                                            <div class="flex flex-wrap items-center gap-2">
                                                @forelse($entryTags as $tag)
                                                    <span class="text-caption font-caption px-2.5 py-0.5 rounded-md bg-surface-container text-on-surface-variant">{{ $tag }}</span>
                                                @empty
                                                    <span class="text-caption font-caption px-2.5 py-0.5 rounded-md bg-surface-container-low text-outline">Daily Check-in</span>
                                                @endforelse
                                            </div>
                                            <button class="text-primary font-label-md text-label-md hover:text-primary-container flex items-center gap-1 transition-colors" onclick="openReflectionModal(this.closest('article'))" type="button">
                                                Read reflection
                                                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                                            </button>
                                        </div>
                                    </article>
                                @empty
                                    <div class="bg-surface-container-lowest rounded-3xl p-8 shadow-sm flex flex-col items-center justify-center text-center gap-3">
                                        <div class="w-12 h-12 rounded-2xl bg-surface-container-low flex items-center justify-center text-primary">
                                            <span class="material-symbols-outlined text-[26px]">auto_stories</span>
                                        </div>
                                        <div>
                                            <h4 class="font-title-md text-title-md text-on-surface font-semibold">
                                                {{ $hasActiveFilters ? 'No reflections match this filter' : 'Your reflection sanctuary is ready' }}
                                            </h4>
                                            <p class="font-body-md text-body-md text-on-surface-variant mt-1 max-w-md">
                                                {{ $hasActiveFilters ? 'Try clearing or adjusting your time range, date, or search filter.' : 'Select how you are feeling above and write one gentle thought to begin your timeline.' }}
                                            </p>
                                        </div>
                                        @if($hasActiveFilters)
                                            <a class="mt-1 px-4 py-2 rounded-full bg-surface-container text-primary font-label-md text-label-md hover:bg-primary hover:text-white transition-colors" href="{{ route('moods.index') }}">Reset Filters</a>
                                        @else
                                            <button class="mt-1 px-4 py-2 rounded-full bg-surface-container text-primary font-label-md text-label-md hover:bg-primary hover:text-white transition-colors" onclick="focusCheckinForm()" type="button">Write First Entry</button>
                                        @endif
                                    </div>
                                @endforelse
                            </div>
                        </section>

                        <!-- Secondary Column (~40%) -->
                        <aside class="lg:col-span-5 flex flex-col gap-6">
                            <!-- Weekly Mood Flow / Sparkline Sanctuary Card -->
                            <div class="bg-surface-container-lowest rounded-3xl p-6 sm:p-7 shadow-sm relative overflow-hidden">
                                <div class="flex items-start justify-between gap-2 mb-4">
                                    <div>
                                        <span class="text-caption font-caption text-outline uppercase tracking-wider block">7-Day Trend</span>
                                        <h3 class="font-headline-sm text-headline-sm text-on-surface mt-0.5">Weekly Emotional Rhythm</h3>
                                    </div>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-secondary/10 text-secondary text-caption font-label-md shrink-0">
                                        <span class="material-symbols-outlined text-[14px]">trending_up</span>
                                        {{ $trendBadgeText }}
                                    </span>
                                </div>

                                <!-- Minimalist Wave Data Visualisation -->
                                <div class="relative py-2">
                                    <svg class="w-full h-28 overflow-visible" fill="none" viewBox="0 0 340 120" xmlns="http://www.w3.org/2000/svg">
                                        <defs>
                                            <linearGradient id="emphatiaMoodGradient" x1="0%" x2="100%" y1="0%" y2="0%">
                                                <stop offset="0%" stop-color="#5B5FE3"></stop>
                                                <stop offset="60%" stop-color="#20b2aa"></stop>
                                                <stop offset="100%" stop-color="#1FB6A6"></stop>
                                            </linearGradient>
                                            <linearGradient id="emphatiaAreaGlow" x1="0%" x2="0%" y1="0%" y2="100%">
                                                <stop offset="0%" stop-color="#5B5FE3" stop-opacity="0.18"></stop>
                                                <stop offset="100%" stop-color="#1FB6A6" stop-opacity="0.0"></stop>
                                            </linearGradient>
                                        </defs>
                                        <!-- Subtle horizontal guides -->
                                        <line opacity="0.6" stroke="#E2E8F0" stroke-dasharray="3 3" x1="0" x2="340" y1="20" y2="20"></line>
                                        <line opacity="0.6" stroke="#E2E8F0" stroke-dasharray="3 3" x1="0" x2="340" y1="65" y2="65"></line>
                                        <line opacity="0.6" stroke="#E2E8F0" stroke-dasharray="3 3" x1="0" x2="340" y1="105" y2="105"></line>
                                        <!-- Flow Area Fill -->
                                        <path d="{{ $svgAreaPath }}" fill="url(#emphatiaAreaGlow)"></path>
                                        <!-- Serene Continuous Curve -->
                                        <path d="{{ $svgLinePath }}" stroke="url(#emphatiaMoodGradient)" stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5"></path>
                                        <!-- Data Nodes -->
                                        @foreach($weeklyPoints as $index => $point)
                                            @if($index === 6)
                                                <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" fill="#1FB6A6" fill-opacity="0.25" r="10"></circle>
                                                <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" fill="#1FB6A6" r="6">
                                                    <title>{{ $point['label'] }} ({{ $point['date'] }}): {{ $point['has_data'] ? $point['score'] . '/5' : 'No entry yet' }}</title>
                                                </circle>
                                            @else
                                                <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" fill="#ffffff" r="4" stroke="{{ $point['color'] }}" stroke-width="2">
                                                    <title>{{ $point['label'] }} ({{ $point['date'] }}): {{ $point['has_data'] ? $point['score'] . '/5' : 'No entry' }}</title>
                                                </circle>
                                            @endif
                                        @endforeach
                                    </svg>
                                    <!-- Day Axis -->
                                    <div class="flex justify-between text-outline text-[11px] font-caption pt-2 px-1">
                                        @foreach($weeklyPoints as $index => $point)
                                            <span class="{{ $index === 6 ? 'font-bold text-secondary' : '' }}">{{ $point['label'] }}</span>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Insight pill beneath wave -->
                                <div class="mt-4 flex items-center justify-between gap-2 bg-surface-container-low/70 rounded-2xl p-3.5">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <div class="w-8 h-8 rounded-xl bg-surface-container-lowest flex items-center justify-center text-primary shadow-xs shrink-0">
                                            <span class="material-symbols-outlined text-[18px]">psychology</span>
                                        </div>
                                        <div class="min-w-0">
                                            <span class="text-caption font-caption text-outline block leading-none">Dominant State</span>
                                            <span class="font-label-md text-label-md text-on-surface font-semibold truncate block mt-0.5">
                                                @if($dominantMoodDays > 0)
                                                    {{ $dominantMoodLabel }} ({{ $dominantMoodDays }} {{ \Illuminate\Support\Str::plural('day', $dominantMoodDays) }})
                                                @else
                                                    Awaiting check-ins
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                    <span class="text-caption font-caption px-2.5 py-0.5 rounded-full bg-secondary-fixed/40 text-on-secondary-fixed font-medium shrink-0">{{ $weeklyStatus }}</span>
                                </div>
                            </div>

                            <!-- Psychologist Prompt Card (Direct Care Integration) -->
                            <div class="relative bg-surface-container-lowest rounded-3xl p-6 sm:p-7 shadow-sm overflow-hidden">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="relative">
                                        <img alt="Gladys Fredelina" class="w-12 h-12 rounded-full object-cover shadow-sm ring-2 ring-primary/10" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDzmkp5jjjh08PKW_b8MGlN-B0ZW_s25ZEVzj0CFK_aclm9ahEsllUYlrdoFFwHnZWlFqiKzzdb4gttaI4wQOYSb1FbGPBhIzJ5kpQXlLeIqUjXyzMJ6uNhW2YFpp7rDrrwn2wNXq1UQ9LMpxZZmAIW-hibHrtQN0PWwXMNbRbJOzIbTxxtCf9H8WmYUkbwR0aujWladjdmv7U5Xn2JPXu6IB1HR3AF_XQM7fQUmVSjeZD3Yt1rM9EmPA">
                                        <div class="absolute bottom-0 right-0 w-3.5 h-3.5 rounded-full bg-secondary border-2 border-white"></div>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-1.5">
                                            <span class="font-title-md text-title-md text-on-surface font-semibold">Gladys Fredelina</span>
                                            <span class="material-symbols-outlined text-primary text-[16px]" title="Licensed Clinical Psychologist">verified</span>
                                        </div>
                                        <span class="text-caption font-caption text-secondary font-medium">Your Dedicated Psychologist</span>
                                    </div>
                                </div>

                                <!-- Inquiry Bubble -->
                                <div class="bg-surface-container-low rounded-2xl p-4 mb-4 relative">
                                    <span class="text-caption font-caption text-primary font-semibold tracking-wider uppercase block mb-1">Session Preparation Prompt</span>
                                    <blockquote class="font-body-md text-body-md text-on-surface italic">
                                        "Notice when your shoulders drop today. What brought that subtle sense of safety to your physical body?"
                                    </blockquote>
                                </div>

                                <div class="flex flex-col gap-2.5">
                                    <button class="w-full py-2.5 px-4 rounded-xl bg-surface-container text-primary font-label-md text-label-md hover:bg-primary hover:text-on-primary transition-all flex items-center justify-center gap-2" onclick="answerPsychologistPrompt()" type="button">
                                        <span class="material-symbols-outlined text-[18px]">edit_note</span>
                                        Answer Prompt for Next Session
                                    </button>
                                    <button class="w-full py-2 px-4 rounded-xl text-outline hover:text-on-surface font-caption text-caption transition-colors flex items-center justify-center gap-1.5" onclick="exportReflectionsSummary()" type="button">
                                        <span class="material-symbols-outlined text-[16px]">file_upload</span>
                                        Export Reflections for Gladys (Summary)
                                    </button>
                                </div>
                            </div>

                            <!-- Mindful Micro-Tool Sanctuary Tile -->
                            <div class="bg-gradient-to-br from-primary-container/10 via-surface-container-low to-secondary-container/20 rounded-3xl p-6 shadow-sm flex items-center justify-between">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-11 h-11 rounded-2xl bg-surface-container-lowest flex items-center justify-center text-primary shadow-xs">
                                        <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">air</span>
                                    </div>
                                    <div>
                                        <h4 class="font-title-md text-title-md text-on-surface font-semibold">2-Minute Breath Anchor</h4>
                                        <p class="font-caption text-caption text-on-surface-variant">Reset autonomic nervous system</p>
                                    </div>
                                </div>
                                <button class="w-9 h-9 rounded-full bg-surface-container-lowest text-primary shadow-xs flex items-center justify-center hover:scale-105 active:scale-95 transition-transform" onclick="openBreathModal()" title="Start breathing exercise" type="button">
                                    <span class="material-symbols-outlined text-[20px]">play_arrow</span>
                                </button>
                            </div>
                        </aside>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Reflection Reader Modal -->
    <div class="hidden fixed inset-0 z-50 bg-on-surface/40 backdrop-blur-xs items-center justify-center p-4" id="reflectionModal" onclick="if (event.target === this) closeReflectionModal()">
        <div class="w-full max-w-lg rounded-3xl bg-surface-container-lowest p-6 sm:p-7 shadow-xl flex flex-col gap-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="px-2.5 py-0.5 rounded-full text-caption font-caption bg-secondary-fixed/40 text-on-secondary-fixed font-medium" id="modalMoodBadge">Calm</span>
                        <span class="text-caption font-caption text-outline" id="modalEntryDate"></span>
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-on-surface" id="modalEntryTitle"></h3>
                </div>
                <button class="p-1.5 rounded-full hover:bg-surface-container text-outline hover:text-on-surface transition-colors" onclick="closeReflectionModal()" type="button">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
            <div class="rounded-2xl bg-surface-container-low/70 p-4 text-on-surface-variant font-body-md text-body-md whitespace-pre-line leading-relaxed" id="modalEntryNotes"></div>
            <div class="flex flex-wrap gap-2" id="modalEntryTags"></div>
            <div class="flex justify-end pt-1">
                <button class="px-5 py-2 rounded-full bg-surface-container text-primary font-label-md text-label-md hover:bg-primary hover:text-white transition-colors" onclick="closeReflectionModal()" type="button">Close</button>
            </div>
        </div>
    </div>

    <!-- 2-Minute Breath Anchor Modal -->
    <div class="hidden fixed inset-0 z-50 bg-on-surface/40 backdrop-blur-xs items-center justify-center p-4" id="breathModal" onclick="if (event.target === this) closeBreathModal()">
        <div class="w-full max-w-md rounded-3xl bg-surface-container-lowest p-7 shadow-xl flex flex-col items-center text-center gap-5">
            <div class="w-full flex items-center justify-between">
                <span class="text-caption font-caption text-primary uppercase tracking-wider font-semibold">2-Minute Breath Anchor</span>
                <button class="p-1.5 rounded-full hover:bg-surface-container text-outline hover:text-on-surface transition-colors" onclick="closeBreathModal()" type="button">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
            <div class="relative w-36 h-36 flex items-center justify-center my-2">
                <div class="w-32 h-32 rounded-full bg-gradient-to-tr from-primary-container/25 to-secondary/25 transition-transform duration-1000 ease-in-out flex items-center justify-center" id="breathCircle">
                    <div class="w-20 h-20 rounded-full bg-gradient-to-tr from-primary-container to-secondary text-white flex flex-col items-center justify-center shadow-md">
                        <span class="text-[20px] font-bold" id="breathCountdown">02:00</span>
                    </div>
                </div>
            </div>
            <div>
                <h4 class="font-headline-sm text-headline-sm text-on-surface" id="breathPhaseText">Ready to begin</h4>
                <p class="font-body-md text-body-md text-on-surface-variant mt-1">Follow a calm 4-4-4-4 box breathing rhythm.</p>
            </div>
            <div class="flex items-center gap-3">
                <button class="px-6 py-2.5 rounded-full bg-gradient-to-r from-primary-container to-secondary text-white font-label-md text-label-md shadow-md shadow-primary/20" id="breathStartBtn" onclick="toggleBreathSession()" type="button">Start Breathing</button>
            </div>
        </div>
    </div>

    <!-- Interactive Scripts -->
    <script>
        let isSidebarCollapsed = false;

        function toggleSidebar() {
            isSidebarCollapsed = !isSidebarCollapsed;
            const sidebar = document.getElementById('mainSidebar');
            const mainContent = document.getElementById('mainContent');
            const mainHeader = document.getElementById('mainHeader');
            const collapseIcon = document.getElementById('collapseIcon');
            const sidebarTexts = document.querySelectorAll('.sidebar-text');

            if (isSidebarCollapsed) {
                sidebar.classList.remove('w-60');
                sidebar.classList.add('w-[72px]', 'px-2');
                mainContent.classList.remove('pl-60');
                mainContent.classList.add('pl-[72px]');
                mainHeader.classList.remove('left-60');
                mainHeader.classList.add('left-[72px]');
                collapseIcon.innerText = 'keyboard_double_arrow_right';
                sidebarTexts.forEach(el => el.classList.add('hidden'));
            } else {
                sidebar.classList.remove('w-[72px]', 'px-2');
                sidebar.classList.add('w-60', 'px-3');
                mainContent.classList.remove('pl-[72px]');
                mainContent.classList.add('pl-60');
                mainHeader.classList.remove('left-[72px]');
                mainHeader.classList.add('left-60');
                collapseIcon.innerText = 'keyboard_double_arrow_left';
                sidebarTexts.forEach(el => el.classList.remove('hidden'));
            }
        }

        function updateRealtimeClock() {
            const now = new Date();
            const options = { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit', hour12: false };
            const dateElement = document.getElementById('realtime-date');
            if (dateElement) {
                dateElement.innerText = now.toLocaleDateString('en-US', options);
            }
        }

        function selectMoodButton(button, score, moodName) {
            const allButtons = document.querySelectorAll('#moodSelectorGroup .mood-option');
            allButtons.forEach(btn => {
                btn.setAttribute('data-selected', 'false');
                btn.classList.remove('shadow-sm', 'shadow-primary/10');
                btn.classList.add('shadow-xs', 'hover:bg-surface-container-low');

                const bg = btn.querySelector('.mood-active-bg');
                if (bg) bg.remove();

                const dot = btn.querySelector('.mood-active-dot');
                if (dot) dot.remove();

                const iconWrap = btn.querySelector('.mood-icon-wrap');
                if (iconWrap) {
                    iconWrap.classList.remove('bg-surface-container-lowest', 'text-primary', 'shadow-xs');
                    iconWrap.classList.add('bg-surface-container-low', 'text-on-surface-variant');
                }

                const icon = btn.querySelector('.material-symbols-outlined');
                if (icon) icon.style.fontVariationSettings = "'FILL' 0";

                const label = btn.querySelector('.mood-label-text');
                if (label) {
                    label.classList.remove('text-primary', 'font-semibold');
                    label.classList.add('text-on-surface', 'font-medium');
                }
            });

            button.setAttribute('data-selected', 'true');
            button.classList.remove('shadow-xs', 'hover:bg-surface-container-low');
            button.classList.add('shadow-sm', 'shadow-primary/10');

            const gradient = document.createElement('div');
            gradient.className = 'mood-active-bg absolute inset-0 bg-gradient-to-b from-primary/5 to-secondary/10 pointer-events-none';
            button.prepend(gradient);

            const dot = document.createElement('div');
            dot.className = 'mood-active-dot absolute top-2 right-2 w-1.5 h-1.5 rounded-full bg-secondary';
            button.appendChild(dot);

            const iconWrap = button.querySelector('.mood-icon-wrap');
            if (iconWrap) {
                iconWrap.classList.remove('bg-surface-container-low', 'text-on-surface-variant');
                iconWrap.classList.add('bg-surface-container-lowest', 'text-primary', 'shadow-xs');
            }

            const icon = button.querySelector('.material-symbols-outlined');
            if (icon) icon.style.fontVariationSettings = "'FILL' 1";

            const label = button.querySelector('.mood-label-text');
            if (label) {
                label.classList.remove('text-on-surface', 'font-medium');
                label.classList.add('text-primary', 'font-semibold');
            }

            document.getElementById('moodScoreInput').value = score;
            document.getElementById('moodLabelInput').value = moodName;
        }

        function syncTagInputs() {
            const container = document.getElementById('selectedTagsContainer');
            container.innerHTML = '';
            document.querySelectorAll('#tagChipsContainer .tag-chip[data-active="true"]').forEach(chip => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'tags[]';
                input.value = chip.getAttribute('data-tag');
                container.appendChild(input);
            });
        }

        function toggleTag(tagBtn) {
            const isActive = tagBtn.getAttribute('data-active') === 'true';
            const tagName = tagBtn.getAttribute('data-tag');

            if (isActive) {
                tagBtn.setAttribute('data-active', 'false');
                tagBtn.classList.remove('bg-secondary/10', 'text-secondary');
                tagBtn.classList.add('bg-surface-container', 'text-on-surface-variant', 'hover:text-on-surface');
                tagBtn.innerText = tagName;
            } else {
                tagBtn.setAttribute('data-active', 'true');
                tagBtn.classList.remove('bg-surface-container', 'text-on-surface-variant', 'hover:text-on-surface');
                tagBtn.classList.add('bg-secondary/10', 'text-secondary');
                tagBtn.innerText = '✦ ' + tagName;
            }
            syncTagInputs();
        }

        function toggleCustomTagInput() {
            const wrapper = document.getElementById('customTagWrapper');
            const input = document.getElementById('customTagInput');
            wrapper.classList.toggle('hidden');
            wrapper.classList.toggle('flex');
            if (!wrapper.classList.contains('hidden')) {
                input.focus();
            }
        }

        function addCustomTag() {
            const input = document.getElementById('customTagInput');
            const value = input.value.trim();
            if (!value) return;

            const existing = Array.from(document.querySelectorAll('#tagChipsContainer .tag-chip'))
                .find(el => el.getAttribute('data-tag').toLowerCase() === value.toLowerCase());

            if (existing) {
                if (existing.getAttribute('data-active') !== 'true') {
                    toggleTag(existing);
                }
            } else {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'tag-chip px-3 py-1.5 rounded-full text-caption font-label-md bg-secondary/10 text-secondary transition-all';
                btn.setAttribute('data-tag', value);
                btn.setAttribute('data-active', 'true');
                btn.innerText = '✦ ' + value;
                btn.onclick = () => toggleTag(btn);
                const addTriggerBtn = document.getElementById('addTriggerBtn');
                addTriggerBtn.parentNode.insertBefore(btn, addTriggerBtn);
                syncTagInputs();
            }

            input.value = '';
            toggleCustomTagInput();
        }

        function togglePopover(id) {
            const popovers = ['filterPopover', 'calendarPopover'];
            popovers.forEach(popId => {
                const el = document.getElementById(popId);
                if (!el) return;
                if (popId === id) {
                    el.classList.toggle('hidden');
                } else {
                    el.classList.add('hidden');
                }
            });
        }

        function focusCheckinForm() {
            const card = document.getElementById('checkinCard');
            const titleInput = document.getElementById('journalTitleInput');
            if (card) card.scrollIntoView({ behavior: 'smooth', block: 'center' });
            if (titleInput) setTimeout(() => titleInput.focus(), 300);
        }

        function answerPsychologistPrompt() {
            const titleInput = document.getElementById('journalTitleInput');
            const notesInput = document.getElementById('journalNotesInput');
            if (titleInput) {
                titleInput.value = 'Session Prep: Sense of physical safety';
            }
            if (notesInput) {
                notesInput.placeholder = 'Reflect on when your shoulders dropped today and what made you feel safe...';
                notesInput.focus();
            }
            document.getElementById('checkinCard')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function exportReflectionsSummary() {
            const entries = Array.from(document.querySelectorAll('.reflection-entry'));
            const lines = [
                'EMPHATIA MOOD JOURNAL SUMMARY',
                'Generated: ' + new Date().toLocaleString(),
                '========================================',
                '',
            ];

            if (entries.length === 0) {
                lines.push('No reflections recorded yet.');
            } else {
                entries.forEach((entry, idx) => {
                    const tags = JSON.parse(entry.getAttribute('data-tags') || '[]');
                    lines.push(`${idx + 1}. ${entry.getAttribute('data-title')} [${entry.getAttribute('data-mood')} - ${entry.getAttribute('data-score')}/5]`);
                    lines.push(`   Date: ${entry.getAttribute('data-date')}`);
                    if (tags.length > 0) {
                        lines.push(`   Triggers: ${tags.join(', ')}`);
                    }
                    lines.push(`   Reflection: ${entry.getAttribute('data-notes')}`);
                    lines.push('');
                });
            }

            const blob = new Blob([lines.join('\n')], { type: 'text/plain;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'emphatia-mood-reflections.txt';
            document.body.appendChild(a);
            a.click();
            a.remove();
            URL.revokeObjectURL(url);
        }

        function openReflectionModal(articleEl) {
            if (!articleEl) return;
            document.getElementById('modalMoodBadge').innerText = articleEl.getAttribute('data-mood') || '';
            document.getElementById('modalEntryDate').innerText = articleEl.getAttribute('data-date') || '';
            document.getElementById('modalEntryTitle').innerText = articleEl.getAttribute('data-title') || '';
            document.getElementById('modalEntryNotes').innerText = articleEl.getAttribute('data-notes') || '';

            const tagsContainer = document.getElementById('modalEntryTags');
            tagsContainer.innerHTML = '';
            const tags = JSON.parse(articleEl.getAttribute('data-tags') || '[]');
            tags.forEach(tag => {
                const span = document.createElement('span');
                span.className = 'text-caption font-caption px-2.5 py-1 rounded-md bg-surface-container text-on-surface-variant';
                span.innerText = tag;
                tagsContainer.appendChild(span);
            });

            const modal = document.getElementById('reflectionModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeReflectionModal() {
            const modal = document.getElementById('reflectionModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // 2-Minute Breath Anchor Timer
        let breathTimer = null;
        let breathSecondsLeft = 120;

        function openBreathModal() {
            const modal = document.getElementById('breathModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeBreathModal() {
            stopBreathSession();
            const modal = document.getElementById('breathModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function stopBreathSession() {
            if (breathTimer) {
                clearInterval(breathTimer);
                breathTimer = null;
            }
            breathSecondsLeft = 120;
            document.getElementById('breathCountdown').innerText = '02:00';
            document.getElementById('breathPhaseText').innerText = 'Ready to begin';
            document.getElementById('breathStartBtn').innerText = 'Start Breathing';
            document.getElementById('breathCircle').style.transform = 'scale(1)';
        }

        function toggleBreathSession() {
            if (breathTimer) {
                stopBreathSession();
                return;
            }
            document.getElementById('breathStartBtn').innerText = 'Stop';
            updateBreathUI();
            breathTimer = setInterval(() => {
                breathSecondsLeft--;
                if (breathSecondsLeft <= 0) {
                    stopBreathSession();
                    document.getElementById('breathPhaseText').innerText = 'Session complete — well done';
                    return;
                }
                updateBreathUI();
            }, 1000);
        }

        function updateBreathUI() {
            const mins = String(Math.floor(breathSecondsLeft / 60)).padStart(2, '0');
            const secs = String(breathSecondsLeft % 60).padStart(2, '0');
            document.getElementById('breathCountdown').innerText = `${mins}:${secs}`;

            const cyclePos = (120 - breathSecondsLeft) % 16;
            const phaseEl = document.getElementById('breathPhaseText');
            const circle = document.getElementById('breathCircle');
            if (cyclePos < 4) {
                phaseEl.innerText = 'Inhale slowly...';
                circle.style.transform = 'scale(1.15)';
            } else if (cyclePos < 8) {
                phaseEl.innerText = 'Hold gently...';
                circle.style.transform = 'scale(1.15)';
            } else if (cyclePos < 12) {
                phaseEl.innerText = 'Exhale softly...';
                circle.style.transform = 'scale(0.92)';
            } else {
                phaseEl.innerText = 'Rest & pause...';
                circle.style.transform = 'scale(0.92)';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateRealtimeClock();
            syncTagInputs();
            setInterval(updateRealtimeClock, 60000);

            document.getElementById('customTagInput')?.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    addCustomTag();
                }
            });

            document.addEventListener('click', (e) => {
                const filterPop = document.getElementById('filterPopover');
                const filterBtn = document.getElementById('filterToggleBtn');
                const calPop = document.getElementById('calendarPopover');
                const calBtn = document.getElementById('calendarToggleBtn');
                if (filterPop && !filterPop.contains(e.target) && !filterBtn.contains(e.target)) {
                    filterPop.classList.add('hidden');
                }
                if (calPop && !calPop.contains(e.target) && !calBtn.contains(e.target)) {
                    calPop.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>
