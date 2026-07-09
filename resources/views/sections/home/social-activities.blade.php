<section class="py-24 bg-surface">

    <div class="container mx-auto px-6">

        <div class="mb-16 text-center">

            <span class="text-primary uppercase tracking-[4px] text-sm">
                Social Impact
            </span>

            <h2 class="text-4xl font-heading font-bold mt-3">
                Community Activities
            </h2>

            <p class="text-text-secondary mt-4 max-w-3xl mx-auto">
                Supporting communities through meaningful social programs and initiatives.
            </p>

        </div>

        <div class="grid lg:grid-cols-3 gap-8">

            @forelse($socialActivities as $activity)
                <article class="bg-surface-2 rounded-2xl overflow-hidden border border-border">

                    <div class="aspect-video bg-surface-3">

                        @if (!empty($activity->images))
                            <img src="{{ asset('storage/' . $activity->images[0]) }}" class="w-full h-full object-cover">
                        @endif

                    </div>

                    <div class="p-6">

                        <div class="text-primary text-sm mb-3">
                            {{ $activity->date }}
                        </div>

                        <h3 class="text-xl font-semibold mb-3">
                            {{ $activity->title }}
                        </h3>

                        <p class="text-text-secondary text-sm">
                            {{ Str::limit(strip_tags($activity->description), 120) }}
                        </p>

                    </div>

                </article>

            @empty

                <div class="col-span-full text-center text-text-secondary">
                    No activities available.
                </div>
            @endforelse

        </div>

    </div>

</section>
