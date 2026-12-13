<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\UserAddress;
use App\Support\StorefrontContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $content = StorefrontContent::load();
        /** @var User $user */
        $user = Auth::user();
        $user->load(['addresses', 'orders.items']);

        return view('account.index', [
            'content' => $content,
            'user' => $user,
            'addresses' => $user->addresses,
            'orders' => $user->orders,
            'activeTab' => $request->query('tab', 'profile'),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['nullable', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:180', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:32'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,webp,jpg', 'max:2048'],
        ]);

        $avatarUrl = $user->avatar;
        if ($request->hasFile('avatar')) {
            if ($user->avatar && str_starts_with($user->avatar, '/storage/avatars/')) {
                $oldRel = str_replace('/storage/', '', $user->avatar);
                Storage::disk('public')->delete($oldRel);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $avatarUrl = '/storage/' . $path;
        }

        $user->update([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'] ?? null,
            'name' => trim($validated['first_name'] . ' ' . ($validated['last_name'] ?? '')),
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'avatar' => $avatarUrl,
        ]);

        return redirect()->route('account.index', ['tab' => 'profile'])->with('account_success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $rules = [
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ];
        if (!empty($user->password)) {
            $rules['current_password'] = ['required', 'string'];
        }

        $validated = $request->validate($rules);

        if (!empty($user->password) && !Hash::check($validated['current_password'], $user->password)) {
            return redirect()->route('account.index', ['tab' => 'security'])
                ->withErrors(['current_password' => 'Your current password is incorrect.']);
        }

        $user->update([
            'password' => $validated['password'],
        ]);

        return redirect()->route('account.index', ['tab' => 'security'])->with('account_success', 'Password updated successfully.');
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:60'],
            'recipient_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:32'],
            'address_line' => ['required', 'string', 'max:400'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $makeDefault = (bool) ($validated['is_default'] ?? false) || $user->addresses()->count() === 0;
        if ($makeDefault) {
            $user->addresses()->update(['is_default' => false]);
        }

        $user->addresses()->create([
            'label' => $validated['label'],
            'recipient_name' => $validated['recipient_name'],
            'phone' => $validated['phone'],
            'address_line' => $validated['address_line'],
            'city' => $validated['city'],
            'postal_code' => $validated['postal_code'],
            'is_default' => $makeDefault,
        ]);

        return redirect()->route('account.index', ['tab' => 'addresses'])->with('account_success', 'Address added successfully.');
    }

    public function updateAddress(Request $request, UserAddress $address): RedirectResponse
    {
        abort_unless($address->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:60'],
            'recipient_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:32'],
            'address_line' => ['required', 'string', 'max:400'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $makeDefault = (bool) ($validated['is_default'] ?? false);
        if ($makeDefault) {
            Auth::user()->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
        }

        $address->update([
            'label' => $validated['label'],
            'recipient_name' => $validated['recipient_name'],
            'phone' => $validated['phone'],
            'address_line' => $validated['address_line'],
            'city' => $validated['city'],
            'postal_code' => $validated['postal_code'],
            'is_default' => $makeDefault ? true : $address->is_default,
        ]);

        return redirect()->route('account.index', ['tab' => 'addresses'])->with('account_success', 'Address updated.');
    }

    public function destroyAddress(UserAddress $address): RedirectResponse
    {
        abort_unless($address->user_id === Auth::id(), 403);
        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $next = Auth::user()->addresses()->first();
            $next?->update(['is_default' => true]);
        }

        return redirect()->route('account.index', ['tab' => 'addresses'])->with('account_success', 'Address removed.');
    }

    public function setDefaultAddress(UserAddress $address): RedirectResponse
    {
        abort_unless($address->user_id === Auth::id(), 403);
        Auth::user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return redirect()->route('account.index', ['tab' => 'addresses'])->with('account_success', 'Default delivery address updated.');
    }

    public function showOrder(string $orderNumber): View
    {
        $content = StorefrontContent::load();
        $order = Order::with('items')
            ->where('order_number', $orderNumber)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('account.order-show', [
            'content' => $content,
            'order' => $order,
        ]);
    }
}
