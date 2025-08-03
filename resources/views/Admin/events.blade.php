@extends('layouts.admin')

@section('content')
<main class="flex-1 ml-64 p-8">
    <div class="container mx-auto">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold">Events Management</h1>
                <p class="text-gray-400">Manage all events</p>
            </div>
            <button onclick="openCreateModal()"
                    class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Add New Event
            </button>
        </div>

        <!-- Events Table -->
        <div class="bg-gray-800 rounded-lg border border-gray-700">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-gray-300">
                    <thead class="bg-gray-700/50 text-gray-400 text-sm">
                        <tr>
                            <th class="px-6 py-4">ID</th>
                            <th class="px-6 py-4">Judul</th>
                            <th class="px-6 py-4">Lokasi</th>
                            <th class="px-6 py-4">Waktu Mulai</th>
                            <th class="px-6 py-4">Waktu Selesai</th>
                            <th class="px-6 py-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @forelse ($events as $event)
                            <tr class="hover:bg-gray-700/30">
                                <td class="px-6 py-4">{{ $event->id }}</td>
                                <td class="px-6 py-4">{{ $event->judul }}</td>
                                <td class="px-6 py-4">{{ $event->lokasi }}</td>
                                <td class="px-6 py-4">{{ $event->waktu_mulai }}</td>
                                <td class="px-6 py-4">{{ $event->waktu_selesai }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        <button onclick="openEditModal({{ $event->id }})"
                                                class="text-blue-400 hover:text-blue-300">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </button>
                                        <button onclick="openDeleteModal({{ $event->id }}, '{{ $event->judul }}')"
                                                class="text-red-400 hover:text-red-300">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-400">No events found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-700">
                {{ $events->links() }}
            </div>
        </div>
    </div>

    <!-- Create/Edit Modal -->
    <div id="eventModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-gray-800 rounded-lg p-6 w-full max-w-md">
            <h2 id="modalTitle" class="text-xl font-bold mb-4">Add New Event</h2>
            <form id="eventForm" method="POST" class="space-y-4">
                @csrf
                <div id="methodField"></div>
                <div>
                    <label class="block text-sm font-medium text-gray-400">Judul</label>
                    <input type="text" name="judul" id="eventJudul" required
       class="mt-1 w-full bg-gray-950 border border-gray-600 rounded-lg px-3 py-2 text-gray-200 focus:ring-2 focus:ring-blue-500">

                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-400">Deskripsi</label>
                    <textarea name="deskripsi" id="eventDeskripsi" rows="3" required
                              class="mt-1 w-full bg-gray-950 border border-gray-600 rounded-lg px-3 py-2 text-gray-200 focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-400">Lokasi</label>
                    <input type="text" name="lokasi" id="eventLokasi" required
                           class="mt-1 w-full bg-gray-950 border border-gray-600 rounded-lg px-3 py-2 text-gray-200 focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Waktu Mulai</label>
                        <input type="datetime-local" name="waktu_mulai" id="eventWaktuMulai" required
                               class="mt-1 w-full bg-gray-950 border border-gray-600 rounded-lg px-3 py-2 text-gray-200 focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Waktu Selesai</label>
                        <input type="datetime-local" name="waktu_selesai" id="eventWaktuSelesai" required
                               class="mt-1 w-full bg-gray-950 border border-gray-600 rounded-lg px-3 py-2 text-gray-200 focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeModal()"
                            class="px-4 py-2 text-gray-400 hover:text-white">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                        Save Event
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-gray-800 rounded-lg p-6 w-full max-w-md">
            <h2 class="text-xl font-bold mb-4">Delete Event</h2>
            <p class="text-gray-400">Are you sure you want to delete <span id="deleteEventTitle" class="text-white"></span>?</p>
            <form id="deleteForm" method="POST" class="mt-6 flex justify-end gap-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()"
                        class="px-4 py-2 text-gray-400 hover:text-white">
                    Cancel
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">
                    Delete Event
                </button>
            </form>
        </div>
    </div>

    <script>
        function openCreateModal() {
            const modal = document.getElementById('eventModal');
            const form = document.getElementById('eventForm');
            const title = document.getElementById('modalTitle');
            const methodField = document.getElementById('methodField');

            title.textContent = 'Add New Event';
            form.action = '/admin/events';
            methodField.innerHTML = '';
            form.reset();

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function openEditModal(id) {
            const modal = document.getElementById('eventModal');
            const form = document.getElementById('eventForm');
            const title = document.getElementById('modalTitle');
            const methodField = document.getElementById('methodField');

            title.textContent = 'Edit Event';
            form.action = `/admin/events/${id}`;
            methodField.innerHTML = '@method("PUT")';

            // Fetch event data and populate form
            fetch(`/admin/events/${id}/edit`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('eventJudul').value = data.judul;
                    document.getElementById('eventDeskripsi').value = data.deskripsi;
                    document.getElementById('eventLokasi').value = data.lokasi;
                    document.getElementById('eventWaktuMulai').value = data.waktu_mulai;
                    document.getElementById('eventWaktuSelesai').value = data.waktu_selesai;
                });

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            const modal = document.getElementById('eventModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openDeleteModal(id, title) {
            const modal = document.getElementById('deleteModal');
            const form = document.getElementById('deleteForm');
            const eventTitle = document.getElementById('deleteEventTitle');

            form.action = `/admin/events/${id}`;
            eventTitle.textContent = title;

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
