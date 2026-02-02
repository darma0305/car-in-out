<x-app-layout>
    <x-slot name="header">
        <h2 style="font-weight: 600; font-size: 1.25rem; color: #1f2937; line-height: 1.75;">
            Mobil di Dalam Pabrik
        </h2>
    </x-slot>

    <div style="padding: 1.5rem 0;">
        <div style="max-width: 80rem; margin: 0 auto; padding: 0 1.5rem;">
            @if (session('success'))
                <div style="margin-bottom: 1rem; background-color: #d1fae5; border: 1px solid #6ee7b7; color: #065f46; padding: 0.75rem 1rem; border-radius: 0.375rem;">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div style="margin-bottom: 1rem; background-color: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 0.75rem 1rem; border-radius: 0.375rem;">
                    {{ session('error') }}
                </div>
            @endif

            <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                <a href="{{ route('car-entries.create') }}" 
                   style="background-color: #2563eb; color: white; font-weight: 600; padding: 0.5rem 1rem; border-radius: 0.375rem; text-decoration: none; display: inline-block; box-shadow: 0 1px 3px rgba(0,0,0,0.3); border: 1px solid #1e40af;"
                   onmouseover="this.style.backgroundColor='#1d4ed8'" 
                   onmouseout="this.style.backgroundColor='#2563eb'">
                    + Catat Mobil Masuk
                </a>
                <a href="{{ route('car-entries.history') }}" 
                   style="background-color: #374151; color: white; font-weight: 600; padding: 0.5rem 1rem; border-radius: 0.375rem; text-decoration: none; display: inline-block; box-shadow: 0 1px 3px rgba(0,0,0,0.3); border: 1px solid #1f2937;"
                   onmouseover="this.style.backgroundColor='#1f2937'" 
                   onmouseout="this.style.backgroundColor='#374151'">
                    Lihat History
                </a>
            </div>

            <div style="background-color: white; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-radius: 0.5rem;">
                <div style="padding: 1.5rem; background-color: white; border-bottom: 1px solid #e5e7eb;">
                    @if($carsInside->isEmpty())
                        <p style="color: #6b7280;">Tidak ada mobil di dalam pabrik saat ini.</p>
                    @else
                        <div style="overflow-x: auto;">
                            <table style="min-width: 100%; border-collapse: collapse;">
                                <thead style="background-color: #f9fafb;">
                                    <tr>
                                        <th style="padding: 0.75rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #e5e7eb;">Plat Nomor</th>
                                        <th style="padding: 0.75rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #e5e7eb;">Supir</th>
                                        <th style="padding: 0.75rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #e5e7eb;">Waktu Masuk</th>
                                        <th style="padding: 0.75rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #e5e7eb;">Tujuan</th>
                                        <th style="padding: 0.75rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #e5e7eb;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody style="background-color: white;">
                                    @foreach($carsInside as $car)
                                    <tr style="border-bottom: 1px solid #e5e7eb;">
                                        <td style="padding: 1rem 1.5rem; white-space: nowrap; font-weight: 700; color: #111827;">{{ $car->license_plate }}</td>
                                        <td style="padding: 1rem 1.5rem; white-space: nowrap; color: #374151;">{{ $car->driver_name ?? '-' }}</td>
                                        <td style="padding: 1rem 1.5rem; white-space: nowrap; color: #374151;">{{ $car->time_in->format('d/m/Y H:i') }}</td>
                                        <td style="padding: 1rem 1.5rem; color: #374151;">{{ $car->purpose ?? '-' }}</td>
                                        <td style="padding: 1rem 1.5rem; white-space: nowrap;">
                                            <form id="form-out-{{ $car->id }}" action="{{ route('car-entries.mark-out', $car->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="button" 
                                                        onclick="showModal('out', {{ $car->id }}, '{{ $car->license_plate }}')"
                                                        style="background-color: #dc2626; color: white; font-weight: 600; padding: 0.5rem 1rem; border-radius: 0.375rem; font-size: 0.875rem; box-shadow: 0 1px 3px rgba(0,0,0,0.3); border: 1px solid #b91c1c; cursor: pointer;"
                                                        onmouseover="this.style.backgroundColor='#b91c1c'" 
                                                        onmouseout="this.style.backgroundColor='#dc2626'">
                                                    Keluar
                                                </button>
                                            </form>
                                            <form id="form-delete-{{ $car->id }}" action="{{ route('car-entries.destroy', $car->id) }}" method="POST" style="display: inline; margin-left: 0.5rem;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" 
                                                        onclick="showModal('delete', {{ $car->id }}, '{{ $car->license_plate }}')"
                                                        style="background-color: #374151; color: white; font-weight: 600; padding: 0.5rem 1rem; border-radius: 0.375rem; font-size: 0.875rem; box-shadow: 0 1px 3px rgba(0,0,0,0.3); border: 1px solid #1f2937; cursor: pointer;"
                                                        onmouseover="this.style.backgroundColor='#1f2937'" 
                                                        onmouseout="this.style.backgroundColor='#374151'">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Modal -->
    <div id="confirmModal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5);">
        <div style="background-color: #fefefe; margin: 10% auto; padding: 0; border-radius: 0.5rem; box-shadow: 0 4px 6px rgba(0,0,0,0.3); width: 90%; max-width: 500px; animation: slideDown 0.3s ease-out;">
            <div style="padding: 1.5rem; border-bottom: 1px solid #e5e7eb;">
                <h3 id="modalTitle" style="margin: 0; font-size: 1.25rem; font-weight: 600; color: #111827;">Konfirmasi</h3>
            </div>
            <div style="padding: 1.5rem;">
                <p id="modalMessage" style="margin: 0; color: #374151; line-height: 1.5;"></p>
            </div>
            <div style="padding: 1rem 1.5rem; background-color: #f9fafb; border-top: 1px solid #e5e7eb; display: flex; justify-content: flex-end; gap: 0.5rem; border-radius: 0 0 0.5rem 0.5rem;">
                <button onclick="closeModal()" 
                        style="background-color: #e5e7eb; color: #374151; font-weight: 600; padding: 0.5rem 1rem; border-radius: 0.375rem; border: none; cursor: pointer;"
                        onmouseover="this.style.backgroundColor='#d1d5db'" 
                        onmouseout="this.style.backgroundColor='#e5e7eb'">
                    Batal
                </button>
                <button id="confirmButton" onclick="confirmAction()" 
                        style="background-color: #dc2626; color: white; font-weight: 600; padding: 0.5rem 1rem; border-radius: 0.375rem; border: none; cursor: pointer;"
                        onmouseover="this.style.backgroundColor='#b91c1c'" 
                        onmouseout="this.style.backgroundColor='#dc2626'">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>

    <style>
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <script>
        let currentAction = null;
        let currentId = null;

        function showModal(action, id, licensePlate) {
            currentAction = action;
            currentId = id;
            
            const modal = document.getElementById('confirmModal');
            const title = document.getElementById('modalTitle');
            const message = document.getElementById('modalMessage');
            const confirmBtn = document.getElementById('confirmButton');
            
            if (action === 'out') {
                title.textContent = 'Konfirmasi Keluar';
                message.textContent = `Apakah mobil ${licensePlate} sudah keluar dari pabrik?`;
                confirmBtn.textContent = 'Ya, Sudah Keluar';
                confirmBtn.style.backgroundColor = '#dc2626';
                confirmBtn.onmouseover = function() { this.style.backgroundColor = '#b91c1c'; };
                confirmBtn.onmouseout = function() { this.style.backgroundColor = '#dc2626'; };
            } else if (action === 'delete') {
                title.textContent = 'Konfirmasi Hapus';
                message.textContent = `Apakah Anda yakin ingin menghapus data mobil ${licensePlate}?`;
                confirmBtn.textContent = 'Ya, Hapus';
                confirmBtn.style.backgroundColor = '#dc2626';
                confirmBtn.onmouseover = function() { this.style.backgroundColor = '#b91c1c'; };
                confirmBtn.onmouseout = function() { this.style.backgroundColor = '#dc2626'; };
            }
            
            modal.style.display = 'block';
        }

        function closeModal() {
            document.getElementById('confirmModal').style.display = 'none';
            currentAction = null;
            currentId = null;
        }

        function confirmAction() {
            if (currentAction === 'out') {
                document.getElementById('form-out-' + currentId).submit();
            } else if (currentAction === 'delete') {
                document.getElementById('form-delete-' + currentId).submit();
            }
            closeModal();
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('confirmModal');
            if (event.target === modal) {
                closeModal();
            }
        }

        // Close modal with ESC key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
    </script>
</x-app-layout>