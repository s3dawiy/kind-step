<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Manage Users') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Section: Doctors -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                        <i data-lucide="stethoscope" class="w-5 h-5 text-blue-500"></i>
                        <span>Doctors</span>
                        <span
                            class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs">{{ $doctors->count() }}</span>
                    </h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Name/Email</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Specialization</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Exp.</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Phone</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Price</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Proof</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Status</th>
                                    <th
                                        class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($doctors as $doctor)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                {{ $doctor->name }}
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $doctor->email }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $doctor->doctorProfile->specialization ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $doctor->doctorProfile->experience_years ?? '0' }} yrs
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $doctor->phone ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $doctor->doctorProfile->price ?? '0' }} EGP
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            @if($doctor->doctorProfile && $doctor->doctorProfile->qualification_proof)
                                                <button
                                                    onclick="viewDoc('{{ asset('storage/' . $doctor->doctorProfile->qualification_proof) }}')"
                                                    class="text-blue-600 hover:underline flex items-center gap-1">
                                                    <i data-lucide="eye" class="w-4 h-4"></i> View Docs
                                                </button>
                                            @else
                                                <span class="text-gray-400 italic text-xs">No proof</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($doctor->status === 'active')
                                                <span
                                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                                            @elseif($doctor->status === 'rejected')
                                                <span
                                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Rejected</span>
                                            @else
                                                <span
                                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div class="flex justify-end gap-3 items-center">
                                                <button
                                                    onclick="editUser({{ json_encode($doctor) }}, {{ json_encode($doctor->doctorProfile) }})"
                                                    class="text-indigo-600 hover:text-indigo-900 flex items-center gap-1">
                                                    <i data-lucide="edit-3" class="w-4 h-4"></i> Edit
                                                </button>

                                                @if(!$doctor->doctorProfile || !$doctor->doctorProfile->is_verified)
                                                    <form action="{{ route('admin.doctors.approve', $doctor->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        <button type="submit"
                                                            class="text-green-600 hover:text-green-900 font-bold">Approve</button>
                                                    </form>
                                                    <form action="{{ route('admin.doctors.reject', $doctor->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        <button type="submit" class="text-red-600 hover:text-red-900 font-bold"
                                                            onclick="return confirm('Reject this doctor?')">Reject</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Section: Parents -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                        <i data-lucide="users" class="w-5 h-5 text-indigo-500"></i>
                        <span>Parents</span>
                        <span
                            class="px-2 py-0.5 bg-indigo-100 text-indigo-700 rounded-full text-xs">{{ $parents->count() }}</span>
                    </h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Name/Email</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Phone</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Address</th>
                                    <th
                                        class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($parents as $parent)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                {{ $parent->name }}
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $parent->email }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $parent->phone ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $parent->address ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <button onclick="editUser({{ json_encode($parent) }}, null)"
                                                class="text-indigo-600 hover:text-indigo-900 flex items-center gap-1 ml-auto">
                                                <i data-lucide="edit-3" class="w-4 h-4"></i> Edit
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Section: Children -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                        <i data-lucide="baby" class="w-5 h-5 text-yellow-500"></i>
                        <span>Children</span>
                        <span
                            class="px-2 py-0.5 bg-yellow-100 text-yellow-700 rounded-full text-xs">{{ $children->count() }}</span>
                    </h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Child Name</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Condition</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Parent</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Doctor</th>
                                    <th
                                        class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($children as $child)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                {{ $child->name }}
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">Age: {{ $child->age }}
                                            </div>
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 uppercase font-bold">
                                            {{ $child->condition }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $child->parent->name ?? 'Unknown' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $child->doctor->name ?? 'No active doctor' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <button onclick="editChild({{ json_encode($child) }})"
                                                class="text-indigo-600 hover:text-indigo-900 flex items-center gap-1 ml-auto">
                                                <i data-lucide="edit-3" class="w-4 h-4"></i> Edit
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal: Edit User -->
    <div id="editUserModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div
                class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form id="editUserForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                            <i data-lucide="edit" class="w-5 h-5"></i> Edit User
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Name</label>
                                <input type="text" name="name" id="edit_name" required
                                    class="mt-1 block w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-800 dark:text-white sm:text-sm px-4 py-2.5 transition-all duration-200">
                            </div>
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email</label>
                                <input type="email" name="email" id="edit_email" required
                                    class="mt-1 block w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-800 dark:text-white sm:text-sm px-4 py-2.5 transition-all duration-200">
                            </div>
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Phone</label>
                                <input type="text" name="phone" id="edit_phone"
                                    class="mt-1 block w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-800 dark:text-white sm:text-sm px-4 py-2.5 transition-all duration-200">
                            </div>
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Address</label>
                                <input type="text" name="address" id="edit_address"
                                    class="mt-1 block w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-800 dark:text-white sm:text-sm px-4 py-2.5 transition-all duration-200">
                            </div>
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Role</label>
                                <select name="role" id="edit_role"
                                    class="mt-1 block w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-800 dark:text-white sm:text-sm px-4 py-2.5 transition-all duration-200">
                                    <option value="admin">Admin</option>
                                    <option value="parent">Parent</option>
                                    <option value="doctor">Doctor</option>
                                </select>
                            </div>
                            <div id="doctorFields" class="hidden space-y-4 pt-4 border-t dark:border-gray-700">
                                <h4 class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Doctor Specifics</h4>
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Session
                                        Price (EGP)</label>
                                    <input type="number" name="price" id="edit_price"
                                        class="mt-1 block w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-800 dark:text-white sm:text-sm px-4 py-2.5 transition-all duration-200">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 flex justify-end gap-2 rounded-b-lg">
                        <button type="button" onclick="closeEditModal()"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600 rounded-md">Cancel</button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-md shadow-sm">Save
                            Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Document Viewer -->
    <div id="docViewerModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="fixed inset-0 bg-black opacity-50 transition-opacity"></div>
            <div
                class="relative bg-white dark:bg-gray-800 rounded-lg overflow-hidden shadow-2xl w-full max-w-4xl h-[80vh] flex flex-col">
                <div
                    class="p-4 border-b dark:border-gray-700 flex justify-between items-center bg-gray-50 dark:bg-gray-900">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">Document Viewer</h3>
                    <button onclick="closeDocViewer()" class="text-gray-500 hover:text-red-500">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>
                <div class="flex-grow p-4 bg-gray-200 dark:bg-gray-700 overflow-auto">
                    <iframe id="docFrame" src=""
                        class="w-full h-full rounded shadow-sm border dark:border-gray-600 bg-white"></iframe>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Edit Child -->
    <div id="editChildModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div
                class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form id="editChildForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                            <i data-lucide="baby" class="w-5 h-5 text-yellow-500"></i> Edit Child Details
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Name</label>
                                <input type="text" name="name" id="edit_child_name" required
                                    class="mt-1 block w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-800 dark:text-white sm:text-sm px-4 py-2.5 transition-all duration-200">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Birth
                                    Date</label>
                                <input type="date" name="birth_date" id="edit_child_birth_date" required
                                    class="mt-1 block w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-800 dark:text-white sm:text-sm px-4 py-2.5 transition-all duration-200">
                            </div>
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Condition</label>
                                <select name="condition" id="edit_child_condition"
                                    class="mt-1 block w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-800 dark:text-white sm:text-sm px-4 py-2.5 transition-all duration-200">
                                    <option value="ADHD">ADHD</option>
                                    <option value="OCD">OCD</option>
                                    <option value="Both">Both</option>
                                </select>
                            </div>
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Assigned
                                    Doctor</label>
                                <select name="doctor_id" id="edit_child_doctor_id"
                                    class="mt-1 block w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-800 dark:text-white sm:text-sm px-4 py-2.5 transition-all duration-200">
                                    <option value="">No active doctor</option>
                                    @foreach($allDoctors as $doc)
                                        <option value="{{ $doc->id }}">Dr. {{ $doc->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 flex justify-end gap-2">
                        <button type="button" onclick="closeEditChildModal()"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600 rounded-md">Cancel</button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-md shadow-sm">Save
                            Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function editUser(user, profile) {
            const modal = document.getElementById('editUserModal');
            const form = document.getElementById('editUserForm');
            const doctorFields = document.getElementById('doctorFields');

            form.action = `/admin/users/${user.id}`;
            document.getElementById('edit_name').value = user.name;
            document.getElementById('edit_email').value = user.email;
            document.getElementById('edit_phone').value = user.phone || '';
            document.getElementById('edit_address').value = user.address || '';
            document.getElementById('edit_role').value = user.role;

            if (user.role === 'doctor') {
                doctorFields.classList.remove('hidden');
                document.getElementById('edit_price').value = profile?.price || 0;
            } else {
                doctorFields.classList.add('hidden');
            }

            modal.classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editUserModal').classList.add('hidden');
        }

        function editChild(child) {
            const modal = document.getElementById('editChildModal');
            const form = document.getElementById('editChildForm');

            form.action = `/admin/children/${child.id}`;
            document.getElementById('edit_child_name').value = child.name;

            if (child.birth_date) {
                // Formatting date to YYYY-MM-DD for input[type="date"]
                const date = new Date(child.birth_date);
                document.getElementById('edit_child_birth_date').value = date.toISOString().split('T')[0];
            }

            document.getElementById('edit_child_condition').value = child.condition;
            document.getElementById('edit_child_doctor_id').value = child.doctor_id || '';

            modal.classList.remove('hidden');
        }

        function closeEditChildModal() {
            document.getElementById('editChildModal').classList.add('hidden');
        }

        function viewDoc(url) {
            const modal = document.getElementById('docViewerModal');
            const frame = document.getElementById('docFrame');
            frame.src = url;
            modal.classList.remove('hidden');
        }

        function closeDocViewer() {
            document.getElementById('docViewerModal').classList.add('hidden');
            document.getElementById('docFrame').src = '';
        }
    </script>
</x-app-layout>