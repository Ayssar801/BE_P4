<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="container d-flex justify-content-center">
                        <div class="col-md-8">
                            <h2 class="my-3">{{ $title }}</h2>

                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-primary text-white py-3">
                                    <h5 class="mb-0 font-semibold">Gebruiker bewerken: {{ $user->name }}</h5>
                                </div>
                                <div class="card-body p-4">
                                    <form action="{{ route('praktijkmanagement.update', $user->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <!-- Name -->
                                        <div class="mb-3">
                                            <label for="name" class="form-label font-semibold text-gray-700">Naam</label>
                                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                            @error('name')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Email -->
                                        <div class="mb-3">
                                            <label for="email" class="form-label font-semibold text-gray-700">E-mailadres</label>
                                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                            @error('email')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Role -->
                                        <div class="mb-3">
                                            <label for="rolename" class="form-label font-semibold text-gray-700">Gebruikersrol</label>
                                            <select class="form-select" id="rolename" name="rolename" required>
                                                <option value="patient" {{ old('rolename', $user->rolename) === 'patient' ? 'selected' : '' }}>Patiënt (Klant)</option>
                                                <option value="tandarts" {{ old('rolename', $user->rolename) === 'tandarts' ? 'selected' : '' }}>Tandarts</option>
                                                <option value="mondhygienist" {{ old('rolename', $user->rolename) === 'mondhygienist' ? 'selected' : '' }}>Mondhygiënist</option>
                                                <option value="assistent" {{ old('rolename', $user->rolename) === 'assistent' ? 'selected' : '' }}>Assistent</option>
                                                <option value="praktijkmanagement" {{ old('rolename', $user->rolename) === 'praktijkmanagement' ? 'selected' : '' }}>Praktijkmanagement</option>
                                            </select>
                                            @error('rolename')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center mt-4">
                                            <a href="{{ route('praktijkmanagement.userroles') }}" class="btn btn-secondary">Annuleren</a>
                                            <button type="submit" class="btn btn-primary">Opslaan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
