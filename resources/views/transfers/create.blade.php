<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Transfer Antar Rekening') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if(session('error'))
                    <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">{{ session('error') }}</div>
                @endif

                <form action="{{ route('transfers.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Dari Rekening</label>
                        <select name="source_account_id" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="">-- Pilih Rekening Asal --</option>
                            @foreach($accounts as $account)
                                <option value="{{ $account->id }}">{{ $account->name }} (Rp {{ number_format($account->current_balance, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Ke Rekening</label>
                        <select name="destination_account_id" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="">-- Pilih Rekening Tujuan --</option>
                            @foreach($accounts as $account)
                                <option value="{{ $account->id }}">{{ $account->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nominal Transfer (Rp)</label>
                        <input type="number" name="amount" class="w-full border-gray-300 rounded-md shadow-sm" required min="1" placeholder="100000">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal</label>
                        <input type="date" name="date" class="w-full border-gray-300 rounded-md shadow-sm" required value="{{ date('Y-m-d') }}">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Catatan (Opsional)</label>
                        <textarea name="description" class="w-full border-gray-300 rounded-md shadow-sm" rows="2"></textarea>
                    </div>

                    <div class="flex items-center justify-between">
                        <button type="submit" class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">Proses Transfer</button>
                        <a href="{{ route('accounts.index') }}" class="text-gray-500 hover:underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>