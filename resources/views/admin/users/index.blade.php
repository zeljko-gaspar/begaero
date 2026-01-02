<x-app-layout>
    <h1 class="text-xl font-bold mb-4">Svi korisnici</h1>

    <table class="w-full border">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-2">Ime</th>
                <th class="p-2">Email</th>
                <th class="p-2">Role</th>
                <th class="p-2">Status</th>
                <th class="p-2">Akcije</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr class="border-t">
                    <td class="p-2">{{ $user->name }}</td>
                    <td class="p-2">{{ $user->email }}</td>
                    <td class="p-2">
                        {{ $user->roles->pluck('name')->join(', ') ?: '—' }}
                    </td>
                    <td class="p-2">
                        @if($user->approved_at)
                            <span class="text-green-600 font-semibold">Approved</span>
                        @else
                            <span class="text-orange-600 font-semibold">Pending</span>
                        @endif
                    </td>
                    <td class="p-2 space-x-2">
                        @if(!$user->approved_at)
                            <form method="POST" action="{{ route('admin.users.approve', $user) }}" class="inline">
                                @csrf
                                <button class="text-green-600">Approve</button>
                            </form>
                        @endif
                        <form method="POST"
                            action="{{ route('admin.users.reject', $user) }}"
                            onsubmit="return confirm('Da li si siguran da želiš da odbiješ korisnika?')"
                            class="inline-block">
                            @csrf

                            <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                Reject
                            </button>
                        </form>


                        {{-- kasnije: reject, change role --}}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-app-layout>
