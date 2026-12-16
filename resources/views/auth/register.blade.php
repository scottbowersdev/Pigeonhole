<x-login-layout>

    <x-slot:meta_title>Register - Pigeonhole | Organise your money</x-slot:meta_title>

    <div class="min-h-screen bg-gray-100 dark:bg-slate-900 flex items-center justify-center p-4">
        <div class="max-w-md w-full bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8">
          <div class="items-center justify-center flex mb-6">
            <a href="/login">
                <x-logo />
            </a>
          </div>
          <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6 text-center">Register</h2>
          
          <form class="space-y-4" method="POST" action="/register">
            @csrf

            <div>
                <x-form.field>
                    <div class="sm:col-span-5">
                        <x-form.label for="email">Email</x-form.label>
                        <div class="mt-2">
                            <x-form.input type="text" name="email" id="email" placeholder="john@example.com" required />
                            <x-form.error name="email"></x-form.error>
                        </div>
                    </div>
                </x-form.field>
            </div>
            
            <div>
                <x-form.field>
                    <div class="sm:col-span-5">
                        <x-form.label for="first_name">First name</x-form.label>
                        <div class="mt-2">
                            <x-form.input type="text" name="first_name" id="first_name" placeholder="John" :value="old('first_name')" required />
                            <x-form.error name="first_name"></x-form.error>
                        </div>
                    </div>
                </x-form.field>
              </div>

              <div>
                <x-form.field>
                    <div class="sm:col-span-5">
                        <x-form.label for="surname">Surname</x-form.label>
                        <div class="mt-2">
                            <x-form.input type="text" name="surname" id="surname" placeholder="Doe" :value="old('surname')" required />
                            <x-form.error name="surname"></x-form.error>
                        </div>
                    </div>
                </x-form.field>
              </div>

              <div>
                <div class="sm:col-span-5">
                    <x-form.label for="monthly_income">Monthly income (&pound;)</x-form.label>
                    <div class="mt-2">
                        <x-form.input type="number" min="0.01" step="0.01" name="monthly_income" id="monthly_income" placeholder="2000" required />
                        <x-form.error name="monthly_income"></x-form.error>
                    </div>
                </div>
              </div>
      
            <div>
                <x-form.field>
                    <div class="sm:col-span-5">
                        <x-form.label for="password">Password</x-form.label>
                        <div class="mt-2">
                            <x-form.input type="password" name="password" id="password" required />
                            <x-form.error name="password"></x-form.error>
                        </div>
                    </div>
                </x-form.field>
            </div>

            <div>
                <x-form.field>
                    <div class="sm:col-span-5">
                        <x-form.label for="password_confirmation">Confirm Password</x-form.label>
                        <div class="mt-2">
                            <x-form.input type="password" name="password_confirmation" id="password_confirmation" required />
                            <x-form.error name="password_confirmation"></x-form.error>
                        </div>
                    </div>
                </x-form.field>
            </div>
            
            <x-button type="submit" class="w-full">
              Create Account
            </x-button>
          </form>
      
          <div class="mt-6 text-center text-sm text-gray-600 dark:text-gray-300">
            Already have an account? 
            <a href="/login" class="ui-text-link">Log In</a>
          </div>
        </div>
      </div>

</x-login-layout>