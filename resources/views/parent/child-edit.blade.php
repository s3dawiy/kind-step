<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Child Details') }}: {{ $child->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900 dark:text-gray-100">
                    
                    <div class="mb-6 p-4 bg-blue-50 text-blue-800 rounded-lg text-sm">
                        <strong>Note:</strong> Currently assigned to <strong>{{ $child->doctor ? $child->doctor->name : 'No doctor' }}</strong>. 
                        Changing the doctor will require the new doctor to approve the request before the child can resume therapy.
                    </div>

                    <form action="{{ route('parent.child.update', $child->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <x-input-label for="password" value="Update Login Password" />
                            <x-text-input id="password" name="password" type="text" class="mt-1 block w-full" placeholder="Leave blank to keep current password" />
                            <p class="text-xs text-gray-500 mt-1">If your child forgot their password, type a new one here (min 6 characters).</p>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="doctor_id" value="Supervising Doctor" />
                            <select id="doctor_id" name="doctor_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>
                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}" {{ $child->doctor_id == $doctor->id ? 'selected' : '' }}>
                                        {{ $doctor->name }} {{ $doctor->doctorProfile ? '('.$doctor->doctorProfile->specialization.')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('doctor_id')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4 gap-4">
                            <a href="{{ route('parent.dashboard') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                                Cancel
                            </a>
                            <x-primary-button>
                                {{ __('Save Changes') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
