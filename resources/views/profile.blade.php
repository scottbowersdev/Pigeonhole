<x-layout>

    <x-slot:meta_title>My Profile - Pigeonhole | Organise your money</x-slot:meta_title>
    <x-slot:page_title>My Profile</x-slot:page_title>
    <x-slot:buttons></x-slot:buttons>

    @if(session('success'))
    <x-messages type="success">{{ session('success') }}</x-messages>
    @endif

    <div class="ui-form-shell">
        <div class="ui-form-card">

            <form class="max-w-screen-md m-auto" method="POST" action="/profile">
                @csrf
                @method('PATCH')
                <div class="space-y-6">
                    <div class="pb-2">
                        <h2 class="text-base/7 font-semibold text-gray-900 dark:text-white">My Profile</h2>

                        <div class="ui-form-grid">

                            <div class="min-w-0">
                                <x-form.field>
                                    <div class="sm:col-span-5">
                                        <x-form.label for="email">Email</x-form.label>
                                        <div class="mt-2">
                                            <x-form.input type="text" name="email" id="email" placeholder="john@example.com" :value="Auth::user()->email" required />
                                            <x-form.error name="email"></x-form.error>
                                        </div>
                                    </div>
                                </x-form.field>
                            </div>
                            
                            <div class="min-w-0">
                                <x-form.field>
                                    <div class="sm:col-span-5">
                                        <x-form.label for="first_name">First name</x-form.label>
                                        <div class="mt-2">
                                            <x-form.input type="text" name="first_name" id="first_name" placeholder="John" :value="Auth::user()->first_name" required />
                                            <x-form.error name="first_name"></x-form.error>
                                        </div>
                                    </div>
                                </x-form.field>
                            </div>

                            <div class="min-w-0">
                                <x-form.field>
                                    <div class="sm:col-span-5">
                                        <x-form.label for="surname">Surname</x-form.label>
                                        <div class="mt-2">
                                            <x-form.input type="text" name="surname" id="surname" placeholder="Doe" :value="Auth::user()->surname" required />
                                            <x-form.error name="surname"></x-form.error>
                                        </div>
                                    </div>
                                </x-form.field>
                            </div>

                            <div class="min-w-0">
                                <div class="sm:col-span-5">
                                    <x-form.label for="monthly_income">Monthly income (&pound;)</x-form.label>
                                    <div class="mt-2">
                                        <x-form.input type="number" min="0.01" step="0.01" name="monthly_income" id="monthly_income" value="{{ Auth::user()->monthly_income }}" placeholder="2000" required />
                
                                        <x-form.error name="monthly_income"></x-form.error>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                <div class="ui-form-actions sm:justify-between">
                    <x-button href="/" variant="secondary">Cancel</x-button>
                    <x-button type="submit">Update</x-button>
                </div>
            </form>

        </div>
    </div>

</x-layout>