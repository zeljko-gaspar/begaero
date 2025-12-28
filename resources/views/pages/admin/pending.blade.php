<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Neodobreni korisnici
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 text-green-600">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-lg p-6">
                @if ($users->isEmpty())
                    <p>Nema korisnika za odobrenje.</p>
                @else
                    <table class="w-full border">
                        <thead>
                        <tr class="border-b">
                            <th class="text-left p-2">Ime</th>
                            <th class="text-left p-2">Email</th>
                            <th class="p-2">Akcija</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($users as $user)
                            <tr class="border-b">
                                <td class="p-2">{{ $user->name }}</td>
                                <td class="p-2">{{ $user->email }}</td>
                                <td class="p-2 text-center">
                                    <form method="POST"
                                          action="{{ route('admin.users.approve', $user) }}">
                                        @csrf
                                        <button
                                            class="px-4 py-1 bg-green-600 text-white rounded">
                                            Approve
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
