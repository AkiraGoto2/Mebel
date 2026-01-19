<x-layouts::auth>
    <div class="flex flex-col gap-6">
        <x-auth-header 
            :title="__('Create an account')" 
            :description="__('Enter your details below to create your account')" 
        />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf
            

                <!-- Фамилия -->
                <flux:input
                    name="lastname"
                    :label="__('Фамилия')"
                    :value="old('lastname')"
                    type="text"
                    required
                    autofocus
                    autocomplete="family-name"
                    :placeholder="__('Иванов')"
                />

                <!-- Имя -->
                <flux:input
                    name="firstname"
                    :label="__('Имя')"
                    :value="old('firstname')"
                    type="text"
                    required
                    autocomplete="given-name"
                    :placeholder="__('Иван')"
                />

                <!-- Отчество -->
                <flux:input
                    name="middlename"
                    :label="__('Отчество')"
                    :value="old('middlename')"
                    type="text"
                    autocomplete="additional-name"
                    :placeholder="__('Иванович')"
                />


            <!-- Логин -->
            <flux:input
                name="login"
                :label="__('Логин')"
                :value="old('login')"
                type="text"
                required
                autocomplete="username"
                :placeholder="__('Уникальный логин')"
            />

            <!-- Email -->
            <flux:input
                name="email"
                :label="__('Email')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
            />

            <!-- Телефон -->
            <flux:input
                name="tel"
                :label="__('Телефон')"
                :value="old('tel')"
                type="tel"
                required
                autocomplete="tel"
                placeholder="+7 (999) 123-45-67"
            />

            <!-- Пароль -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <flux:input
                    name="password"
                    :label="__('Пароль')"
                    type="password"
                    required
                    autocomplete="new-password"
                    :placeholder="__('Минимум 8 символов')"
                    viewable
                />

                <flux:input
                    name="password_confirmation"
                    :label="__('Подтверждение пароля')"
                    type="password"
                    required
                    autocomplete="new-password"
                    :placeholder="__('Повторите пароль')"
                    viewable
                />
            </div>



            <!-- Ошибки валидации -->
            @if($errors->any())
                <div class="p-4 bg-red-50 border border-red-200 rounded-lg dark:bg-red-900/20 dark:border-red-800">
                    <ul class="text-sm text-red-600 dark:text-red-400 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" class="w-full" data-test="register-user-button">
                    {{ __('Зарегистрироваться') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Уже есть аккаунт?') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ __('Войти') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>