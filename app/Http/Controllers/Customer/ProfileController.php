<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $addresses = $this->getUserAddresses($user->address);

        return view('customer.profile.edit', compact('user', 'addresses'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'phone' => 'nullable|string|max:20',
            'addresses' => 'nullable|array|max:10',
            'addresses.*.label' => 'nullable|string|max:50',
            'addresses.*.recipient_name' => 'nullable|string|max:255',
            'addresses.*.phone' => 'nullable|string|max:20',
            'addresses.*.address' => 'nullable|string|max:500',
            'addresses.*.city' => 'nullable|string|max:100',
            'addresses.*.province' => 'nullable|string|max:100',
            'addresses.*.postal_code' => 'nullable|string|max:10',
            'addresses.*.is_default' => 'nullable',
        ]);

        $addressErrors = $this->getAddressErrors($request->input('addresses', []));
        if (! empty($addressErrors)) {
            return back()->withInput()->withErrors($addressErrors);
        }

        $addresses = $this->normalizeAddresses($request->input('addresses', []));

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => empty($addresses) ? null : json_encode($addresses),
        ]);

        return back()->with('success', 'Profil berhasil diperbarui');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password berhasil diperbarui');
    }

    protected function getUserAddresses($addressValue): array
    {
        if (! $addressValue) {
            return [];
        }

        $decoded = json_decode($addressValue, true);
        if (is_array($decoded)) {
            return array_values(array_filter($decoded, fn ($a) => is_array($a)));
        }

        return [];
    }

    protected function normalizeAddresses(array $addresses): array
    {
        $normalized = [];
        foreach ($addresses as $address) {
            if (! is_array($address)) {
                continue;
            }

            $candidate = [
                'label' => isset($address['label']) ? trim((string) $address['label']) : null,
                'recipient_name' => isset($address['recipient_name']) ? trim((string) $address['recipient_name']) : null,
                'phone' => isset($address['phone']) ? trim((string) $address['phone']) : null,
                'address' => isset($address['address']) ? trim((string) $address['address']) : null,
                'city' => isset($address['city']) ? trim((string) $address['city']) : null,
                'province' => isset($address['province']) ? trim((string) $address['province']) : null,
                'postal_code' => isset($address['postal_code']) ? trim((string) $address['postal_code']) : null,
                'is_default' => ! empty($address['is_default']),
            ];

            $required = ['recipient_name', 'phone', 'address', 'city', 'province', 'postal_code'];
            $hasAnyValue = collect($candidate)->filter(fn ($v) => $v !== null && $v !== '')->isNotEmpty();
            if (! $hasAnyValue) {
                continue;
            }

            $isComplete = true;
            foreach ($required as $field) {
                if (empty($candidate[$field])) {
                    $isComplete = false;
                    break;
                }
            }
            if (! $isComplete) {
                continue;
            }

            $normalized[] = $candidate;
        }

        $defaultIndex = null;
        foreach ($normalized as $i => $a) {
            if (! empty($a['is_default'])) {
                $defaultIndex = $i;
                break;
            }
        }

        if ($defaultIndex === null && ! empty($normalized)) {
            $normalized[0]['is_default'] = true;
        }

        if ($defaultIndex !== null) {
            foreach ($normalized as $i => $a) {
                $normalized[$i]['is_default'] = $i === $defaultIndex;
            }
        }

        return $normalized;
    }

    protected function getAddressErrors(array $addresses): array
    {
        $errors = [];
        $required = ['recipient_name', 'phone', 'address', 'city', 'province', 'postal_code'];

        foreach ($addresses as $index => $address) {
            if (! is_array($address)) {
                continue;
            }

            $hasAny = false;
            foreach (array_merge(['label'], $required) as $field) {
                if (! empty(trim((string) ($address[$field] ?? '')))) {
                    $hasAny = true;
                    break;
                }
            }

            if (! $hasAny) {
                continue;
            }

            foreach ($required as $field) {
                if (empty(trim((string) ($address[$field] ?? '')))) {
                    $errors["addresses.{$index}.{$field}"] = 'Alamat #'.($index + 1).' wajib diisi lengkap';
                }
            }
        }

        return $errors;
    }
}
