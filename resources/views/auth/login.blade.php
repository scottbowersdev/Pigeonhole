<x-login-layout>

    <x-slot:meta_title>Login - Pigeonhole | Organise your money</x-slot:meta_title>

    <div class="min-h-screen bg-gray-100 dark:bg-slate-900 flex items-center justify-center p-4">
        <div class="max-w-md w-full bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8">
            <div class="items-center justify-center flex mb-6">
                <a href="/login">
                    <x-logo />
                </a>
              </div>
          <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6 text-center">Log In</h2>

          @if (session('status'))
            <x-messages type="success">{{ session('status') }}</x-messages>
          @endif
          
          <form class="space-y-4" method="POST" action="/login">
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
                        <x-form.label for="password">Password</x-form.label>
                        <div class="mt-2">
                            <x-form.input name="password" id="password" type="password" placeholder="••••••••" required />
                            <x-form.error name="password"></x-form.error>
                        </div>
                    </div>
                </x-form.field>
            </div>
      
            <div class="flex items-center justify-between">
              <label class="flex items-center">
                <input type="checkbox" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"/>
                <span class="ml-2 text-sm text-gray-600 dark:text-gray-300">Remember me</span>
              </label>
              <a href="/forgot-password" class="text-sm ui-text-link">Forgot password?</a>
            </div>
      
            <x-button type="submit" class="w-full">
              Sign In
            </x-button>
          </form>
      
          <div class="mt-6 text-center text-sm text-gray-600 dark:text-gray-300">
            Don't have an account? 
            <a href="/register" class="ui-text-link">Sign up</a>
          </div>
        </div>
      </div>

</x-login-layout>