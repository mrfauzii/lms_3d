@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{
    showInviteModal: false,
    showEditModal: false,
    editId: null,
    editName: '',
    editRole: 'co_teacher',
    editPermissions: { manage_bank: true, manage_quiz: true, grade_quiz: true, review_questions: true },

    openEditModal(ct) {
        this.editId = ct.id;
        this.editName = ct.user.name;
        this.editRole = ct.role;
        this.editPermissions = ct.permissions || { manage_bank: true, manage_quiz: true, grade_quiz: true, review_questions: true };
        this.showEditModal = true;
    }
}">

    <!-- Back & Header -->
    <div class="space-y-4">
        <a href="{{ route('dosen.courses.show', $course) }}" class="inline-flex items-center gap-2 text-xs font-semibold text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke {{ $course->code }} - {{ $course->name }}
        </a>

        <div class="p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/60 rounded-2xl shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="px-2.5 py-1 text-xs font-bold bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 rounded-lg">{{ $course->code }}</span>
                    <span class="px-2.5 py-0.5 bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300 rounded-full text-xs font-semibold">Team Teaching</span>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <svg class="w-7 h-7 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Tim Pengajar — {{ $course->name }}
                </h1>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Kelola tim dosen yang mengajar mata kuliah ini. Atur role dan permission masing-masing anggota tim.</p>
            </div>
            @if(Auth::id() === $course->teacher_id)
            <button @click="showInviteModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-xl text-sm transition shadow-xs">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                Undang Dosen ke Tim
            </button>
            @endif
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 rounded-xl text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Team Summary Stats -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
            <div class="text-xs text-gray-500 dark:text-gray-400 font-medium">Total Anggota Tim</div>
            <div class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $course->courseTeachers->count() + 1 }}</div>
            <div class="text-[11px] text-indigo-600 dark:text-indigo-400 mt-1 font-semibold">Termasuk Pemilik MK</div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
            <div class="text-xs text-gray-500 dark:text-gray-400 font-medium">Co-Teacher</div>
            <div class="text-2xl font-bold text-blue-600 dark:text-blue-400 mt-1">{{ $course->courseTeachers->where('role', 'co_teacher')->count() }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Dosen Pengajar</div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
            <div class="text-xs text-gray-500 dark:text-gray-400 font-medium">Asisten</div>
            <div class="text-2xl font-bold text-purple-600 dark:text-purple-400 mt-1">{{ $course->courseTeachers->where('role', 'asisten')->count() }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Asisten Dosen</div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-200 dark:border-gray-700/60 shadow-xs">
            <div class="text-xs text-gray-500 dark:text-gray-400 font-medium">Total Soal Dibuat</div>
            <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">{{ collect($teamStats)->sum('questions_created') }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Kontribusi Bank Soal</div>
        </div>
    </div>

    <!-- Team Members List -->
    <div class="space-y-4">
        <!-- Course Owner (always shown first) -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl border-2 border-indigo-200 dark:border-indigo-700/60 p-5 shadow-xs">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-md">
                        {{ strtoupper(substr($course->teacher->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-bold text-gray-900 dark:text-white">{{ $course->teacher->name }}</h3>
                            <span class="px-2.5 py-0.5 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 rounded-full text-[10px] font-bold uppercase tracking-wide">👑 Pemilik MK</span>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $course->teacher->email }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-6 text-xs text-gray-500 dark:text-gray-400">
                    <div class="text-center">
                        <div class="text-lg font-bold text-gray-900 dark:text-white">{{ $teamStats[$course->teacher_id]['questions_created'] ?? 0 }}</div>
                        <div>Soal Dibuat</div>
                    </div>
                    <div class="text-center">
                        <div class="text-lg font-bold text-gray-900 dark:text-white">{{ $teamStats[$course->teacher_id]['questions_reviewed'] ?? 0 }}</div>
                        <div>Soal Direview</div>
                    </div>
                    <div class="flex gap-1">
                        <span class="px-2 py-1 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded-lg text-[10px] font-semibold">Full Access</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Co-Teachers -->
        @forelse($course->courseTeachers as $ct)
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700/60 p-5 shadow-xs hover:border-indigo-300 dark:hover:border-indigo-600 transition">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br {{ $ct->role === 'co_teacher' ? 'from-blue-500 to-cyan-600' : 'from-purple-500 to-pink-600' }} rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-md">
                            {{ strtoupper(substr($ct->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm font-bold text-gray-900 dark:text-white">{{ $ct->user->name }}</h3>
                                @if($ct->role === 'koordinator')
                                    <span class="px-2.5 py-0.5 bg-amber-100 dark:bg-amber-900/50 text-amber-700 dark:text-amber-300 rounded-full text-[10px] font-bold">🏅 Koordinator</span>
                                @elseif($ct->role === 'co_teacher')
                                    <span class="px-2.5 py-0.5 bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 rounded-full text-[10px] font-bold">👨‍🏫 Co-Teacher</span>
                                @else
                                    <span class="px-2.5 py-0.5 bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300 rounded-full text-[10px] font-bold">📋 Asisten</span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $ct->user->email }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 sm:gap-6">
                        <!-- Contribution Stats -->
                        <div class="flex items-center gap-4 text-xs text-gray-500 dark:text-gray-400">
                            <div class="text-center">
                                <div class="text-lg font-bold text-gray-900 dark:text-white">{{ $teamStats[$ct->user_id]['questions_created'] ?? 0 }}</div>
                                <div>Soal Dibuat</div>
                            </div>
                            <div class="text-center">
                                <div class="text-lg font-bold text-gray-900 dark:text-white">{{ $teamStats[$ct->user_id]['questions_reviewed'] ?? 0 }}</div>
                                <div>Soal Direview</div>
                            </div>
                        </div>

                        <!-- Permission Badges -->
                        <div class="flex flex-wrap gap-1">
                            @php $perms = $ct->permissions ?? []; @endphp
                            @if(!empty($perms['manage_bank']))
                                <span class="px-1.5 py-0.5 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded text-[9px] font-semibold">Bank Soal</span>
                            @endif
                            @if(!empty($perms['manage_quiz']))
                                <span class="px-1.5 py-0.5 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded text-[9px] font-semibold">Kuis</span>
                            @endif
                            @if(!empty($perms['grade_quiz']))
                                <span class="px-1.5 py-0.5 bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 rounded text-[9px] font-semibold">Grading</span>
                            @endif
                            @if(!empty($perms['review_questions']))
                                <span class="px-1.5 py-0.5 bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 rounded text-[9px] font-semibold">Review</span>
                            @endif
                        </div>

                        <!-- Actions (only for course owner) -->
                        @if(Auth::id() === $course->teacher_id)
                        <div class="flex items-center gap-2">
                            <button @click="openEditModal({{ json_encode($ct) }})" class="px-2.5 py-1.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-lg text-xs transition">
                                Edit
                            </button>
                            <form method="POST" action="{{ route('dosen.course-teachers.destroy', $ct) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus {{ $ct->user->name }} dari tim pengajar?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 font-medium rounded-lg text-xs transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-gray-800 p-8 text-center rounded-2xl border border-gray-200 dark:border-gray-700/60 border-dashed">
                <div class="w-14 h-14 bg-indigo-50 dark:bg-indigo-900/30 rounded-2xl flex items-center justify-center mx-auto text-indigo-600 dark:text-indigo-400 mb-3">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </div>
                <h3 class="text-sm font-bold text-gray-900 dark:text-white">Belum Ada Tim Dosen</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 max-w-sm mx-auto">Mata kuliah ini dikelola secara solo. Klik "Undang Dosen ke Tim" untuk mulai berkolaborasi.</p>
                @if(Auth::id() === $course->teacher_id)
                <button @click="showInviteModal = true" class="mt-3 inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-semibold hover:bg-indigo-700 transition">
                    + Undang Dosen Pertama
                </button>
                @endif
            </div>
        @endforelse
    </div>

    <!-- MODAL: INVITE DOSEN -->
    <template x-teleport="body">
        <div x-show="showInviteModal" class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center p-3 sm:p-4 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
            <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-md max-h-[85vh] sm:max-h-[90vh] flex flex-col overflow-hidden my-auto" @click.outside="showInviteModal = false">

                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center shrink-0 bg-white dark:bg-gray-800">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">Undang Dosen ke Tim</h3>
                    <button type="button" @click="showInviteModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form data-ajax-form="true" method="POST" action="{{ route('dosen.courses.team.store', $course) }}" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                    @csrf
                    <div class="p-6 overflow-y-auto space-y-4 flex-1 custom-scrollbar min-h-0">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Pilih Dosen *</label>
                            @if($availableDosen->isEmpty())
                                <p class="text-xs text-gray-500 dark:text-gray-400 italic">Semua dosen sudah ada dalam tim ini.</p>
                            @else
                                <select name="user_id" required class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                                    <option value="">-- Pilih Dosen --</option>
                                    @foreach($availableDosen as $dosen)
                                        <option value="{{ $dosen->id }}">{{ $dosen->name }} ({{ $dosen->email }})</option>
                                    @endforeach
                                </select>
                            @endif
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Role *</label>
                            <select name="role" required class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                                <option value="co_teacher">👨‍🏫 Co-Teacher (Dosen Pengajar)</option>
                                <option value="asisten">📋 Asisten Dosen</option>
                                <option value="koordinator">🏅 Koordinator</option>
                            </select>
                            <p class="text-[11px] text-gray-500 mt-1.5 space-y-0.5">
                                <span class="block"><strong>Co-Teacher</strong>: Bisa mengelola bank soal, kuis, dan grading.</span>
                                <span class="block"><strong>Asisten</strong>: Bisa membuat soal di bank soal saja.</span>
                                <span class="block"><strong>Koordinator</strong>: Full access termasuk review soal.</span>
                            </p>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/90 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-3 shrink-0 rounded-b-2xl">
                        <button type="button" @click="showInviteModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-xl transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl transition shadow-xs" {{ $availableDosen->isEmpty() ? 'disabled' : '' }}>
                            Tambahkan ke Tim
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>

    <!-- MODAL: EDIT PERMISSIONS -->
    <template x-teleport="body">
        <div x-show="showEditModal" class="fixed inset-0 w-screen h-screen z-[99999] flex items-center justify-center p-3 sm:p-4 bg-black/65 backdrop-blur-md overflow-y-auto" x-cloak>
            <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-2xl w-full max-w-md max-h-[85vh] sm:max-h-[90vh] flex flex-col overflow-hidden my-auto" @click.outside="showEditModal = false">

                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center shrink-0 bg-white dark:bg-gray-800">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">Edit Role & Permission</h3>
                    <button type="button" @click="showEditModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form data-ajax-form="true" method="POST" :action="`{{ url('dosen/course-teachers') }}/` + editId" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                    @csrf
                    @method('PUT')
                    <div class="p-6 overflow-y-auto space-y-4 flex-1 custom-scrollbar min-h-0">
                        <p class="text-xs text-gray-600 dark:text-gray-400">Mengubah role dan permission untuk <strong class="text-gray-900 dark:text-white" x-text="editName"></strong></p>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Role *</label>
                            <select name="role" x-model="editRole" required class="w-full px-3 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl text-sm text-gray-900 dark:text-white">
                                <option value="co_teacher">👨‍🏫 Co-Teacher</option>
                                <option value="asisten">📋 Asisten Dosen</option>
                                <option value="koordinator">🏅 Koordinator</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2">Permissions</label>
                            <div class="space-y-3 bg-gray-50 dark:bg-gray-900/50 p-4 rounded-xl border border-gray-200 dark:border-gray-700">
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" name="permissions[manage_bank]" value="1" x-bind:checked="editPermissions.manage_bank" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                                    <div>
                                        <div class="text-xs font-semibold text-gray-900 dark:text-white">Kelola Bank Soal</div>
                                        <div class="text-[10px] text-gray-500">Buat, edit, dan hapus soal di bank soal</div>
                                    </div>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" name="permissions[manage_quiz]" value="1" x-bind:checked="editPermissions.manage_quiz" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                                    <div>
                                        <div class="text-xs font-semibold text-gray-900 dark:text-white">Kelola Kuis</div>
                                        <div class="text-[10px] text-gray-500">Buat, edit, dan publish kuis ujian</div>
                                    </div>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" name="permissions[grade_quiz]" value="1" x-bind:checked="editPermissions.grade_quiz" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                                    <div>
                                        <div class="text-xs font-semibold text-gray-900 dark:text-white">Grading Kuis</div>
                                        <div class="text-[10px] text-gray-500">Menilai jawaban esai dan memeriksa hasil kuis</div>
                                    </div>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" name="permissions[review_questions]" value="1" x-bind:checked="editPermissions.review_questions" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                                    <div>
                                        <div class="text-xs font-semibold text-gray-900 dark:text-white">Review Soal</div>
                                        <div class="text-[10px] text-gray-500">Approve atau reject soal yang dibuat anggota tim lain</div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/90 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-3 shrink-0 rounded-b-2xl">
                        <button type="button" @click="showEditModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-semibold rounded-xl transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl transition shadow-xs">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>

</div>
@endsection
