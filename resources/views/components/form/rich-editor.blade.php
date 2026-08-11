@props([
    'name',
    'id' => null,
    'label' => null,
    'value' => '',
    'placeholder' => 'Tuliskan teks di sini...',
    'height' => 'min-h-[140px]',
    'required' => false,
])

@php
    $editorId = $id ?? 'quill-editor-' . Str::slug($name) . '-' . Str::random(5);
    $initialContent = old($name, $value ?? '');
@endphp

<div class="space-y-1.5"
     x-data="{
         content: @js($initialContent),
         initQuill() {
             if (this.$refs.editor.__quill) return;
             const quill = new Quill(this.$refs.editor, {
                 theme: 'snow',
                 placeholder: @js($placeholder),
                 modules: {
                     toolbar: [
                         [{ 'header': [1, 2, 3, false] }],
                         ['bold', 'italic', 'underline', 'strike'],
                         [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                         ['blockquote', 'code-block'],
                         ['link', 'image'],
                         ['clean']
                     ]
                 }
             });
             if (this.content) {
                 quill.root.innerHTML = this.content;
             }
             quill.on('text-change', () => {
                 this.content = quill.root.innerHTML === '<p><br></p>' ? '' : quill.root.innerHTML;
             });
             this.$refs.editor.__quill = quill;
         }
     }"
     x-init="$nextTick(() => initQuill())">
    @if($label)
        <label class="block font-bold text-gray-700 dark:text-gray-300 text-xs">
            {{ $label }}
            @if($required) <span class="text-rose-500">*</span> @endif
        </label>
    @endif

    <textarea name="{{ $name }}" id="{{ $editorId }}" x-model="content" class="hidden" {{ $required ? 'required' : '' }}>{{ $initialContent }}</textarea>

    <div class="rounded-xl overflow-hidden shadow-xs border border-gray-200 dark:border-gray-700">
        <div x-ref="editor" class="{{ $height }} bg-white dark:bg-gray-900 text-gray-900 dark:text-white"></div>
    </div>

    @error($name)
        <p class="text-xs text-rose-600 dark:text-rose-400 mt-1">{{ $message }}</p>
    @enderror
</div>
