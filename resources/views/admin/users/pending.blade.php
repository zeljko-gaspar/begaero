<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Neodobreni korisnici
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('status'))
                <div class="mb-4 text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white shadow rounded">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="border-b">
                            <th class="p-3 text-left">Ime</th>
                            <th class="p-3 text-left">Email</th>
                            <th class="p-3 text-left">Akcija</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr class="border-b">
                                <td class="p-3">{{ $user->name }}</td>
                                <td class="p-3">{{ $user->email }}</td>
                                <td class="p-3">
                                    <form method="POST" action="{{ route('admin.users.approve', $user) }}">
                                        @csrf
                                        <button class="px-4 py-1 rounded">
                                            Odobri
                                        </button>
                                    </form>
                                    <form method="POST"
                                        action="{{ route('admin.users.reject', $user) }}"
                                        onsubmit="return confirm('Da li si siguran da želiš da odbiješ korisnika?')"
                                        class="inline-block">
                                        @csrf

                                        <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                            Reject
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="p-3 text-center text-gray-500">
                                    Nema neodobrenih korisnika
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
