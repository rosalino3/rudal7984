<section id="properties" class="py-24 bg-surface">

    <div class="container mx-auto px-6">

        <div class="mb-12 text-center">
            <span class="text-primary uppercase tracking-[4px] text-sm">
                Property Portfolio
            </span>

            <h2 class="text-4xl font-heading font-bold mt-3">
                Featured Properties
            </h2>

            <p class="text-text-secondary mt-4 max-w-2xl mx-auto">
                Discover our premium residential, commercial and investment properties.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            @forelse($featuredProperties as $property)
                <div
                    class="bg-surface-2 rounded-2xl overflow-hidden border border-border hover:-translate-y-2 transition duration-300">

                    <div class="aspect-[4/3] bg-surface-3">

                        @if ($property->images->first())
                            <img src="{{ $property->images->first()->image_path }}" alt="{{ $property->name }}"
                                class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-text-secondary">
                                No Image
                            </div>
                        @endif

                    </div>

                    <div class="p-6">

                        <h3 class="text-xl font-semibold mb-3">
                            {{ $property->title }}
                        </h3>

                        <p class="text-text-secondary text-sm leading-relaxed">
                            {{ Str::limit(strip_tags($property->description), 120) }}
                        </p>

                    </div>

                </div>

            @empty

                <div class="col-span-full text-center text-text-secondary">
                    No featured properties available.
                </div>
            @endforelse

        </div>

    </div>

</section>
