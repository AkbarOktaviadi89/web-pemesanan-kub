@extends('layouts.app')

@section('title', 'Profil Saya - Kelompok Usaha Bersama Bahari')

@section('content')
<section class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Profil Saya</h1>

        <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Akun</h2>
            <form action="{{ route('customer.profile.update') }}" method="POST">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label><input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500">@error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror</div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500">@error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror</div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label><input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500" placeholder="08xxxxxxxxxx">@error('phone')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror</div>
                    <div x-data='{
                        addresses: @json(old("addresses", $addresses ?? [])),
                        editingIndex: null,
                        setDefault(index) {
                            for (let i = 0; i < this.addresses.length; i++) {
                                this.addresses[i].is_default = i === index;
                            }
                        },
                        addAddress() {
                            this.addresses.push({ label: "", recipient_name: "", phone: "", address: "", city: "", province: "", postal_code: "", is_default: this.addresses.length === 0 });
                            this.editingIndex = this.addresses.length - 1;
                        },
                        toggleEdit(index) {
                            this.editingIndex = this.editingIndex === index ? null : index;
                        },
                        removeAddress(index) {
                            this.addresses.splice(index, 1);
                            if (this.editingIndex === index) {
                                this.editingIndex = null;
                            } else if (this.editingIndex !== null && this.editingIndex > index) {
                                this.editingIndex = this.editingIndex - 1;
                            }
                            let hasDefault = false;
                            for (let i = 0; i < this.addresses.length; i++) {
                                if (this.addresses[i].is_default) {
                                    hasDefault = true;
                                    break;
                                }
                            }
                            if (this.addresses.length > 0 && !hasDefault) {
                                this.setDefault(0);
                            }
                        }
                    }' class="space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="block text-sm font-medium text-gray-700">Alamat Tersimpan</label>
                            <button type="button" @click="addAddress()" class="text-sm font-semibold text-primary-600 hover:text-primary-700">Tambah Alamat</button>
                        </div>

                        <template x-if="addresses.length === 0">
                            <div class="text-sm text-gray-500">Belum ada alamat. Tambahkan alamat untuk dipakai saat checkout.</div>
                        </template>

                        <template x-for="(addr, index) in addresses" :key="index">
                            <div class="border border-gray-200 rounded-2xl overflow-hidden bg-white">
                                <div class="p-4 flex items-start justify-between gap-4">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <div class="font-semibold text-gray-900 truncate" x-text="addr.label && addr.label.trim() ? addr.label : `Alamat ${index + 1}`"></div>
                                            <span x-show="addr.is_default" x-cloak class="inline-flex items-center px-2 py-1 rounded-full bg-primary-100 text-primary-700 text-xs font-semibold">Utama</span>
                                        </div>
                                        <div class="mt-2 text-sm text-gray-700">
                                            <span class="font-medium" x-text="addr.recipient_name || '-'"></span>
                                            <span class="text-gray-400 mx-2">•</span>
                                            <span x-text="addr.phone || '-'"></span>
                                        </div>
                                        <div class="mt-1 text-sm text-gray-600 break-words" x-text="addr.address || '-'"></div>
                                        <div class="mt-1 text-sm text-gray-600" x-text="`${addr.city || '-'}, ${addr.province || '-'} ${addr.postal_code || ''}`"></div>
                                    </div>
                                    <div class="flex items-center gap-2 flex-shrink-0">
                                        <button type="button" @click="toggleEdit(index)" class="px-3 py-2 rounded-xl text-sm font-semibold border border-gray-300 text-gray-700 hover:bg-gray-50" x-text="editingIndex === index ? 'Tutup' : 'Ubah'"></button>
                                        <button type="button" @click="removeAddress(index)" class="px-3 py-2 rounded-xl text-sm font-semibold text-red-600 hover:bg-red-50 border border-transparent">Hapus</button>
                                    </div>
                                </div>

                                <div x-show="editingIndex === index" x-cloak x-transition.opacity.duration.150ms class="border-t border-gray-100 p-4 bg-gray-50">
                                    <div class="grid md:grid-cols-2 gap-3">
                                        <div class="md:col-span-2">
                                            <label class="block text-xs font-medium text-gray-600 mb-1">Label</label>
                                            <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 bg-white" placeholder="Mis. Rumah / Kantor" :name="`addresses[${index}][label]`" x-model="addr.label">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-600 mb-1">Nama Penerima</label>
                                            <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 bg-white" :name="`addresses[${index}][recipient_name]`" x-model="addr.recipient_name">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-600 mb-1">No. HP</label>
                                            <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 bg-white" :name="`addresses[${index}][phone]`" x-model="addr.phone">
                                        </div>
                                        <div class="md:col-span-2">
                                            <label class="block text-xs font-medium text-gray-600 mb-1">Alamat</label>
                                            <textarea rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 bg-white" :name="`addresses[${index}][address]`" x-model="addr.address"></textarea>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-600 mb-1">Kota</label>
                                            <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 bg-white" :name="`addresses[${index}][city]`" x-model="addr.city">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-600 mb-1">Provinsi</label>
                                            <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 bg-white" :name="`addresses[${index}][province]`" x-model="addr.province">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-600 mb-1">Kode Pos</label>
                                            <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 bg-white" :name="`addresses[${index}][postal_code]`" x-model="addr.postal_code">
                                        </div>
                                        <div class="md:col-span-2 flex items-center justify-between gap-3">
                                            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                                                <input type="checkbox" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500" :name="`addresses[${index}][is_default]`" :checked="addr.is_default" @change="setDefault(index)">
                                                Jadikan alamat utama
                                            </label>
                                            <button type="button" @click="toggleEdit(index)" class="text-sm font-semibold text-primary-600 hover:text-primary-700">Selesai</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>

                        @if($errors->any())
                            @php
                                $addressMessages = [];
                                foreach ($errors->getMessages() as $key => $messages) {
                                    if (str_starts_with($key, 'addresses.')) {
                                        foreach ($messages as $m) {
                                            $addressMessages[] = $m;
                                        }
                                    }
                                }
                                $addressMessages = array_values(array_unique($addressMessages));
                            @endphp
                            @if(!empty($addressMessages))
                                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                                    <ul class="list-disc pl-5 space-y-1">
                                        @foreach($addressMessages as $m)
                                            <li>{{ $m }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
                <button type="submit" class="mt-6 w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 px-6 rounded-xl transition-colors">Simpan Perubahan</button>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Ubah Password</h2>
            <form action="{{ route('customer.profile.password') }}" method="POST">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Password Saat Ini</label><input type="password" name="current_password" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500">@error('current_password')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror</div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label><input type="password" name="password" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500">@error('password')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror</div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label><input type="password" name="password_confirmation" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500"></div>
                </div>
                <button type="submit" class="mt-6 w-full bg-gray-800 hover:bg-gray-900 text-white font-semibold py-3 px-6 rounded-xl transition-colors">Ubah Password</button>
            </form>
        </div>
    </div>
</section>
@endsection
