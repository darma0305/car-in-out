<x-app-layout>
    <x-slot name="header">
        <h2 style="font-weight: 600; font-size: 1.25rem; color: #1f2937; line-height: 1.75;">
            Dashboard Monitoring Mobil
        </h2>
    </x-slot>

    <div style="padding: 1.5rem 0;">
        <div style="max-width: 80rem; margin: 0 auto; padding: 0 1.5rem;">
            <!-- Quick Stats -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
                <!-- Mobil di Dalam -->
                <div style="background-color: white; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-radius: 0.5rem; padding: 1.5rem;">
                    <div style="display: flex; align-items: center;">
                        <div style="flex-shrink: 0; background-color: #3b82f6; border-radius: 0.375rem; padding: 0.75rem;">
                            <svg style="height: 1.5rem; width: 1.5rem; color: white;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div style="margin-left: 1rem;">
                            <p style="font-size: 0.875rem; font-weight: 500; color: #111827; margin: 0;">Mobil di Dalam</p>
                            <p style="font-size: 1.125rem; font-weight: 600; color: #374151; margin: 0.25rem 0 0 0;">
                                {{ \App\Models\CarEntry::inside()->count() }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Total Hari Ini -->
                <div style="background-color: white; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-radius: 0.5rem; padding: 1.5rem;">
                    <div style="display: flex; align-items: center;">
                        <div style="flex-shrink: 0; background-color: #10b981; border-radius: 0.375rem; padding: 0.75rem;">
                            <svg style="height: 1.5rem; width: 1.5rem; color: white;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div style="margin-left: 1rem;">
                            <p style="font-size: 0.875rem; font-weight: 500; color: #111827; margin: 0;">Total Hari Ini</p>
                            <p style="font-size: 1.125rem; font-weight: 600; color: #374151; margin: 0.25rem 0 0 0;">
                                {{ \App\Models\CarEntry::whereDate('created_at', today())->count() }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Mobil Keluar -->
                <div style="background-color: white; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-radius: 0.5rem; padding: 1.5rem;">
                    <div style="display: flex; align-items: center;">
                        <div style="flex-shrink: 0; background-color: #ef4444; border-radius: 0.375rem; padding: 0.75rem;">
                            <svg style="height: 1.5rem; width: 1.5rem; color: white;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </div>
                        <div style="margin-left: 1rem;">
                            <p style="font-size: 0.875rem; font-weight: 500; color: #111827; margin: 0;">Mobil Keluar</p>
                            <p style="font-size: 1.125rem; font-weight: 600; color: #374151; margin: 0.25rem 0 0 0;">
                                {{ \App\Models\CarEntry::outside()->count() }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div style="margin-bottom: 1.5rem;">
                <div style="display: flex; flex-wrap: wrap; gap: 1rem;">
                    <a href="{{ route('car-entries.index') }}" 
                       style="display: inline-flex; align-items: center; padding: 0.5rem 1rem; background-color: #2563eb; border: 1px solid transparent; border-radius: 0.375rem; font-weight: 600; font-size: 0.75rem; color: white; text-transform: uppercase; letter-spacing: 0.05em; text-decoration: none; box-shadow: 0 1px 3px rgba(0,0,0,0.2); transition: all 0.15s;"
                       onmouseover="this.style.backgroundColor='#1d4ed8'" 
                       onmouseout="this.style.backgroundColor='#2563eb'">
                        <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Lihat Mobil di Dalam
                    </a>

                    <a href="{{ route('car-entries.create') }}" 
                       style="display: inline-flex; align-items: center; padding: 0.5rem 1rem; background-color: #16a34a; border: 1px solid transparent; border-radius: 0.375rem; font-weight: 600; font-size: 0.75rem; color: white; text-transform: uppercase; letter-spacing: 0.05em; text-decoration: none; box-shadow: 0 1px 3px rgba(0,0,0,0.2); transition: all 0.15s;"
                       onmouseover="this.style.backgroundColor='#15803d'" 
                       onmouseout="this.style.backgroundColor='#16a34a'">
                        <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Catat Mobil Masuk
                    </a>

                    <a href="{{ route('car-entries.history') }}" 
                       style="display: inline-flex; align-items: center; padding: 0.5rem 1rem; background-color: #4b5563; border: 1px solid transparent; border-radius: 0.375rem; font-weight: 600; font-size: 0.75rem; color: white; text-transform: uppercase; letter-spacing: 0.05em; text-decoration: none; box-shadow: 0 1px 3px rgba(0,0,0,0.2); transition: all 0.15s;"
                       onmouseover="this.style.backgroundColor='#374151'" 
                       onmouseout="this.style.backgroundColor='#4b5563'">
                        <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Lihat History
                    </a>
                </div>
            </div>

            <!-- Recent Activity -->
            <div style="background-color: white; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-radius: 0.5rem;">
                <div style="padding: 1.5rem; background-color: white; border-bottom: 1px solid #e5e7eb;">
                    <h3 style="font-size: 1.125rem; font-weight: 600; color: #1f2937; margin: 0 0 1rem 0;">Aktivitas Terakhir</h3>
                    
                    @php
                        $recentEntries = \App\Models\CarEntry::latest()->limit(10)->get();
                    @endphp
                    
                    @if($recentEntries->isEmpty())
                        <p style="color: #6b7280; text-align: center; padding: 2rem 0;">Belum ada data mobil masuk/keluar.</p>
                    @else
                        <div>
                            @foreach($recentEntries as $entry)
                            <div style="display: flex; align-items: start; border-bottom: 1px solid #f3f4f6; padding-bottom: 1rem; margin-bottom: 1rem; {{ $loop->last ? 'border: none; margin-bottom: 0;' : '' }}">
                                <div style="flex-shrink: 0;">
                                    @if($entry->status === 'in')
                                        <div style="width: 2rem; height: 2rem; border-radius: 50%; background-color: #d1fae5; display: flex; align-items: center; justify-content: center;">
                                            <svg style="width: 1rem; height: 1rem; color: #059669;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                    @else
                                        <div style="width: 2rem; height: 2rem; border-radius: 50%; background-color: #fee2e2; display: flex; align-items: center; justify-content: center;">
                                            <svg style="width: 1rem; height: 1rem; color: #dc2626;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div style="margin-left: 0.75rem;">
                                    <p style="font-size: 0.875rem; font-weight: 500; color: #111827; margin: 0;">
                                        <span style="font-weight: 700;">{{ $entry->license_plate }}</span> 
                                        {{ $entry->status === 'in' ? 'masuk' : 'keluar' }}
                                        @if($entry->driver_name)
                                            (Supir: {{ $entry->driver_name }})
                                        @endif
                                    </p>
                                    <p style="font-size: 0.75rem; color: #6b7280; margin: 0.25rem 0 0 0;">
                                        {{ $entry->status === 'in' ? 'Masuk: ' : 'Keluar: ' }}
                                        {{ $entry->status === 'in' ? $entry->time_in->format('d/m/Y H:i') : ($entry->time_out ? $entry->time_out->format('d/m/Y H:i') : '-') }}
                                        @if($entry->purpose)
                                            • Tujuan: {{ $entry->purpose }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <div style="margin-top: 1rem; text-align: center;">
                            <a href="{{ route('car-entries.history') }}" 
                               style="color: #2563eb; text-decoration: none; font-size: 0.875rem; font-weight: 500;"
                               onmouseover="this.style.color='#1d4ed8'" 
                               onmouseout="this.style.color='#2563eb'">
                                Lihat semua history →
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>