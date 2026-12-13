@php($isMl = app()->getLocale() === 'ml')

<x-site-shell :content="$content">
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
        <div class="flex flex-col justify-between gap-4 border-b border-border pb-6 sm:flex-row sm:items-center">
            <div class="flex items-center gap-4">
                @if ($user->avatar)
                    <img src="{{ $user->avatar }}" alt="{{ $user->firstName() }}" class="h-14 w-14 rounded-full border border-border object-cover">
                @else
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-ink font-display text-lg font-semibold text-white">
                        {{ $user->initials() }}
                    </span>
                @endif
                <div>
                    <p class="text-[12px] font-semibold tracking-[0.18em] text-accent-red uppercase">My Account</p>
                    <h1 class="mt-0.5 font-display text-2xl font-medium text-ink sm:text-3xl">{{ $user->name }}</h1>
                    <p class="text-xs text-ink-muted">{{ $user->email }}</p>
                </div>
            </div>

            <form action="{{ route('auth.logout') }}" method="POST">
                @csrf
                <button type="submit" class="border border-border bg-canvas px-4 py-2 text-xs font-semibold text-ink transition hover:border-accent-red hover:text-accent-red cursor-pointer">
                    Logout
                </button>
            </form>
        </div>

        @if (session('account_success'))
            <div class="mt-5 border border-accent-green bg-surface px-4 py-3 text-xs font-medium text-accent-green">
                {{ session('account_success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-5 border border-accent-red bg-coupon-bg p-4 text-xs text-accent-red">
                <ul class="list-disc space-y-1 pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-[240px_1fr]">
            {{-- Account Navigation --}}
            <aside class="border border-border bg-canvas p-2 h-fit">
                <nav class="flex flex-row gap-1 overflow-x-auto lg:flex-col">
                    <a
                        href="{{ route('account.index', ['tab' => 'profile']) }}"
                        class="whitespace-nowrap px-3.5 py-2.5 text-xs font-medium transition-colors {{ $activeTab === 'profile' ? 'bg-surface font-semibold text-accent-red border-l-2 border-accent-red' : 'text-ink hover:bg-surface hover:text-accent-red' }}"
                    >
                        Profile Information
                    </a>
                    <a
                        href="{{ route('account.index', ['tab' => 'addresses']) }}"
                        class="whitespace-nowrap px-3.5 py-2.5 text-xs font-medium transition-colors {{ $activeTab === 'addresses' ? 'bg-surface font-semibold text-accent-red border-l-2 border-accent-red' : 'text-ink hover:bg-surface hover:text-accent-red' }}"
                    >
                        Saved Addresses ({{ $addresses->count() }})
                    </a>
                    <a
                        href="{{ route('account.index', ['tab' => 'orders']) }}"
                        class="whitespace-nowrap px-3.5 py-2.5 text-xs font-medium transition-colors {{ $activeTab === 'orders' ? 'bg-surface font-semibold text-accent-red border-l-2 border-accent-red' : 'text-ink hover:bg-surface hover:text-accent-red' }}"
                    >
                        Order History ({{ $orders->count() }})
                    </a>
                    <a
                        href="{{ route('account.index', ['tab' => 'security']) }}"
                        class="whitespace-nowrap px-3.5 py-2.5 text-xs font-medium transition-colors {{ $activeTab === 'security' ? 'bg-surface font-semibold text-accent-red border-l-2 border-accent-red' : 'text-ink hover:bg-surface hover:text-accent-red' }}"
                    >
                        Password & Security
                    </a>
                </nav>
            </aside>

            {{-- Account Content --}}
            <div class="min-w-0">
                @if ($activeTab === 'profile')
                    <div class="border border-border bg-canvas p-6">
                        <h2 class="font-display text-lg font-medium text-ink">Profile Information</h2>
                        <p class="mt-1 text-xs text-ink-muted">Update your profile picture and personal contact details.</p>

                        <form action="{{ route('account.profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
                            @csrf
                            @method('PATCH')

                            <div class="flex flex-wrap items-center gap-4">
                                @if ($user->avatar)
                                    <img src="{{ $user->avatar }}" alt="{{ $user->firstName() }}" class="h-16 w-16 rounded-full border border-border object-cover">
                                @else
                                    <span class="flex h-16 w-16 items-center justify-center rounded-full bg-ink font-display text-xl font-semibold text-white">
                                        {{ $user->initials() }}
                                    </span>
                                @endif
                                <div>
                                    <label class="block text-xs font-semibold text-ink">Profile Picture</label>
                                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="mt-1.5 block text-xs text-ink-muted file:mr-3 file:border file:border-border file:bg-surface file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-ink hover:file:border-ink cursor-pointer">
                                    <span class="mt-1 block text-[11px] text-ink-subtle">JPG, PNG or WebP up to 2MB.</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="block text-xs font-semibold text-ink">First Name *</label>
                                    <input type="text" name="first_name" value="{{ old('first_name', $user->firstName()) }}" required class="mt-1.5 w-full border border-border px-3 py-2.5 text-xs text-ink focus:border-ink focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-ink">Last Name</label>
                                    <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" class="mt-1.5 w-full border border-border px-3 py-2.5 text-xs text-ink focus:border-ink focus:outline-none">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="block text-xs font-semibold text-ink">Email Address *</label>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="mt-1.5 w-full border border-border px-3 py-2.5 text-xs text-ink focus:border-ink focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-ink">Mobile Number</label>
                                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+91 98765 43210" class="mt-1.5 w-full border border-border px-3 py-2.5 text-xs text-ink focus:border-ink focus:outline-none">
                                </div>
                            </div>

                            <button type="submit" class="border border-ink bg-ink px-6 py-2.5 text-xs font-semibold text-white transition hover:bg-transparent hover:text-ink cursor-pointer">
                                Save Changes
                            </button>
                        </form>
                    </div>
                @elseif ($activeTab === 'addresses')
                    <div class="space-y-6">
                        <div class="border border-border bg-canvas p-6">
                            <h2 class="font-display text-lg font-medium text-ink">Saved Delivery Addresses</h2>

                            @if ($addresses->isEmpty())
                                <p class="mt-3 text-xs text-ink-muted">You have not saved any delivery addresses yet.</p>
                            @else
                                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                                    @foreach ($addresses as $addr)
                                        <div class="border p-4 {{ $addr->is_default ? 'border-accent-red bg-surface/40' : 'border-border bg-canvas' }}">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="text-xs font-semibold text-ink uppercase">{{ $addr->label }}</span>
                                                @if ($addr->is_default)
                                                    <span class="bg-accent-red px-2 py-0.5 text-[10px] font-bold text-white uppercase">Default</span>
                                                @endif
                                            </div>
                                            <p class="mt-2 text-xs font-semibold text-ink">{{ $addr->recipient_name }}</p>
                                            <p class="mt-1 text-xs text-ink-muted">{{ $addr->address_line }}</p>
                                            <p class="text-xs text-ink-muted">{{ $addr->city }} — {{ $addr->postal_code }}</p>
                                            <p class="mt-1 text-xs text-ink-muted">Phone: {{ $addr->phone }}</p>

                                            <div class="mt-4 flex flex-wrap items-center gap-3 text-xs">
                                                @if (!$addr->is_default)
                                                    <form action="{{ route('account.addresses.default', $addr) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="font-semibold text-ink hover:text-accent-red cursor-pointer">Set Default</button>
                                                    </form>
                                                @endif

                                                <button
                                                    type="button"
                                                    data-toggle-edit-address="{{ $addr->id }}"
                                                    class="font-medium text-ink-muted hover:text-ink cursor-pointer"
                                                >
                                                    Edit
                                                </button>

                                                <form action="{{ route('account.addresses.destroy', $addr) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="font-medium text-accent-red hover:underline cursor-pointer">Delete</button>
                                                </form>
                                            </div>

                                            {{-- Inline Edit Form --}}
                                            <form
                                                data-edit-address-form="{{ $addr->id }}"
                                                action="{{ route('account.addresses.update', $addr) }}"
                                                method="POST"
                                                class="mt-4 hidden space-y-2.5 border-t border-border pt-4"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <div class="grid grid-cols-2 gap-2">
                                                    <input type="text" name="label" value="{{ $addr->label }}" required placeholder="Label" class="border border-border px-2.5 py-1.5 text-xs">
                                                    <input type="text" name="recipient_name" value="{{ $addr->recipient_name }}" required placeholder="Recipient" class="border border-border px-2.5 py-1.5 text-xs">
                                                </div>
                                                <div class="grid grid-cols-3 gap-2">
                                                    <input type="text" name="phone" value="{{ $addr->phone }}" required placeholder="Phone" class="border border-border px-2.5 py-1.5 text-xs">
                                                    <input type="text" name="city" value="{{ $addr->city }}" required placeholder="City" class="border border-border px-2.5 py-1.5 text-xs">
                                                    <input type="text" name="postal_code" value="{{ $addr->postal_code }}" required placeholder="Postal" class="border border-border px-2.5 py-1.5 text-xs">
                                                </div>
                                                <textarea name="address_line" rows="2" required class="w-full border border-border px-2.5 py-1.5 text-xs">{{ $addr->address_line }}</textarea>
                                                <button type="submit" class="bg-ink px-4 py-1.5 text-xs font-semibold text-white cursor-pointer">Update Address</button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        {{-- Add New Address --}}
                        <div class="border border-border bg-canvas p-6">
                            <h3 class="font-display text-base font-medium text-ink">Add New Address</h3>
                            <form action="{{ route('account.addresses.store') }}" method="POST" class="mt-4 space-y-4">
                                @csrf
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="block text-xs font-semibold text-ink">Label *</label>
                                        <input type="text" name="label" value="Home" required class="mt-1 w-full border border-border px-3 py-2 text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-ink">Recipient Name *</label>
                                        <input type="text" name="recipient_name" value="{{ $user->name }}" required class="mt-1 w-full border border-border px-3 py-2 text-xs">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-ink">Phone *</label>
                                        <input type="text" name="phone" value="{{ $user->phone }}" required class="mt-1 w-full border border-border px-3 py-2 text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-ink">City *</label>
                                        <input type="text" name="city" required class="mt-1 w-full border border-border px-3 py-2 text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-ink">Postal Code *</label>
                                        <input type="text" name="postal_code" required class="mt-1 w-full border border-border px-3 py-2 text-xs">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-ink">Street Address *</label>
                                    <textarea name="address_line" rows="2" required class="mt-1 w-full border border-border px-3 py-2 text-xs"></textarea>
                                </div>
                                <label class="flex items-center gap-2 text-xs text-ink">
                                    <input type="checkbox" name="is_default" value="1" class="accent-accent-red">
                                    <span>Set as default delivery address</span>
                                </label>
                                <button type="submit" class="border border-ink bg-ink px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-transparent hover:text-ink cursor-pointer">
                                    Save Address
                                </button>
                            </form>
                        </div>
                    </div>
                @elseif ($activeTab === 'orders')
                    <div class="border border-border bg-canvas p-6">
                        <h2 class="font-display text-lg font-medium text-ink">Order History</h2>

                        @if ($orders->isEmpty())
                            <p class="mt-3 text-xs text-ink-muted">You haven't placed any orders yet.</p>
                            <a href="{{ route('shop.index') }}" class="mt-4 inline-block border border-ink bg-ink px-5 py-2 text-xs font-semibold text-white">Start Shopping</a>
                        @else
                            <div class="mt-4 divide-y divide-border">
                                @foreach ($orders as $order)
                                    <div class="flex flex-col justify-between gap-3 py-4 sm:flex-row sm:items-center">
                                        <div>
                                            <p class="text-xs font-semibold text-ink">Order #{{ $order->order_number }}</p>
                                            <p class="mt-0.5 text-xs text-ink-muted">
                                                {{ $order->created_at->format('M d, Y') }} · {{ $order->items->sum('quantity') }} item(s) ·
                                                <span class="font-semibold uppercase text-accent-green">{{ $order->status }}</span>
                                            </p>
                                        </div>
                                        <div class="flex items-center gap-4">
                                            <span class="text-sm font-semibold text-ink">Rs. {{ number_format((float) $order->total, 2) }}</span>
                                            <a href="{{ route('account.orders.show', $order->order_number) }}" class="border border-border px-3 py-1.5 text-xs font-semibold text-ink hover:border-ink">
                                                View Details
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @elseif ($activeTab === 'security')
                    <div class="border border-border bg-canvas p-6">
                        <h2 class="font-display text-lg font-medium text-ink">Password & Security</h2>
                        <p class="mt-1 text-xs text-ink-muted">
                            {{ $user->password ? 'Change your account password below.' : 'Set a password so you can also sign in with email and password.' }}
                        </p>

                        <form action="{{ route('account.password.update') }}" method="POST" class="mt-6 max-w-md space-y-4">
                            @csrf
                            @method('PATCH')

                            @if ($user->password)
                                <div>
                                    <label class="block text-xs font-semibold text-ink">Current Password *</label>
                                    <input type="password" name="current_password" required class="mt-1.5 w-full border border-border px-3 py-2.5 text-xs">
                                </div>
                            @endif

                            <div>
                                <label class="block text-xs font-semibold text-ink">New Password *</label>
                                <input type="password" name="password" required minlength="6" class="mt-1.5 w-full border border-border px-3 py-2.5 text-xs">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-ink">Confirm New Password *</label>
                                <input type="password" name="password_confirmation" required minlength="6" class="mt-1.5 w-full border border-border px-3 py-2.5 text-xs">
                            </div>

                            <button type="submit" class="border border-ink bg-ink px-6 py-2.5 text-xs font-semibold text-white transition hover:bg-transparent hover:text-ink cursor-pointer">
                                Update Password
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-site-shell>
