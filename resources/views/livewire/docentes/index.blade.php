<div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach ($docentes as $docente)
            <article class="group flex rounded-radius max-w-sm flex-col overflow-hidden border border-outline bg-surface-alt text-on-surface dark:border-outline-dark dark:bg-surface-dark-alt dark:text-on-surface-dark">
   
        <div class="h-44 md:h-64 overflow-hidden">       
            @if ($docente->foto)
                    <img src="{{ asset('storage/' . $docente->foto) }}" alt="Foto de {{ $docente->name }}" class="object-cover transition duration-700 ease-out group-hover:scale-105">
                @else
                    <div class="flex h-24 w-24 items-center justify-center rounded-full bg-gray-200 text-gray-500 border-2 border-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
            @endif
        </div>

        <div class="flex flex-col gap-4 p-6">
            <div class="flex items-center gap-1 font-medium">
                <span>{{ $docente->name }}</span>
            </div>
            <h3 class="text-balance text-xl lg:text-2xl font-bold text-on-surface-strong dark:text-on-surface-dark-strong" aria-describedby="tripDescription">Rol: {{ $docente->rol }}</h3>
            <p id="tripDescription" class="text-pretty text-sm mb-2">{{ $docente->email }}</p>
        </p>

       <p class="text-sm text-gray-500 dark:text-gray-400">
                @if($docente->telefono)
                    @php
                        // limpiar espacios y signos
                        $whatsappNumber = preg_replace('/[^0-9]/', '', $docente->telefono);
                    @endphp
                    <a href="https://wa.me/{{ $whatsappNumber }}" 
                    target="_blank" 
                    class="text-green-600 font-semibold underline flex items-center gap-1">
                    
                    
                        <!-- Icono WhatsApp SVG -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="h-5 w-5 fill-current text-green-500">
                            <path d="M16 0C7.163 0 0 7.163 0 16c0 2.814.737 5.444 2.018 7.722L0 32l8.52-2.003C10.569 30.072 13.217 31 16 31c8.837 0 16-7.163 16-16S24.837 0 16 0zm0 29.231c-2.71 0-5.27-.737-7.469-2.018l-.534-.317-5.06 1.188 1.188-5.06-.328-.536C2.503 21.284 1.769 18.725 1.769 16 1.769 8.579 8.579 1.769 16 1.769s14.231 6.81 14.231 14.231-6.81 14.231-14.231 14.231z"/>
                            <path d="M23.515 20.174c-.388-.194-2.306-1.135-2.663-1.26-.357-.126-.616-.194-.875.194-.26.388-1.005 1.26-1.233 1.518-.228.26-.457.29-.845.096-.388-.194-1.637-.602-3.118-1.923-1.153-1.026-1.928-2.29-2.156-2.678-.228-.388-.024-.597.17-.791.175-.175.388-.456.582-.684.194-.228.26-.388.388-.646.126-.257.063-.482-.032-.676-.096-.194-.875-2.103-1.2-2.88-.316-.756-.638-.65-.875-.663l-.746-.012c-.257 0-.676.096-1.032.482s-1.356 1.323-1.356 3.225c0 1.902 1.388 3.744 1.582 3.998.194.257 2.728 4.167 6.611 5.842.924.398 1.643.636 2.2.813.924.29 1.767.248 2.433.151.741-.108 2.306-.942 2.633-1.853.326-.911.326-1.694.228-1.853-.097-.159-.357-.257-.745-.451z"/>
                        </svg>

                        {{ $docente->telefono }}
                    </a>
                @else
                    —
                @endif
         </p>

        @if ($docente->link)
            <a href="{{ Str::startsWith($docente->link, ['http://', 'https://']) ? $docente->link : 'https://' . $docente->link }}" 
                 target="_blank" 
                class="mt-2 inline-block text-blue-600 dark:text-blue-400 hover:underline">
                Ver Link
            </a>
        @endif
        
    </div>
   
    </article>
    @endforeach
</div>


@foreach ($docentes as $docente)

 @endforeach