@php
    $input = 'w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500';
@endphp

<div class="space-y-4">
    <div>
        <label for="title" class="block text-sm font-medium mb-1">Judul <span class="text-red-600">*</span></label>
        <input id="title" name="title" type="text" maxlength="200" required
            value="{{ old('title', $task->title) }}" class="{{ $input }}">
        @error('title') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium mb-1">Deskripsi</label>
        <textarea id="description" name="description" rows="4" class="{{ $input }}">{{ old('description', $task->description) }}</textarea>
        @error('description') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="project_id" class="block text-sm font-medium mb-1">Project</label>
        <select id="project_id" name="project_id" class="{{ $input }}">
            <option value="">Tanpa project</option>
            @foreach ($projects as $project)
                <option value="{{ $project->id }}" @selected(old('project_id', $task->project_id) == $project->id)>
                    {{ $project->name }}
                </option>
            @endforeach
        </select>
        @error('project_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label for="status" class="block text-sm font-medium mb-1">Status</label>
            <select id="status" name="status" class="{{ $input }}">
                @foreach (\App\Models\Task::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $task->status) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="priority" class="block text-sm font-medium mb-1">Prioritas</label>
            <select id="priority" name="priority" class="{{ $input }}">
                @foreach (\App\Models\Task::PRIORITIES as $value => $label)
                    <option value="{{ $value }}" @selected(old('priority', $task->priority) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('priority') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="due_date" class="block text-sm font-medium mb-1">Deadline</label>
            <input id="due_date" name="due_date" type="date"
                value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}" class="{{ $input }}">
            @error('due_date') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
    </div>
</div>

<div class="flex items-center justify-end gap-3 mt-6">
    <a href="{{ route('tasks.index') }}" class="px-4 py-2 rounded-md text-gray-700 hover:bg-gray-100">Batal</a>
    <button type="submit" class="px-4 py-2 rounded-md bg-blue-600 text-white font-medium hover:bg-blue-700">
        Simpan
    </button>
</div>
