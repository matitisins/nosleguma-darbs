<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Quizzinho Profile</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 bg-green-100 rounded">{{ session('status') }}</div>
            @endif

            <div class="bg-white shadow sm:rounded-lg p-6 space-y-4">
                <div class="flex items-center gap-4">
                    @if($user->avatarUrl())
                        <img src="{{ $user->avatarUrl() }}" class="w-16 h-16 rounded-full object-cover" />
                    @else
                        <div class="w-16 h-16 rounded-full bg-gray-200"></div>
                    @endif
                    <div>
                        <div class="font-semibold">{{ $user->displayName() }}</div>
                        <div class="text-sm text-gray-600">This name/avatar appears on the leaderboard.</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('profile.qz.update') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium mb-1">Display name</label>
                        <input name="display_name" class="w-full rounded border-gray-300"
                               value="{{ old('display_name', $profile->display_name) }}"
                               placeholder="e.g. QuizzMaster99" />
                        @error('display_name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Avatar image</label>
                        <input type="file" name="avatar" class="w-full" />
                        @error('avatar') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                    </div>

                    <button class="px-4 py-2 bg-black text-white rounded">Save</button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>