<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
    <head>
        @include('partials.head')

        <style>
            [x-cloak] {
                display: none !important;
            }
        </style>
    </head>

    <body
        class="min-h-screen bg-slate-100 text-zinc-900"
        x-data="{ mobileMenuOpen: false }"
    >

        {{-- =========================================================
             DESKTOP SIDEBAR
        ========================================================== --}}
        <flux:sidebar
            sticky
            class="hidden lg:flex border-e border-zinc-200 bg-white"
        >

            <flux:sidebar.header>
                <x-app-logo
                    :sidebar="true"
                    href="{{ route('dashboard') }}"
                    wire:navigate
                />
            </flux:sidebar.header>


            <flux:sidebar.nav>

                {{-- Navigation --}}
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


                {{-- Administrator --}}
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


                {{-- Account --}}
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


            <x-desktop-user-menu
                class="hidden lg:block"
                :name="auth()->user()->name"
            />

        </flux:sidebar>



        {{-- =========================================================
             MOBILE HEADER
        ========================================================== --}}
        <flux:header
            class="lg:hidden border-b border-blue-700 !bg-blue-600 !text-white"
        >

            {{-- Custom hamburger button --}}
            <button
                type="button"
                @click="mobileMenuOpen = true"
                class="flex size-11 items-center justify-center text-white"
                aria-label="Open navigation menu"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.8"
                    stroke="currentColor"
                    class="size-7"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"
                    />
                </svg>
            </button>


            <flux:spacer />


            <x-app-logo
                href="{{ route('dashboard') }}"
                wire:navigate
            />


            <flux:spacer />


            {{-- Mobile user dropdown --}}
            <flux:dropdown
                position="bottom"
                align="end"
            >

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



        {{-- =========================================================
             CUSTOM MOBILE HAMBURGER DRAWER
        ========================================================== --}}
        <div
            x-cloak
            x-show="mobileMenuOpen"
            class="fixed inset-0 z-[100] lg:hidden"
            role="dialog"
            aria-modal="true"
        >

            {{-- Dark overlay --}}
            <div
                class="absolute inset-0 bg-black/40"
                @click="mobileMenuOpen = false"
            ></div>


            {{-- Drawer --}}
            <div
                x-show="mobileMenuOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="absolute inset-y-0 left-0 w-[82%] max-w-sm overflow-y-auto bg-white shadow-xl"
            >

                {{-- Drawer header --}}
                <div
                    class="flex items-center justify-between border-b border-zinc-200 px-5 py-4"
                >

                    <x-app-logo
                        href="{{ route('dashboard') }}"
                        wire:navigate
                    />

                    <button
                        type="button"
                        @click="mobileMenuOpen = false"
                        class="flex size-10 items-center justify-center rounded-lg text-zinc-900 hover:bg-zinc-100"
                        aria-label="Close navigation menu"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.8"
                            stroke="currentColor"
                            class="size-6"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6 18 18 6M6 6l12 12"
                            />
                        </svg>
                    </button>

                </div>



                <nav class="px-5 py-6">

                    {{-- =================================================
                         NAVIGATION
                    ================================================== --}}
                    <div>

                        <p
                            class="mb-3 text-sm font-semibold uppercase tracking-wide text-zinc-500"
                        >
                            Navigation
                        </p>


                        <a
                            href="{{ route('dashboard') }}"
                            wire:navigate
                            @click="mobileMenuOpen = false"
                            class="mb-2 flex items-center gap-3 rounded-lg px-3 py-3 text-base font-semibold
                                {{ request()->routeIs('dashboard')
                                    ? 'bg-amber-50 text-amber-700'
                                    : 'text-zinc-900 hover:bg-zinc-100' }}"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke="currentColor"
                                class="size-5"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"
                                />
                            </svg>

                            Dashboard
                        </a>


                        <a
                            href="{{ route('cars.index') }}"
                            wire:navigate
                            @click="mobileMenuOpen = false"
                            class="flex items-center gap-3 rounded-lg px-3 py-3 text-base font-semibold
                                {{ request()->routeIs('cars.*')
                                    ? 'bg-amber-50 text-amber-700'
                                    : 'text-zinc-900 hover:bg-zinc-100' }}"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke="currentColor"
                                class="size-5"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="m21 21-4.35-4.35m1.35-5.4a6.75 6.75 0 1 1-13.5 0 6.75 6.75 0 0 1 13.5 0Z"
                                />
                            </svg>

                            Browse Cars
                        </a>

                    </div>



                    {{-- =================================================
                         ADMINISTRATOR
                    ================================================== --}}
                    @if(auth()->user()?->role === 'administrator')

                        <div class="mt-8">

                            <p
                                class="mb-3 text-sm font-semibold uppercase tracking-wide text-zinc-500"
                            >
                                Administrator
                            </p>


                            <a
                                href="{{ route('admin.index') }}"
                                wire:navigate
                                @click="mobileMenuOpen = false"
                                class="block rounded-lg px-3 py-3 text-base font-semibold
                                    {{ request()->routeIs('admin.index')
                                        ? 'bg-amber-50 text-amber-700'
                                        : 'text-zinc-900 hover:bg-zinc-100' }}"
                            >
                                Admin Dashboard
                            </a>


                            <a
                                href="{{ route('admin.cars.index') }}"
                                wire:navigate
                                @click="mobileMenuOpen = false"
                                class="block rounded-lg px-3 py-3 text-base font-semibold
                                    {{ request()->routeIs('admin.cars.*')
                                        ? 'bg-amber-50 text-amber-700'
                                        : 'text-zinc-900 hover:bg-zinc-100' }}"
                            >
                                Car Management
                            </a>


                            <a
                                href="{{ route('admin.pricing.index') }}"
                                wire:navigate
                                @click="mobileMenuOpen = false"
                                class="block rounded-lg px-3 py-3 text-base font-semibold
                                    {{ request()->routeIs('admin.pricing.*')
                                        ? 'bg-amber-50 text-amber-700'
                                        : 'text-zinc-900 hover:bg-zinc-100' }}"
                            >
                                Pricing Approvals
                            </a>


                            <a
                                href="{{ route('admin.logs.index') }}"
                                wire:navigate
                                @click="mobileMenuOpen = false"
                                class="block rounded-lg px-3 py-3 text-base font-semibold
                                    {{ request()->routeIs('admin.logs.*')
                                        ? 'bg-amber-50 text-amber-700'
                                        : 'text-zinc-900 hover:bg-zinc-100' }}"
                            >
                                Error Logs
                            </a>

                        </div>

                    @endif



                    {{-- =================================================
                         ACCOUNT
                    ================================================== --}}
                    <div class="mt-8">

                        <p
                            class="mb-3 text-sm font-semibold uppercase tracking-wide text-zinc-500"
                        >
                            Account
                        </p>


                        <a
                            href="{{ route('profile.edit') }}"
                            wire:navigate
                            @click="mobileMenuOpen = false"
                            class="block rounded-lg px-3 py-3 text-base font-semibold
                                {{ request()->routeIs('profile.edit')
                                    ? 'bg-amber-50 text-amber-700'
                                    : 'text-zinc-900 hover:bg-zinc-100' }}"
                        >
                            Profile & Favorites
                        </a>


                        <a
                            href="{{ route('security.edit') }}"
                            wire:navigate
                            @click="mobileMenuOpen = false"
                            class="block rounded-lg px-3 py-3 text-base font-semibold
                                {{ request()->routeIs('security.edit')
                                    ? 'bg-amber-50 text-amber-700'
                                    : 'text-zinc-900 hover:bg-zinc-100' }}"
                        >
                            Security & Password
                        </a>

                    </div>



                    {{-- Logout --}}
                    <div class="mt-8 border-t border-zinc-200 pt-5">

                        <form
                            method="POST"
                            action="{{ route('logout') }}"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="w-full rounded-lg px-3 py-3 text-left text-base font-semibold text-zinc-900 hover:bg-zinc-100"
                                data-test="logout-button"
                            >
                                Log out
                            </button>

                        </form>

                    </div>

                </nav>

            </div>

        </div>



        {{-- =========================================================
             PAGE CONTENT
        ========================================================== --}}
        {{ $slot }}



        {{-- =========================================================
             TOASTS
        ========================================================== --}}
        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist


        @fluxScripts

    </body>
</html>