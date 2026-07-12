<x-guest-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400..700;1,400..700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root{
            --ink:#2A1A12;
            --ink-soft:#4a342a;
            --terra:#B96A4B;
            --taupe:#A88C76;
            --cream:#F4ECE0;
            --cream-2:#EFE4D3;
            --white:#FBF7F0;
            --line:rgba(42,26,18,.18);
            --line-soft:rgba(42,26,18,.09);

            --f-serif:"Cormorant Garamond", serif;
            --f-sans:"Poppins", system-ui, sans-serif;

            --pad: clamp(1.25rem, 5vw, 4rem);
            --maxw: 1320px;
            --ease: cubic-bezier(.22,.61,.36,1);
        }
        .editorial-register .bg-gray-100 {
    background-color: transparent !important;
}

.editorial-register .bg-white {
    background-color: var(--cream-2) !important;
    box-shadow: none !important;
    border: 1px solid var(--line);
}

        .editorial-register {
            font-family: var(--f-sans);
            color: var(--ink);
            background: var(--cream);
            background-image:
                linear-gradient(var(--line-soft) 1px, transparent 1px),
                linear-gradient(90deg, var(--line-soft) 1px, transparent 1px);
            background-size: 28px 28px;
            padding: var(--pad);
            border: 1px solid var(--line);
            position: relative;
        }

        .editorial-register::before {
            content: "REGISTRATION";
            font-family: var(--f-sans);
            font-size: .7rem;
            letter-spacing: .35em;
            color: var(--taupe);
            display: block;
            margin-bottom: .5rem;
        }

        .editorial-register .ed-title {
            font-family: var(--f-serif);
            font-size: clamp(2rem, 4vw, 2.75rem);
            font-weight: 600;
            font-style: italic;
            color: var(--ink);
            border-bottom: 1px solid var(--line);
            padding-bottom: 1rem;
            margin-bottom: 1.75rem;
        }

        .editorial-register .ed-field {
            margin-top: 1.5rem;
        }

        .editorial-register .ed-field label {
            font-family: var(--f-sans);
            font-size: .72rem;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: var(--ink-soft);
            display: block;
            margin-bottom: .4rem;
        }

        .editorial-register .ed-field input[type="text"],
        .editorial-register .ed-field input[type="email"],
        .editorial-register .ed-field input[type="password"] {
            width: 100%;
            background: var(--white);
            border: none;
            border-bottom: 1px solid var(--line);
            border-radius: 0;
            padding: .65rem .25rem;
            font-family: var(--f-serif);
            font-size: 1.15rem;
            color: var(--ink);
            transition: border-color .25s var(--ease), background .25s var(--ease);
        }

        .editorial-register .ed-field input:focus {
            outline: none;
            border-color: var(--terra);
            background: var(--cream-2);
            box-shadow: none;
        }

        .editorial-register .ed-terms {
            margin-top: 1.5rem;
            font-family: var(--f-sans);
            font-size: .85rem;
            color: var(--ink-soft);
        }

        .editorial-register .ed-terms a {
            color: var(--terra);
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .editorial-register .ed-footer {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .editorial-register .ed-login-link {
            font-family: var(--f-sans);
            font-size: .8rem;
            letter-spacing: .05em;
            color: var(--ink-soft);
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .editorial-register .ed-login-link:hover {
            color: var(--terra);
        }

        .editorial-register .ed-btn {
            font-family: var(--f-sans);
            font-size: .78rem;
            letter-spacing: .2em;
            text-transform: uppercase;
            background: var(--ink);
            color: var(--white);
            border: 1px solid var(--ink);
            border-radius: 0;
            padding: .75rem 1.75rem;
            cursor: pointer;
            transition: background .25s var(--ease), color .25s var(--ease), border-color .25s var(--ease);
        }

        .editorial-register .ed-btn:hover {
            background: var(--terra);
            border-color: var(--terra);
            color: var(--white);
        }

        .editorial-register .ed-checkbox {
            accent-color: var(--terra);
        }
    </style>

    <div class="editorial-register">
        <x-authentication-card>
            <x-slot name="logo">
              
            </x-slot>

            <h1 class="ed-title">Create an Account</h1>

            <x-validation-errors class="mb-4" />

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="ed-field">
                    <x-label for="name" value="{{ __('Name') }}" />
                    <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                </div>

                <div class="ed-field">
                    <x-label for="email" value="{{ __('Email') }}" />
                    <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
                </div>

                <div class="ed-field">
                    <x-label for="password" value="{{ __('Password') }}" />
                    <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                </div>

                <div class="ed-field">
                    <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" />
                    <x-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                </div>

                @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                    <div class="ed-terms">
                        <x-label for="terms">
                            <div class="flex items-center">
                                <x-checkbox name="terms" id="terms" required class="ed-checkbox" />

                                <div class="ms-2">
                                    {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                            'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'">'.__('Terms of Service').'</a>',
                                            'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'">'.__('Privacy Policy').'</a>',
                                    ]) !!}
                                </div>
                            </div>
                        </x-label>
                    </div>
                @endif

                <div class="ed-footer">
                    <a class="ed-login-link" href="{{ route('login') }}">
                        {{ __('Already registered?') }}
                    </a>

                    <x-button class="ed-btn">
                        {{ __('register') }}
                    </x-button>
                </div>
            </form>
        </x-authentication-card>
    </div>
</x-guest-layout>