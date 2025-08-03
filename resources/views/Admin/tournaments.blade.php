@extends('layouts.admin')

@section('content')
<main class="flex-1 ml-64 p-8">
    <div class="container mx-auto">
        <div class="mb-8 flex justify-between items-center">
            <h1 class="text-3xl font-bold">Tournaments Management</h1>
            <button onclick="openCreateModal()" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                Add New Tournament
            </button>
        </div>

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-500 text-white rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-gray-800 rounded-lg border border-gray-700">
            <table class="w-full text-left text-gray-300">
                <thead class="bg-gray-700/50 text-gray-400 text-sm">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Nama Turnamen</th>
                        <th class="px-6 py-4">Game</th>
                        <th class="px-6 py-4">Tipe</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse ($tournaments as $tournament)
                        <tr class="hover:bg-gray-700/30">
                            <td class="px-6 py-4">{{ $tournament->id }}</td>
                            <td class="px-6 py-4">{{ $tournament->nama_turnamen }}</td>
                            <td class="px-6 py-4">{{ $tournament->game }}</td>
                            <td class="px-6 py-4">{{ $tournament->tipe }}</td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <button onclick="openEditModal({{ $tournament->id }})" class="text-blue-400 hover:text-blue-300">Edit</button>
                                    <button onclick="openDeleteModal({{ $tournament->id }}, '{{ $tournament->nama_turnamen }}')" class="text-red-400 hover:text-red-300">Delete</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-400">No tournaments found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create/Edit Modal -->
    <div id="tournamentModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-gray-800 rounded-lg p-6 w-full max-w-md">
            <h2 id="modalTitle" class="text-xl font-bold mb-4">Add New Tournament</h2>
            <form id="tournamentForm" method="POST" class="space-y-4">
                @csrf
                <div id="methodField"></div>
             <div>

                <div>
                    <label class="block text-sm font-medium text-gray-400">Nama Turnamen</label>
                    <input type="text" name="nama_turnamen" id="namaTurnamen" required class="mt-1 w-full bg-gray-950 border border-gray-600 rounded-lg px-3 py-2 text-gray-200">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-400">Game</label>
                    <input type="text" name="game" id="game" required class="mt-1 w-full bg-gray-950 border border-gray-600 rounded-lg px-3 py-2 text-gray-200">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-400">Tipe</label>
                    <input type="text" name="tipe" id="tipe" required class="mt-1 w-full bg-gray-950 border border-gray-600 rounded-lg px-3 py-2 text-gray-200">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-400">Peraturan</label>
                    <textarea name="peraturan" id="peraturan" rows="3" class="mt-1 w-full bg-gray-950 border border-gray-600 rounded-lg px-3 py-2 text-gray-200"></textarea>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-400 hover:text-white">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-gray-800 rounded-lg p-6 w-full max-w-md">
            <h2 class="text-xl font-bold mb-4">Delete Tournament</h2>
            <p class="text-gray-400">Are you sure you want to delete <span id="deleteTournamentName" class="text-white"></span>?</p>
            <form id="deleteForm" method="POST" class="mt-6 flex justify-end gap-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 text-gray-400 hover:text-white">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">Delete</button>
            </form>
        </div>
    </div>

    <script>
        function openCreateModal() {
            const modal = document.getElementById('tournamentModal');
            const form = document.getElementById('tournamentForm');
            const title = document.getElementById('modalTitle');
            const methodField = document.getElementById('methodField');

            title.textContent = 'Add New Tournament';
form.action = "{{ route('admin.tournaments.store') }}";
            methodField.innerHTML = '';
            form.reset();

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function openEditModal(id) {
            const modal = document.getElementById('tournamentModal');
            const form = document.getElementById('tournamentForm');
            const title = document.getElementById('modalTitle');
            const methodField = document.getElementById('methodField');

            title.textContent = 'Edit Tournament';
            form.action = `/admin/tournaments/${id}`;
            methodField.innerHTML = '@method("PUT")';

            // Fetch tournament data and populate form
            fetch(`/admin/tournaments/${id}/edit`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('eventId').value = data.event_id;
                    document.getElementById('namaTurnamen').value = data.nama_turnamen;
                    document.getElementById('game').value = data.game;
                    document.getElementById('tipe').value = data.tipe;
                    document.getElementById('peraturan').value = data.peraturan;
                });

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            const modal = document.getElementById('tournamentModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openDeleteModal(id, name) {
            const modal = document.getElementById('deleteModal');
            const form = document.getElementById('deleteForm');
            const tournamentName = document.getElementById('deleteTournamentName');

            form.action = `/admin/tournaments/${id}`;
            tournamentName.textContent = name;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</main>
@endsection
