<section class="py-24 bg-background">

    <div class="container mx-auto px-6">

        <div class="text-center mb-16">

            <span class="text-primary uppercase tracking-[4px] text-sm">
                Business Units
            </span>

            <h2 class="text-4xl font-heading font-bold mt-3">
                Our Business Divisions
            </h2>

            <p class="text-text-secondary mt-4 max-w-3xl mx-auto">
                RUDAL 7984 operates across multiple sectors with a focus on sustainable growth and long-term value
                creation.
            </p>

        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">

            @forelse($businessDivisions as $division)
                <div class="bg-surface rounded-2xl border border-border p-8 text-center hover:border-primary transition">

                    <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-5">

                        <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2
                                2H5a2 2 0 01-2-2v-6a2 2 0
                                012-2m14 0V9a2 2 0
                                00-2-2M7 11V9a2 2 0
                                012-2h6a2 2 0 012 2v2" />

                        </svg>

                    </div>

                    <h3 class="text-xl font-semibold mb-3">
                        {{ $division->name }}
                    </h3>

                    <p class="text-text-secondary text-sm">
                        {{ Str::limit(strip_tags($division->description), 100) }}
                    </p>

                </div>

            @empty

                <div class="col-span-full text-center text-text-secondary">
                    No business divisions available.
                </div>
            @endforelse

        </div>

    </div>

</section>
