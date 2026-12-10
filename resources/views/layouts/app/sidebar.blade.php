<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>

    <body class="min-h-screen bg-slate-100 text-zinc-900">

        {{-- =========================================================
             MAIN SIDEBAR
        ========================================================== --}}
        <flux:sidebar
            sticky
            collapsible="mobile"
            class="mobile-sidebar border-e border-zinc-200 bg-white text-zinc-900"
        >
            <flux:sidebar.header>
                <x-app-logo
                    :sidebar="true"
                    href="{{ route('dashboard') }}"
                    wire:navigate
                />

                {{-- Close button on mobile --}}
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>


            {{-- =====================================================
                 MAIN NAVIGATION
            ====================================================== --}}
            <flux:sidebar.nav>

                <flux:sidebar.group
                    :heading="__('Navigation')"
                    class="grid"
                >

                    <flux:sidebar.item
                        icon="home"
                        :href="route('dashboard')"
                        :current="request()->routeIs('dashboard')"
                        wire:navigate
                    >
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="magnifying-glass"
                        :href="route('cars.index')"
                        :current="request()->routeIs('cars.*')"
                        wire:navigate
                    >
                        {{ __('Browse Cars') }}
                    </flux:sidebar.item>

                </flux:sidebar.group>


                {{-- =================================================
                     ADMIN NAVIGATION
                ================================================== --}}
                @if(auth()->user()?->role === 'administrator')

                    <flux:sidebar.group
                        :heading="__('Administrator')"
                        class="grid mt-4"
                    >

                        <flux:sidebar.item
                            :href="route('admin.index')"
                            :current="request()->routeIs('admin.index')"
                            wire:navigate
                        >
                            {{ __('Admin Dashboard') }}
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            :href="route('admin.cars.index')"
                            :current="request()->routeIs('admin.cars.*')"
                            wire:navigate
                        >
                            {{ __('Car Management') }}
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            :href="route('admin.pricing.index')"
                            :current="request()->routeIs('admin.pricing.*')"
                            wire:navigate
                        >
                            {{ __('Pricing Approvals') }}
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            :href="route('admin.logs.index')"
                            :current="request()->routeIs('admin.logs.*')"
                            wire:navigate
                        >
                            {{ __('Error Logs') }}
                        </flux:sidebar.item>

                    </flux:sidebar.group>

                @endif


                {{-- =================================================
                     ACCOUNT
                ================================================== --}}
                <flux:sidebar.group
                    :heading="__('Account')"
                    class="grid mt-4"
                >

                    <flux:sidebar.item
                        :href="route('profile.edit')"
                        :current="request()->routeIs('profile.edit')"
                        wire:navigate
                    >
                        {{ __('Profile & Favorites') }}
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        :href="route('security.edit')"
                        :current="request()->routeIs('security.edit')"
                        wire:navigate
                    >
                        {{ __('Security & Password') }}
                    </flux:sidebar.item>

                </flux:sidebar.group>

            </flux:sidebar.nav>


            <flux:spacer />


            {{-- Desktop account menu --}}
            <x-desktop-user-menu
                class="hidden lg:block"
                :name="auth()->user()->name"
            />

        </flux:sidebar>



        {{-- =========================================================
             MOBILE TOP HEADER
        ========================================================== --}}
        <flux:header
            class="lg:hidden border-b border-blue-700 !bg-blue-600 !text-white"
        >

            {{-- Hamburger --}}
            <flux:sidebar.toggle
                class="lg:hidden !size-11 !text-white cursor-pointer"
                icon="bars-2"
                inset="left"
                aria-label="Open navigation menu"
            />

            <flux:spacer />

            {{-- Logo --}}
            <x-app-logo
                href="{{ route('dashboard') }}"
                wire:navigate
            />

            <flux:spacer />


            {{-- Mobile user dropdown --}}
            <flux:dropdown position="bottom" align="end">

                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                    class="!text-white"
                />

                <flux:menu>

                    <div class="px-3 py-2">
                        <div class="font-semibold text-zinc-900">
                            {{ auth()->user()->name }}
                        </div>

                        <div class="text-sm text-zinc-500">
                            {{ auth()->user()->email }}
                        </div>
                    </div>

                    <flux:menu.separator />


                    <flux:menu.item
                        :href="route('profile.edit')"
                        wire:navigate
                    >
                        {{ __('Profile') }}
                    </flux:menu.item>


                    <flux:menu.item
                        :href="route('security.edit')"
                        wire:navigate
                    >
                        {{ __('Security & Password') }}
                    </flux:menu.item>


                    @if(auth()->user()?->role === 'administrator')

                        <flux:menu.separator />

                        <flux:menu.item
                            :href="route('admin.index')"
                            wire:navigate
                        >
                            {{ __('Admin Dashboard') }}
                        </flux:menu.item>

                    @endif


                    <flux:menu.separator />


                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                        class="w-full"
                    >
                        @csrf

                        <flux:menu.item
                            as="button"
                            type="submit"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>

                </flux:menu>

            </flux:dropdown>

        </flux:header>


        {{ $slot }}


        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist


        @fluxScripts

        <style>
            /*
            |--------------------------------------------------------------------------
            | SIDEBAR / HAMBURGER MENU COLOURS
            |--------------------------------------------------------------------------
            */

            /* Force white sidebar background */
            [data-flux-sidebar] {
                background-color: #ffffff !important;
                color: #18181b !important;
            }

            /*
            * Flux renders sidebar navigation internally as a navlist.
            * Force all navigation text/icons to dark zinc.
            */
            [data-flux-sidebar] [data-flux-navlist],
            [data-flux-sidebar] [data-flux-navlist] a,
            [data-flux-sidebar] [data-flux-navlist] button,
            [data-flux-sidebar] [data-flux-navlist] span,
            [data-flux-sidebar] [data-flux-navlist] div,
            [data-flux-sidebar] [data-flux-navlist] svg {
                color: #18181b !important;
            }

            /* Individual sidebar links */
            [data-flux-sidebar] [data-flux-navlist-item] {
                color: #18181b !important;
            }

            [data-flux-sidebar] [data-flux-navlist-item] * {
                color: #18181b !important;
            }

            /*
            * Group headings:
            * Navigation
            * Administrator
            * Account
            */
            [data-flux-sidebar] [data-flux-navlist] > div > div:first-child {
                color: #52525b !important;
            }

            /*
            * Current/active page
            */
            [data-flux-sidebar] [data-flux-navlist-item][data-current],
            [data-flux-sidebar] [data-flux-navlist-item][aria-current="page"] {
                color: #b45309 !important;
                font-weight: 600 !important;
            }

            [data-flux-sidebar] [data-flux-navlist-item][data-current] *,
            [data-flux-sidebar] [data-flux-navlist-item][aria-current="page"] * {
                color: #b45309 !important;
            }
        </style>

    </body>
</html>