@php
    use App\Helpers\MenuHelper;
    $menuGroups = MenuHelper::getMenuGroups();

    // Get current path
    $currentPath = request()->path();

    // Detect active course & meeting IDs for automatic dropdown expansion
    $activeCourseId = null;
    $activeMeetingId = null;

    $route = request()->route();
    if ($route) {
        $meetingParam = $route->parameter('meeting');
        $quizParam = $route->parameter('quiz');
        $courseParam = $route->parameter('course');

        if ($meetingParam) {
            if ($meetingParam instanceof \App\Models\CourseMeeting) {
                $activeMeetingId = $meetingParam->id;
                $activeCourseId = $meetingParam->course_id;
            } else {
                $mModel = \App\Models\CourseMeeting::find($meetingParam);
                if ($mModel) {
                    $activeMeetingId = $mModel->id;
                    $activeCourseId = $mModel->course_id;
                }
            }
        } elseif ($quizParam) {
            if ($quizParam instanceof \App\Models\Quiz) {
                $activeMeetingId = $quizParam->course_meeting_id;
                $activeCourseId = $quizParam->meeting?->course_id;
            } else {
                $qModel = \App\Models\Quiz::find($quizParam);
                if ($qModel) {
                    $activeMeetingId = $qModel->course_meeting_id;
                    $activeCourseId = $qModel->meeting?->course_id;
                }
            }
        } elseif ($courseParam) {
            if ($courseParam instanceof \App\Models\Course) {
                $activeCourseId = $courseParam->id;
            } else {
                $activeCourseId = (int)$courseParam;
            }
        }
    }
@endphp

<aside id="sidebar"
    class="fixed flex flex-col mt-0 top-0 px-5 left-0 bg-white dark:bg-gray-900 dark:border-gray-800 text-gray-900 h-screen transition-all duration-300 ease-in-out z-99999 border-r border-gray-200"
    x-data="{
        openSubmenus: {},
        openCourseSubmenus: {},
        currentUrl: window.location.pathname,
        init() {
            this.initializeActiveMenus();
        },
        initializeActiveMenus() {
            this.currentUrl = window.location.pathname;
            const currentPath = window.location.pathname.replace(/^\//, '');
            const activeCourseId = {{ $activeCourseId ? $activeCourseId : 'null' }};
            const activeMeetingId = {{ $activeMeetingId ? $activeMeetingId : 'null' }};

            @foreach ($menuGroups as $groupIndex => $menuGroup)
                @foreach ($menuGroup['items'] as $itemIndex => $item)
                    @if (isset($item['subItems']))
                        @foreach ($item['subItems'] as $subItem)
                            if (currentPath === '{{ ltrim($subItem['path'], '/') }}' ||
                                window.location.pathname === '{{ $subItem['path'] }}' ||
                                window.location.pathname.startsWith('{{ $subItem['path'] }}/') ||
                                (activeCourseId && {{ $subItem['course_id'] ?? 'null' }} == activeCourseId)) {
                                
                                this.openSubmenus['{{ $groupIndex }}-{{ $itemIndex }}'] = true;
                                if (activeCourseId && {{ $subItem['course_id'] ?? 'null' }} == activeCourseId) {
                                    this.openCourseSubmenus[{{ $subItem['course_id'] }}] = true;
                                }
                            }
                            @if (!empty($subItem['subItems']))
                                @foreach ($subItem['subItems'] as $meetingSub)
                                    if (currentPath === '{{ ltrim($meetingSub['path'], '/') }}' ||
                                        window.location.pathname === '{{ $meetingSub['path'] }}' ||
                                        (activeMeetingId && {{ $meetingSub['meeting_id'] ?? 'null' }} == activeMeetingId)) {
                                        
                                        this.openSubmenus['{{ $groupIndex }}-{{ $itemIndex }}'] = true;
                                        if ('{{ $subItem['course_id'] ?? '' }}') {
                                            this.openCourseSubmenus[{{ $subItem['course_id'] }}] = true;
                                        }
                                    }
                                @endforeach
                            @endif
                        @endforeach
                    @endif
                @endforeach
            @endforeach
        },
        toggleSubmenu(groupIndex, itemIndex) {
            const key = groupIndex + '-' + itemIndex;
            this.openSubmenus[key] = !this.openSubmenus[key];
        },
        isSubmenuOpen(groupIndex, itemIndex) {
            const key = groupIndex + '-' + itemIndex;
            return this.openSubmenus[key] || false;
        },
        isActive(path) {
            if (!path) return false;
            const current = (this.currentUrl || window.location.pathname).replace(/\/$/, '');
            const target = path.replace(/\/$/, '');
            if (current === target) return true;
            if (target !== '/dosen' && target !== '/student' && target !== '/admin' && target !== '/dosen/courses' && target !== '/student/courses' && target !== '/admin/courses') {
                return current.startsWith(target + '/');
            }
            return false;
        }
    }"
    @spa-navigated.window="initializeActiveMenus(); $store.sidebar.setMobileOpen(false)"
    @popstate.window="initializeActiveMenus(); $store.sidebar.setMobileOpen(false)"
    @click="if ($event.target.closest('a')) $store.sidebar.setMobileOpen(false)"
    :class="{
        'w-[290px]': $store.sidebar.isExpanded || $store.sidebar.isMobileOpen || $store.sidebar.isHovered,
        'w-[90px]': !$store.sidebar.isExpanded && !$store.sidebar.isHovered,
        'translate-x-0': $store.sidebar.isMobileOpen,
        '-translate-x-full xl:translate-x-0': !$store.sidebar.isMobileOpen
    }"
    @mouseenter="if (!$store.sidebar.isExpanded) $store.sidebar.setHovered(true)"
    @mouseleave="$store.sidebar.setHovered(false)">
    <!-- Logo Section -->
    <div class="pt-6 pb-4 flex items-center"
        :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ?
        'xl:justify-center' :
        'justify-center'">
        <a href="/" class="flex items-center justify-center w-full">
            <img x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                src="{{ asset('images/logo/lms-teknik-mesin-logo.png') }}" alt="LMS Teknik Mesin Logo" class="dark:hidden h-20 w-auto max-w-[240px] object-contain transition-all duration-200" />
            <img x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                src="{{ asset('images/logo/lms-teknik-mesin-logo-dark.png') }}" alt="LMS Teknik Mesin Logo" class="hidden dark:block h-20 w-auto max-w-[240px] object-contain transition-all duration-200" />
            <img x-show="!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen"
                src="{{ asset('images/logo/lms-teknik-mesin-icon.png') }}" alt="LMS Teknik Mesin Icon" class="h-12 w-12 object-contain transition-all duration-200" />
        </a>
    </div>

    <!-- Navigation Menu -->
    <div class="flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar">
        <nav class="mb-6">
            <div class="flex flex-col gap-4">
                @foreach ($menuGroups as $groupIndex => $menuGroup)
                    <div>
                        <!-- Menu Group Title -->
                        <h2 class="mb-4 text-xs uppercase flex leading-[20px] text-gray-400"
                            :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ?
                            'lg:justify-center' : 'justify-start'">
                            <template
                                x-if="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen">
                                <span>{{ $menuGroup['title'] }}</span>
                            </template>
                            <template x-if="!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                  <path fill-rule="evenodd" clip-rule="evenodd" d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z" fill="currentColor"/>
                                </svg>
                            </template>
                        </h2>

                        <!-- Menu Items -->
                        <ul class="flex flex-col gap-1">
                            @foreach ($menuGroup['items'] as $itemIndex => $item)
                                <li>
                                    @if (isset($item['subItems']))
                                        <!-- Menu Item with Submenu (Level 1) -->
                                        <div class="menu-item group w-full flex items-center justify-between"
                                            :class="[
                                                (isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) || isActive('{{ $item['path'] ?? '' }}') || ({{ $activeCourseId ? 'true' : 'false' }} && '{{ $item['name'] }}' === 'Course Saya')) ?
                                                'menu-item-active' : 'menu-item-inactive',
                                                !$store.sidebar.isExpanded && !$store.sidebar.isHovered ?
                                                'xl:justify-center' : 'xl:justify-start'
                                            ]">

                                            @if (isset($item['path']))
                                                <!-- Link to Main Courses Page -->
                                                <a href="{{ $item['path'] }}" class="flex items-center gap-3 flex-1 min-w-0 py-1"
                                                   @click="if (!$store.sidebar.isExpanded) $store.sidebar.setMobileOpen(false)">
                                                    <span :class="(isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) || isActive('{{ $item['path'] }}')) ?
                                                            'menu-item-icon-active' : 'menu-item-icon-inactive'">
                                                        {!! MenuHelper::getIconSvg($item['icon']) !!}
                                                    </span>

                                                    <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                                                        class="menu-item-text truncate font-bold">
                                                        {{ $item['name'] }}
                                                    </span>
                                                </a>
                                            @else
                                                <button type="button" @click="toggleSubmenu({{ $groupIndex }}, {{ $itemIndex }})" class="flex items-center gap-3 flex-1 min-w-0 py-1 text-left">
                                                    <span :class="isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) ?
                                                            'menu-item-icon-active' : 'menu-item-icon-inactive'">
                                                        {!! MenuHelper::getIconSvg($item['icon']) !!}
                                                    </span>

                                                    <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                                                        class="menu-item-text truncate font-bold">
                                                        {{ $item['name'] }}
                                                    </span>
                                                </button>
                                            @endif

                                            <!-- Chevron Arrow Toggle -->
                                            <button type="button" @click.stop="toggleSubmenu({{ $groupIndex }}, {{ $itemIndex }})"
                                                class="p-1 rounded-md text-gray-400 hover:text-gray-600 dark:hover:text-white transition"
                                                x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                                                title="Toggle Dropdown">
                                                <svg class="w-5 h-5 transition-transform duration-200"
                                                    :class="{
                                                        'rotate-180 text-brand-500': isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }})
                                                    }"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </button>
                                        </div>

                                        <!-- Submenu (Level 2 Courses & Level 3 Meetings) -->
                                        <div x-show="isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) && ($store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen)">
                                            <ul class="mt-2 space-y-1.5 ml-7 border-l-2 border-gray-100 dark:border-gray-800 pl-2">
                                                @foreach ($item['subItems'] as $subItem)
                                                    @php
                                                        $hasMeetings = !empty($subItem['subItems']);
                                                        $isCourseActive = ($activeCourseId && isset($subItem['course_id']) && $activeCourseId == $subItem['course_id']) || request()->is(ltrim($subItem['path'], '/') . '*');
                                                    @endphp
                                                    <li class="space-y-1">
                                                        <div class="group w-full flex items-center justify-between rounded-lg px-2.5 py-1.5 transition text-xs font-medium {{ $isCourseActive ? 'bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 font-extrabold border border-indigo-200/60 dark:border-indigo-800/60' : 'text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white hover:bg-gray-50 dark:hover:bg-gray-800/50' }}">
                                                            <a href="{{ $subItem['path'] }}" class="flex-1 truncate py-0.5">
                                                                {{ $subItem['name'] }}
                                                            </a>

                                                            @if($hasMeetings)
                                                                <button type="button" @click.stop="openCourseSubmenus['{{ $subItem['course_id'] }}'] = !openCourseSubmenus['{{ $subItem['course_id'] }}']" class="p-1 rounded text-gray-400 hover:text-gray-600 dark:hover:text-white transition">
                                                                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180 text-indigo-600 dark:text-indigo-400': openCourseSubmenus['{{ $subItem['course_id'] }}'] }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                                    </svg>
                                                                </button>
                                                            @endif
                                                        </div>

                                                        @if($hasMeetings)
                                                            <!-- Level 3 Meetings Dropdown -->
                                                            <div x-show="openCourseSubmenus['{{ $subItem['course_id'] }}'] && ($store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen)" class="ml-3 pl-2.5 border-l-2 border-indigo-200/60 dark:border-indigo-800/60 space-y-1">
                                                                <ul class="space-y-1 text-[11px]">
                                                                    @foreach ($subItem['subItems'] as $meetingSub)
                                                                        @php
                                                                            $isMeetingActive = ($activeMeetingId && isset($meetingSub['meeting_id']) && $activeMeetingId == $meetingSub['meeting_id']) || request()->is(ltrim($meetingSub['path'], '/'));
                                                                        @endphp
                                                                        <li>
                                                                            <a href="{{ $meetingSub['path'] }}" class="block py-1.5 px-2.5 rounded-md transition font-medium {{ $isMeetingActive ? 'bg-indigo-600 text-white font-extrabold shadow-2xs' : 'text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                                                                                {{ $meetingSub['name'] }}
                                                                            </a>
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @else
                                        <!-- Simple Menu Item -->
                                        <a href="{{ $item['path'] }}" class="menu-item group"
                                            :class="[
                                                isActive('{{ $item['path'] }}') ? 'menu-item-active' :
                                                'menu-item-inactive',
                                                (!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ?
                                                'xl:justify-center' :
                                                'justify-start'
                                            ]">

                                            <!-- Icon -->
                                            <span
                                                :class="isActive('{{ $item['path'] }}') ? 'menu-item-icon-active' :
                                                    'menu-item-icon-inactive'">
                                                {!! MenuHelper::getIconSvg($item['icon']) !!}
                                            </span>

                                            <!-- Text -->
                                            <span
                                                x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                                                class="menu-item-text flex items-center gap-2 font-bold">
                                                {{ $item['name'] }}
                                                @if (!empty($item['new']))
                                                    <span
                                                        class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-brand-500 text-white">
                                                        new
                                                    </span>
                                                @endif
                                            </span>
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </nav>

    </div>
</aside>

<!-- Mobile Overlay -->
<div x-show="$store.sidebar.isMobileOpen" @click="$store.sidebar.setMobileOpen(false)"
    class="fixed z-50 h-screen w-full bg-gray-900/50"></div>
