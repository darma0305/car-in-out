<x-app-layout>
    <x-slot name="header">
        <h2 style="font-weight: 600; font-size: 1.25rem; color: #1f2937; line-height: 1.75;">
            History Keluar Masuk Mobil
        </h2>
    </x-slot>

    <div style="padding: 1.5rem 0;">
        <div style="max-width: 80rem; margin: 0 auto; padding: 0 1.5rem;">
            <div style="margin-bottom: 1rem;">
                <a href="{{ route('car-entries.index') }}" 
                   style="background-color: #4b5563; color: white; font-weight: 600; padding: 0.5rem 1rem; border-radius: 0.375rem; text-decoration: none; display: inline-block; box-shadow: 0 1px 3px rgba(0,0,0,0.3); border: 1px solid #374151;"
                   onmouseover="this.style.backgroundColor='#374151'" 
                   onmouseout="this.style.backgroundColor='#4b5563'">
                    ← Kembali
                </a>
            </div>

            <div style="background-color: white; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-radius: 0.5rem;">
                <div style="padding: 1.5rem; background-color: white; border-bottom: 1px solid #e5e7eb;">
                    <div style="overflow-x: auto;">
                        <table style="min-width: 100%; border-collapse: collapse;">
                            <thead style="background-color: #f9fafb;">
                                <tr>
                                    <th style="padding: 0.75rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #e5e7eb;">Plat</th>
                                    <th style="padding: 0.75rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #e5e7eb;">Supir</th>
                                    <th style="padding: 0.75rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #e5e7eb;">Masuk</th>
                                    <th style="padding: 0.75rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #e5e7eb;">Keluar</th>
                                    <th style="padding: 0.75rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #e5e7eb;">Durasi</th>
                                    <th style="padding: 0.75rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #e5e7eb;">Status</th>
                                </tr>
                            </thead>
                            <tbody style="background-color: white;">
                                @foreach($allEntries as $entry)
                                <tr style="border-bottom: 1px solid #e5e7eb;">
                                    <td style="padding: 1rem 1.5rem; white-space: nowrap; font-weight: 700; color: #111827;">{{ $entry->license_plate }}</td>
                                    <td style="padding: 1rem 1.5rem; white-space: nowrap; color: #374151;">{{ $entry->driver_name ?? '-' }}</td>
                                    <td style="padding: 1rem 1.5rem; white-space: nowrap; color: #374151;">{{ $entry->time_in->format('d/m/Y H:i') }}</td>
                                    <td style="padding: 1rem 1.5rem; white-space: nowrap; color: #374151;">
                                        @if($entry->time_out)
                                            {{ $entry->time_out->format('d/m/Y H:i') }}
                                        @else
                                            <span style="color: #9ca3af;">-</span>
                                        @endif
                                    </td>
                                    <td style="padding: 1rem 1.5rem; white-space: nowrap; color: #374151;">
                                        @if($entry->time_out)
                                            @php
                                                $duration = $entry->time_in->diff($entry->time_out);
                                                echo $duration->format('%h jam %i menit');
                                            @endphp
                                        @else
                                            <span style="color: #16a34a; font-weight: 700;">Masih di dalam</span>
                                        @endif
                                    </td>
                                    <td style="padding: 1rem 1.5rem; white-space: nowrap;">
                                        @if($entry->status === 'in')
                                            <span style="padding: 0.125rem 0.5rem; display: inline-flex; font-size: 0.75rem; line-height: 1.25rem; font-weight: 600; border-radius: 9999px; background-color: #d1fae5; color: #065f46;">
                                                DI DALAM
                                            </span>
                                        @else
                                            <span style="padding: 0.125rem 0.5rem; display: inline-flex; font-size: 0.75rem; line-height: 1.25rem; font-weight: 600; border-radius: 9999px; background-color: #fee2e2; color: #991b1b;">
                                                KELUAR
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div style="margin-top: 1rem;">
                        {{ $allEntries->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>