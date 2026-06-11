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
                                <div class="card-header bg-info text-white py-3">
                                    <h5 class="mb-0 font-semibold">Details van gebruiker: {{ $user->name }}</h5>
                                </div>
                                <div class="card-body p-4">
                                    <table class="table table-hover table-bordered mb-4">
                                        <tbody>
                                            <tr>
                                                <th class="w-30 bg-light">ID</th>
                                                <td>{{ $user->id }}</td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light">Naam</th>
                                                <td>{{ $user->name }}</td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light">E-mailadres</th>
                                                <td>{{ $user->email }}</td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light">Gebruikersrol</th>
                                                <td>
                                                    <span class="badge bg-secondary text-capitalize">{{ $user->rolename }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light">Geregistreerd op</th>
                                                <td>{{ $user->created_at ? $user->created_at->format('d-m-Y H:i:s') : '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light">Laatst bijgewerkt</th>
                                                <td>{{ $user->updated_at ? $user->updated_at->format('d-m-Y H:i:s') : '-' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="{{ route('praktijkmanagement.userroles') }}" class="btn btn-secondary">Terug naar overzicht</a>
                                        <a href="{{ route('praktijkmanagement.edit', $user->id) }}" class="btn btn-success">Wijzigen</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
