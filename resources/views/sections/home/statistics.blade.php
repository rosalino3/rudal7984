<section class="relative py-20 bg-surface border-y border-border">

    <div class="container mx-auto px-6">

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">

            <div class="text-center">

                <div class="text-4xl lg:text-5xl font-bold text-primary">
                    {{ number_format($statistics['lottery_results']) }}+
                </div>

                <p class="mt-3 text-text-secondary uppercase tracking-wider text-sm">
                    Lottery Results
                </p>

            </div>

            <div class="text-center">

                <div class="text-4xl lg:text-5xl font-bold text-primary">
                    {{ number_format($statistics['properties']) }}
                </div>

                <p class="mt-3 text-text-secondary uppercase tracking-wider text-sm">
                    Properties
                </p>

            </div>

            <div class="text-center">

                <div class="text-4xl lg:text-5xl font-bold text-primary">
                    {{ number_format($statistics['divisions']) }}
                </div>

                <p class="mt-3 text-text-secondary uppercase tracking-wider text-sm">
                    Business Divisions
                </p>

            </div>

            <div class="text-center">

                <div class="text-4xl lg:text-5xl font-bold text-primary">
                    {{ number_format($statistics['activities']) }}+
                </div>

                <p class="mt-3 text-text-secondary uppercase tracking-wider text-sm">
                    Social Activities
                </p>

            </div>

        </div>

    </div>

</section>
